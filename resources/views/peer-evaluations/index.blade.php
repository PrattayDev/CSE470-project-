@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Feature 11: Peer Evaluation</h1>
    <p class="mt-1 text-sm text-slate-600">Rate each teammate on coding, sprint reliability, and documentation contribution.</p>
</div>

@if($teams->isEmpty())
    <p class="rounded-xl border bg-white p-5 text-sm text-slate-600">You are not currently assigned to a team.</p>
@else
    <form method="GET" action="{{ route('peer-evaluations.index') }}" class="mb-6 flex flex-wrap items-center gap-3">
        <label for="team_id" class="text-sm font-medium text-slate-700">Team</label>
        <select id="team_id" name="team_id" class="rounded border bg-white px-3 py-2 text-sm">
            @foreach($teams as $team)
                <option value="{{ $team->id }}" @selected($selectedTeam->id === $team->id)>
                    {{ $team->group_name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="rounded bg-slate-800 px-3 py-2 text-sm font-semibold text-white">View team</button>
    </form>

    <section class="mb-6 rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-lg font-semibold">Normalized contribution weightages</h2>
        <p class="mb-4 text-sm text-slate-600">
            Each teammate's received scores are averaged equally across all three criteria, then normalized against the other teammates with submitted evaluations.
        </p>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[28rem] text-left text-sm">
                <thead>
                    <tr class="border-b text-slate-500">
                        <th class="pb-2 font-medium">Teammate</th>
                        <th class="pb-2 font-medium">Contribution weightage</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $member)
                        <tr class="border-b last:border-0">
                            <td class="py-3">{{ $member->name }}</td>
                            <td class="py-3 font-semibold">
                                {{ $weightages->has($member->id) ? number_format($weightages->get($member->id), 2) . '%' : 'Awaiting evaluations' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="mb-6 rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold">Evaluate teammates</h2>
        @forelse($members->where('id', '!=', auth()->id()) as $member)
            <div class="mb-4 rounded-lg border p-4 last:mb-0">
                <h3 class="mb-3 font-semibold">{{ $member->name }}</h3>
                @if(in_array($member->id, $evaluatedMemberIds))
                    <p class="text-sm text-emerald-700">Your evaluation has been submitted.</p>
                @else
                    <form method="POST" action="{{ route('peer-evaluations.store', $selectedTeam) }}" class="grid gap-3 sm:grid-cols-4">
                        @csrf
                        <input type="hidden" name="evaluatee_id" value="{{ $member->id }}">
                        <label class="text-sm">
                            Coding Contribution
                            <input type="number" name="coding_contribution" min="1" max="10" required value="{{ old('coding_contribution', 8) }}"
                                   class="mt-1 w-full rounded border px-3 py-2">
                        </label>
                        <label class="text-sm">
                            Sprint Reliability
                            <input type="number" name="sprint_reliability" min="1" max="10" required value="{{ old('sprint_reliability', 8) }}"
                                   class="mt-1 w-full rounded border px-3 py-2">
                        </label>
                        <label class="text-sm">
                            Documentation Contribution
                            <input type="number" name="documentation_contribution" min="1" max="10" required value="{{ old('documentation_contribution', 8) }}"
                                   class="mt-1 w-full rounded border px-3 py-2">
                        </label>
                        <button type="submit" class="self-end rounded bg-indigo-600 px-3 py-2 font-semibold text-white hover:bg-indigo-700">
                            Submit evaluation
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-sm text-slate-600">No other eligible teammates are available to evaluate.</p>
        @endforelse
    </section>

    <section class="rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold">Evaluation history</h2>
        @if($evaluations->isEmpty())
            <p class="text-sm text-slate-600">No peer evaluations have been submitted for this team.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[42rem] text-left text-sm">
                    <thead>
                        <tr class="border-b text-slate-500">
                            <th class="pb-2 font-medium">Evaluator</th>
                            <th class="pb-2 font-medium">Teammate</th>
                            <th class="pb-2 font-medium">Coding</th>
                            <th class="pb-2 font-medium">Reliability</th>
                            <th class="pb-2 font-medium">Documentation</th>
                            <th class="pb-2 font-medium">Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($evaluations as $evaluation)
                            <tr class="border-b last:border-0">
                                <td class="py-3">{{ $evaluation->evaluator->name }}</td>
                                <td class="py-3">{{ $evaluation->evaluatee->name }}</td>
                                <td class="py-3">{{ $evaluation->coding_contribution }}/10</td>
                                <td class="py-3">{{ $evaluation->sprint_reliability }}/10</td>
                                <td class="py-3">{{ $evaluation->documentation_contribution }}/10</td>
                                <td class="py-3">{{ $evaluation->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endif
@endsection
