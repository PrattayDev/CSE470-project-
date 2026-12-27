<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>UniNexus</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>


<body class="bg-slate-100">

<div class="flex min-h-screen">


    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md p-5">

        <div class="mb-8">

            <h1 class="text-xl font-bold text-slate-800">
                UniNexus
            </h1>

            <p class="text-sm text-slate-500">
                Smart University Management System
            </p>

        </div>


        <nav class="space-y-3">


            <!-- Feature 7 -->
            <a href="{{ route('consultations.index') }}"
               class="block px-4 py-3 rounded-lg text-slate-700 hover:bg-blue-100 hover:text-blue-700">

                <span class="font-semibold">
                    Feature 7:
                </span>

                <br>

                Consultation Slot Booking &

                <br>

                Meeting Scheduler

            </a>



            <!-- Feature 8 -->
            <a href="{{ route('consultations.index') }}"
               class="block px-4 py-3 rounded-lg text-slate-700 hover:bg-blue-100 hover:text-blue-700">

                <span class="font-semibold">
                    Feature 8:
                </span>

                <br>

                Minutes & Actions

            </a>

            <a href="{{ route('evaluations.index') }}"
               class="block rounded-lg px-4 py-3 text-slate-700 hover:bg-blue-100 hover:text-blue-700">
                <span class="font-semibold">Feature 10:</span>
                <br>
                Rubric &amp; Viva Grades
            </a>

            @if(auth()->check() && auth()->user()->role === 'student')
                <a href="{{ route('peer-evaluations.index') }}"
                   class="block rounded-lg px-4 py-3 text-slate-700 hover:bg-blue-100 hover:text-blue-700">
                    <span class="font-semibold">Feature 11:</span>
                    <br>
                    Peer Evaluation
                </a>
            @endif

            <a href="{{ route('defenses.index') }}"
               class="block rounded-lg px-4 py-3 text-slate-700 hover:bg-blue-100 hover:text-blue-700">
                <span class="font-semibold">Feature 14:</span>
                <br>
                Defense Scheduling
            </a>


        </nav>


    </aside>




    <!-- Main Content -->
    <main class="flex-1 p-8">

        @if(session('success'))
            <div role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div role="alert" class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div role="alert" class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>



</div>


</body>

</html>