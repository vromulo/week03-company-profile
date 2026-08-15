@extends('layouts.app', ['title' => 'Our Services | Solara Coffee & Roastery'])

@section('content')

    <!-- HERO SECTION -->
    <section class="relative bg-solara-cream pt-20 pb-16 lg:pt-32 lg:pb-24 border-b border-solara-sand/30">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-solara-brown font-semibold tracking-wider uppercase text-sm mb-4 block">What We Do</span>
            <h1 class="font-serif text-5xl lg:text-7xl font-bold text-solara-espresso mb-6">
                More Than Just a <span class="italic">Café.</span>
            </h1>
            <p class="text-lg lg:text-xl text-solara-espresso/80 leading-relaxed max-w-2xl mx-auto">
                Whether you're dropping by for your morning brew, looking to stock up on freshly roasted beans, or wanting to learn the art of coffee, we've got something for you.
            </p>
        </div>
    </section>

    <!-- SERVICES GRID SECTION -->
    <section class="py-20 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- 1. Specialty Coffee -->
                <x-service-card 
                    title="Specialty Coffee" 
                    icon="coffee" 
                    description="Carefully prepared espresso and brewed coffee made from thoughtfully selected beans." 
                    link=""
                />

                <!-- 2. Coffee Roasting -->
                <x-service-card 
                    title="Coffee Roasting" 
                    icon="flame" 
                    description="Small-batch roasting designed to highlight the natural characteristics of every coffee bean." 
                    link=""
                />

                <!-- 3. Coffee Beans -->
                <x-service-card 
                    title="Coffee Beans" 
                    icon="shopping-bag" 
                    description="Take Solara home with our selection of freshly roasted whole beans and ground coffee." 
                    link=""
                />

                <!-- 4. Coffee Workshops -->
                <x-service-card 
                    title="Coffee Workshops" 
                    icon="graduation-cap" 
                    description="Learn brewing techniques, coffee basics, tasting methods, and more through hands-on workshops." 
                    link=""
                />

                <!-- 5. Private Events -->
                <x-service-card 
                    title="Private Events" 
                    icon="calendar-heart" 
                    description="Host intimate celebrations, meetings, gatherings, and special occasions in our cozy café space." 
                    link=""
                />

                <!-- 6. Corporate Coffee Catering -->
                <x-service-card 
                    title="Corporate Catering" 
                    icon="briefcase" 
                    description="Bring freshly brewed coffee and café-style drinks to your next corporate event or team gathering." 
                    link=""
                />

                <!-- 7. Coffee Subscription -->
                <x-service-card 
                    title="Coffee Subscription" 
                    icon="package" 
                    description="Receive freshly roasted coffee delivered regularly, with rotating beans selected by our roasting team." 
                    link=""
                />

                <!-- 8. Coffee Consultation -->
                <x-service-card 
                    title="Coffee Consultation" 
                    icon="message-square" 
                    description="Need help choosing beans or improving your home setup? Our team can help you find what works for you." 
                    link=""
                />

            </div>
        </div>
    </section>

    <!-- CALL TO ACTION: WORKSHOPS & EVENTS -->
    <section class="py-24 bg-solara-cream relative overflow-hidden">
        <!-- Decorative subtle background -->
        <div class="absolute right-0 top-0 w-1/3 h-full bg-solara-sand/30 rounded-l-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12">
            <div class="max-w-2xl">
                <h2 class="font-serif text-4xl lg:text-5xl font-bold text-solara-espresso mb-6">
                    Looking to host an event or join a workshop?
                </h2>
                <p class="text-lg text-solara-espresso/80 leading-relaxed mb-8">
                    Our calendar fills up quickly. Reach out to our team to reserve your spot in our upcoming brewing classes, or to book the café for your next private gathering.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/contact" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full text-base font-semibold bg-solara-green text-white hover:bg-solara-green-dark shadow-md transition-all">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                        <span>Get in Touch</span>
                    </a>
                    <a href="/contact#visit" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full text-base font-semibold bg-white/10 text-solara-espresso hover:bg-white/20 transition-all">
                        <span>View Location</span>
                    </a>
                </div>
            </div>
            
            <div class="w-full lg:w-1/3">
                <div class="p-8 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="w-12 h-12 rounded-full bg-solara-sand/20 flex items-center justify-center text-solara-brown mb-6">
                        <i data-lucide="info" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-3">Custom Packages</h3>
                    <p class="text-solara-espresso/70 text-sm leading-relaxed">
                        We offer customized coffee catering menus and private event packages tailored to your specific needs. Just drop us a message with your head count and date!
                    </p>
                </div>
            </div>
        </div>
    </section>

@endsection