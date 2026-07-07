@extends('layouts.user')

@section('title', 'Newsletter Preferences')
@section('header-title', 'Newsletter Preferences')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 border border-gray-100 max-w-xl mx-auto">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Newsletter Subscription</h2>

        <p class="text-gray-600 mb-6">Manage your email subscription preferences. If subscribed, you will receive our latest posts and updates directly to your inbox.</p>

        <form action="{{ route('user.newsletter.update') }}" method="POST">
            @csrf
            @method('POST')

            <div class="flex items-center mb-4">
                <input type="checkbox" id="is_subscribed" name="is_subscribed" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" {{ $subscriber && $subscriber->is_subscribed ? 'checked' : '' }}>
                <label for="is_subscribed" class="ml-2 block text-sm text-gray-900">Subscribe to newsletter</label>
            </div>

            <input type="hidden" name="is_subscribed" value="0" id="is_subscribed_hidden">
            <script>
                document.querySelector('form').addEventListener('submit', function() {
                    var checkbox = document.getElementById('is_subscribed');
                    document.getElementById('is_subscribed_hidden').disabled = checkbox.checked;
                });
            </script>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150">
                    Save Preferences
                </button>
            </div>
        </form>
    </div>
@endsection