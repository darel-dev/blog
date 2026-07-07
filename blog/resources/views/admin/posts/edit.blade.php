@extends('layouts.admin')

@section('title', 'Edit Post')
@section('header-title', 'Edit Post')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Post</h2>

        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-4">
                    <div>
                        <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label for="slug" class="block text-gray-700 text-sm font-bold mb-2">Slug</label>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="excerpt" class="block text-gray-700 text-sm font-bold mb-2">Excerpt</label>
                        <textarea id="excerpt" name="excerpt" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('excerpt', $post->excerpt) }}</textarea>
                    </div>

                    <div>
                        <label for="body" class="block text-gray-700 text-sm font-bold mb-2">Content</label>
                        <textarea id="body" name="body" rows="12" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>{{ old('body', $post->body) }}</textarea>
                    </div>

                    <div>
                        <label for="featured_image" class="block text-gray-700 text-sm font-bold mb-2">Featured Image</label>
                        @if($post->featured_image)
                            <div class="mb-2">
                                <img src="{{ $post->featured_image }}" alt="Current Featured" class="h-32 w-auto rounded shadow-sm">
                            </div>
                        @endif
                        <input type="file" id="featured_image" name="featured_image" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Gallery Images</label>
                        @if(!empty($post->gallery))
                            <div class="grid grid-cols-4 gap-2 mb-3">
                                @foreach($post->gallery as $img)
                                    <div class="relative group">
                                        <img src="{{ $img }}" alt="Gallery Image" class="h-24 w-full object-cover rounded">
                                        <label class="absolute inset-0 bg-black bg-opacity-50 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer text-xs">
                                            <input type="checkbox" name="remove_gallery_images[]" value="{{ $img }}" class="absolute opacity-0"> Remove
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mb-2">Select "Remove" to delete images on update.</p>
                        @endif
                        <input type="file" id="gallery" name="gallery[]" multiple class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6 bg-gray-50 p-4 rounded-lg">
                    <div>
                        <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                        <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="scheduled" {{ old('status', $post->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        </select>
                    </div>

                    <div>
                        <label for="published_at" class="block text-gray-700 text-sm font-bold mb-2">Publish Date</label>
                        <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="flex flex-col space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_sticky" value="1" {{ old('is_sticky', $post->is_sticky) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">Sticky Post</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">Featured Post</span>
                        </label>
                    </div>

                    <div>
                        <label for="category_id" class="block text-gray-700 text-sm font-bold mb-2">Category</label>
                        <select id="category_id" name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tags</label>
                        <div class="mt-2 grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2 border border-gray-200 rounded-md bg-white">
                            @foreach($tags as $tag)
                                <label class="flex items-center text-sm">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $post->tags->pluck('id')->toArray())) ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-indigo-600 mr-2">
                                    {{ $tag->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="seo_title" class="block text-gray-700 text-sm font-bold mb-2">SEO Title</label>
                        <input type="text" id="seo_title" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="seo_description" class="block text-gray-700 text-sm font-bold mb-2">SEO Description</label>
                        <textarea id="seo_description" name="seo_description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('seo_description', $post->seo_description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex justify-end mt-6 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.posts.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md mr-2 transition duration-150">Cancel</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md transition duration-150">Update Post</button>
            </div>
        </form>
    </div>
@endsection