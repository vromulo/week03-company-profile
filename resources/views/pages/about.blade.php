@extends('layouts.app', ['title' => 'Our Story | Solara Coffee & Roastery'])

@section('content')

    <!-- HERO SECTION -->
    <section class="relative bg-solara-cream pt-20 pb-16 lg:pt-32 lg:pb-24 overflow-hidden">
        <div class="absolute right-0 top-0 w-1/2 h-full bg-solara-sand/20 rounded-l-full blur-3xl opacity-50"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="text-solara-brown font-semibold tracking-wider uppercase text-sm mb-4 block">Our Story</span>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-7xl font-bold text-solara-espresso mb-6">
                Rooted in <span class="italic">Community.</span>
            </h1>
            <p class="text-lg lg:text-xl text-solara-espresso/80 leading-relaxed max-w-2xl mx-auto">
                We believe that the best moments happen over a warm cup of coffee. Welcome to our corner of Quezon City.
            </p>
        </div>
    </section>

    <!-- MISSION & VISION SECTION -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
                
                <!-- Mission -->
                <div class="bg-solara-cream/50 p-10 lg:p-14 rounded-[3rem] border border-solara-sand/30">
                    <div class="w-12 h-12 rounded-2xl bg-solara-brown/10 flex items-center justify-center text-solara-brown mb-6">
                        <i data-lucide="target" class="w-6 h-6"></i>
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-solara-espresso mb-4">Our Mission</h2>
                    <p class="text-lg text-solara-espresso/80 leading-relaxed">
                        To make exceptional coffee approachable while creating meaningful connections between farmers, coffee lovers, and our local community.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-solara-sand/20 p-10 lg:p-14 rounded-[3rem] border border-solara-sand/30">
                    <div class="w-12 h-12 rounded-2xl bg-solara-brown/10 flex items-center justify-center text-solara-brown mb-6">
                        <i data-lucide="eye" class="w-6 h-6"></i>
                    </div>
                    <h2 class="font-serif text-3xl font-bold text-solara-espresso mb-4">Our Vision</h2>
                    <p class="text-lg text-solara-espresso/80 leading-relaxed">
                        To become a trusted Filipino coffee brand that celebrates local coffee culture and inspires people to slow down, connect, and enjoy every cup.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- TIMELINE SECTION -->
    <section class="py-24 bg-solara-cream">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-4xl lg:text-5xl font-bold text-solara-espresso mb-4">How We Grew</h2>
                <p class="text-solara-espresso/70">From a single espresso machine to a growing community.</p>
            </div>

            <div class="relative border-l-2 border-solara-sand/60 pl-8 ml-4 md:ml-0 md:pl-0 md:border-l-0">
                <!-- Desktop Center Line -->
                <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-solara-sand/60 transform -translate-x-1/2"></div>

                @php
                    $timeline = [
                        ['year' => '2018', 'title' => 'The Beginning', 'text' => 'Solara opened its first small café in Quezon City with a simple idea: make great coffee feel welcoming to everyone.'],
                        ['year' => '2020', 'title' => 'Roasting In-House', 'text' => 'We started roasting our own beans to gain more control over quality and flavor, ensuring every cup meets our standards.'],
                        ['year' => '2022', 'title' => 'Supporting Local Farmers', 'text' => 'Began developing stronger partnerships with Philippine coffee farmers and cooperatives, sourcing beans directly from the mountains.'],
                        ['year' => '2024', 'title' => 'The Solara Community', 'text' => 'Coffee workshops, pop-up events, and community activities became a larger, integral part of the company.'],
                        ['year' => '2026', 'title' => 'Growing Together', 'text' => 'Solara continues to expand its coffee offerings while remaining rooted in its neighborhood beginnings.'],
                    ];
                @endphp

                <div class="space-y-12">
                    @foreach($timeline as $index => $item)
                        <div class="relative flex flex-col md:flex-row items-center md:justify-between group">
                            
                            <!-- Timeline Dot -->
                            <div class="absolute -left-10 md:left-1/2 md:-translate-x-1/2 w-4 h-4 rounded-full bg-solara-green ring-4 ring-solara-cream shadow-sm group-hover:bg-solara-brown transition-colors"></div>

                            <!-- Content Area -->
                            <div class="w-full md:w-[45%] {{ $index % 2 == 0 ? 'md:pr-12 md:text-right' : 'md:pl-12 md:ml-auto md:text-left' }}">
                                <span class="font-sans font-bold text-solara-green text-xl mb-1 block">{{ $item['year'] }}</span>
                                <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">{{ $item['title'] }}</h3>
                                <p class="text-solara-espresso/70 leading-relaxed">{{ $item['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- CORE VALUES SECTION -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-4xl lg:text-5xl font-bold text-solara-espresso mb-4">What We Stand For</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
                
                <div class="flex gap-4">
                    <i data-lucide="award" class="w-8 h-8 text-solara-brown shrink-0 mt-1"></i>
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">Quality</h3>
                        <p class="text-solara-espresso/70">We care about every step, from the bean to the final cup.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <i data-lucide="users" class="w-8 h-8 text-solara-brown shrink-0 mt-1"></i>
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">Community</h3>
                        <p class="text-solara-espresso/70">Coffee tastes better when shared with people.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <i data-lucide="leaf" class="w-8 h-8 text-solara-brown shrink-0 mt-1"></i>
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">Sustainability</h3>
                        <p class="text-solara-espresso/70">We believe better coffee should also mean better practices.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <i data-lucide="heart-handshake" class="w-8 h-8 text-solara-brown shrink-0 mt-1"></i>
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">Hospitality</h3>
                        <p class="text-solara-espresso/70">Everyone should feel welcome at Solara.</p>
                    </div>
                </div>

                <div class="flex gap-4">
                    <i data-lucide="lightbulb" class="w-8 h-8 text-solara-brown shrink-0 mt-1"></i>
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">Curiosity</h3>
                        <p class="text-solara-espresso/70">There is always something new to learn, taste, and explore.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TEAM SECTION -->
    <section class="py-24 bg-solara-cream border-t border-solara-sand/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-serif text-4xl lg:text-5xl font-bold text-solara-espresso mb-4">Meet the Team</h2>
                <p class="text-solara-espresso/70 max-w-2xl mx-auto">The people roasting, brewing, and pouring their passion into every cup.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Using aesthetic, warm portraits -->
                <x-team-card 
                    name="Sofia Reyes" 
                    role="Founder & Creative Director" 
                    bio="The person behind Solara's vision and overall brand direction." 
                    image="{{ asset('images/team/sofia-reyes.avif') }}"
                />

                <x-team-card 
                    name="Miguel Santos" 
                    role="Head Roaster" 
                    bio="Responsible for developing Solara's roasting profiles and sourcing relationships." 
                        image="{{ asset('images/team/miguel-santos.avif') }}"
                    />

                <x-team-card 
                    name="Andrea Cruz" 
                    role="Coffee Educator" 
                    bio="Leads workshops, tastings, and beginner-friendly coffee classes." 
                    image="{{ asset('images/team/andrea-cruz.avif') }}"
                />

                <x-team-card 
                    name="Paolo Navarro" 
                    role="Café Manager" 
                    bio="Keeps the café running smoothly and makes sure every guest feels at home." 
                    image="{{ asset('images/team/paolo-navarro.avif') }}"
                />
            </div>
        </div>
    </section>

@endsection