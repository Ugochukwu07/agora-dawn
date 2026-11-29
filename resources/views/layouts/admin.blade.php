<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Admin | {{ config('app.name', 'Laravel') }}</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/admin.js'])
        @livewireStyles
    </head>
    <body class="bg-[#F5F7F9] font-sans text-ink antialiased">
        <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
            @php
                $adminNav = [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home'],
                    [
                        'label' => 'Catalog',
                        'icon' => 'cube',
                        'children' => [
                            ['label' => 'Products', 'route' => 'admin.products.index'],
                            ['label' => 'Categories', 'route' => 'admin.categories.index'],
                            ['label' => 'Inventory', 'route' => 'admin.inventory.index'],
                        ],
                    ],
                    [
                        'label' => 'Sales',
                        'icon' => 'chart-bar',
                        'children' => [
                            ['label' => 'Orders', 'route' => 'admin.orders.index'],
                            ['label' => 'Customers', 'route' => 'admin.customers.index'],
                        ],
                    ],
                    [
                        'label' => 'Marketing',
                        'icon' => 'bell',
                        'children' => [
                            [
                                'label' => 'Newsletter',
                                'children' => [
                                    ['label' => 'Subscribers', 'route' => 'admin.newsletter-subscribers.index'],
                                    ['label' => 'Campaigns', 'route' => 'admin.newsletter-campaigns.index'],
                                ],
                            ],
                            ['label' => 'Legal Pages', 'route' => 'admin.documents.index'],
                        ],
                    ],
                    [
                        'label' => 'System',
                        'icon' => 'shield-check',
                        'children' => [
                            ['label' => 'Failed Jobs', 'route' => 'admin.failed-jobs.index'],
                            ['label' => 'Settings', 'route' => 'admin.settings.edit'],
                        ],
                    ],
                ];
            @endphp

            <div
                x-show="sidebarOpen" x-cloak x-on:click="sidebarOpen = false"
                x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-20 bg-navy/40 lg:hidden"
            ></div>

            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-30 w-[260px] shrink-0 transform overflow-y-auto bg-navy text-[#C7D2DC] shadow-card transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            >
                <div class="flex items-center gap-3 px-5 py-5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-button bg-accent text-body-sm font-bold text-navy-dark">H</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-body-sm font-bold tracking-heading text-white">Hydrogen</p>
                        <p class="truncate text-caption text-[#7C8CA0]">Admin Panel</p>
                    </div>
                    <button type="button" x-on:click="sidebarOpen = false" class="shrink-0 text-[#C7D2DC] hover:text-white lg:hidden" aria-label="Close menu">
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                <div class="mx-5 border-b border-white/10"></div>

                <nav class="space-y-1 px-4 py-4">
                    @foreach ($adminNav as $item)
                        <x-admin.nav-item :item="$item" />
                    @endforeach
                </nav>
            </aside>

            <div class="min-w-0 flex-1">
                <header class="flex h-16 items-center justify-between gap-3 border-b border-border bg-surface px-4 sm:px-6">
                    <button type="button" x-on:click="sidebarOpen = true" class="text-ink-secondary hover:text-navy lg:hidden" aria-label="Open menu">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>

                    <div class="hidden lg:block"></div>

                    <div class="flex items-center gap-1 sm:gap-2" x-data="{ userMenuOpen: false }">
                        <a href="{{ route('admin.inventory.index') }}"
                            class="relative flex h-10 w-10 items-center justify-center rounded-button text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy"
                            aria-label="Low stock alerts"
                        >
                            <x-icon name="bell" class="h-5 w-5" />
                            @if ($lowStockAlertCount > 0)
                                <span class="absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger px-1 text-[10px] font-bold text-white">
                                    {{ $lowStockAlertCount > 9 ? '9+' : $lowStockAlertCount }}
                                </span>
                            @endif
                        </a>

                        <div class="relative">
                            <button
                                type="button" x-on:click="userMenuOpen = !userMenuOpen" x-on:click.outside="userMenuOpen = false"
                                class="flex items-center gap-2 rounded-button py-1.5 pr-2 pl-1.5 transition-colors duration-150 ease-in-out hover:bg-surface-alt"
                            >
                                <x-admin.avatar :name="auth()->user()->name" size="sm" />
                                <span class="hidden max-w-[140px] truncate text-body-sm font-semibold text-ink sm:block">{{ auth()->user()->name }}</span>
                                <x-icon name="chevron-down" class="hidden h-4 w-4 shrink-0 text-ink-muted transition-transform duration-150 ease-in-out sm:block" x-bind:class="userMenuOpen ? 'rotate-180' : ''" />
                            </button>

                            <div
                                x-show="userMenuOpen" x-cloak
                                x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                                class="absolute top-full right-0 z-40 mt-2 w-48 rounded-card border border-border bg-surface py-1.5 shadow-modal"
                            >
                                <div class="border-b border-border px-3.5 pb-2">
                                    <p class="truncate text-body-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-caption text-ink-muted">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('admin.settings.edit') }}"
                                    class="block px-3.5 py-2 text-body-sm font-medium text-ink-secondary transition-colors duration-150 ease-in-out hover:bg-surface-alt hover:text-navy">
                                    Settings
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full px-3.5 py-2 text-left text-body-sm font-medium text-danger transition-colors duration-150 ease-in-out hover:bg-surface-alt">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="overflow-x-hidden p-4 sm:p-6">
                    @yield('content')
                </main>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
