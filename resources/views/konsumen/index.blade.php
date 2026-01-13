@extends('layouts.app')

@section('content')
<div class="text-center py-20 relative overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-yellow-600/10 blur-[120px] rounded-full"></div>
    
    <h1 class="text-6xl md:text-8xl font-serif font-bold gold-shine mb-6">NOXY HOTEL</h1>
    <p class="text-xl md:text-2xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
        "Kemewahan adalah standar kami. Kenyamanan adalah janji kami."
    </p>
    
    <div class="flex justify-center gap-6 mb-16">
        <a href="{{ route('rooms') }}" class="gold-bg text-black px-10 py-4 rounded-full font-bold text-lg hover:scale-105 transition shadow-[0_0_30px_rgba(212,175,55,0.4)]">
            Pesan Kamar
        </a>
        <a href="{{ route('facilities') }}" class="border gold-border gold-text px-10 py-4 rounded-full font-bold text-lg hover:bg-zinc-900 transition">
            Eksplorasi Fasilitas
        </a>
    </div>

    <div class="rounded-2xl overflow-hidden border gold-border shadow-2xl mx-auto max-w-6xl group">
        <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461" 
             class="w-full h-[600px] object-cover opacity-70 group-hover:opacity-100 group-hover:scale-105 transition duration-700" 
             alt="Luxury Lobby Noxy Hotel">
    </div>
</div>
@endsection