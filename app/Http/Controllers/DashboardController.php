<?php

namespace App\Http\Controllers;

use App\Models\ConsultationSlot;
use App\Models\MeetingMinute;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'available_slots' => ConsultationSlot::where('status', 'available')->count(),
            'booked_slots' => ConsultationSlot::where('status', 'booked')->count(),
            'completed_consultations' => ConsultationSlot::where('status', 'completed')->count(),
            'open_action_items' => MeetingMinute::whereIn('action_status', ['pending', 'in_progress'])->count(),
            'overdue_action_items' => MeetingMinute::whereIn('action_status', ['pending', 'in_progress'])
                ->whereNotNull('due_date')
                ->where('due_date', '<', now()->toDateString())
                ->count(),
        ];

        $recentSlots = ConsultationSlot::with(['supervisor', 'bookedTeam'])
            ->orderByDesc('slot_date')
            ->orderByDesc('start_time')
            ->take(6)
            ->get();

        return view('dashboard.index', compact('stats', 'recentSlots'));
    }
}
