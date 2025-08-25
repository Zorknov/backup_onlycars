@extends('layout.main')

@section('title', $gallery->title . ' - OnlyCars')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('galleries.index') }}" class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors duration-300 mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Gallery</span>
            </a>
        </div>

        <!-- Photo Details -->
        <div class="rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 overflow-hidden">
            <!-- Image -->
            @if($gallery->image_dokumentasi)
                <div class="relative">
                    <img src="{{ asset('storage/' . $gallery->image_dokumentasi) }}" alt="{{ $gallery->title }}" class="w-full max-h-[70vh] object-contain bg-black">
                </div>
            @endif

            <!-- Content -->
            <div class="p-8">
                <h1 class="text-3xl sm:text-4xl font-bold mb-6 text-white">{{ $gallery->title }}</h1>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('galleries.edit', $gallery->id) }}" class="flex items-center justify-center space-x-2 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Edit Photo</span>
                    </a>
                    <a href="{{ route('galleries.index') }}" class="flex items-center justify-center space-x-2 px-6 py-3 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full font-semibold hover:bg-white/20 transition-all duration-300">
                        <span>Back to Gallery</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
