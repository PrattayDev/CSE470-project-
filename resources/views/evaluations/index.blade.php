@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Feature 10: CSE470 Rubric Evaluation</h1>
    <p class="mt-1 text-sm text-slate-600">
        Official 15-mark rubric: SRS &amp; Sprint Process (2) + MVC Implementation Quality (3) + Individual Viva (10).
    </p>
</div>

@if(in_array(auth()->user()->role, ['supervisor', 'coordinator'], true))
    <section class="mb-6 rounded-xl border bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold">Submit or update an evaluation</h2>
        <form method="POST" action="{{ route('evaluations.rubric.store') }}" class="grid gap-4 sm:grid-cols-2">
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
                Student
                <select name="student_id" required class="mt-1 w-full rounded border bg-white px-3 py-2">
                    <option value="">Choose a student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                            {{ $student->name }} ({{ $student->student_or_faculty_id }})
                        </option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-medium text-slate-700">
                SRS &amp; Sprint Process (0–2)
                <input type="number" name="srs_and_sprint_marks" min="0" max="2" step="0.01" required
                       value="{{ old('srs_and_sprint_marks') }}" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                MVC Implementation Quality (0–3)
                <input type="number" name="mvc_implementation_marks" min="0" max="3" step="0.01" required
                       value="{{ old('mvc_implementation_marks') }}" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                Individual Viva (0–10)
                <input type="number" name="individual_viva_marks" min="0" max="10" step="0.01" required
                       value="{{ old('individual_viva_marks') }}" class="mt-1 w-full rounded border px-3 py-2">
            </label>
            <label class="text-sm font-medium text-slate-700">
                Viva remarks
                <textarea name="viva_remarks" rows="2" maxlength="10000" class="mt-1 w-full rounded border px-3 py-2">{{ old('viva_remarks') }}</textarea>
            </label>
            <button type="submit" class="rounded bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700 sm:col-span-2">
                Calculate and save grade
            </button>
        </form>
    </section>
@endif

<section class="rounded-xl border bg-white p-5 shadow-sm">
    <h2 class="mb-4 text-lg font-semibold">Evaluation results</h2>
    @if($rubrics->isEmpty())
        <p class="text-sm text-slate-600">No rubric evaluations are available yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[52rem] text-left text-sm">
                <thead>
                    <tr class="border-b text-slate-500">
                        <th class="pb-2 font-medium">Student</th>
                        <th class="pb-2 font-medium">Team</th>
                        <th class="pb-2 font-medium">SRS &amp; Sprint / 2</th>
                        <th class="pb-2 font-medium">MVC / 3</th>
                        <th class="pb-2 font-medium">Viva / 10</th>
                        <th class="pb-2 font-medium">Total / 15</th>
                        <th class="pb-2 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rubrics as $rubric)
                        <tr class="border-b last:border-0">
                            <td class="py-3">{{ $rubric->student->name }}</td>
                            <td class="py-3">{{ $rubric->team->group_name }}</td>
                            <td class="py-3">{{ number_format($rubric->srs_and_sprint_marks, 2) }}</td>
                            <td class="py-3">{{ number_format($rubric->mvc_implementation_marks, 2) }}</td>
                            <td class="py-3">{{ number_format($rubric->individual_viva_marks, 2) }}</td>
                            <td class="py-3 font-semibold">{{ number_format($rubric->total_marks, 2) }} / 15.00</td>
                            <td class="py-3">
                                @if($rubric->is_finalized)
                                    <span class="font-semibold text-emerald-700">Finalized</span>
                                @elseif(auth()->user()->role === 'coordinator')
                                    <form method="POST" action="{{ route('evaluations.rubric.finalize', $rubric) }}">
                                        @csrf
                                        <button type="submit" class="rounded border px-2 py-1 text-xs font-semibold">Finalize</button>
                                    </form>
                                @else
                                    <span class="text-slate-500">Editable</span>
                                @endif
                            </td>
                        </tr>
                        @if($rubric->viva_remarks)
                            <tr class="border-b bg-slate-50 last:border-0">
                                <td colspan="7" class="px-3 py-2 text-xs text-slate-600">
                                    Remarks: {{ $rubric->viva_remarks }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
