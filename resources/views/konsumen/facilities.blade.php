@extends('layouts.app')
@section('content')
<h2 class="text-4xl font-bold mb-10 gold-shine text-center">Fasilitas Eksklusif</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="border gold-border p-4 rounded hover-gold">
        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7" class="w-full h-48 object-cover mb-4">
        <h3 class="gold-text font-bold text-xl">Kolam Renang Infinity</h3>
        <p class="text-sm text-gray-400">Terbuka 24 jam dengan pemandangan cakrawala.</p>
    </div>
    <div class="border gold-border p-4 rounded hover-gold">
        <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874" class="w-full h-48 object-cover mb-4">
        <h3 class="gold-text font-bold text-xl">Royal Spa & Sauna</h3>
        <p class="text-sm text-gray-400">Relaksasi total dengan terapis profesional.</p>
    </div>
    <div class="border gold-border p-4 rounded hover-gold">
        <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b" class="w-full h-48 object-cover mb-4">
        <h3 class="gold-text font-bold text-xl">Lounge & Bar</h3>
        <p class="text-sm text-gray-400">Minuman premium dan musik jazz setiap malam.</p>
    </div>
</div>
@endsection