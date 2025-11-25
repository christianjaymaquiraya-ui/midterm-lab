<?php

namespace App\Http\Controllers;

use App\Models\Tweet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TweetController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of all tweets.
     */
    public function index()
    {
        $tweets = Tweet::with(['user', 'likes'])
            ->withCount('likes')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tweets.index', compact('tweets'));
    }

    /**
     * Show the form for creating a new tweet.
     */
    public function create()
    {
        return view('tweets.create');
    }

    /**
     * Store a newly created tweet in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:280',
        ]);

        $tweet = Auth::user()->tweets()->create([
            'content' => $validated['content'],
        ]);

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet posted successfully!');
    }

    /**
     * Display the specified tweet.
     */
    public function show(Tweet $tweet)
    {
        $tweet->load(['user', 'likes']);
        return view('tweets.show', compact('tweet'));
    }

    /**
     * Show the form for editing the specified tweet.
     */
    public function edit(Tweet $tweet)
    {
        $this->authorize('update', $tweet);
        return view('tweets.edit', compact('tweet'));
    }

    /**
     * Update the specified tweet in storage.
     */
    public function update(Request $request, Tweet $tweet)
    {
        $this->authorize('update', $tweet);

        $validated = $request->validate([
            'content' => 'required|string|max:280',
        ]);

        $tweet->update([
            'content' => $validated['content'],
            'is_edited' => true,
        ]);

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet updated successfully!');
    }

    /**
     * Remove the specified tweet from storage.
     */
    public function destroy(Tweet $tweet)
    {
        $this->authorize('delete', $tweet);
        
        $tweet->delete();

        return redirect()->route('tweets.index')
            ->with('success', 'Tweet deleted successfully!');
    }

    /**
     * Display user's own profile with their tweets.
     */
    public function userTweets($userId = null)
    {
        $user = $userId ? \App\Models\User::findOrFail($userId) : Auth::user();
        
        $tweets = Tweet::where('user_id', $user->id)
            ->with(['user', 'likes'])
            ->withCount('likes')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalLikes = $user->totalLikesReceived();

        return view('tweets.user', compact('user', 'tweets', 'totalLikes'));
    }
}
