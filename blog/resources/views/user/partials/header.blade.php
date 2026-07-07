<header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 sticky top-0 z-10 border-b border-gray-200">
    <button id="mobile-sidebar-toggle" class="md:hidden text-gray-500 focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
    </button>
    
    <div class="hidden md:block">
        <h1 class="text-xl font-semibold text-gray-800">@yield('header-title', 'Dashboard')</h1>
    </div>

    <a href="{{ route('home') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
        Back to Site
    </a>
</header>