@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="mb-1 text-2xl font-bold">Feature 11: Peer Evaluation &amp; Contribution Weightage</h2>
    <p class="mb-6 text-sm text-slate-500">
        Rate each eligible teammate from 1 to 10 for coding, sprint reliability, and documentation contribution.
    </p>
</div>

@if($teams->isEmpty())
    <div class="rounded-xl border bg-white p-5 text-sm text-slate-600 shadow-sm">
        You are not currently assigned to a team.
    </div>
@else
    <form method="GET" action="{{ route('peer-evaluations.index') }}" class="mb-6 flex flex-wrap items-center gap-2 text-sm">
        <label for="team_id" class="font-medium">Select Team</label>
        <select id="team_id" name="team_id" class="rounded border bg-white px-3 py-1.5">
            @foreach($teams as $team)
                <option value="{{ $team->id }}" @selected($selectedTeam->id === $team->id)>{{ $team->group_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded bg-slate-800 px-3 py-1.5 font-semibold text-white hover:bg-slate-700">View Team</button>
    </form>

    <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl border bg-white p-5 shadow-sm">
            <h3 class="mb-2 font-bold">Normalized Contribution Weightage</h3>
            <p class="mb-4 text-xs text-slate-500">
                Received scores are averaged equally across all three criteria, then normalized against teammates with submitted evaluations.
            </p>
            <div class="overflow-x-auto">
                <table class="w-full border text-left text-sm">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-2.5">Teammate</th>
                            <th class="p-2.5">Contribution Weightage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($members as $member)
                            <tr>
                                <td class="p-2.5 font-semibold">{{ $member->name }}</td>
                                <td class="p-2.5 text-emerald-700">
                                    {{ $weightages->has($member->id) ? number_format($weightages->get($member->id), 2) . '%' : 'Awaiting evaluations' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border bg-white p-5 shadow-sm">
            <h3 class="mb-3 font-bold">Evaluate Teammates</h3>
            <div class="space-y-3">
                @forelse($members->where('id', '!=', auth()->id()) as $member)
                    <div class="rounded-lg border p-3">
                        <h4 class="mb-2 font-semibold">{{ $member->name }}</h4>
                        @if(in_array($member->id, $evaluatedMemberIds))
                            <span class="text-xs font-semibold text-emerald-700">Evaluation submitted</span>
                        @else
                            <form method="POST" action="{{ route('peer-evaluations.store', $selectedTeam) }}" class="space-y-2">
                                @csrf
                                <input type="hidden" name="evaluatee_id" value="{{ $member->id }}">
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                                    <label class="text-xs font-medium text-slate-600">
                                        Coding (1–10)
                                        <input type="number" name="coding_contribution" min="1" max="10" required
                                               value="{{ old('coding_contribution', 8) }}" class="mt-1 w-full rounded border px-2 py-1.5">
                                    </label>
                                    <label class="text-xs font-medium text-slate-600">
                                        Sprint Reliability (1–10)
                                        <input type="number" name="sprint_reliability" min="1" max="10" required
                                               value="{{ old('sprint_reliability', 8) }}" class="mt-1 w-full rounded border px-2 py-1.5">
                                    </label>
                                    <label class="text-xs font-medium text-slate-600">
                                        Documentation (1–10)
                                        <input type="number" name="documentation_contribution" min="1" max="10" required
                                               value="{{ old('documentation_contribution', 8) }}" class="mt-1 w-full rounded border px-2 py-1.5">
                                    </label>
                                </div>
                                <button type="submit" class="w-full rounded bg-emerald-600 px-3 py-2 font-semibold text-white hover:bg-emerald-700">
                                    Submit Peer Score
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No other eligible teammates are available to evaluate.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="rounded-xl border bg-white p-6 shadow-sm">
        <h3 class="mb-3 font-bold">Evaluation history</h3>
        @if($evaluations->isEmpty())
            <p class="text-sm text-slate-500">No peer evaluations have been submitted for this team.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[42rem] border text-left text-sm">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-2.5">Evaluator</th>
                            <th class="p-2.5">Teammate</th>
                            <th class="p-2.5">Coding</th>
                            <th class="p-2.5">Sprint Reliability</th>
                            <th class="p-2.5">Documentation</th>
                            <th class="p-2.5">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($evaluations as $evaluation)
                            <tr>
                                <td class="p-2.5">{{ $evaluation->evaluator->name }}</td>
                                <td class="p-2.5">{{ $evaluation->evaluatee->name }}</td>
                                <td class="p-2.5">{{ $evaluation->coding_contribution }}/10</td>
                                <td class="p-2.5">{{ $evaluation->sprint_reliability }}/10</td>
                                <td class="p-2.5">{{ $evaluation->documentation_contribution }}/10</td>
                                <td class="p-2.5">{{ $evaluation->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endif
@endsection
