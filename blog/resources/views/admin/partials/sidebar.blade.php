<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black opacity-50 z-20 hidden md:hidden"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed z-30 top-0 left-0 h-screen w-64 bg-gray-900 text-gray-100 flex flex-col -translate-x-full md:translate-x-0 sidebar-transition">
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-800">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-white">{{ config('app.name') }}</a>
        <button id="sidebar-toggle" class="md:hidden text-gray-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto py-4">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Dashboard
        </a>
        
        <div class="px-4 mt-4 mb-2 text-xs uppercase text-gray-500 font-semibold">Content</div>

 <a href="{{ route('admin.posts.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.posts.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
    Posts
</a>

<a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
    Categories
</a>
<a href="{{ route('admin.tags.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.tags.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
    Tags
</a>
       <a href="{{ route('admin.comments.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.comments.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
    Comments
</a>

        <div class="px-4 mt-4 mb-2 text-xs uppercase text-gray-500 font-semibold">Management</div>
      <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.users.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
    Users
</a>
        <a href="#" class="flex items-center px-4 py-2.5 hover:bg-gray-800">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            Roles
        </a>

      <a href="{{ route('admin.newsletter.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.newsletter.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
    Newsletter
      </a>

       <a href="{{ route('admin.contact-messages.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.contact-messages.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
    Contact Messages
     </a>

        <div class="px-4 mt-4 mb-2 text-xs uppercase text-gray-500 font-semibold">System</div>
        <a href="#" class="flex items-center px-4 py-2.5 hover:bg-gray-800">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            Analytics
        </a>
      <!-- Replace the existing Settings link with this -->
<a href="{{ route('admin.analytics.index') }}" class="flex items-center px-4 py-2.5 hover:bg-gray-800 {{ request()->routeIs('admin.analytics.*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
    Analytics
</a>
    </nav>
    
    <div class="border-t border-gray-800 p-4">
        <a href="{{ route('profile.edit') }}" class="flex items-center text-gray-300 hover:text-white">
            <img class="h-8 w-8 rounded-full bg-gray-500" src="{{ Auth::user()->username ? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->username) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" alt="Avatar">
            <span class="ml-3 text-sm font-medium">{{ Auth::user()->name }}</span>
        </a>
    </div>
</aside>