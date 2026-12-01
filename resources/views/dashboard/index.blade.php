@extends('layouts.app')
@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Consultation Dashboard</h1>
        <p class="text-sm text-slate-500">Features 7 and 8 for consultation scheduling and meeting action tracking.</p>
    </div>
    <span class="self-start bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1.5 rounded-full">
        {{ ucfirst(auth()->user()->role) }} Workspace
    </span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-500 uppercase font-semibold">Available Slots</div>
        <div class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['available_slots'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-500 uppercase font-semibold">Booked Slots</div>
        <div class="text-3xl font-bold text-indigo-600 mt-1">{{ $stats['booked_slots'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-500 uppercase font-semibold">Completed</div>
        <div class="text-3xl font-bold text-sky-600 mt-1">{{ $stats['completed_consultations'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-500 uppercase font-semibold">Open Action Items</div>
        <div class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['open_action_items'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-500 uppercase font-semibold">Overdue Items</div>
        <div class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['overdue_action_items'] }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg">Recent Consultation Slots</h2>
            <a href="{{ route('consultations.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Open Features 7 & 8</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-slate-500 border-b">
                    <tr>
                        <th class="py-2 pr-3">Date</th>
                        <th class="py-2 pr-3">Time</th>
                        <th class="py-2 pr-3">Supervisor</th>
                        <th class="py-2 pr-3">Team</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSlots as $slot)
                        <tr class="border-b last:border-0">
                            <td class="py-3 pr-3">{{ $slot->slot_date }}</td>
                            <td class="py-3 pr-3">{{ substr($slot->start_time, 0, 5) }}-{{ substr($slot->end_time, 0, 5) }}</td>
                            <td class="py-3 pr-3">{{ $slot->supervisor->name ?? '-' }}</td>
                            <td class="py-3 pr-3">{{ $slot->bookedTeam->group_name ?? '-' }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $slot->status === 'available' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $slot->status === 'booked' ? 'bg-indigo-100 text-indigo-800' : '' }}
                                    {{ $slot->status === 'completed' ? 'bg-sky-100 text-sky-800' : '' }}">
                                    {{ ucfirst($slot->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500">No consultation slots have been created.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h2 class="font-bold text-lg mb-4">Available Actions</h2>
        <div class="space-y-3 text-sm">
            @if(in_array(auth()->user()->role, ['supervisor', 'coordinator'], true))
                <a href="{{ route('consultations.index') }}" class="block p-3 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-800 font-semibold hover:bg-indigo-100">
                    Publish a consultation slot
                </a>
            @endif
            @if(auth()->user()->role === 'student')
                <a href="{{ route('consultations.index') }}" class="block p-3 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-800 font-semibold hover:bg-emerald-100">
                    Book an available slot
                </a>
            @endif
            <a href="{{ route('consultations.index') }}" class="block p-3 rounded-lg bg-sky-50 border border-sky-100 text-sky-800 font-semibold hover:bg-sky-100">
                Record or update meeting minutes
            </a>
        </div>
    </div>
</div>
@endsection
