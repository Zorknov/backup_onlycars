@extends('layout.main')

@section('title', 'Edit Product - OnlyCars')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('merchandise.index') }}" class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors duration-300 mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Merchandise</span>
            </a>

            <h1 class="text-4xl font-bold mb-4">
                <span class="bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">
                    Edit Product
                </span>
            </h1>
            <p class="text-xl text-gray-400">Update product information</p>
        </div>

        <!-- Form -->
        <form action="{{ route('merchandise.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="p-8 rounded-3xl bg-white/5 backdrop-blur-sm border border-white/10">
                <!-- Name -->
                <div class="mb-6">
                    <label class="flex items-center space-x-2 text-white font-medium mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Product Name</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $item->name) }}" class="w-full px-4 py-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-300" required>
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <label class="flex items-center space-x-2 text-white font-medium mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        <span>Price (IDR)</span>
                    </label>
                    <input type="number" name="price" value="{{ old('price', $item->price) }}" class="w-full px-4 py-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-300" required>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="flex items-center space-x-2 text-white font-medium mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                        </svg>
                        <span>Description</span>
                    </label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-300 resize-none" required>{{ old('description', $item->description) }}</textarea>
                </div>

                <!-- Image Upload -->
                <div class="mb-6">
                    <label class="flex items-center space-x-2 text-white font-medium mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>Product Image</span>
                    </label>
                    <input type="file" name="image_merch" accept="image/*" class="w-full px-4 py-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-white/20 file:text-white hover:file:bg-white/30 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-300">
                    
                    @if($item->image_merch)
                        <div class="mt-4 p-4 rounded-xl bg-white/5 backdrop-blur-sm border border-white/10">
                            <p class="text-sm text-gray-400 mb-2">Current Image:</p>
                            <img src="{{ asset('storage/' . $item->image_merch) }}" alt="{{ $item->name }}" class="w-32 h-32 object-cover rounded-lg">
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-white text-black rounded-full font-semibold hover:bg-gray-100 transition-all duration-300">
                    Update Product
                </button>
                <a href="{{ route('merchandise.index') }}" class="flex-1 px-6 py-3 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full font-semibold text-center hover:bg-white/20 transition-all duration-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
