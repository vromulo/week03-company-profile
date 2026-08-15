@extends('layouts.app', ['title' => 'Contact & Visit Us | Solara Coffee & Roastery'], ['hideFooter' => true])

@section('content')

    <!-- HERO SECTION -->
    <section class="relative bg-solara-cream pt-20 pb-16 lg:pt-32 lg:pb-24 overflow-hidden border-b border-solara-sand/30">
        <!-- Decorative blob -->
        <div class="absolute left-0 top-0 w-64 h-64 bg-solara-sand/40 rounded-full blur-3xl opacity-60 -translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="text-solara-brown font-semibold tracking-wider uppercase text-sm mb-4 block">Get in Touch</span>
            <h1 class="font-serif text-5xl lg:text-7xl font-bold text-solara-espresso mb-6">
                Say <span class="italic">Hello.</span>
            </h1>
            <p class="text-lg lg:text-xl text-solara-espresso/80 leading-relaxed max-w-2xl mx-auto">
                Whether you have a question about our beans, want to book an event, or just want to say hi, we’d love to hear from you.
            </p>
        </div>
    </section>

    <!-- CONTACT GRID & FORM SECTION -->
    <section class="py-20 lg:py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">
                
                <!-- Left: Contact Information -->
                <div class="space-y-12">
                    <div>
                        <h2 class="font-serif text-3xl md:text-4xl font-bold text-solara-espresso mb-6">Let's Connect</h2>
                        <p class="text-solara-espresso/70 leading-relaxed mb-8">
                            Our team is always ready to help you find your perfect roast or assist with your café reservations. Drop us a line or visit us in Quezon City.
                        </p>
                    </div>

                    <div class="space-y-6">
                        <!-- Email -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-solara-cream flex items-center justify-center text-solara-brown shrink-0 mt-1">
                                <i data-lucide="mail" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <span class="block font-sans font-bold text-solara-espresso mb-1">Email Us</span>
                                <a href="mailto:hello@solaracoffee.ph" class="text-solara-espresso/70 hover:text-solara-brown transition-colors">hello@solaracoffee.ph</a>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-solara-cream flex items-center justify-center text-solara-brown shrink-0 mt-1">
                                <i data-lucide="phone" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <span class="block font-sans font-bold text-solara-espresso mb-1">Call Us</span>
                                <a href="tel:+639175550188" class="text-solara-espresso/70 hover:text-solara-brown transition-colors">+63 917 555 0188</a>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-solara-cream flex items-center justify-center text-solara-brown shrink-0 mt-1">
                                <i data-lucide="clock" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <span class="block font-sans font-bold text-solara-espresso mb-1">Business Hours</span>
                                <div class="text-solara-espresso/70 space-y-1">
                                    <p>Monday – Friday: <span class="text-solara-espresso font-medium">7:00 AM – 9:00 PM</span></p>
                                    <p>Saturday – Sunday: <span class="text-solara-espresso font-medium">8:00 AM – 10:00 PM</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="pt-6 border-t border-solara-sand/40">
                        <span class="block font-sans font-bold text-solara-espresso mb-4">Follow Our Journey</span>
                        <div class="flex items-center gap-3">
                            <a href="#" class="w-10 h-10 rounded-full bg-solara-cream hover:bg-solara-brown text-solara-brown hover:text-white flex items-center justify-center transition-all duration-300">
                                <i class="fa-brands fa-instagram text-2xl"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-solara-cream hover:bg-solara-brown text-solara-brown hover:text-white flex items-center justify-center transition-all duration-300">
                                <i class="fa-brands fa-facebook-f text-base"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-solara-cream hover:bg-solara-brown text-solara-brown hover:text-white flex items-center justify-center transition-all duration-300">
                                <i class="fa-brands fa-tiktok text-base"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Contact Form -->
                <div x-data="{ 
                    submitted: false,
                    loading: false,
                    errorMessage: '',
                    submitForm(event) {
                        this.loading = true;
                        this.errorMessage = '';
                        
                        fetch('{{ route('contact.submit') }}', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json'
                            },
                            body: new FormData(event.target)
                        })
                        .then(async response => {
                            const data = await response.json();
                            
                            if (!response.ok) {
                                // If Laravel validation fails (422 Unprocessable Entity)
                                if (response.status === 422) {
                                    // Grab the first validation error message
                                    this.errorMessage = Object.values(data.errors)[0][0];
                                } else {
                                    this.errorMessage = 'Something went wrong. Please try again.';
                                }
                            } else {
                                // Success! Show the success UI and clear the form
                                this.submitted = true;
                                event.target.reset();
                            }
                        })
                        .catch(error => {
                            this.errorMessage = 'A network error occurred. Please check your connection.';
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                    }
                }">
                    <div class="bg-solara-cream/30 p-8 sm:p-10 rounded-[2.5rem] border border-solara-sand/50 shadow-sm relative overflow-hidden">
                        
                        <!-- Success State UI -->
                        <div 
                            x-show="submitted" 
                            x-transition.opacity.duration.500ms
                            class="absolute inset-0 bg-white/95 backdrop-blur-sm z-20 flex flex-col items-center justify-center text-center p-8"
                            style="display: none;"
                        >
                            <div class="w-16 h-16 rounded-full bg-solara-green/10 flex items-center justify-center text-solara-green mb-6">
                                <i data-lucide="check-circle" class="w-8 h-8"></i>
                            </div>
                            <h3 class="font-serif text-3xl font-bold text-solara-espresso mb-3">Message Sent!</h3>
                            <p class="text-solara-espresso/70 leading-relaxed mb-8 max-w-sm">
                                Thanks for reaching out! We'll get back to you soon over a fresh cup of coffee.
                            </p>
                            <button @click="submitted = false" type="button" class="px-6 py-2.5 rounded-full text-sm font-semibold bg-solara-cream text-solara-espresso border border-solara-sand hover:bg-solara-sand/50 transition-colors">
                                Send Another Message
                            </button>
                        </div>

                        <!-- Form UI -->
                        <form @submit.prevent="submitForm($event)" class="space-y-5 relative z-10">
                            <!-- Laravel CSRF Token for security -->
                            @csrf

                            <!-- Error Message Banner -->
                            <div x-show="errorMessage" x-cloak class="bg-red-50 text-red-600 px-4 py-3 rounded-xl border border-red-100 text-sm font-medium">
                                <span x-text="errorMessage"></span>
                            </div>

                            <div>
                                <label for="name" class="block text-sm font-semibold text-solara-espresso mb-1.5">Full Name</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl bg-white border border-solara-sand/50 focus:border-solara-brown focus:ring-1 focus:ring-solara-brown outline-none transition-all placeholder:text-solara-espresso/30" placeholder="Juan Dela Cruz">
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-solara-espresso mb-1.5">Email Address</label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        required 
                                        pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}"
                                        oninput="this.value = this.value.replace(/\s/g, '')"
                                        class="w-full px-4 py-3 rounded-xl bg-white border border-solara-sand/50 focus:border-solara-brown focus:ring-1 focus:ring-solara-brown outline-none transition-all placeholder:text-solara-espresso/30" 
                                        placeholder="juan@example.com"
                                    >
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-semibold text-solara-espresso mb-1.5">Phone Number</label>
                                    <div class="relative flex items-center">
                                        <span class="absolute left-4 text-solara-espresso/80 font-medium pointer-events-none">+63</span>
                                        <input 
                                            type="tel" 
                                            id="phone" 
                                            name="phone"
                                            required
                                            maxlength="12" 
                                            pattern="[0-9]{3} [0-9]{3} [0-9]{4}" 
                                            oninput="let v = this.value.replace(/\D/g, '').substring(0, 10); this.value = v.length > 6 ? v.slice(0, 3) + ' ' + v.slice(3, 6) + ' ' + v.slice(6) : v.length > 3 ? v.slice(0, 3) + ' ' + v.slice(3) : v;"
                                            class="w-full pl-12 pr-4 py-3 rounded-xl bg-white border border-solara-sand/50 focus:border-solara-brown focus:ring-1 focus:ring-solara-brown outline-none transition-all placeholder:text-solara-espresso/30" 
                                            placeholder="917 000 0000"
                                        >
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-semibold text-solara-espresso mb-1.5">Subject</label>
                                <select id="subject" name="subject" required class="w-full px-4 py-3 rounded-xl bg-white border border-solara-sand/50 focus:border-solara-brown focus:ring-1 focus:ring-solara-brown outline-none transition-all text-solara-espresso/70">
                                    <option value="" disabled selected hidden>How can we help?</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="beans">Coffee Beans / Wholesale</option>
                                    <option value="events">Private Events & Catering</option>
                                    <option value="workshops">Coffee Workshops</option>
                                </select>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-semibold text-solara-espresso mb-1.5">Message</label>
                                <textarea id="message" name="message" rows="4" required class="w-full px-4 py-3 rounded-xl bg-white border border-solara-sand/50 focus:border-solara-brown focus:ring-1 focus:ring-solara-brown outline-none transition-all placeholder:text-solara-espresso/30 resize-none" placeholder="Tell us more about what you need..."></textarea>
                            </div>

                            <button type="submit" :disabled="loading" class="w-full py-4 rounded-full text-base font-semibold bg-solara-espresso text-white hover:bg-solara-brown shadow-md hover:shadow-lg transition-all duration-300 mt-2 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                                <span x-show="!loading">Send Message</span>
                                <span x-show="loading">Sending...</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- MAP & VISIT SECTION -->
    <section id="visit" class="scroll-mt-20">
        <div class="h-[60vh] min-h-[400px] w-full relative bg-solara-sand/20 group">
            
            <!-- Custom UI Map Overlay -->
            <img 
                src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&q=80&w=2000" 
                alt="Map of Quezon City" 
                class="absolute inset-0 w-full h-full object-cover object-center opacity-60 saturate-50 mix-blend-multiply"
            >
            
            <!-- Map Pin Overlay -->
            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                <div class="flex flex-col items-center -mt-12 group-hover:-translate-y-2 transition-transform duration-500">
                    <div class="bg-solara-espresso text-solara-cream px-6 py-3 rounded-2xl shadow-xl flex items-center gap-3 mb-3 relative pointer-events-auto">
                        <i data-lucide="coffee" class="w-5 h-5 text-solara-sand"></i>
                        <div>
                            <span class="block font-bold text-sm">Solara Coffee & Roastery</span>
                            <span class="block text-xs text-solara-sand/80">123 Maginhawa Street</span>
                        </div>
                        <!-- Triangle pointer -->
                        <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-4 h-4 bg-solara-espresso rotate-45"></div>
                    </div>
                </div>
            </div>

            <!-- Get Directions Button Overlay -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 pointer-events-auto">
                <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-semibold bg-white text-solara-espresso shadow-lg hover:shadow-xl hover:bg-solara-cream transition-all duration-300">
                    <i data-lucide="navigation" class="w-4 h-4 text-solara-green"></i>
                    <span>Get Directions</span>
                </a>
            </div>
        </div>
    </section>

@endsection