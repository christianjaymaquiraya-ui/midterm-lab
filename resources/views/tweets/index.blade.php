<x-app-layout>
    <div class="min-h-screen bg-[#1A202C] py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if ($tweets->isEmpty())
                <div class="bg-[#2D3748] overflow-hidden shadow-lg rounded-lg">
                    <div class="p-8 text-white text-center">
                        <p class="text-lg">No tweets yet. Be the first to tweet!</p>
                        @auth
                            <a href="{{ route('tweets.create') }}" class="mt-4 inline-block text-blue-400 hover:text-blue-300">
                                Create your first tweet
                            </a>
                        @endauth
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($tweets as $tweet)
                        <div class="bg-[#2D3748] overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow">
                            <div class="p-6">
                                <div class="flex items-start space-x-4">
                                    <!-- Avatar -->
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold text-lg">
                                            {{ strtoupper(substr($tweet->user->name, 0, 1)) }}
                                        </div>
                                    </div>

                                    <!-- Tweet Content -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('users.tweets', $tweet->user_id) }}" class="font-semibold text-white hover:text-blue-400 transition">
                                                    {{ $tweet->user->name }}
                                                </a>
                                                <span class="text-gray-400 text-sm">
                                                    {{ $tweet->created_at->diffForHumans() }}
                                                    @if ($tweet->is_edited)
                                                        <span class="text-xs">(edited)</span>
                                                    @endif
                                                </span>
                                            </div>

                                            @auth
                                                @if ($tweet->user_id === auth()->id())
                                                    <div class="flex items-center space-x-2">
                                                        <a href="{{ route('tweets.edit', $tweet) }}" class="text-gray-400 hover:text-blue-400 transition p-1" title="Edit">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                            </svg>
                                                        </a>
                                                        <form action="{{ route('tweets.destroy', $tweet) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this tweet?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-gray-400 hover:text-red-500 transition p-1" title="Delete">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endauth
                                        </div>

                                        <p class="text-white text-base mb-3 whitespace-pre-wrap">{{ $tweet->content }}</p>

                                        <div class="flex items-center space-x-4">
                                            @auth
                                                <form action="{{ route('tweets.like', $tweet) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="flex items-center space-x-1 text-gray-400 hover:text-red-500 transition">
                                                        @if ($tweet->isLikedBy(auth()->user()))
                                                            <svg class="w-5 h-5 fill-current text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                                <path d="M10 18.35l-1.45-1.32C3.4 12.36 0 9.28 0 5.5 0 2.42 2.42 0 5.5 0 7.24 0 8.91.81 10 2.09 11.09.81 12.76 0 14.5 0 17.58 0 20 2.42 20 5.5c0 3.78-3.4 6.86-8.55 11.54L10 18.35z"/>
                                                            </svg>
                                                        @else
                                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                            </svg>
                                                        @endif
                                                        <span class="text-sm font-medium">{{ $tweet->likes_count }}</span>
                                                    </button>
                                                </form>
                                            @else
                                                <div class="flex items-center space-x-1 text-gray-400">
                                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                    <span class="text-sm font-medium">{{ $tweet->likes_count }}</span>
                                                </div>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
