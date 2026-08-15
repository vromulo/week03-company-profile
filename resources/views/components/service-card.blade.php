@props(['title', 'description', 'icon', 'link' => '/services'])

<div class="group flex flex-col bg-white rounded-3xl p-8 shadow-sm border border-solara-sand/30 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
    <div class="w-14 h-14 rounded-2xl bg-solara-cream flex items-center justify-center text-solara-brown mb-6 group-hover:bg-solara-brown group-hover:text-solara-cream transition-colors duration-300">
        <i data-lucide="{{ $icon }}" class="w-7 h-7"></i>
    </div>
    <h3 class="font-serif text-2xl font-bold text-solara-espresso mb-3">{{ $title }}</h3>
    <p class="text-solara-espresso/70 leading-relaxed mb-6 flex-grow">
        {{ $description }}
    </p>
    <a href="{{ $link }}" class="inline-flex items-center gap-2 text-sm font-semibold text-solara-brown group-hover:text-solara-green transition-colors mt-auto">
        <span>Learn More</span>
        <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
    </a>
</div>