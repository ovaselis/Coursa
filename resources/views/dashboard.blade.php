@extends('layouts.app')

@section('content')

<div class="w-full">
    <div class="mb-8">
        <h1 class="text-3xl font-semibold text-teal-950">Dashboard</h1>

        <p class="text-gray-500 mt-1">Welcome back, {{ auth()->user()->name }}!</p>

    </div>
    {{-- Daily schedule --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-semibold text-teal-950">Daily schedule</h2>

            {{-- Returns to todays schedule --}}
            <a href="{{ route('dashboard') }}" 
            class="text-sm font-medium text-teal-950 border border-teal-950 px-4 py-2 rounded-lg
                    hover:bg-teal-950 hover:text-white transition">
                Today
            </a>
        </div>
            {{-- Daily schedule date navigation --}}
            <div class="flex items-center justify-between mb-6">
                {{-- Navigation to previous day --}}
                <a href="{{ route('dashboard', ['date' => $selectedDate->copy()->subDay()->toDateString()]) }}"
                    class="w-10 h-10 flex items-center justify-center
                       border border-gray-200 rounded-lg text-teal-950
                       hover:bg-gray-100 transition" title="Previous day">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </a>
                {{-- Displays the selected date --}}
                <div class="text-center">
                    <h3 class="font-semibold text-teal-950">
                        {{ $selectedDate->format('l, d F') }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $selectedDate->format('Y') }}
                    </p>
                </div>
                {{-- Navigation to the next day --}}
                <a href="{{ route('dashboard', ['date' => $selectedDate->copy()->addDay()->toDateString()]) }}"
                    class="w-10 h-10 flex items-center justify-center
                       border border-gray-200 rounded-lg text-teal-950
                       hover:bg-gray-100 transition" title="Next day">
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </a>
            </div>
            <div class="space-y-3">
                {{-- Displays scheduled lectures for selected day --}}
                @foreach($dailyLectures as $lecture)
                    <div class="bg-blue-100 text-blue-800 rounded-xl p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <i data-lucide="book-open" class="w-5 h-5 shrink-0"></i>
                            <div>
                                <h3 class="font-semibold">
                                    {{ $lecture->title }}
                                </h3>
                                <p class="text-sm mt-1">
                                    {{ $lecture->course->name }}
                                </p>
                                <p class="text-sm mt-1">
                                    {{ \Carbon\Carbon::parse($lecture->time_from)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($lecture->time_to)->format('H:i') }}
                                </p>
                            </div>
                        </div>

                        <span class="text-sm">Lecture</span>

                    </div>
                @endforeach
                {{-- Displays tasks for selected day --}}
                @foreach($dailyTasks as $task)
                    <div class="bg-amber-100 text-amber-800 rounded-xl p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <i data-lucide="clipboard-list" class="w-5 h-5 shrink-0"></i>
                            <div>
                                <h3 class="font-semibold">
                                    {{ $task->title }}
                                </h3>
                                <p class="text-sm mt-1">
                                    {{ $task->course->name }}
                                </p>
                               
                            </div>
                        </div>

                        <span class="text-sm">Task</span>

                    </div>
                @endforeach
                {{-- Displays assessments for selected day --}}
                @foreach($dailyAssessments as $assessment)
                    <div class="bg-red-100 text-red-800 rounded-xl p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <i data-lucide="graduation-cap" class="w-5 h-5 shrink-0"></i>
                            <div>
                                <h3 class="font-semibold">
                                    {{ $assessment->title }}
                                </h3>
                                <p class="text-sm mt-1">
                                    {{ $assessment->course->name }}
                                </p>
                            </div>
                        </div>

                        <span class="text-sm">Assessment</span>

                    </div>
                @endforeach

                @if($dailyLectures->isEmpty() &&
                    $dailyTasks->isEmpty() &&
                    $dailyAssessments->isEmpty())

                    <div class="text-center text-gray-500 py-8">
                        No events scheduled for this day.
                    </div>

                @endif
            </div>

        
    </div>
    {{-- Upcoming tasks and assessments --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Upcoming tasks= --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h2 class="text-xl font-semibold text-teal-950 mb-5">
                Upcoming tasks
            </h2>
            <div class="space-y-3">
            {{-- Displays the three nearest incomplete tasks --}}
                @forelse($upcomingTasks as $task)
                    <a href="{{ route('tasks.edit', $task) }}" 
                    class="block bg-amber-100 text-amber-800 rounded-xl p-4 hover:opacity-80 transition">
                        <h3 class="font-semibold">
                            {{ $task->title }}
                        </h3> 
                        <p class="text-sm mt-1">
                            {{ $task->course->name }}
                        </p>
                        <p class="text-sm mt-1">
                            {{ \Carbon\Carbon::parse($task->deadline)->format('d.m.Y') }}
                        </p>

                    </a>
                @empty
                    <p class="text-gray-500 text-center py-8">
                        No upcoming tasks.
                    </p>
                @endforelse
            </div>
             {{-- Navigation to the task management page --}}
            <a href="{{ route('tasks.index') }}"
                class="inline-flex items-center gap-2 mt-5 text-sm
                    font-medium text-teal-950 hover:text-teal-700 transition">
                View all tasks
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        {{-- Upcoming assessments= --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h2 class="text-xl font-semibold text-teal-950 mb-5">
                Upcoming assessments
            </h2>
            <div class="space-y-3">
            {{-- Displays the three nearest upcoming assessments --}}
                @forelse($upcomingAssessments as $assessment)
                    <a href="{{ route('calendar.index', ['month' => \Carbon\Carbon::parse($assessment->date)->format('Y-m')]) }}"
                        class="block bg-red-100 text-red-800 rounded-xl p-4 hover:opacity-80 transition">
                        <h3 class="font-semibold">
                            {{ $assessment->title }}
                        </h3> 
                        <p class="text-sm mt-1">
                            {{ $assessment->course->name }}
                        </p>
                        <p class="text-sm mt-1">
                            {{ \Carbon\Carbon::parse($assessment->date)->format('d.m.Y') }}
                        </p>

                    </a>
                @empty
                    <p class="text-gray-500 text-center py-8">
                        No upcoming assessments.
                    </p>
                @endforelse
            </div>
             {{-- Navigation to the task management page --}}
            <a href="{{ route('calendar.index') }}"
                class="inline-flex items-center gap-2 mt-5 text-sm
                    font-medium text-teal-950 hover:text-teal-700 transition">
                View calendar
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>


</div>
    
@endsection