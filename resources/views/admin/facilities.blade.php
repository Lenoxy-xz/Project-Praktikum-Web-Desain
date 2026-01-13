@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row gap-10">
    
    <aside class="w-full md:w-64 space-y-2">
        <div class="p-4 border gold-border rounded bg-zinc-900 mb-6">
            <p class="text-gray-400 text-xs uppercase tracking-widest">Login Sebagai</p>
            <p class="gold-text font-bold">Administrator</p>
        </div>
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-zinc-800 text-gray-300">Dashboard</a>
            <a href="{{ route('admin.rooms') }}" class="block px-4 py-2 rounded hover:bg-zinc-800 text-gray-300">Kelola Kamar</a>
            <a href="{{ route('admin.facilities') }}" class="block px-4 py-2 rounded bg-yellow-600 text-black font-bold">Kelola Fasilitas</a>
            <a href="{{ route('admin.transactions') }}" class="block px-4 py-2 rounded hover:bg-zinc-800 text-gray-300">Data Pemesanan</a>
            <hr class="my-4 border-zinc-800">
            <a href="{{ route('home') }}" class="block px-4 py-2 rounded text-red-400 hover:bg-red-900/20">Keluar</a>
        </nav>
    </aside>

    <div class="flex-1">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-serif font-bold gold-shine">Kelola Fasilitas</h1>
                <p class="text-gray-400 mt-1">Tambahkan atau edit fasilitas yang tampil di halaman konsumen.</p>
            </div>
            <button class="gold-bg text-black px-6 py-2 rounded-full font-bold shadow-lg hover:scale-105 transition-transform">
                + Tambah Fasilitas Baru
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach($facilities as $index => $facility)
            <div class="group border gold-border p-6 rounded-xl bg-zinc-900 hover:bg-zinc-800 transition relative overflow-hidden">
                <div class="absolute -right-4 -bottom-4 text-6xl text-white/5 font-bold italic">
                    {{ $index + 1 }}
                </div>
                
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-bold gold-text mb-2">{{ $facility }}</h3>
                        <p class="text-sm text-gray-400">Status: <span class="text-green-500">Aktif</span></p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button class="text-xs bg-zinc-800 border border-blue-500 text-blue-400 px-3 py-1 rounded hover:bg-blue-500 hover:text-white transition">Edit</button>
                        <button class="text-xs bg-zinc-800 border border-red-500 text-red-400 px-3 py-1 rounded hover:bg-red-500 hover:text-white transition">Hapus</button>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-zinc-800 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span>
                    <span class="text-[10px] uppercase text-gray-500">Tampil di halaman utama</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 p-4 bg-yellow-900/10 border border-yellow-900/30 rounded-lg">
            <p class="text-xs text-yellow-600 leading-relaxed">
                <strong>Catatan Keamanan:</strong> Perubahan pada data fasilitas memerlukan hak akses super-admin. 
                Setiap aksi Hapus akan dicatat dalam sistem log untuk menghindari penyalahgunaan data.
            </p>
        </div>
    </div>
</div>
@endsection