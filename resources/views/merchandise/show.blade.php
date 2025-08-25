@extends('layout.main')

@section('title', $item->name . ' - OnlyCars')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('merchandise.index') }}" class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors duration-300 mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Merchandise</span>
            </a>
        </div>

        <!-- Product Details -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Image -->
            <div class="rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 overflow-hidden">
                @if($item->image_merch)
                    <img src="{{ asset('storage/' . $item->image_merch) }}" alt="{{ $item->name }}" class="w-full aspect-square object-cover">
                @else
                    <div class="w-full aspect-square bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10 p-8">
                <h1 class="text-3xl sm:text-4xl font-bold mb-4 text-white">{{ $item->name }}</h1>

                <div class="mb-6">
                    <p class="text-3xl font-bold text-white">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                </div>

                <div class="mb-8">
                    <h2 class="text-xl font-bold text-white mb-3">Description</h2>
                    <p class="text-gray-300 leading-relaxed">{{ $item->description }}</p>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('merchandise.edit', $item->id) }}" class="flex items-center justify-center space-x-2 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span>Edit Product</span>
                    </a>
                    <a href="{{ route('merchandise.index') }}" class="flex items-center justify-center space-x-2 px-6 py-3 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full font-semibold hover:bg-white/20 transition-all duration-300">
                        <span>Back to Store</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
