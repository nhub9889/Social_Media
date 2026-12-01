<header class="sticky top-0 z-40 border-b border-[#dddfe2] bg-white shadow-sm">
    <div class="mx-auto flex h-16 max-w-[1920px] items-center justify-between gap-3 px-3 sm:px-5">
        <div class="flex min-w-0 items-center gap-2">
            <a href="/" class="grid size-10 shrink-0 place-items-center rounded-full bg-[#0866ff] text-2xl font-bold leading-none text-white" aria-label="Gather home">g</a>
            <span class="hidden text-lg font-bold tracking-tight text-[#1c1e21] lg:block">Gather</span>
            <label class="hidden h-10 items-center gap-2 rounded-full bg-[#f0f2f5] px-4 text-[#65676b] sm:flex">
                <svg aria-hidden="true" class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                <input type="search" class="w-36 bg-transparent text-sm text-[#1c1e21] outline-none placeholder:text-[#65676b] md:w-48" placeholder="Search Gather" aria-label="Search posts" data-post-search>
            </label>
        </div>

        <nav class="hidden h-full flex-1 items-center justify-center gap-1 md:flex" aria-label="Main navigation">
            <a href="/" @if(request()->routeIs('home')) aria-current="page" @endif class="grid h-full w-16 place-items-center border-b-[3px] {{ request()->routeIs('home') ? 'border-[#0866ff] text-[#0866ff]' : 'border-transparent text-[#65676b] hover:bg-[#f0f2f5]' }}" aria-label="Home" title="Home">
                <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="currentColor"><path d="m12 3 9 8h-2v9h-5v-6h-4v6H5v-9H3l9-8Z"></path></svg>
            </a>
            <a href="{{ route('groups') }}" @if(request()->routeIs('groups')) aria-current="page" @endif class="grid h-12 w-16 place-items-center rounded-lg {{ request()->routeIs('groups') ? 'text-[#0866ff]' : 'text-[#65676b] hover:bg-[#f0f2f5]' }}" aria-label="Groups" title="Groups">
                <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3"></circle><circle cx="17" cy="9" r="2.5"></circle><path d="M3 20a6 6 0 0 1 12 0m1-5a5 5 0 0 1 5 5"></path></svg>
            </a>
            <a href="{{ route('messages') }}" @if(request()->routeIs('messages')) aria-current="page" @endif class="grid h-12 w-16 place-items-center rounded-lg {{ request()->routeIs('messages') ? 'text-[#0866ff]' : 'text-[#65676b] hover:bg-[#f0f2f5]' }}" aria-label="Messages" title="Messages">
                <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.6-3.2A7.5 7.5 0 1 1 20 11.5Z"></path><path d="m8 12 2.5-2.5L13 12l3-2"></path></svg>
            </a>
            <a href="{{ route('notifications') }}" @if(request()->routeIs('notifications')) aria-current="page" @endif class="grid h-12 w-16 place-items-center rounded-lg {{ request()->routeIs('notifications') ? 'text-[#0866ff]' : 'text-[#65676b] hover:bg-[#f0f2f5]' }}" aria-label="Notifications" title="Notifications">
                <svg aria-hidden="true" class="size-7" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22a2.5 2.5 0 0 0 2.4-2h-4.8a2.5 2.5 0 0 0 2.4 2Zm7-6-2-2.2V10a5 5 0 0 0-4-4.9V4a1 1 0 0 0-2 0v1.1A5 5 0 0 0 7 10v3.8L5 16v1h14v-1Z"></path></svg>
            </a>
        </nav>

        <div class="relative flex shrink-0 items-center gap-2">
            <button type="button" class="grid size-10 place-items-center rounded-full bg-[#e4e6eb] text-[#1c1e21] hover:bg-[#d8dadf] md:hidden" aria-label="Toggle navigation" aria-expanded="false" data-mobile-menu-toggle>
                <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <button type="button" class="grid size-10 place-items-center rounded-full bg-blue-100 font-semibold text-blue-700 ring-2 ring-white" aria-label="Open account menu" aria-expanded="false" aria-controls="account-menu" data-menu-toggle="#account-menu">Y</button>
            <div id="account-menu" class="absolute right-0 top-[3.25rem] hidden w-64 rounded-xl bg-white p-2 shadow-xl ring-1 ring-black/5" data-menu-panel>
                <a href="/profile" class="flex items-center gap-3 rounded-lg p-3 text-sm font-semibold hover:bg-[#f0f2f5]">Your profile</a>
                <a href="/login" class="flex items-center gap-3 rounded-lg p-3 text-sm font-semibold hover:bg-[#f0f2f5]">Log in</a>
            </div>
        </div>
    </div>
    <nav class="hidden border-t border-[#e4e6eb] bg-white px-4 py-2 md:hidden" aria-label="Mobile navigation" data-mobile-menu>
        <a href="/" class="block rounded-lg px-3 py-2 font-semibold text-[#1c1e21] hover:bg-[#f0f2f5]">Home</a>
        <a href="/profile" class="block rounded-lg px-3 py-2 font-semibold text-[#1c1e21] hover:bg-[#f0f2f5]">Profile</a>
        <a href="{{ route('groups') }}" class="block rounded-lg px-3 py-2 font-semibold text-[#1c1e21] hover:bg-[#f0f2f5]">Groups</a>
        <a href="{{ route('messages') }}" class="block rounded-lg px-3 py-2 font-semibold text-[#1c1e21] hover:bg-[#f0f2f5]">Messages</a>
        <a href="{{ route('notifications') }}" class="block rounded-lg px-3 py-2 font-semibold text-[#1c1e21] hover:bg-[#f0f2f5]">Notifications</a>
    </nav>
</header>
