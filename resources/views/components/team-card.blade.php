@props(['name', 'role', 'bio', 'image'])

<div class="group flex flex-col items-center text-center">
    <div class="relative w-48 h-48 mb-6 rounded-full overflow-hidden border-4 border-solara-sand/30 shadow-sm group-hover:border-solara-brown group-hover:shadow-lg transition-all duration-500">
        <!-- Using Unsplash placeholders with warm tones -->
        <img 
            src="{{ $image }}" 
            alt="{{ $name }}" 
            class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
        >
    </div>
    <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-1 group-hover:text-solara-brown transition-colors">{{ $name }}</h3>
    <span class="text-sm font-semibold tracking-wider uppercase text-solara-green mb-4">{{ $role }}</span>
    <p class="text-solara-espresso/70 text-sm leading-relaxed max-w-xs">
        {{ $bio }}
    </p>
    
    <!-- Social Icon -->
    <a href="https://instagram.com" class="mt-4 w-8 h-8 rounded-full bg-solara-sand/30 flex items-center justify-center text-solara-brown hover:bg-solara-brown hover:text-white transition-colors">
        <i class="fa-brands fa-instagram text-xl"></i>
    </a>
</div>