<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        if(!Auth::check()){
            $posts = Cache::remember('public_posts_page', 60, function () {
                return Post::withCount('likes')->where('privacy', 'public')->latest()->paginate(10);
            });
        } else {
            $user = Auth::user();

            $posts = Cache::remember('feed_user_' . $user->id, 60, function() use($user){
                return $user->feed()->with(['user:id,name'])->withCount('likes')->latest()->paginate(10);
            });
        }
        return view('posts.index', compact('posts'));
    }

    public function getMedia(Post $post){
        return response()->file(Storage::disk('local')->path('assets/uploads/' .$post->media_path));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'content' => 'required|string|max:1000',
            'media' => ['nullable', File::types(['jpg', 'jpeg', 'gif', 'webp', 'png', 'mp4', 'mov', 'ogg', 'webm'])->max(1024 * 15)]
        ]);

        $user = Auth::user();
        $fields['privacy'] = $user->privacy;

        // If media
        if(isset($request->media)){
            $file = $request->media;
            $fields['media_path'] = $user->id . "_" . time() . '.' . $file->extension();
            $fields['media_mime'] = $file->getMimeType();
            $fields['media_type'] = str_starts_with($fields['media_mime'], 'image/') ? 'image' : 'video';
            $file->storeAs('/assets/uploads/', $fields['media_path'], 'local');
        }

        $post = $user->posts()->create($fields);

        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);
        $post->update([
            'content' => $request->content,
        ]);
        return redirect()->route('posts.show', $post)->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }

    public function profile(string $id)
    {
        $user = User::findOrFail($id);
        
        return view('posts.profile', compact('user'));
    }

    public function changePrivacy(Post $post){
        if($post->privacy == "public"){
            $post->privacy = "private";
        } else {
            $post->privacy = "public";
        }
        $post->save();
        return redirect()->route('posts.show', $post)->with('success', 'Post privacy changed successfully.');
    }
}
