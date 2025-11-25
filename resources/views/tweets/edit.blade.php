<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Tweet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('tweets.update', $tweet) }}" id="tweetForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                Edit your tweet
                            </label>
                            <textarea 
                                id="content" 
                                name="content" 
                                rows="4" 
                                maxlength="280"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('content') border-red-500 @enderror"
                                required
                            >{{ old('content', $tweet->content) }}</textarea>
                            
                            <div class="flex justify-between items-center mt-2">
                                <span id="charCount" class="text-sm text-gray-500">{{ strlen($tweet->content) }} / 280</span>
                                @error('content')
                                    <span class="text-sm text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('tweets.index') }}" class="inline-flex items-center px-6 py-2.5 bg-gray-100 border border-gray-300 rounded-full font-semibold text-sm text-gray-700 hover:bg-gray-200 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition-all duration-200">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-green-500 to-green-600 border border-transparent rounded-full font-bold text-sm text-white shadow-lg hover:from-green-600 hover:to-green-700 hover:shadow-xl transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Tweet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const textarea = document.getElementById('content');
        const charCount = document.getElementById('charCount');
        
        // Update count on page load
        const initialLength = textarea.value.length;
        charCount.textContent = `${initialLength} / 280`;
        
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length} / 280`;
            
            if (length > 280) {
                charCount.classList.add('text-red-600');
                charCount.classList.remove('text-gray-500');
            } else if (length > 250) {
                charCount.classList.add('text-yellow-600');
                charCount.classList.remove('text-gray-500', 'text-red-600');
            } else {
                charCount.classList.add('text-gray-500');
                charCount.classList.remove('text-yellow-600', 'text-red-600');
            }
        });
    </script>
</x-app-layout>
