<?php

namespace App\Http\Controllers;

use App\Models\ActionItem;
use App\Models\ConsultationSlot;
use App\Models\MeetingMinute;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $dateFilter = trim((string) $request->query('date', ''));
        $teamFilter = trim((string) $request->query('team_id', ''));

        $slots = ConsultationSlot::with([
            'supervisor',
            'bookedTeam.teamMembers',
            'meetingMinute',
            'actionItems',
        ])
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->when($dateFilter !== '', fn ($query) => $query->whereDate('slot_date', $dateFilter))
            ->when($teamFilter !== '', fn ($query) => $query->where('booked_by_team_id', (int) $teamFilter))
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get();

        $supervisors = User::where('role', 'supervisor')->orderBy('name')->get();
        $teams = Team::query()
            ->when(Auth::user()->role === 'student', function ($query) {
                $query->whereHas('teamMembers', fn ($members) => $members->where('student_id', Auth::id()));
            })
            ->orderBy('group_name')
            ->get();

        return view('consultations.index', compact(
            'slots',
            'supervisors',
            'teams',
            'statusFilter',
            'dateFilter',
            'teamFilter'
        ));
    }

    public function storeSlot(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['supervisor', 'coordinator'], true)) {
            abort(403);
        }

        $validated = $request->validate([
            'supervisor_id' => [
                Rule::requiredIf($user->role === 'coordinator'),
                'nullable',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query->where('role', 'supervisor')
                ),
            ],
            'slot_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_or_meet_link' => 'required|string|max:200',
        ]);

        $supervisorId = $user->role === 'coordinator'
            ? (int) $validated['supervisor_id']
            : (int) $user->id;

        $overlap = ConsultationSlot::where('slot_date', $validated['slot_date'])
            ->where(function ($query) use ($supervisorId, $validated) {
                $query->where('supervisor_id', $supervisorId)
                    ->orWhere('room_or_meet_link', $validated['room_or_meet_link']);
            })
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($overlap) {
            return back()->with('error', 'An overlapping slot already exists for this supervisor or room/link.');
        }

        ConsultationSlot::create([
            'supervisor_id' => $supervisorId,
            'slot_date' => $validated['slot_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'room_or_meet_link' => $validated['room_or_meet_link'],
            'status' => 'available',
        ]);

        return back()->with('success', 'Conflict-free consultation slot published.');
    }

    public function bookSlot(Request $request, ConsultationSlot $slot)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'student') {
            abort(403);
        }

        $validated = $request->validate([
            'booked_by_team_id' => 'required|exists:teams,id',
            'agenda' => 'required|string|max:255',
        ]);

        $isMember = TeamMember::where('team_id', $validated['booked_by_team_id'])
            ->where('student_id', $user->id)
            ->exists();

        if (!$isMember) {
            return back()->with('error', 'You can only book consultation slots for your own team.');
        }

        return DB::transaction(function () use ($slot, $validated) {
            $lockedSlot = ConsultationSlot::whereKey($slot->id)->lockForUpdate()->firstOrFail();

            if ($lockedSlot->status !== 'available' || $lockedSlot->booked_by_team_id !== null) {
                return back()->with('error', 'This consultation slot has already been booked.');
            }

            $startsAt = \Carbon\Carbon::parse($lockedSlot->slot_date . ' ' . $lockedSlot->start_time);
            if ($startsAt->isPast()) {
                return back()->with('error', 'This consultation slot has already started or passed.');
            }

            $existingUpcomingWithSupervisor = ConsultationSlot::where('supervisor_id', $lockedSlot->supervisor_id)
                ->where('booked_by_team_id', $validated['booked_by_team_id'])
                ->where('status', 'booked')
                ->whereDate('slot_date', '>=', now()->toDateString())
                ->where('id', '!=', $lockedSlot->id)
                ->exists();

            if ($existingUpcomingWithSupervisor) {
                return back()->with('error', 'Your team already has an upcoming booking with this supervisor.');
            }

            $lockedSlot->update([
                'booked_by_team_id' => $validated['booked_by_team_id'],
                'agenda' => $validated['agenda'],
                'status' => 'booked',
            ]);

            return back()->with('success', 'Consultation slot booked for your team.');
        });
    }

    public function storeMinutes(Request $request, ConsultationSlot $slot)
    {
        $user = Auth::user();
        if (!$this->canManageSlot($user, $slot)) {
            abort(403);
        }
        if ($slot->status !== 'booked') {
            return back()->with('error', 'Minutes can only be recorded for a booked consultation.');
        }

        $validated = $request->validate([
            'summary' => 'required|string|max:10000',
        ]);

        MeetingMinute::updateOrCreate(
            ['consultation_slot_id' => $slot->id],
            [
                'discussion_summary' => $validated['summary'],
                'recorded_by_id' => $user->id,
            ]
        );

        return back()->with('success', 'Meeting minutes saved.');
    }

    public function storeActionItem(Request $request, ConsultationSlot $slot)
    {
        $user = Auth::user();
        if (!$this->canParticipateInSlot($user, $slot)) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $minute = MeetingMinute::where('consultation_slot_id', $slot->id)->first();

        ActionItem::create([
            'consultation_slot_id' => $slot->id,
            'meeting_minute_id' => $minute?->id,
            'assigned_to_team_id' => $slot->booked_by_team_id,
            'created_by_id' => $user->id,
            'title' => $validated['title'],
            'action_item' => $validated['title'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Action item added.');
    }

    public function updateActionItem(Request $request, ActionItem $actionItem)
    {
        $user = Auth::user();
        if (!$this->canParticipateInSlot($user, $actionItem->consultationSlot)) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        $actionItem->update([
            'title' => $validated['title'],
            'action_item' => $validated['title'],
            'due_date' => $validated['due_date'] ?? null,
        ]);

        return back()->with('success', 'Action item updated.');
    }

    public function updateActionItemStatus(Request $request, ActionItem $actionItem)
    {
        $user = Auth::user();
        if (!$this->canParticipateInSlot($user, $actionItem->consultationSlot)) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $actionItem->update(['status' => $validated['status']]);

        return back()->with('success', 'Action item status updated.');
    }

    private function canManageSlot(?User $user, ConsultationSlot $slot): bool
    {
        return $user !== null && (
            $user->role === 'coordinator'
            || ($user->role === 'supervisor' && (int) $slot->supervisor_id === (int) $user->id)
        );
    }

    private function canParticipateInSlot(?User $user, ConsultationSlot $slot): bool
    {
        if ($user === null || $slot->status !== 'booked') {
            return false;
        }
        if ($this->canManageSlot($user, $slot)) {
            return true;
        }

        return $user->role === 'student'
            && TeamMember::where('team_id', $slot->booked_by_team_id)
                ->where('student_id', $user->id)
                ->exists();
    }

    public function cancelBooking(Request $request, ConsultationSlot $slot)
    {
        $user = Auth::user();
        if ($user === null) {
            abort(401);
        }
        if ($slot->status !== 'booked' || !$slot->booked_by_team_id) {
            return back()->with('error', 'Only currently booked consultation slots can be cancelled.');
        }

        if ($user->role === 'student') {
            $isMember = TeamMember::where('team_id', $slot->booked_by_team_id)
                ->where('student_id', $user->id)
                ->exists();
            if (!$isMember) {
                abort(403);
            }
        } elseif ($user->role === 'supervisor' && (int) $slot->supervisor_id !== (int) $user->id) {
            abort(403);
        } elseif (!in_array($user->role, ['supervisor', 'coordinator'], true)) {
            abort(403);
        }

        if ($slot->meetingMinute()->exists()) {
            return back()->with('error', 'Minutes are already recorded, so this consultation can no longer be cancelled.');
        }

        // Do not hand the old team's action items to the next team that books this slot
        $slot->actionItems()->delete();

        $slot->update([
            'booked_by_team_id' => null,
            'agenda' => null,
            'status' => 'available',
        ]);

        return back()->with('success', 'Consultation booking cancelled and the slot reopened.');
    }
}
