@if($comments->count() > 0)
    <div class="space-y-6">
        @foreach($comments as $comment)
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                <div class="flex items-center mb-3">
                    @if($comment->user)
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=random" alt="Avatar" class="w-8 h-8 rounded-full mr-3">
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">{{ $comment->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                    @else
                        <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-gray-200 text-sm">{{ $comment->guest_name }} <span class="text-xs font-normal text-gray-500">(Guest)</span></p>
                            <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                    @endif
                </div>
                <p class="text-gray-700 dark:text-gray-300 text-sm mb-3">{{ $comment->body }}</p>
                
                <button class="text-xs text-indigo-600 hover:underline reply-btn" data-id="{{ $comment->id }}">Reply</button>
                
                <div id="reply-form-{{ $comment->id }}" class="hidden mt-4 pl-6 border-l-2 border-gray-100 dark:border-gray-700">
                    @auth
                    <form action="{{ route('comment.store', $comment->post->slug) }}" method="POST">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <textarea name="body" rows="2" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-2 text-sm" placeholder="Reply to comment..."></textarea>
                        <button type="submit" class="bg-gray-800 text-white px-4 py-1.5 rounded-md hover:bg-gray-900 transition text-xs">Post Reply</button>
                    </form>
                    @else
                        <p class="text-xs text-gray-500">Please login to reply.</p>
                    @endauth
                </div>

                @if($comment->replies->count() > 0)
                    <div class="mt-4 pl-6 border-l-2 border-gray-100 dark:border-gray-700 space-y-4">
                        @foreach($comment->replies as $reply)
                            <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded-md">
                                <div class="flex items-center mb-2">
                                    @if($reply->user)
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($reply->user->name) }}&background=random" alt="Avatar" class="w-6 h-6 rounded-full mr-2">
                                        <p class="font-semibold text-gray-800 dark:text-gray-200 text-xs">{{ $reply->user->name }}</p>
                                    @else
                                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mr-2 text-xs">{{ strtoupper(substr($reply->guest_name, 0, 1)) }}</div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200 text-xs">{{ $reply->guest_name }}</p>
                                    @endif
                                    <span class="text-xs text-gray-500 ml-2">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300 text-sm">{{ $reply->body }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reply-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    document.getElementById(`reply-form-${id}`).classList.toggle('hidden');
                });
            });
        });
    </script>
@else
    <p class="text-gray-500 text-center py-6">No comments yet. Be the first to comment!</p>
@endif