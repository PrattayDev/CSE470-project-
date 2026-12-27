@extends('layouts.app')

@section('content')
<h2 class="mb-1 text-2xl font-bold">Feature 14: Defense / Viva Room &amp; Panel Scheduling Engine</h2>
<p class="mb-6 text-sm text-slate-500">
    Schedule team defenses and validate room, faculty panel, and external examiner availability.
</p>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    @if(auth()->user()->role === 'coordinator')
        <section class="rounded-xl border bg-white p-5 shadow-sm">
            <h3 class="mb-3 font-bold">Schedule Viva Defense Slot</h3>
            <form method="POST" action="{{ route('defenses.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label for="team_id" class="mb-1 block text-xs font-medium text-slate-600">Select Group</label>
                    <select id="team_id" name="team_id" required class="w-full rounded border bg-white px-3 py-1.5">
                        <option value="">Choose a team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" @selected(old('team_id') == $team->id)>{{ $team->group_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="panel_member_ids" class="mb-1 block text-xs font-medium text-slate-600">Faculty Panel Members</label>
                    <select id="panel_member_ids" name="panel_member_ids[]" multiple required size="4"
                            class="w-full rounded border bg-white px-3 py-2">
                        @foreach($faculty as $member)
                            <option value="{{ $member->id }}" @selected(in_array($member->id, (array) old('panel_member_ids', [])))>
                                {{ $member->name }} ({{ ucfirst($member->role) }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">Select one or more faculty members.</p>
                </div>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <div>
                        <label for="defense_date" class="mb-1 block text-xs font-medium text-slate-600">Defense Date</label>
                        <input id="defense_date" type="date" name="defense_date" min="{{ date('Y-m-d') }}"
                               value="{{ old('defense_date') }}" required class="w-full rounded border px-2 py-2">
                    </div>
                    <div>
                        <label for="room" class="mb-1 block text-xs font-medium text-slate-600">Room Number</label>
                        <input id="room" type="text" name="room" value="{{ old('room') }}" maxlength="120"
                               placeholder="Room UB40102" required class="w-full rounded border px-3 py-2">
                    </div>
                    <div>
                        <label for="start_time" class="mb-1 block text-xs font-medium text-slate-600">Start Time</label>
                        <input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}"
                               required class="w-full rounded border px-2 py-2">
                    </div>
                    <div>
                        <label for="end_time" class="mb-1 block text-xs font-medium text-slate-600">End Time</label>
                        <input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}"
                               required class="w-full rounded border px-2 py-2">
                    </div>
                </div>
                <div>
                    <label for="external_examiner_name" class="mb-1 block text-xs font-medium text-slate-600">External Examiner Name</label>
                    <input id="external_examiner_name" type="text" name="external_examiner_name"
                           value="{{ old('external_examiner_name') }}" maxlength="120" required
                           class="w-full rounded border px-3 py-2">
                </div>
                <div>
                    <label for="external_examiner_email" class="mb-1 block text-xs font-medium text-slate-600">External Examiner Email</label>
                    <input id="external_examiner_email" type="email" name="external_examiner_email"
                           value="{{ old('external_examiner_email') }}" maxlength="150" required
                           class="w-full rounded border px-3 py-2">
                </div>
                <button type="submit" class="w-full rounded bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700">
                    Check Conflict &amp; Schedule
                </button>
            </form>
        </section>
    @endif

    <section class="rounded-xl border bg-white p-5 shadow-sm lg:col-span-2">
        <h3 class="mb-4 font-bold">Scheduled Defense Panels</h3>
        @if($schedules->isEmpty())
            <p class="text-sm text-slate-500">No defense schedules have been created yet.</p>
        @else
            @foreach($schedules->groupBy('defense_date') as $date => $daySchedules)
                <div class="mb-4 last:mb-0">
                    <h4 class="mb-2 text-xs font-bold uppercase tracking-wide text-slate-500">
                        {{ \Illuminate\Support\Carbon::parse($date)->format('l, F j, Y') }}
                    </h4>
                    @foreach($daySchedules as $schedule)
                        <article class="mb-2 flex flex-col gap-2 rounded-lg border p-3.5 text-sm last:mb-0 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <strong>{{ $schedule->team->group_name }}</strong>
                                <div class="mt-0.5 text-xs text-slate-500">
                                    {{ \Illuminate\Support\Carbon::parse($schedule->start_time)->format('g:i A') }}
                                    – {{ \Illuminate\Support\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                    · {{ $schedule->room }}
                                </div>
                                <div class="mt-1 text-xs text-slate-600">
                                    Panel: {{ $schedule->panelMembers->pluck('name')->join(', ') }}
                                </div>
                            </div>
                            <div class="text-xs font-semibold text-indigo-700 sm:text-right">
                                {{ $schedule->external_examiner_name }}<br>
                                <span class="font-normal text-slate-500">{{ $schedule->external_examiner_email }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endforeach
        @endif
    </section>
</div>
@endsection
