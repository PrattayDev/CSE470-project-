@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="mb-1 text-2xl font-bold">Feature 10: CSE470 Rubric Viva Grading (15 Marks)</h2>
    <p class="mb-6 text-sm text-slate-500">
        Official Section 15 marking rubric: SRS &amp; Sprint (2) + MVC Implementation (3) + Individual Viva (10) = 15 marks.
    </p>
</div>

@if(in_array(auth()->user()->role, ['supervisor', 'coordinator'], true))
    <section class="mb-6 rounded-xl border bg-white p-5 shadow-sm">
        <h3 class="mb-3 font-bold">Faculty Rubric &amp; Viva Grading</h3>
        <form method="POST" action="{{ route('evaluations.rubric.store') }}" class="space-y-3 text-sm">
            @csrf
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Select Team</label>
                    <select id="teamSelect" name="team_id" required class="w-full rounded border bg-white px-3 py-1.5">
                        <option value="">Choose a team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" @selected(old('team_id') == $team->id)>{{ $team->group_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Select Student</label>
                    <select id="studentSelect" name="student_id" required class="w-full rounded border bg-white px-3 py-1.5">
                        <option value="">Choose a student</option>
                        @foreach($students as $student)
                            @php
                                $teamId = $student->team_id ?? $student->teams?->pluck('id')->join(',') ?? '';
                            @endphp
                            <option value="{{ $student->id }}"
                                    data-team-ids="{{ $teamId }}"
                                    @selected(old('student_id') == $student->id)>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-medium">SRS &amp; Sprint (Max 2)</label>
                    <input type="number" name="srs_and_sprint_marks" min="0" max="2" step="0.25" required
                           value="{{ old('srs_and_sprint_marks', '2.00') }}" class="w-full rounded border px-2 py-1.5">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium">MVC &amp; Quality (Max 3)</label>
                    <input type="number" name="mvc_implementation_marks" min="0" max="3" step="0.25" required
                           value="{{ old('mvc_implementation_marks', '2.75') }}" class="w-full rounded border px-2 py-1.5">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium">Viva Q&amp;A (Max 10)</label>
                    <input type="number" name="individual_viva_marks" min="0" max="10" step="0.5" required
                           value="{{ old('individual_viva_marks', '9.00') }}" class="w-full rounded border px-2 py-1.5">
                </div>
            </div>
            <label class="block text-xs font-medium text-slate-600">Viva remarks</label>
            <textarea name="viva_remarks" rows="2" maxlength="10000" class="w-full rounded border px-3 py-1.5">{{ old('viva_remarks') }}</textarea>
            <button type="submit" class="w-full rounded bg-indigo-600 py-2 font-semibold text-white hover:bg-indigo-700">
                Compute &amp; Save 15-Mark Grade
            </button>
        </form>
    </section>

    <script>
        (function () {
            const teamSelect = document.getElementById('teamSelect');
            const studentSelect = document.getElementById('studentSelect');
            if (!teamSelect || !studentSelect) return;

            function filterStudentsByTeam() {
                const selectedTeamId = teamSelect.value;
                const options = studentSelect.querySelectorAll('option[value]:not([value=""])');
                let hasValidSelection = false;

                options.forEach((option) => {
                    const teamIds = (option.getAttribute('data-team-ids') || '')
                        .split(',')
                        .map((id) => id.trim())
                        .filter(Boolean);

                    const matches = !selectedTeamId || teamIds.length === 0 || teamIds.includes(selectedTeamId);
                    option.hidden = !matches;
                    option.disabled = !matches;

                    if (matches && option.selected) {
                        hasValidSelection = true;
                    }
                });

                if (!hasValidSelection) {
                    studentSelect.value = '';
                }
            }

            teamSelect.addEventListener('change', filterStudentsByTeam);
            filterStudentsByTeam();
        })();
    </script>
@endif

<section class="rounded-xl border bg-white p-6 shadow-sm">
    <h3 class="mb-3 font-bold">Student Rubric Grades &amp; Viva Results</h3>
    @if($rubrics->isEmpty())
        <p class="text-sm text-slate-500">No rubric evaluations are available yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[52rem] border text-left text-sm">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-2.5">Student</th>
                        <th class="p-2.5">Team</th>
                        <th class="p-2.5">SRS + Sprint (2)</th>
                        <th class="p-2.5">MVC Quality (3)</th>
                        <th class="p-2.5">Viva (10)</th>
                        <th class="p-2.5">Total (15)</th>
                        <th class="p-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($rubrics as $rubric)
                        <tr>
                            <td class="p-2.5 font-semibold">{{ $rubric->student->name }}</td>
                            <td class="p-2.5">{{ $rubric->team->group_name }}</td>
                            <td class="p-2.5">{{ number_format($rubric->srs_and_sprint_marks, 2) }}</td>
                            <td class="p-2.5">{{ number_format($rubric->mvc_implementation_marks, 2) }}</td>
                            <td class="p-2.5">{{ number_format($rubric->individual_viva_marks, 2) }}</td>
                            <td class="p-2.5 font-bold text-indigo-700">{{ number_format($rubric->total_marks, 2) }} / 15.00</td>
                            <td class="p-2.5">
                                @if($rubric->is_finalized)
                                    <span class="rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold uppercase text-emerald-800">Locked</span>
                                @elseif(auth()->user()->role === 'coordinator')
                                    <form method="POST" action="{{ route('evaluations.rubric.finalize', $rubric) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="rounded bg-slate-800 px-2 py-0.5 text-[10px] font-semibold text-white">Finalize &amp; Lock</button>
                                    </form>
                                @else
                                    <span class="text-slate-500">Editable</span>
                                @endif
                            </td>
                        </tr>
                        @if($rubric->viva_remarks)
                            <tr>
                                <td colspan="7" class="bg-slate-50 px-3 py-2 text-xs text-slate-600">Remarks: {{ $rubric->viva_remarks }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection