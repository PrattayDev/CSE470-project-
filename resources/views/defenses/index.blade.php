@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Feature 14: Defense &amp; Viva Schedule</h1>
    <p class="mt-1 text-sm text-slate-600">View final defense times, rooms, faculty panels, and external examiners.</p>
</div>

@if(auth()->user()->role === 'coordinator')
    <section class="mb-6 rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold">Schedule a defense</h2>
        <form method="POST" action="{{ route('defenses.store') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <label class="text-sm font-medium text-slate-700">
                Team
                <select name="team_id" required class="mt-1 w-full rounded border bg-white px-3 py-2">
                    <option value="">Choose a team</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" @selected(old('team_id') == $team->id)>{{ $team->group_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium text-slate-700">
                Defense date
                <input type="date" name="defense_date" required min="{{ date('Y-m-d') }}" value="{{ old('defense_date') }}"
                       class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                Start time
                <input type="time" name="start_time" required value="{{ old('start_time') }}"
                       class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                End time
                <input type="time" name="end_time" required value="{{ old('end_time') }}"
                       class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                Room
                <input type="text" name="room" required maxlength="120" value="{{ old('room') }}"
                       class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                Faculty panel members
                <select name="panel_member_ids[]" multiple required size="4" class="mt-1 w-full rounded border bg-white px-3 py-2">
                    @foreach($faculty as $member)
                        <option value="{{ $member->id }}" @selected(in_array($member->id, (array) old('panel_member_ids', [])))>
                            {{ $member->name }} ({{ ucfirst($member->role) }})
                        </option>
                    @endforeach
                </select>
                <span class="mt-1 block text-xs font-normal text-slate-500">Select one or more faculty members.</span>
            </label>
            <label class="text-sm font-medium text-slate-700">
                External examiner name
                <input type="text" name="external_examiner_name" required maxlength="120" value="{{ old('external_examiner_name') }}"
                       class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                External examiner email
                <input type="email" name="external_examiner_email" required maxlength="150" value="{{ old('external_examiner_email') }}"
                       class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <button type="submit" class="rounded bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700 sm:col-span-2">
                Save defense schedule
            </button>
        </form>
    </section>
@endif

<section class="rounded-xl border bg-white p-5 shadow-sm">
    <h2 class="mb-4 text-lg font-semibold">Scheduled defenses</h2>
    @if($schedules->isEmpty())
        <p class="text-sm text-slate-600">No defenses have been scheduled.</p>
    @else
        @foreach($schedules->groupBy('defense_date') as $date => $daySchedules)
            <div class="mb-6 last:mb-0">
                <h3 class="mb-3 font-semibold text-slate-800">{{ \Illuminate\Support\Carbon::parse($date)->format('l, F j, Y') }}</h3>
                <div class="space-y-3">
                    @foreach($daySchedules as $schedule)
                        <article class="rounded-lg border p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h4 class="font-semibold">{{ $schedule->team->group_name }}</h4>
                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ \Illuminate\Support\Carbon::parse($schedule->start_time)->format('g:i A') }}
                                        – {{ \Illuminate\Support\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                        · {{ $schedule->room }}
                                    </p>
                                </div>
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                    {{ $schedule->panelMembers->count() }} panel member(s)
                                </span>
                            </div>
                            <p class="mt-3 text-sm"><span class="font-medium">Faculty panel:</span> {{ $schedule->panelMembers->pluck('name')->join(', ') }}</p>
                            <p class="mt-1 text-sm">
                                <span class="font-medium">External examiner:</span>
                                {{ $schedule->external_examiner_name }} ({{ $schedule->external_examiner_email }})
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif
</section>
@endsection
