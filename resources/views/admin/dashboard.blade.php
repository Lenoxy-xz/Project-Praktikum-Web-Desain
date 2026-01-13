@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row gap-10">
    <aside class="w-full md:w-64 space-y-2">
        <div class="p-6 border gold-border rounded-xl bg-zinc-900 mb-6 text-center">
            <div class="w-20 h-20 mx-auto bg-zinc-800 border gold-border rounded-full flex items-center justify-center mb-4">
                <span class="text-2xl gold-text font-bold">NH</span>
            </div>
            <p class="text-gray-400 text-xs uppercase tracking-widest">Admin Panel</p>
            <p class="gold-text font-bold">Noxy Manager</p>
        </div>
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-lg bg-yellow-600 text-black font-bold">Dashboard</a>
            <a href="{{ route('admin.rooms') }}" class="block px-4 py-3 rounded-lg hover:bg-zinc-800 text-gray-300 transition">Kelola Kamar</a>
            <a href="{{ route('admin.facilities') }}" class="block px-4 py-3 rounded-lg hover:bg-zinc-800 text-gray-300 transition">Kelola Fasilitas</a>
            <a href="{{ route('admin.transactions') }}" class="block px-4 py-3 rounded-lg hover:bg-zinc-800 text-gray-300 transition">Data Pemesanan</a>
        </nav>
    </aside>

    <div class="flex-1">
        <div class="relative h-48 rounded-2xl overflow-hidden mb-10 border gold-border">
            <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4" class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-black via-transparent to-transparent"></div>
            <div class="absolute bottom-6 left-8">
                <h1 class="text-4xl font-serif font-bold gold-text">Ringkasan Hari Ini</h1>
                <p class="text-gray-300">Selamat datang kembali, berikut performa Noxy Hotel.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-zinc-900 border gold-border p-8 rounded-2xl hover-gold">
                <p class="text-sm text-gray-400">Okupansi Kamar</p>
                <h3 class="text-4xl font-bold gold-text mt-2">85%</h3>
                <p class="text-xs text-green-500 mt-2">↑ 5% dari minggu lalu</p>
            </div>
            <div class="bg-zinc-900 border gold-border p-8 rounded-2xl hover-gold">
                <p class="text-sm text-gray-400">Booking Baru</p>
                <h3 class="text-4xl font-bold gold-text mt-2">12</h3>
                <p class="text-xs text-gray-500 mt-2">Menunggu konfirmasi</p>
            </div>
            <div class="bg-zinc-900 border gold-border p-8 rounded-2xl hover-gold">
                <p class="text-sm text-gray-400">Pendapatan (Januari)</p>
                <h3 class="text-4xl font-bold gold-text mt-2">Rp 142jt</h3>
                <p class="text-xs text-yellow-600 mt-2">Target: Rp 200jt</p>
            </div>
        </div>
    </div>
</div>
@endsection