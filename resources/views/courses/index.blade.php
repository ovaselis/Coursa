@extends('layouts.app')

@section('content')

<div class="w-full">

    <div class="items-center justify-between w-full mb-4">

        <h1 class="text-3xl font-bold text-teal-950 mb-4"> Courses </h1>    

    </div>
    {{-- grid for courses --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

        @foreach($courses as $course)
            <a href="{{ route('courses.show', $course) }}" class="block">
                <div class="min-h-40 bg-white border border-gray-200 rounded-2xl p-6 flex flex-col hover:shadow-md transition">

                    <h2 class="text-xl font-bold text-teal-950">{{ $course->name }}</h2>
                    <p class="text-gray-500">{{ $course->lecturer }}</p>

                </div>
            </a>
        @endforeach
        {{-- Opens new course creation --}}
        <a
            href="{{ route('courses.create') }}"
            class="min-h-40 bg-white/40 border-2 border-dashed border-gray-300 rounded-2xl flex items-center 
            justify-center text-gray-400 hover:bg-white hover:border-gray-400 hover:text-teal-950 transition hover:shadow-md"
        >
            <i data-lucide="plus" class="w-12 h-12"></i>
        </a>
        
    </div>
</div>

@endsection
