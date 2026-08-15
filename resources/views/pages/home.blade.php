@extends('layouts.app', ['title' => 'Solara Coffee & Roastery'])

@section('content')

    <!-- HERO SECTION -->
    <section class="relative bg-solara-cream overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-24 lg:pt-32 lg:pb-40 flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
            
            <!-- Hero Text -->
            <div class="w-full lg:w-1/2 space-y-8 z-10">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-solara-sand/30 text-solara-brown text-sm font-semibold tracking-wide">
                    <i data-lucide="sun" class="w-4 h-4"></i>
                    <span>Quezon City, Philippines</span>
                </div>
                
                <h1 class="font-serif text-5xl lg:text-7xl font-bold text-solara-espresso leading-tight">
                    Coffee Made for <br>
                    <span class="text-solara-brown italic">Slow Mornings.</span>
                </h1>
                
                <p class="text-lg lg:text-xl text-solara-espresso/80 leading-relaxed max-w-lg">
                    Small-batch roasted coffee, locally sourced beans, and a warm place to slow down and enjoy the little things.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
                    <a href="/menu" class="w-full sm:w-auto text-center px-8 py-4 rounded-full text-base font-semibold bg-solara-espresso text-solara-cream hover:bg-solara-brown shadow-md hover:shadow-lg transition-all duration-300">
                        Explore Our Coffee
                    </a>
                    <a href="/contact" class="w-full sm:w-auto text-center px-8 py-4 rounded-full text-base font-semibold bg-transparent text-solara-espresso border-2 border-solara-brown/20 hover:border-solara-brown hover:bg-solara-brown/5 transition-all duration-300">
                        Visit Solara
                    </a>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="w-full lg:w-1/2 relative z-10">
                <!-- Decorative Blob/Shape Background -->
                <div class="absolute inset-0 bg-solara-sand/40 rounded-full blur-3xl transform -rotate-6 scale-105"></div>
                
                <div class="relative rounded-t-[10rem] rounded-b-3xl overflow-hidden shadow-2xl border-4 border-white/50 aspect-[4/5] sm:aspect-square lg:aspect-[4/5]">
                
                    <img 
                        src="{{ asset('images/hero-coffee.avif') }}" 
                        alt="Barista pouring latte art in a warm café" 
                        class="absolute inset-0 w-full h-full object-cover object-center"
                    >

                </div>
                
                <!-- Floating Badge -->
                <div class="absolute -bottom-6 -left-6 lg:bottom-12 lg:-left-12 bg-white p-5 rounded-3xl shadow-xl border border-solara-sand/30 flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                    <div class="w-12 h-12 rounded-full bg-solara-green/10 flex items-center justify-center text-solara-green">
                        <i data-lucide="leaf" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs text-solara-espresso/60 font-semibold uppercase tracking-wider">Locally Sourced</p>
                        <p class="font-serif font-bold text-solara-espresso text-lg">Philippine Beans</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INTRO SECTION -->
    <section class="py-24 bg-white relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-10">
            <i data-lucide="quote" class="w-12 h-12 mx-auto text-solara-sand/50"></i>
            <h2 class="font-serif text-3xl md:text-5xl font-medium text-solara-espresso leading-snug">
                What started as a tiny neighborhood café has grown into a community built around <span class="text-solara-brown font-bold italic">good coffee</span>, <span class="text-solara-brown font-bold italic">good conversations</span>, and meaningful connections.
            </h2>
            <div class="pt-4">
                <a href="/about" class="inline-flex items-center gap-2 text-solara-green font-semibold text-lg hover:text-solara-green-dark transition-colors pb-1 border-b-2 border-solara-green/30 hover:border-solara-green">
                    <span>Learn More About Us</span>
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- FEATURED SERVICES SECTION -->
    <section class="py-24 bg-solara-cream/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div class="max-w-2xl">
                    <span class="text-solara-brown font-semibold tracking-wider uppercase text-sm mb-3 block">Our Offerings</span>
                    <h2 class="font-serif text-4xl lg:text-5xl font-bold text-solara-espresso">Crafted for the Community</h2>
                </div>
                <a href="/services" class="inline-flex items-center justify-center px-6 py-3 rounded-full text-sm font-semibold bg-white text-solara-espresso border border-solara-sand shadow-sm hover:shadow transition-all">
                    View All Services
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <x-service-card 
                    title="Specialty Coffee" 
                    icon="coffee" 
                    description="Carefully prepared coffee using quality beans and thoughtful brewing techniques." 
                />
                <x-service-card 
                    title="Coffee Roasting" 
                    icon="flame" 
                    description="Small-batch roasting that brings out the unique character of every bean." 
                />
                <x-service-card 
                    title="Coffee Workshops" 
                    icon="graduation-cap" 
                    description="Hands-on experiences designed for curious beginners and coffee enthusiasts." 
                />
                <x-service-card 
                    title="Private Events" 
                    icon="calendar-heart" 
                    description="A cozy space for birthdays, meetings, gatherings, and celebrations." 
                />
            </div>
        </div>
    </section>

    <!-- COFFEE HIGHLIGHT & TESTIMONIAL -->
    <section class="py-24 bg-solara-espresso text-solara-cream overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <!-- Coffee Highlight -->
                <div class="space-y-8 z-10 relative">
                    <span class="text-solara-sand font-semibold tracking-wider uppercase text-sm">Featured Roast</span>
                    <h2 class="font-serif text-4xl lg:text-5xl font-bold text-white">Mt. Apo Single Origin</h2>
                    
                    <div class="space-y-4 text-solara-cream/80 text-lg">
                        <p class="flex justify-between border-b border-white/10 pb-2">
                            <span>Origin:</span> <span class="font-medium text-white">Davao del Sur, Philippines</span>
                        </p>
                        <p class="flex justify-between border-b border-white/10 pb-2">
                            <span>Roast Level:</span> <span class="font-medium text-white">Medium-Light</span>
                        </p>
                        <p class="flex justify-between border-b border-white/10 pb-2">
                            <span>Tasting Notes:</span> <span class="font-medium text-white">Brown Sugar, Pomelo, Floral</span>
                        </p>
                    </div>

                    <a href="" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-semibold bg-solara-sand text-solara-espresso hover:bg-white transition-colors mt-4">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        <span>Shop Beans</span>
                    </a>
                </div>

                <!-- Testimonial Carousel -->
                @php
                    $testimonials = [
                        ['name' => 'Maria L.', 'role' => 'Local Guide', 'initial' => 'M', 'text' => 'The kind of café that makes you want to stay for one more cup. The warmth here is just as good as the coffee.'],
                        ['name' => 'Pablo R.', 'role' => 'Coffee Enthusiast', 'initial' => 'P', 'text' => 'Solara has completely changed how I appreciate local coffee. Every cup feels carefully made, and the Mt. Apo roast is incredible.'],
                        ['name' => 'Sam C.', 'role' => 'Regular Customer', 'initial' => 'S', 'text' => 'My favorite place to slow down after a busy week. Great coffee, beautiful atmosphere, and people who genuinely care about what they serve.'],
                        ['name' => 'Annika S.', 'role' => 'Café Guest', 'initial' => 'A', 'text' => 'I came in for one coffee and ended up staying for hours. The space is peaceful, the drinks are excellent, and the service is wonderful.'],
                        ['name' => 'Linda D.', 'role' => 'Coffee Lover', 'initial' => 'L', 'text' => 'You can really taste the care that goes into every cup. Solara is one of those places that feels like a little escape from the city.']
                    ];
                @endphp

                <div x-data="{
                        currentIndex: 0,
                        getOffset(index) { return (index - this.currentIndex + 5) % 5; },
                        next() { this.currentIndex = (this.currentIndex + 1) % 5; },
                        prev() { this.currentIndex = (this.currentIndex - 1 + 5) % 5; },
                        touchStartX: 0,
                        touchEndX: 0,
                        handleTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
                        handleTouchEnd(e) { 
                            this.touchEndX = e.changedTouches[0].screenX; 
                            if (this.touchStartX - this.touchEndX > 50) this.next();
                            if (this.touchStartX - this.touchEndX < -50) this.prev();
                        }
                    }" 
                    class="relative w-full flex flex-col pt-4"
                    @touchstart="handleTouchStart" 
                    @touchend="handleTouchEnd"
                >
                    
                    <!-- Carousel Track -->
                    <div class="relative h-[420px] sm:h-[380px] w-full flex items-center justify-center">
                        @foreach($testimonials as $index => $t)
                            <!-- 
                                Logic: Center card is offset 0. 
                                Right card is offset 1 (scaled down, moved right).
                                Left card is offset 4 (scaled down, moved left).
                                Others (2 and 3) are hidden.
                            -->
                            <div class="absolute left-0 right-0 mx-auto w-full max-w-[320px] transition-all duration-700 ease-in-out"
                                 :class="{
                                     'z-30 opacity-100 scale-105 translate-x-0': getOffset({{ $index }}) === 0,
                                     'z-20 opacity-0 md:opacity-50 scale-90 translate-x-[50%] md:translate-x-[60%] lg:translate-x-[55%] cursor-pointer hover:opacity-80 md:pointer-events-auto pointer-events-none': getOffset({{ $index }}) === 1,
                                     'z-20 opacity-0 md:opacity-50 scale-90 -translate-x-[50%] md:-translate-x-[60%] lg:-translate-x-[55%] cursor-pointer hover:opacity-80 md:pointer-events-auto pointer-events-none': getOffset({{ $index }}) === 4,
                                     'z-10 opacity-0 scale-75 translate-x-0 pointer-events-none': getOffset({{ $index }}) === 2 || getOffset({{ $index }}) === 3
                                 }"
                                 @click="if(getOffset({{ $index }}) === 1) next(); if(getOffset({{ $index }}) === 4) prev();"
                                 >
                                
                                <div class="p-8 rounded-3xl backdrop-blur-md transition-all duration-700 h-full flex flex-col border shadow-xl"
                                     :class="getOffset({{ $index }}) === 0 ? 'bg-white/15 border-white/30 shadow-[0_15px_50px_-10px_rgba(0,0,0,0.5)]' : 'bg-white/5 border-white/10'">
                                     
                                     <!-- Icons -->
                                     <div class="flex items-center justify-between mb-6">
                                         <i data-lucide="message-circle-heart" class="w-8 h-8 text-solara-sand opacity-90 transition-transform duration-700" :class="getOffset({{ $index }}) === 0 ? 'scale-110' : ''"></i>
                                         <div class="flex gap-1">
                                             @for($i = 0; $i < 5; $i++)
                                                 <i data-lucide="star" class="w-4 h-4 text-solara-sand fill-solara-sand"></i>
                                             @endfor
                                         </div>
                                     </div>
                                     
                                     <!-- Quote -->
                                     <p class="font-serif text-lg leading-relaxed text-white mb-8 italic flex-grow">
                                         "{{ $t['text'] }}"
                                     </p>
                                     
                                     <!-- Customer Info -->
                                     <div class="flex items-center gap-4 mt-auto">
                                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-solara-espresso font-bold transition-colors duration-700 shadow-inner"
                                             :class="getOffset({{ $index }}) === 0 ? 'bg-solara-cream' : 'bg-solara-sand/80'">
                                            {{ $t['initial'] }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-white">{{ $t['name'] }}</p>
                                            <p class="text-sm transition-colors duration-700" :class="getOffset({{ $index }}) === 0 ? 'text-solara-cream/90' : 'text-solara-cream/60'">{{ $t['role'] }}</p>
                                        </div>
                                     </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Carousel Controls -->
                    <div class="flex items-center justify-center gap-6 mt-8 relative z-40">
                        <!-- Prev Arrow -->
                        <button @click="prev()" aria-label="Previous Testimonial" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-white hover:text-solara-espresso transition-all hover:scale-105 active:scale-95 shadow-sm">
                            <i data-lucide="chevron-left" class="w-5 h-5"></i>
                        </button>
                        
                        <!-- Pagination Dots -->
                        <div class="flex gap-2">
                            @for($i = 0; $i < 5; $i++)
                                <button @click="currentIndex = {{ $i }}" aria-label="Go to testimonial {{ $i + 1 }}" class="h-2.5 rounded-full transition-all duration-500"
                                    :class="currentIndex === {{ $i }} ? 'bg-solara-sand w-8' : 'bg-white/30 hover:bg-white/50 w-2.5'">
                                </button>
                            @endfor
                        </div>
                        
                        <!-- Next Arrow -->
                        <button @click="next()" aria-label="Next Testimonial" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white hover:bg-white hover:text-solara-espresso transition-all hover:scale-105 active:scale-95 shadow-sm">
                            <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION SECTION -->
    <section class="py-24 bg-solara-cream relative overflow-hidden">
        <!-- Decorative subtle background -->
        <div class="absolute -right-20 -top-20 w-96 h-96 bg-solara-sand/30 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 -bottom-20 w-72 h-72 bg-solara-green/10 rounded-full blur-3xl"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="font-serif text-5xl lg:text-6xl font-bold text-solara-espresso mb-6">
                Your next favorite cup is waiting.
            </h2>
            <p class="text-xl text-solara-espresso/70 mb-10 max-w-2xl mx-auto">
                Drop by the café, grab a bag of beans, and stay awhile. We can't wait to welcome you.
            </p>
            <a href="/contact#visit" class="inline-flex items-center gap-3 px-8 py-4 rounded-full text-lg font-semibold bg-solara-green text-white hover:bg-solara-green-dark shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <span>Plan Your Visit</span>
                <i data-lucide="map-pin" class="w-5 h-5"></i>
            </a>
        </div>
    </section>

@endsection