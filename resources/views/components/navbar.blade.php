<header 
    x-data="{ mobileMenuOpen: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 20"
    :class="scrolled 
        ? 'bg-solara-cream/95 backdrop-blur-md shadow-sm border-b border-solara-sand/60' 
        : 'bg-transparent border-b border-solara-sand/30'"
    class="sticky top-0 z-50 transition-all duration-300 w-full"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Brand Logo -->
            <a href="/" class="group flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-solara-brown/10 flex items-center justify-center text-solara-brown group-hover:bg-solara-brown group-hover:text-solara-cream transition-colors duration-300">
                    <i data-lucide="coffee" class="w-5 h-5"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-serif text-2xl font-bold tracking-wide text-solara-espresso group-hover:text-solara-brown transition-colors">
                        Solara
                    </span>
                    <span class="text-[10px] tracking-[0.2em] uppercase font-semibold text-solara-brown/80 -mt-1">
                        Coffee & Roastery
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                @php
                    $navLinks = [
                        ['name' => 'Home', 'url' => '/'],
                        ['name' => 'Menu', 'url' => '/menu'],
                        ['name' => 'Services', 'url' => '/services'],
                        ['name' => 'About', 'url' => '/about'],
                        ['name' => 'Contact', 'url' => '/contact'],
                    ];
                @endphp

                @foreach($navLinks as $link)
                    <a 
                        href="{{ $link['url'] }}" 
                        class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 {{ request()->is(ltrim($link['url'], '/')) || (request()->is('/') && $link['url'] === '/') ? 'text-solara-cream bg-solara-brown shadow-sm' : 'text-solara-espresso/80 hover:text-solara-espresso hover:bg-solara-sand/40' }}"
                    >
                        {{ $link['name'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Right CTA Button -->
            <div class="hidden md:flex items-center gap-4">
                <a 
                    href="/contact#visit" 
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold bg-solara-green text-white hover:bg-solara-green-dark shadow-sm hover:shadow transition-all duration-200 transform hover:-translate-y-0.5"
                >
                    <span>Visit Us</span>
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Mobile Menu Trigger -->
            <div class="flex md:hidden items-center">
                <button 
                    @click="mobileMenuOpen = !mobileMenuOpen" 
                    type="button" 
                    class="p-2 rounded-xl text-solara-espresso hover:bg-solara-sand/50 focus:outline-none transition-colors"
                    aria-label="Toggle Navigation Menu"
                >
                    <i x-show="!mobileMenuOpen" data-lucide="menu" class="w-6 h-6"></i>
                    <i x-show="mobileMenuOpen" data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div 
        x-cloak
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        @click.outside="mobileMenuOpen = false"
        class="absolute top-full left-0 right-0 md:hidden border-b border-solara-sand/60 bg-solara-cream px-4 pt-2 pb-6 space-y-3 shadow-lg"
    >
        <div class="flex flex-col space-y-1">
            @foreach($navLinks as $link)
                <a 
                    href="{{ $link['url'] }}" 
                    class="px-4 py-3 rounded-xl text-base font-medium transition-colors {{ request()->is(ltrim($link['url'], '/')) || (request()->is('/') && $link['url'] === '/') ? 'bg-solara-brown text-solara-cream' : 'text-solara-espresso hover:bg-solara-sand/40' }}"
                >
                    {{ $link['name'] }}
                </a>
            @endforeach
        </div>

        <div class="pt-2 border-t border-solara-sand/50">
            <a 
                href="/contact#visit" 
                class="flex items-center justify-center gap-2 w-full px-5 py-3 rounded-full text-base font-medium bg-solara-green text-white hover:bg-solara-green-dark shadow-sm transition-colors"
            >
                <span>Visit Solara</span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</header>