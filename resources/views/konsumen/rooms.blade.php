@extends('layouts.app')

@section('content')
<h2 class="text-3xl font-bold mb-8 gold-text">Jenis Kamar Kami</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="border gold-border rounded overflow-hidden">
        <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427" class="w-full h-64 object-cover">
        <div class="p-4">
            <h3 class="text-xl font-bold gold-text">Deluxe Gold Suite</h3>
            <p class="text-gray-400">Pemandangan kota dengan interior berlapis marmer.</p>
            <p class="mt-4 text-2xl font-bold">Rp 2.500.000 / Malam</p>
            <a href="{{ route('booking') }}" class="block mt-4 text-center gold-bg text-black font-bold py-2 rounded">Pesan Sekarang</a>
        </div>
    </div>
    <div class="border gold-border rounded overflow-hidden">
        <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a" class="w-full h-64 object-cover">
        <div class="p-4">
            <h3 class="text-xl font-bold gold-text">Executive Onyx Room</h3>
            <p class="text-gray-400">Kenyamanan maksimal dengan nuansa hitam elegan.</p>
            <p class="mt-4 text-2xl font-bold">Rp 1.800.000 / Malam</p>
            <a href="{{ route('booking') }}" class="block mt-4 text-center gold-bg text-black font-bold py-2 rounded">Pesan Sekarang</a>
        </div>
    </div>
</div>
@endsection