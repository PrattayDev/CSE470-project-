<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Clearance Certificate - {{ $certificate->certificate_serial }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-12 bg-white text-slate-900">
    <div class="max-w-3xl mx-auto border-4 border-double border-slate-800 p-10">
        <div class="text-center border-b pb-6 mb-6">
            <h1 class="text-3xl font-extrabold uppercase tracking-wider">Department of Computer Science & Engineering</h1>
            <h2 class="text-xl font-semibold text-indigo-700 mt-1">CSE 470: Software Engineering — Lab & Project Clearance Certificate</h2>
            <p class="text-xs text-slate-500 mt-2">Certificate Serial: <strong>{{ $certificate->certificate_serial }}</strong></p>
        </div>
        <p class="text-sm leading-relaxed mb-6">
            This is to certify that <strong>{{ $certificate->team->group_name }}</strong> (Section {{ $certificate->team->section }}) has successfully completed all 4 weekly sprints, submitted their final MVC source code and SRS documentation, and cleared all borrowed hardware assets and laboratory dues.
        </p>
        <h3 class="font-bold text-sm uppercase mb-2">Cleared Team Members:</h3>
        <ul class="list-disc pl-6 text-sm mb-8 space-y-1">
            @foreach($certificate->team->members as $m)
                <li><strong>{{ $m->student->name ?? '' }}</strong> (ID: {{ $m->student->student_or_faculty_id ?? '' }}) — {{ $m->assigned_module }}</li>
            @endforeach
        </ul>
        <div class="flex justify-between items-center pt-8 border-t text-xs">
            <div>Issued On: {{ $certificate->issued_at }}</div>
            <div><button onclick="window.print()" class="bg-slate-900 text-white px-4 py-2 rounded print:hidden">Print / Save as PDF</button></div>
            <div class="font-bold">Authorized Signature (Supervisor & Lab Admin)</div>
        </div>
    </div>
</body>
</html>
