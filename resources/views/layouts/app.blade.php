<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniNexus — CSE 470 MVC Thesis, Project &amp; Lab Management</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 md:flex">
    @php
        $currentUser = auth()->user();
        $navClass = function (string $routePattern) {
            return request()->routeIs($routePattern)
                ? 'flex items-center space-x-3 px-3 py-2 rounded-lg bg-indigo-600 text-white font-semibold shadow-sm'
                : 'flex items-center space-x-3 px-3 py-2 rounded-lg text-slate-200 hover:bg-slate-800';
        };
    @endphp

    <div class="flex items-center justify-between bg-slate-900 px-4 py-3 text-white md:hidden">
        <div class="flex items-center space-x-2">
            <span class="rounded bg-indigo-600 px-2 py-1 text-sm font-bold">UN</span>
            <span class="text-sm font-bold">UniNexus MVC</span>
        </div>
        <button type="button" aria-label="Toggle navigation menu"
                onclick="document.getElementById('sidebarNav').classList.toggle('hidden')"
                class="rounded p-1.5 text-slate-200 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400">
            <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
        </button>
    </div>

    <aside id="sidebarNav" class="hidden w-full flex-shrink-0 flex-col bg-slate-900 text-slate-100 md:sticky md:top-0 md:flex md:h-screen md:w-72">
        <div class="flex items-center space-x-3 border-b border-slate-800 p-4">
            <div class="rounded-lg bg-indigo-600 p-2 text-xl font-bold text-white">UN</div>
            <div>
                <h1 class="text-lg font-bold tracking-wide">UniNexus MVC</h1>
                <p class="text-xs text-slate-400">CSE 470 • Assigned Features</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3 text-sm">
            <div class="px-3 pb-1 pt-2.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Samara • F7, F8, F10, F11, F14</div>
            <a href="{{ route('consultations.index') }}" class="{{ $navClass('consultations.*') }}">
                <i class="fa-solid fa-calendar-check w-5 text-amber-400" aria-hidden="true"></i>
                <span>F7 &amp; F8: Consultations &amp; Minutes</span>
            </a>
            <a href="{{ route('evaluations.index') }}" class="{{ $navClass('evaluations.*') }}">
                <i class="fa-solid fa-award w-5 text-amber-400" aria-hidden="true"></i>
                <span>F10: Rubric &amp; Viva Grades</span>
            </a>
            @if($currentUser?->role === 'student')
                <a href="{{ route('peer-evaluations.index') }}" class="{{ $navClass('peer-evaluations.*') }}">
                    <i class="fa-solid fa-people-arrows-left-right w-5 text-amber-400" aria-hidden="true"></i>
                    <span>F11: Peer Evaluation</span>
                </a>
            @endif
            <a href="{{ route('defenses.index') }}" class="{{ $navClass('defenses.*') }}">
                <i class="fa-solid fa-chalkboard-user w-5 text-amber-400" aria-hidden="true"></i>
                <span>F14: Defense Scheduler</span>
            </a>
        </nav>

        <div class="border-t border-slate-800 bg-slate-950/60 px-4 py-3 text-xs text-slate-400">
            @auth
                <div class="mb-2">
                    <div class="truncate font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] uppercase text-indigo-400">
                        {{ auth()->user()->role }} · ID: {{ auth()->user()->student_or_faculty_id }}
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full rounded bg-rose-600 py-1.5 font-semibold text-white hover:bg-rose-700">
                        <i class="fa-solid fa-right-from-bracket mr-1" aria-hidden="true"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block w-full rounded bg-indigo-600 py-1.5 text-center font-medium text-white hover:bg-indigo-700">
                    Login / Register
                </a>
            @endauth
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        @auth
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 sm:px-8 print:hidden">
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-slate-700">
                    <i class="fa-solid fa-user-shield mr-1 text-indigo-600" aria-hidden="true"></i>
                    Role: {{ auth()->user()->role }}
                </span>
                <span class="text-xs font-semibold text-slate-600">
                    <i class="fa-solid fa-circle-user mr-1" aria-hidden="true"></i>{{ ucfirst(auth()->user()->role) }}
                </span>
            </header>
        @endauth

        <main class="min-w-0 flex-1 overflow-y-auto p-4 sm:p-6 md:p-8" id="mainContent">
            @if(session('success'))
                <div data-flash-alert role="status" aria-live="polite" class="mb-6 flex items-center justify-between rounded border-l-4 border-emerald-500 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                    <div><i class="fa-solid fa-circle-check mr-2 text-emerald-600" aria-hidden="true"></i>{{ session('success') }}</div>
                    <button type="button" aria-label="Dismiss success alert" onclick="this.parentElement.remove()" class="ml-4 p-1 text-xs font-bold text-emerald-700 hover:text-emerald-900">×</button>
                </div>
            @endif
            @if(session('error'))
                <div data-flash-alert role="alert" aria-live="assertive" class="mb-6 flex items-center justify-between rounded border-l-4 border-rose-500 bg-rose-50 p-4 text-rose-900 shadow-sm">
                    <div><i class="fa-solid fa-triangle-exclamation mr-2 text-rose-600" aria-hidden="true"></i>{{ session('error') }}</div>
                    <button type="button" aria-label="Dismiss error alert" onclick="this.parentElement.remove()" class="ml-4 p-1 text-xs font-bold text-rose-700 hover:text-rose-900">×</button>
                </div>
            @endif
            @if($errors->any())
                <div role="alert" aria-live="assertive" class="mb-6 rounded border-l-4 border-amber-500 bg-amber-50 p-4 text-amber-900 shadow-sm">
                    <div class="mb-1 text-xs font-bold uppercase tracking-wide">Please fix the following form errors:</div>
                    <ul class="list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        setTimeout(() => {
            document.querySelectorAll('[data-flash-alert]').forEach((alert) => {
                alert.style.transition = 'opacity 0.4s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 400);
            });
        }, 5000);
    </script>
</body>
</html>
