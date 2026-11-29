@extends('layouts.marketing')

@section('title', config('app.name').' — Technology for Professionals and Businesses')
@section('meta_description', 'Shop technology products built for professionals, businesses, and modern workspaces at Hydrogen Tech Store.')

@section('content')
    <section
        class="relative overflow-hidden bg-navy bg-cover bg-[position:center_top] bg-scroll bg-no-repeat sm:bg-[position:center_35%] lg:bg-[position:75%_center] lg:bg-fixed"
        style="background-image: url('{{ asset('assets/images/hero.png') }}');"
    >
        <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/90 to-navy/40 sm:via-navy/85 lg:to-navy/20"></div>

        <div class="relative mx-auto max-w-page px-4 py-20 sm:px-6 lg:flex lg:min-h-[620px] lg:items-center lg:px-8 lg:py-0">
            <div class="max-w-xl">
                <p class="text-body-sm font-semibold tracking-label text-accent uppercase">Hydrogen Technologies</p>
                <h1 class="mt-4 text-h1 font-bold tracking-heading text-white">Technology Built for the Way You Work.</h1>
                <p class="mt-4 max-w-lg text-body-lg text-[#AEBBC7]">
                    Quality technology products, carefully selected for professionals, businesses and modern workspaces.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <x-button :href="route('products.index')" variant="primary" class="group">
                        Shop Products
                        <x-icon name="arrow-right" class="ml-2 h-4 w-4 transition-transform duration-150 ease-in-out group-hover:translate-x-1" />
                    </x-button>
                    <x-button href="#categories" variant="outline-light">Explore Categories</x-button>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-border bg-surface">
        <div class="mx-auto grid max-w-page grid-cols-2 gap-8 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ([
                ['title' => 'Quality Products', 'description' => 'Carefully selected products', 'icon' => 'badge-check'],
                ['title' => 'Secure Payments', 'description' => 'Safe and reliable checkout', 'icon' => 'shield-check'],
                ['title' => 'Reliable Delivery', 'description' => 'Delivery across supported locations', 'icon' => 'truck'],
                ['title' => 'Customer Support', 'description' => 'Professional assistance when you need it', 'icon' => 'support'],
            ] as $item)
                <div
                    x-data="{ shown: false }" x-intersect.once="shown = true"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                    class="transition-all duration-300 ease-out"
                    style="transition-delay: {{ $loop->index * 75 }}ms"
                >
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-button bg-accent/10 text-accent">
                        <x-icon :name="$item['icon']" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-body font-semibold text-ink">{{ $item['title'] }}</p>
                    <p class="mt-1 text-body-sm text-ink-secondary">{{ $item['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section
        id="categories" class="py-20"
        x-data="{
            shown: false,
            scrollBy(direction) {
                this.$refs.categorySlider.scrollBy({ left: direction * this.$refs.categorySlider.clientWidth * 0.9, behavior: 'smooth' });
            },
        }"
        x-intersect.once="shown = true"
    >
        <div
            class="mx-auto max-w-page px-4 transition-all duration-300 ease-out sm:px-6 lg:px-8"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        >
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-caption font-semibold tracking-label text-accent uppercase">Browse</p>
                    <h2 class="mt-2 text-h2 font-bold tracking-heading text-ink">Shop by Category</h2>
                    <p class="mt-2 text-body text-ink-secondary">Technology and essentials for modern work.</p>
                </div>

                @if ($categories->isNotEmpty())
                    <div class="hidden shrink-0 gap-2 sm:flex">
                        <button type="button" @click="scrollBy(-1)" aria-label="Scroll to previous categories"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-button border border-border text-ink-secondary transition-colors duration-150 ease-in-out hover:border-navy hover:text-navy">
                            <x-icon name="arrow-right" class="h-4 w-4 rotate-180" />
                        </button>
                        <button type="button" @click="scrollBy(1)" aria-label="Scroll to next categories"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-button border border-border text-ink-secondary transition-colors duration-150 ease-in-out hover:border-navy hover:text-navy">
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                @endif
            </div>

            @if ($categories->isEmpty())
                <p class="mt-8 text-body-sm text-ink-muted">Categories will appear here once added.</p>
            @else
                <div
                    x-ref="categorySlider"
                    class="mt-10 flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2 [scrollbar-color:var(--color-border)_transparent] [scrollbar-width:thin]"
                >
                    @foreach ($categories as $category)
                        <a href="{{ route('categories.show', $category) }}"
                            class="group w-[70%] shrink-0 snap-start overflow-hidden rounded-card border border-border bg-surface transition-all duration-150 ease-in-out hover:-translate-y-0.5 hover:shadow-card sm:w-[45%] lg:w-[22%]">
                            <div class="aspect-square overflow-hidden bg-surface-alt">
                                @if ($category->imageUrl())
                                    <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}"
                                        class="h-full w-full object-cover transition-transform duration-300 ease-in-out group-hover:scale-105">
                                @endif
                            </div>
                            <p class="flex items-center justify-between gap-2 p-4 text-body font-semibold text-ink group-hover:text-navy">
                                {{ $category->name }}
                                <x-icon name="arrow-right" class="h-4 w-4 shrink-0 text-ink-muted transition-transform duration-150 ease-in-out group-hover:translate-x-1 group-hover:text-navy" />
                            </p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section
        class="bg-surface py-20"
        x-data="{ shown: false }" x-intersect.once="shown = true"
    >
        <div
            class="mx-auto max-w-page px-4 transition-all duration-300 ease-out sm:px-6 lg:px-8"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        >
            <p class="text-caption font-semibold tracking-label text-accent uppercase">Selected</p>
            <h2 class="mt-2 text-h2 font-bold tracking-heading text-ink">Featured Products</h2>
            <p class="mt-2 text-body text-ink-secondary">Selected products from the Hydrogen Tech Store.</p>

            @if ($featuredProducts->isEmpty())
                <p class="mt-8 text-body-sm text-ink-muted">Featured products will appear here once added.</p>
            @else
                <div class="mt-10 grid grid-cols-2 gap-6 lg:grid-cols-4">
                    @foreach ($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section
        class="bg-surface-alt py-20"
        x-data="{ shown: false }" x-intersect.once="shown = true"
    >
        <div
            class="mx-auto grid max-w-page gap-10 px-4 transition-all duration-300 ease-out sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        >
            <div>
                <p class="text-caption font-semibold tracking-label text-accent uppercase">Why Hydrogen</p>
                <h2 class="mt-2 text-h2 font-bold tracking-heading text-ink">A Technology Company You Can Buy From.</h2>
                <p class="mt-4 text-body-lg text-ink-secondary">
                    Hydrogen Technologies combines software engineering expertise with carefully selected technology
                    products to support individuals, professionals and businesses.
                </p>
            </div>

            <div class="hidden aspect-video rounded-card bg-navy lg:block"></div>
        </div>
    </section>

    <section
        class="bg-navy py-20"
        x-data="{ shown: false }" x-intersect.once="shown = true"
    >
        <div
            class="mx-auto max-w-page px-4 text-center transition-all duration-300 ease-out sm:px-6 lg:px-8"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        >
            <h2 class="text-h2 font-bold tracking-heading text-white">Stay Ahead of What's Next.</h2>
            <p class="mx-auto mt-3 max-w-xl text-body text-[#AEBBC7]">
                Get product updates, technology insights and selected offers from Hydrogen Tech.
            </p>

            @if (session('status'))
                <p class="mx-auto mt-6 max-w-md text-body-sm font-semibold text-accent">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row">
                @csrf
                <label for="newsletter-email" class="sr-only">Email address</label>
                <input id="newsletter-email" name="email" type="email" value="{{ old('email') }}" placeholder="Your email address" required
                    class="h-11 flex-1 rounded-button border border-white/20 bg-white/5 px-4 text-body text-white placeholder:text-white/50">
                <button type="submit"
                    class="inline-flex h-11 items-center justify-center rounded-button bg-accent px-5 text-body font-bold text-navy-dark transition-colors duration-150 ease-in-out hover:bg-accent-dark">
                    Subscribe
                </button>
            </form>
            @error('email')
                <p class="mx-auto mt-2 max-w-md text-body-sm text-danger">{{ $message }}</p>
            @enderror
        </div>
    </section>
@endsection
