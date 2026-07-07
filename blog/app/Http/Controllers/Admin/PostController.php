<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostStoreRequest;
use App\Http\Requests\Admin\PostUpdateRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['user', 'category']);

        if ($request->filled('search')) {

            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {

            $query->where('status', $request->status);
        }

        $posts = $query->latest()->paginate(10)->withQueryString();
        
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();

        $tags = Tag::all();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function store(PostStoreRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = auth()->id();
        
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '_featured_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('posts', $filename, 'public');
            $data['featured_image'] = '/storage/posts/' . $filename;
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $image) {
                $filename = time() . '_gallery_' . Str::random(5) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('posts', $filename, 'public');
                $galleryPaths[] = '/storage/posts/' . $filename;
            }
            $data['gallery'] = $galleryPaths;
        }

        $data['is_sticky'] = $request->boolean('is_sticky');

        $data['is_featured'] = $request->boolean('is_featured');

        $post = Post::create($data);

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        
        $tags = Tag::all();

        $post->load('tags');

        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(PostUpdateRequest $request, Post $post)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                $oldPath = str_replace('/storage/', '', $post->featured_image);
                Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('featured_image');
            $filename = time() . '_featured_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('posts', $filename, 'public');
            $data['featured_image'] = '/storage/posts/' . $filename;
        }

        $existingGallery = $post->gallery ?? [];
        
        if ($request->has('remove_gallery_images')) {
            foreach ($request->remove_gallery_images as $imgToRemove) {
                if (($key = array_search($imgToRemove, $existingGallery)) !== false) {
                    $oldPath = str_replace('/storage/', '', $imgToRemove);
                    Storage::disk('public')->delete($oldPath);
                    unset($existingGallery[$key]);
                }
            }
            $existingGallery = array_values($existingGallery);
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $filename = time() . '_gallery_' . Str::random(5) . '.' . $image->getClientOriginalExtension();
                $image->storeAs('posts', $filename, 'public');
                $existingGallery[] = '/storage/posts/' . $filename;
            }
        }

        $data['gallery'] = $existingGallery;

        $data['is_sticky'] = $request->boolean('is_sticky');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($data['status'] === 'draft' && $post->status !== 'draft') {
            $data['published_at'] = null;
        } elseif ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post->update($data);

        $post->tags()->sync($request->tags ?? []);

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        if ($post->featured_image) {
            $oldPath = str_replace('/storage/', '', $post->featured_image);
            Storage::disk('public')->delete($oldPath);
        }

        if ($post->gallery) {
            foreach ($post->gallery as $img) {
                $oldPath = str_replace('/storage/', '', $img);
                Storage::disk('public')->delete($oldPath);
            }
        }

        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post moved to trash.');
    }
}