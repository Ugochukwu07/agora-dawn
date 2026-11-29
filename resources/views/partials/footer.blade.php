<footer class="bg-navy-dark text-[#AEBBC7]">
    <div class="mx-auto max-w-page px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
            <div>
                <h3 class="text-body-sm font-semibold tracking-label text-white uppercase">Shop</h3>
                <ul class="mt-4 space-y-2 text-body-sm">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white">All Products</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-body-sm font-semibold tracking-label text-white uppercase">Company</h3>
                <ul class="mt-4 space-y-2 text-body-sm">
                    <li><a href="{{ route('pages.about') }}" class="hover:text-white">About Hydrogen</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-body-sm font-semibold tracking-label text-white uppercase">Support</h3>
                <ul class="mt-4 space-y-2 text-body-sm">
                    <li><a href="{{ route('account') }}" class="hover:text-white">Account</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-body-sm font-semibold tracking-label text-white uppercase">Legal</h3>
                <ul class="mt-4 space-y-2 text-body-sm">
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-white">Terms &amp; Conditions</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-white/10 pt-8 text-caption text-[#5B6875]">
            &copy; {{ now()->year }} Hydrogen Technologies Software Solutions
        </div>
    </div>
</footer>
