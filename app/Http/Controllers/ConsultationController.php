<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSlot;
use App\Models\MeetingMinute;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Feature 7: Consultation Slot Booking & Meeting Scheduler
 * Feature 8: Meeting Minutes & Action Item Tracker
 */
class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => 'nullable|in:available,booked,completed,cancelled',
            'date' => 'nullable|date_format:Y-m-d',
        ]);
        $user = $request->user();
        $statusFilter = trim((string) ($filters['status'] ?? ''));
        $dateFilter = trim((string) ($filters['date'] ?? ''));
        $teamIds = $user->role === 'student'
            ? TeamMember::where('student_id', $user->id)->pluck('team_id')
            : Team::where('supervisor_id', $user->id)->pluck('id');

        $slots = ConsultationSlot::with(['supervisor', 'bookedTeam', 'minutes.recorder', 'minutes.assignee'])
            ->when($user->role === 'student', function ($q) use ($teamIds) {
                $q->where(function ($query) use ($teamIds) {
                    $query->where('status', 'available')
                        ->orWhereIn('booked_by_team_id', $teamIds);
                });
            })
            ->when($user->role === 'supervisor', fn ($q) => $q->where('supervisor_id', $user->id))
            ->when($statusFilter !== '', fn ($q) => $q->where('status', $statusFilter))
            ->when($dateFilter !== '', fn ($q) => $q->whereDate('slot_date', $dateFilter))
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();
        $supervisors = User::whereIn('role', ['supervisor', 'coordinator'])->get();
        $teams = $user->role === 'coordinator'
            ? Team::all()
            : Team::whereIn('id', $teamIds)->get();
        $students = User::where('role', 'student')
            ->when($user->role === 'student', fn ($q) => $q->whereKey($user->id))
            ->when($user->role === 'supervisor', fn ($q) => $q->whereIn('id', TeamMember::whereIn('team_id', $teamIds)->select('student_id')))
            ->orderBy('name')
            ->get();

        return view('consultations.index', compact('slots', 'supervisors', 'teams', 'students', 'statusFilter', 'dateFilter'));
    }

    public function storeSlot(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['supervisor', 'coordinator'], true)) {
            abort(403, 'Only supervisors or coordinators can publish consultation slots.');
        }

        $validated = $request->validate([
            'supervisor_id' => 'nullable|exists:users,id',
            'slot_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'room_or_meet_link' => 'required|string|max:200',
        ]);

        $supervisorId = $user->role === 'coordinator' && !empty($validated['supervisor_id'])
            ? (int) $validated['supervisor_id']
            : (int) $user->id;

        $supervisor = User::findOrFail($supervisorId);
        if (!in_array($supervisor->role, ['supervisor', 'coordinator'], true)) {
            return back()->with('error', 'Feature 7 Rejected: Consultation slots must be assigned to a supervisor or coordinator.');
        }

        if (strtotime($validated['end_time']) <= strtotime($validated['start_time'])) {
            return back()->with('error', 'Feature 7 Rejected: Consultation slot end time must be strictly after start time.');
        }

        $overlap = ConsultationSlot::where('slot_date', $validated['slot_date'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($supervisorId, $validated) {
                $q->where('supervisor_id', $supervisorId)
                  ->orWhere('room_or_meet_link', $validated['room_or_meet_link']);
            })
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Feature 7 Conflict Detected: Overlapping consultation slot already exists for this supervisor or room/link.');
        }

        ConsultationSlot::create([
            'supervisor_id' => $supervisorId,
            'slot_date' => $validated['slot_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'room_or_meet_link' => $validated['room_or_meet_link'],
            'status' => 'available',
        ]);

        return back()->with('success', 'Feature 7: Validated conflict-free supervisor consultation slot published.');
    }

    public function bookSlot(Request $request, ConsultationSlot $slot)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'student') {
            abort(403, 'Only students can book consultation slots.');
        }

        $validated = $request->validate([
            'booked_by_team_id' => 'required|exists:teams,id',
            'agenda' => 'required|string|max:255',
        ]);

        $isMember = TeamMember::where('team_id', $validated['booked_by_team_id'])
            ->where('student_id', $user->id)
            ->exists();

        if (!$isMember) {
            return back()->with('error', 'Feature 7 Rejected: You can only book consultation slots for your own project team.');
        }

        return DB::transaction(function () use ($slot, $validated) {
            $lockedSlot = ConsultationSlot::where('id', $slot->id)->lockForUpdate()->firstOrFail();

            if ($lockedSlot->status !== 'available' || $lockedSlot->booked_by_team_id !== null) {
                return back()->with('error', 'Feature 7 Rejected: This consultation slot has already been booked by another team.');
            }
            if ($lockedSlot->slot_date < now()->toDateString()
                || ($lockedSlot->slot_date === now()->toDateString() && $lockedSlot->start_time <= now()->format('H:i:s'))) {
                return back()->with('error', 'Feature 7 Rejected: A consultation slot cannot be booked after its start time.');
            }

            Team::whereKey($validated['booked_by_team_id'])->lockForUpdate()->firstOrFail();
            User::whereKey($lockedSlot->supervisor_id)->lockForUpdate()->firstOrFail();

            $overlappingBooking = ConsultationSlot::whereDate('slot_date', $lockedSlot->slot_date)
                ->where('id', '!=', $lockedSlot->id)
                ->where('status', 'booked')
                ->where('start_time', '<', $lockedSlot->end_time)
                ->where('end_time', '>', $lockedSlot->start_time)
                ->where(function ($q) use ($lockedSlot, $validated) {
                    $q->where('supervisor_id', $lockedSlot->supervisor_id)
                        ->orWhere('booked_by_team_id', $validated['booked_by_team_id'])
                        ->orWhere('room_or_meet_link', $lockedSlot->room_or_meet_link);
                })
                ->exists();

            if ($overlappingBooking) {
                return back()->with('error', 'Feature 7 Rejected: This booking conflicts with another consultation for the team, supervisor, or room/link.');
            }

            $lockedSlot->update([
                'booked_by_team_id' => $validated['booked_by_team_id'],
                'agenda' => $validated['agenda'],
                'status' => 'booked',
            ]);

            return back()->with('success', 'Feature 7: Consultation slot booked for your team.');
        });
    }

    public function cancelBooking(Request $request, ConsultationSlot $slot)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        if ($slot->status !== 'booked' || !$slot->booked_by_team_id) {
            return back()->with('error', 'Feature 7 Rejected: Only currently booked consultation slots can be cancelled.');
        }

        if ($user->role === 'student') {
            $isMember = TeamMember::where('team_id', $slot->booked_by_team_id)
                ->where('student_id', $user->id)
                ->exists();
            if (!$isMember) {
                return back()->with('error', 'Feature 7 Rejected: You can only cancel consultation bookings for your own team.');
            }
        } elseif ($user->role === 'supervisor' && (int) $slot->supervisor_id !== (int) $user->id) {
            return back()->with('error', 'Feature 7 Rejected: You can only cancel bookings on your own consultation slots.');
        }

        $slot->update([
            'booked_by_team_id' => null,
            'agenda' => null,
            'status' => 'available',
        ]);

        return back()->with('success', 'Feature 7: Consultation booking cancelled and slot reopened as available.');
    }

    public function storeMinutes(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }
        if (!in_array($user->role, ['supervisor', 'coordinator'], true)) {
            abort(403, 'Only supervisors or coordinators can record official meeting minutes.');
        }

        $validated = $request->validate([
            'slot_id' => 'required|exists:consultation_slots,id',
            'team_id' => 'nullable|exists:teams,id',
            'discussion_summary' => 'required|string',
            'action_items' => 'required|string',
            'action_status' => 'required|in:pending,in_progress,resolved',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
        ]);

        $slot = ConsultationSlot::findOrFail($validated['slot_id']);
        if (!in_array($slot->status, ['booked', 'completed'], true) || !$slot->booked_by_team_id) {
            return back()->with('error', 'Feature 8 Rejected: Minutes can only be recorded for a booked consultation.');
        }
        if ($user->role === 'supervisor' && (int) $slot->supervisor_id !== (int) $user->id) {
            abort(403, 'You can only record minutes for your own consultation slots.');
        }
        if ($slot->slot_date > now()->toDateString()
            || ($slot->slot_date === now()->toDateString() && $slot->end_time > now()->format('H:i:s'))) {
            return back()->with('error', 'Feature 8 Rejected: Meeting minutes can only be recorded after the consultation time.');
        }

        $teamId = (int) $slot->booked_by_team_id;
        if (!empty($validated['team_id']) && (int) $validated['team_id'] !== $teamId) {
            return back()->with('error', 'Feature 8 Rejected: Meeting minutes must use the team that booked the consultation.');
        }
        if (!empty($validated['assigned_to']) && !TeamMember::where('team_id', $teamId)
            ->where('student_id', $validated['assigned_to'])->exists()) {
            return back()->with('error', 'Feature 8 Rejected: An action item can only be assigned to a member of the booked team.');
        }

        $rawItems = preg_split('/[\r\n;]+/', $validated['action_items']) ?: [$validated['action_items']];
        $items = array_values(array_filter(array_map('trim', $rawItems), fn ($item) => $item !== ''));
        if (empty($items)) {
            return back()->withErrors(['action_items' => 'Enter at least one non-empty action item.'])->withInput();
        }

        DB::transaction(function () use ($items, $validated, $slot, $teamId, $user) {
            foreach ($items as $itemText) {
                MeetingMinute::create([
                    'slot_id' => $slot->id,
                    'team_id' => $teamId,
                    'discussion_summary' => $validated['discussion_summary'],
                    'action_items' => $itemText,
                    'action_status' => $validated['action_status'],
                    'assigned_to' => $validated['assigned_to'] ?? null,
                    'due_date' => $validated['due_date'] ?? null,
                    'recorded_by' => $user->id,
                ]);

            }

            $slot->update(['status' => 'completed']);
        });

        return back()->with('success', 'Feature 8: Meeting minutes and ' . count($items) . ' individual follow-up action item(s) logged.');
    }

    public function updateMinuteStatus(Request $request, MeetingMinute $minute)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        $validated = $request->validate([
            'action_status' => 'required|in:pending,in_progress,resolved',
        ]);

        if ($user->role === 'student') {
            $isMember = TeamMember::where('team_id', $minute->team_id)
                ->where('student_id', $user->id)
                ->exists();
            if (!$isMember) {
                return back()->with('error', 'Feature 8 Rejected: You can only update action items for your own team.');
            }
        } elseif ($user->role === 'supervisor' && (int) $minute->slot->supervisor_id !== (int) $user->id) {
            abort(403, 'You can only update action items for your own consultation slots.');
        } elseif (!in_array($user->role, ['supervisor', 'coordinator'], true)) {
            abort(403);
        }

        $minute->update([
            'action_status' => $validated['action_status'],
        ]);

        return back()->with('success', 'Feature 8: Follow-up action item status updated to ' . strtoupper($validated['action_status']) . '.');
    }
}
