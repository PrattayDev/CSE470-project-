@extends('layouts.app')
@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">UniNexus — CSE 470 MVC System Dashboard</h1>
        <p class="text-sm text-slate-500">Group 3 (Section 09): Prattay Dev Burman (23101048), Rownak Jahan (23101159), Samara Shahjeen Huq (23301214), Md. Siddique Bishwas (22301762)</p>
    </div>
    <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1.5 rounded-full">Laravel 10 MVC + MySQL</span>
</div>

<!-- Role-Specific Personalized Workspace Banner -->
@auth
<div class="bg-gradient-to-r from-slate-900 to-indigo-950 text-white p-5 rounded-xl shadow-sm mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="text-xs uppercase tracking-wider text-indigo-300 font-bold">{{ auth()->user()->role }} Workspace</span>
            <h2 class="text-lg font-bold mt-0.5">Welcome back, {{ auth()->user()->name }} ({{ auth()->user()->student_or_faculty_id }})</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div class="bg-white/10 px-3 py-2 rounded-lg">
                <div class="text-slate-300">Available Consultation Slots</div>
                <div class="font-bold text-sm">{{ $stats['available_slots'] }}</div>
            </div>
            <div class="bg-white/10 px-3 py-2 rounded-lg">
                <div class="text-slate-300">Booked Consultations</div>
                <div class="font-bold text-sm">{{ $stats['booked_slots'] }}</div>
            </div>
            <div class="bg-white/10 px-3 py-2 rounded-lg">
                <div class="text-slate-300">Open Action Items</div>
                <div class="font-bold text-sm">{{ $stats['open_action_items'] }}</div>
            </div>
            <div class="bg-white/10 px-3 py-2 rounded-lg">
                <div class="text-slate-300">Rubric Evaluations</div>
                <div class="font-bold text-sm">{{ $stats['evaluations'] }}</div>
            </div>
        </div>
    </div>
</div>
@endauth

<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-400 uppercase font-semibold">Available Consultation Slots</div>
        <div class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['available_slots'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-400 uppercase font-semibold">Booked Consultations</div>
        <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['booked_slots'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-400 uppercase font-semibold">Completed Consultations</div>
        <div class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['completed_slots'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-400 uppercase font-semibold">Open Action Items</div>
        <div class="text-2xl font-bold text-sky-600 mt-1">{{ $stats['open_action_items'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <div class="text-xs text-slate-400 uppercase font-semibold">Recorded Evaluations</div>
        <div class="text-2xl font-bold text-rose-600 mt-1">{{ $stats['evaluations'] }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="font-bold text-lg mb-4">Consultations & Meeting Follow-Ups (Features 7 & 8)</h3>
        <div class="space-y-4">
            <div class="border rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-indigo-700">Consultation Scheduler</span>
                    <span class="text-xs px-2 py-1 rounded bg-slate-100 uppercase font-bold">Feature 7</span>
                </div>
                <p class="text-sm text-slate-600 mt-1">Browse available supervisor slots, book a meeting with an agenda, and review consultation history.</p>
            </div>
            <div class="border rounded-lg p-4">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-indigo-700">Meeting Minutes & Action Items</span>
                    <span class="text-xs px-2 py-1 rounded bg-slate-100 uppercase font-bold">Feature 8</span>
                </div>
                <p class="text-sm text-slate-600 mt-1">Review meeting summaries and follow each action item through resolution.</p>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="font-bold text-lg mb-4">Assigned Features Directory</h3>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <a href="{{ route('consultations.index') }}" class="p-2.5 border rounded hover:bg-slate-50"><strong>#7</strong> Slot Booking</a>
            <a href="{{ route('consultations.index') }}" class="p-2.5 border rounded hover:bg-slate-50"><strong>#8</strong> Meeting Minutes</a>
            <a href="{{ route('evaluations.index') }}" class="p-2.5 border rounded hover:bg-slate-50"><strong>#10</strong> Rubric Viva Grading</a>
        </div>
    </div>
</div>
@endsection
