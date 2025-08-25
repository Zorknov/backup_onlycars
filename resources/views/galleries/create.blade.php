@extends('layout.main')

@section('title', 'Add Photo - OnlyCars')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('galleries.index') }}" class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors duration-300 mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Gallery</span>
            </a>

            <h1 class="text-4xl font-bold mb-4">
                <span class="bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                    Add New Photo
                </span>
            </h1>
            <p class="text-xl text-gray-400">Share your automotive photography with the community</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-500/10 backdrop-blur-sm border border-red-500/20">
                <div class="flex items-center space-x-2 mb-2">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="font-semibold text-red-400">Please fix the following errors:</h3>
                </div>
                <ul class="list-disc list-inside space-y-1 text-red-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="p-8 rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10">
                <!-- Title -->
                <div class="mb-6">
                    <label class="flex items-center space-x-2 text-white font-medium mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Photo Title</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full px-4 py-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-300" placeholder="Enter photo title" required>
                </div>

                <!-- Image Upload -->
                <div class="mb-6">
                    <label class="flex items-center space-x-2 text-white font-medium mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Photo</span>
                    </label>
                    <div class="relative">
                        <input type="file" name="image_dokumentasi" accept="image/*" class="w-full px-4 py-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-white/20 file:text-white hover:file:bg-white/30 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-300" required>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                    Add Photo
                </button>
                <a href="{{ route('galleries.index') }}" class="flex-1 px-6 py-3 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full font-semibold text-center hover:bg-white/20 transition-all duration-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
