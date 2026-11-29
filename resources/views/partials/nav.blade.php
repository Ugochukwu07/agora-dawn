<header class="sticky top-0 z-10 border-b border-border bg-surface" x-data="{ mobileOpen: false, searchOpen: false }">
    <div class="mx-auto flex h-[72px] max-w-page items-center gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="shrink-0 text-h4 font-bold tracking-heading text-navy">
            {{ config('app.name', 'Laravel') }}
        </a>

        <form action="{{ route('products.index') }}" method="GET" class="relative hidden flex-1 md:block md:max-w-sm">
            <label for="header-search" class="sr-only">Search products</label>
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted" />
            <input
                id="header-search" type="search" name="search" value="{{ request('search') }}"
                placeholder="Search products..."
                class="h-10 w-full rounded-button border border-border bg-surface-alt/60 pr-3 pl-9 text-body-sm text-ink placeholder:text-ink-muted transition-colors duration-150 ease-in-out focus:border-accent focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent"
            >
        </form>

        <nav class="ml-auto hidden items-center gap-6 text-body-sm font-semibold tracking-label text-ink-secondary md:flex">
            <a href="{{ route('products.index') }}" class="flex items-center gap-1.5 transition-colors duration-150 ease-in-out hover:text-navy">
                <x-icon name="shop" class="h-4 w-4" />
                Shop
            </a>

            @auth
                <a href="{{ route('account') }}" class="flex items-center gap-1.5 transition-colors duration-150 ease-in-out hover:text-navy">
                    <x-icon name="user" class="h-4 w-4" />
                    Account
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="transition-colors duration-150 ease-in-out hover:text-navy">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="transition-colors duration-150 ease-in-out hover:text-navy">Login</a>
                <a href="{{ route('register') }}" class="transition-colors duration-150 ease-in-out hover:text-navy">Register</a>
            @endauth
        </nav>

        <div class="ml-auto flex items-center gap-1 md:ml-0">
            <button
                type="button"
                x-on:click="searchOpen = !searchOpen; mobileOpen = false"
                class="inline-flex h-10 w-10 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy md:hidden"
                :aria-expanded="searchOpen"
                aria-label="Toggle search"
            >
                <x-icon name="search" class="h-5 w-5" x-show="!searchOpen" />
                <x-icon name="close" class="h-5 w-5" x-show="searchOpen" x-cloak />
            </button>

            <livewire:cart-badge />

            <button
                type="button"
                x-on:click="mobileOpen = !mobileOpen; searchOpen = false"
                class="inline-flex h-10 w-10 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy md:hidden"
                :aria-expanded="mobileOpen"
                aria-label="Toggle menu"
            >
                <x-icon name="menu" class="h-5 w-5" x-show="!mobileOpen" />
                <x-icon name="close" class="h-5 w-5" x-show="mobileOpen" x-cloak />
            </button>
        </div>
    </div>

    <div
        x-show="searchOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-border bg-surface px-4 py-3 md:hidden"
    >
        <form action="{{ route('products.index') }}" method="GET" class="relative">
            <label for="header-search-mobile" class="sr-only">Search products</label>
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted" />
            <input
                id="header-search-mobile" type="search" name="search" value="{{ request('search') }}"
                placeholder="Search products..."
                class="h-10 w-full rounded-button border border-border bg-surface-alt/60 pr-3 pl-9 text-body-sm text-ink placeholder:text-ink-muted transition-colors duration-150 ease-in-out focus:border-accent focus:bg-surface focus:outline-none focus:ring-1 focus:ring-accent"
            >
        </form>
    </div>

    <nav
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="flex flex-col gap-1 border-t border-border bg-surface px-4 py-3 text-body-sm font-semibold tracking-label text-ink-secondary md:hidden"
    >
        <a href="{{ route('products.index') }}"
            class="flex items-center gap-2 rounded-button px-3 py-2 transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy">
            <x-icon name="shop" class="h-4 w-4" />
            Shop
        </a>

        @auth
            <a href="{{ route('account') }}"
                class="flex items-center gap-2 rounded-button px-3 py-2 transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy">
                <x-icon name="user" class="h-4 w-4" />
                Account
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full rounded-button px-3 py-2 text-left transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
                class="rounded-button px-3 py-2 transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy">Login</a>
            <a href="{{ route('register') }}"
                class="rounded-button px-3 py-2 transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy">Register</a>
        @endauth
    </nav>
</header>
