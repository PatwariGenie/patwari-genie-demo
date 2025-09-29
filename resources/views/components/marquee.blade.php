@props(['message', 'url' => '#'])
<div class="bg-yellow-100 py-2 text-red-700 font-bold text-center">
    <marquee scrollamount="5">
        <a href="{{ $url }}" class="underline hover:text-red-900">
            📢 {{ $message }}
        </a>
    </marquee>
</div>