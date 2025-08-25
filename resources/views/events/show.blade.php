@extends('layout.main')

@section('title', $event->title . ' - OnlyCars')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('events.index') }}" class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors duration-300 mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Events</span>
            </a>
        </div>

        <!-- Event Details -->
        <div class="rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 overflow-hidden">
            <!-- Image -->
            @if($event->image_event)
                <div class="relative h-64 sm:h-80 lg:h-96 overflow-hidden">
                    <img src="{{ asset('storage/' . $event->image_event) }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                </div>
            @endif

            <!-- Content -->
            <div class="p-8">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-6 text-white">{{ $event->title }}</h1>

                <!-- Event Info -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-8 space-y-4 sm:space-y-0 mb-8">
                    <div class="flex items-center space-x-3 text-gray-300">
                        <div class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Date</p>
                            <p class="font-semibold">{{ \Carbon\Carbon::parse($event->date)->format('F d, Y') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 text-gray-300">
                        <div class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Location</p>
                            <p class="font-semibold">{{ $event->location }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-white mb-4">About This Event</h2>
                    <p class="text-gray-300 leading-relaxed text-lg">{{ $event->description }}</p>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('events.edit', $event->id) }}" class="flex items-center justify-center space-x-2 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Edit Event</span>
                    </a>
                    <a href="{{ route('events.index') }}" class="flex items-center justify-center space-x-2 px-6 py-3 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full font-semibold hover:bg-white/20 transition-all duration-300">
                        <span>Back to Events</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
