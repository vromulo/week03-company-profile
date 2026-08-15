@extends('layouts.app', ['title' => 'Café Menu | Solara Coffee & Roastery'])

@section('content')

    <!-- HERO SECTION -->
    <section class="relative bg-solara-espresso text-solara-cream pt-20 pb-16 lg:pt-32 lg:pb-24 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&q=80&w=2000" alt="Coffee beans background" class="w-full h-full object-cover">
        </div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="text-solara-sand font-semibold tracking-wider uppercase text-sm mb-4 block">Our Offerings</span>
            <h1 class="font-serif text-5xl lg:text-7xl font-bold text-white mb-6">
                The <span class="italic">Menu.</span>
            </h1>
            <p class="text-lg lg:text-xl text-solara-cream/80 leading-relaxed max-w-2xl mx-auto">
                Thoughtfully sourced, carefully crafted. Explore our selection of espresso beverages, slow-brewed coffees, and freshly baked pastries.
            </p>
        </div>
    </section>

    <!-- MENU CONTENT SECTION -->
    <section class="py-20 bg-solara-cream relative" x-data="{ activeSection: 'espresso' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-12">
            
            <!-- Category Navigation -->
            <aside class="lg:w-1/4 hidden lg:block">
                <div class="sticky top-28 space-y-2">
                    <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-6">Categories</h3>
                    
                    <a href="#espresso" class="block px-4 py-3 rounded-xl text-lg font-medium transition-colors hover:bg-solara-sand/30 hover:text-solara-espresso text-solara-espresso/70">
                        Espresso Bar
                    </a>
                    <a href="#brewed" class="block px-4 py-3 rounded-xl text-lg font-medium transition-colors hover:bg-solara-sand/30 hover:text-solara-espresso text-solara-espresso/70">
                        Brewed Coffee
                    </a>
                    <a href="#non-coffee" class="block px-4 py-3 rounded-xl text-lg font-medium transition-colors hover:bg-solara-sand/30 hover:text-solara-espresso text-solara-espresso/70">
                        Non-Coffee
                    </a>
                    <a href="#pastries" class="block px-4 py-3 rounded-xl text-lg font-medium transition-colors hover:bg-solara-sand/30 hover:text-solara-espresso text-solara-espresso/70">
                        Pastries
                    </a>
                </div>
            </aside>

            <!-- Menu Items Grid -->
            <div class="lg:w-3/4 space-y-24">
                
                <!-- ESPRESSO -->
                <div id="espresso" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-full bg-solara-brown/10 flex items-center justify-center text-solara-brown">
                            <i data-lucide="coffee" class="w-5 h-5"></i>
                        </div>
                        <h2 class="font-serif text-3xl md:text-4xl font-bold text-solara-espresso">Espresso Bar</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8">
                        <x-product-card 
                            name="Espresso" 
                            price="120"
                            description="A concentrated double shot of our house blend. Rich, balanced, and full-bodied."
                            image="{{ asset('images/menu-espresso-bar/espresso.avif') }}"
                        />
                        <x-product-card 
                            name="Americano" 
                            price="140"
                            description="A double shot of espresso poured over hot water. Available hot or iced."
                            image="{{ asset('images/menu-espresso-bar/americano.jpg') }}"
                        />
                        <x-product-card 
                            name="Cappuccino" 
                            price="160"
                            description="Equal parts espresso, steamed milk, and thick milk foam."
                            image="{{ asset('images/menu-espresso-bar/cappuccino.avif') }}"
                        />
                        <x-product-card 
                            name="Latte" 
                            price="170"
                            description="A double shot of espresso with smoothly steamed milk and a light layer of foam."
                            image="{{ asset('images/menu-espresso-bar/latte.avif') }}"
                        />
                        <x-product-card 
                            name="Mocha" 
                            price="180"
                            description="Espresso paired with rich local dark chocolate and steamed milk."
                            image="{{ asset('images/menu-espresso-bar/mocha.png') }}"
                        />
                    </div>
                </div>

                <!-- BREWED COFFEE -->
                <div id="brewed" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-full bg-solara-brown/10 flex items-center justify-center text-solara-brown">
                            <i data-lucide="droplets" class="w-5 h-5"></i>
                        </div>
                        <h2 class="font-serif text-3xl md:text-4xl font-bold text-solara-espresso">Brewed Coffee</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8">
                        <x-product-card 
                            name="V60 Pour Over" 
                            price="180"
                            description="A clean, bright cup highlighting the delicate tasting notes of our single-origin beans."
                            image="{{ asset('images/menu-brewed-coffee/v60-pour-over.webp') }}"
                        />
                        <x-product-card 
                            name="French Press" 
                            price="160"
                            description="A full-bodied, robust brew perfect for sharing. Steeps for four minutes."
                            image="{{ asset('images/menu-brewed-coffee/french-press.jpg') }}"
                        />
                        <x-product-card 
                            name="Cold Brew" 
                            price="170"
                            description="Steeped for 18 hours in cold water for a smooth, sweet, and highly caffeinated cup."
                            image="{{ asset('images/menu-brewed-coffee/cold-brew.jpg') }}"                        />
                    </div>
                </div>

                <!-- NON-COFFEE -->
                <div id="non-coffee" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-full bg-solara-brown/10 flex items-center justify-center text-solara-brown">
                            <i data-lucide="leaf" class="w-5 h-5"></i>
                        </div>
                        <h2 class="font-serif text-3xl md:text-4xl font-bold text-solara-espresso">Non-Coffee</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8">
                        <x-product-card 
                            name="Matcha Latte" 
                            price="190"
                            description="Premium ceremonial grade matcha whisked with lightly sweetened steamed milk."
                            image="{{ asset('images/menu-non-coffee/matcha-latte.jpg') }}"
                        />
                        <x-product-card 
                            name="Hot Chocolate" 
                            price="160"
                            description="Rich, melted local cacao balanced with steamed milk and a touch of vanilla."
                            image="{{ asset('images/menu-non-coffee/hot-chocolate.jpg') }}"
                        />
                        <x-product-card 
                            name="Artisan Tea" 
                            price="140"
                            description="A selection of loose-leaf teas: Earl Grey, Chamomile, or Peppermint."
                            image="{{ asset('images/menu-non-coffee/artisan-tea.avif') }}"
                        />
                    </div>
                </div>

                <!-- PASTRIES -->
                <div id="pastries" class="scroll-mt-32">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-10 h-10 rounded-full bg-solara-brown/10 flex items-center justify-center text-solara-brown">
                            <i data-lucide="croissant" class="w-5 h-5"></i>
                        </div>
                        <h2 class="font-serif text-3xl md:text-4xl font-bold text-solara-espresso">Pastries</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:gap-8">
                        <x-product-card 
                            name="Butter Croissant" 
                            price="110"
                            description="Flaky, golden, and baked fresh every morning. The classic coffee companion."
                            image="{{ asset('images/menu-pastries/butter-croissant.jpg') }}"
                        />
                        <x-product-card 
                            name="Cinnamon Roll" 
                            price="130"
                            description="Soft, gooey, and swirled with brown sugar and cinnamon. Topped with cream cheese glaze."
                            image="{{ asset('images/menu-pastries/cinnamon-roll.webp') }}"
                        />
                        <x-product-card 
                            name="Banana Bread" 
                            price="90"
                            description="A thick slice of moist, home-style banana bread with toasted walnuts."
                            image="{{ asset('images/menu-pastries/banana-bread.jpg') }}"
                        />
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection