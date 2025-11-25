<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $user->name }}'s Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- User Info Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            <p class="text-sm text-gray-500 mt-1">
                                Joined {{ $user->created_at->format('F Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex space-x-8 mt-4 pt-4 border-t border-gray-200">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $tweets->count() }}</p>
                            <p class="text-sm text-gray-600">Tweets</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $totalLikes }}</p>
                            <p class="text-sm text-gray-600">Likes Received</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User's Tweets -->
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    @if (auth()->check() && auth()->id() === $user->id)
                        Your Tweets
                    @else
                        {{ $user->name }}'s Tweets
                    @endif
                </h3>
            </div>

            @if ($tweets->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 text-center">
                        <p class="text-lg">No tweets yet.</p>
                        @if (auth()->check() && auth()->id() === $user->id)
                            <a href="{{ route('tweets.create') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800">
                                Create your first tweet
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($tweets as $tweet)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="text-sm text-gray-500">
                                            {{ $tweet->created_at->diffForHumans() }}
                                            @if ($tweet->is_edited)
                                                <span class="text-xs text-gray-400">(edited)</span>
                                            @endif
                                        </p>
                                    </div>
                                    @auth
                                        @if ($tweet->user_id === auth()->id())
                                            <div class="flex space-x-2">
                                                <a href="{{ route('tweets.edit', $tweet) }}" class="px-3 py-1 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-full text-sm font-medium transition-colors duration-150">
                                                    Edit
                                                </a>
                                                <form action="{{ route('tweets.destroy', $tweet) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this tweet?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 bg-red-50 text-red-600 hover:bg-red-100 rounded-full text-sm font-medium transition-colors duration-150">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                </div>

                                <p class="text-gray-800 text-base mb-4 whitespace-pre-wrap">{{ $tweet->content }}</p>

                                <div class="flex items-center space-x-4 pt-3 border-t border-gray-200">
                                    @auth
                                        <form action="{{ route('tweets.like', $tweet) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="flex items-center space-x-1 text-gray-600 hover:text-red-600 transition">
                                                @if ($tweet->isLikedBy(auth()->user()))
                                                    <svg class="w-5 h-5 fill-current text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                        <path d="M10 18.35l-1.45-1.32C3.4 12.36 0 9.28 0 5.5 0 2.42 2.42 0 5.5 0 7.24 0 8.91.81 10 2.09 11.09.81 12.76 0 14.5 0 17.58 0 20 2.42 20 5.5c0 3.78-3.4 6.86-8.55 11.54L10 18.35z"/>
                                                    </svg>
                                                @else
                                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                @endif
                                                <span class="text-sm font-medium">{{ $tweet->likes()->count() }}</span>
                                            </button>
                                        </form>
                                    @else
                                        <div class="flex items-center space-x-1 text-gray-600">
                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                            <span class="text-sm font-medium">{{ $tweet->likes()->count() }}</span>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
