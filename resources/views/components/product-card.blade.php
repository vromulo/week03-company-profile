@props(['name', 'description', 'price', 'image'])

<div class="group flex flex-col bg-white rounded-3xl overflow-hidden shadow-sm border border-solara-sand/30 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
    <div class="relative w-full aspect-[4/3] sm:aspect-square overflow-hidden bg-solara-cream">
        <img 
            src="{{ $image }}" 
            alt="{{ $name }}" 
            class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            loading="lazy"
        >
        <!-- Price Tag Overlay -->
        <div class="absolute top-4 right-4 bg-solara-cream/95 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-sm">
            <span class="font-sans font-bold text-solara-brown text-sm">₱{{ $price }}</span>
        </div>
    </div>
    <div class="p-6 flex flex-col flex-grow">
        <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-2">{{ $name }}</h3>
        <p class="text-solara-espresso/70 text-sm leading-relaxed flex-grow">
            {{ $description }}
        </p>
    </div>
</div>