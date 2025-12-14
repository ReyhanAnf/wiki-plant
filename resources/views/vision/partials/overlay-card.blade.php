@if($target->image_url)
    <div class="w-full h-48 -mt-10 rounded-2xl overflow-hidden shadow-lg">
        <img src="{{ $target->image_url }}" alt="{{ $target->title }}" class="w-full h-full object-cover">
    </div>
@endif

<div class="mt-6">
    <h1 class="text-3xl font-bold tracking-tight">{{ $target->title }}</h1>
    <div class="prose prose-invert prose-lg mt-4 text-white/80 max-w-none">
        {!! $target->description !!}
    </div>
</div>

@if($target->cta_link)
    <div class="mt-8">
        <a href="{{ $target->cta_link }}" target="_blank" class="block w-full text-center py-4 px-6 bg-emerald-500 text-black font-bold text-lg rounded-xl shadow-lg hover:bg-emerald-400 transition-colors">
            {{ $target->cta_text }}
        </a>
    </div>
@endif