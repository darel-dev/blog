<div id="sidebar-overlay" class="fixed inset-0 bg-black opacity-50 z-20 hidden md:hidden"></div>

<aside id="sidebar" class="fixed z-30 top-0 left-0 h-screen w-64 bg-white border-r border-gray-200 text-gray-700 flex flex-col -translate-x-full md:translate-x-0 sidebar-transition">
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200">
        <a href="{{ route('user.dashboard') }}" class="text-xl font-bold text-indigo-600">{{ config('app.name') }}</a>
        <button id="sidebar-toggle" class="md:hidden text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
        <a href="{{ route('user.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.dashboard') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Dashboard
        </a>
        
        <div class="px-4 mt-4 mb-2 text-xs uppercase text-gray-400 font-semibold">Account</div>
        <a href="{{ route('user.profile.show') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.profile.show') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            My Profile
        </a>
        <a href="{{ route('user.profile.edit') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.profile.edit') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            Edit Profile
        </a>
        <a href="{{ route('user.password.edit') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.password.edit') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Change Password
        </a>

        <div class="px-4 mt-4 mb-2 text-xs uppercase text-gray-400 font-semibold">Activity</div>
        <a href="{{ route('user.favorites.index') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.favorites.index') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            Favorite Posts
        </a>
        <a href="{{ route('user.comments.index') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.comments.index') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            My Comments
        </a>
        <a href="{{ route('user.newsletter.index') }}" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100 {{ request()->routeIs('user.newsletter.index') ? 'bg-indigo-50 text-indigo-700 font-medium' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            Newsletter
        </a>
        <a href="#" class="flex items-center px-4 py-2.5 rounded-md hover:bg-gray-100">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            Notifications
        </a>

        <div class="border-t border-gray-200 mt-4 pt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-2.5 rounded-md text-red-600 hover:bg-red-50">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </nav>
</aside>