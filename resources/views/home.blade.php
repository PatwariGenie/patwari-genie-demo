@extends('layouts.app')
@section('content')
<x-marquee :message="$marquee->message" :url="$marquee->hyperlink" />

<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-center mb-6">Patwari Genie – Digital Land Records</h1>

    <!-- Video Gallery -->
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-3">How It Works</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <iframe class="w-full h-40" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0"></iframe>
            <iframe class="w-full h-40" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0"></iframe>
        </div>
    </div>

    <!-- Team Strip -->
    <div class="bg-gray-50 p-6 rounded-lg">
        <h3 class="font-bold mb-4">Our Experts (24x7 Support)</h3>
        <div class="flex flex-wrap gap-6">
            @foreach($team as $member)
                <div class="text-center max-w-[180px]">
                    <div class="bg-gray-300 w-16 h-16 rounded-full mx-auto mb-2"></div>
                    <p class="font-medium">{{ $member->name }}</p>
                    <p class="text-sm text-gray-600">{{ $member->role }}</p>
                    <p class="text-xs">📞 {{ $member->phone }}</p>
                    <p class="text-xs mt-1">{{ $member->specialty }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <footer class="mt-12 text-center text-gray-500 text-sm">
        👣 {{ number_format($visitorCount) }}+ Visitors Served
    </footer>
</div>
@endsection