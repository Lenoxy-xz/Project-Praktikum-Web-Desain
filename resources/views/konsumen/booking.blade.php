@extends('layouts.app')
@section('content')
<h2 class="text-3xl font-bold gold-text mb-6">Formulir Pemesanan</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-10">
    <form class="space-y-4 bg-zinc-900 p-6 rounded border gold-border">
        @csrf
        <div>
            <label>Pilih Kamar</label>
            <select class="w-full bg-black border gold-border p-2 rounded">
                <option>Deluxe Gold - Rp 2.500.000</option>
                <option>Executive Onyx - Rp 1.800.000</option>
            </select>
        </div>
        <div>
            <label>Tanggal Check-in</label>
            <input type="date" class="w-full bg-black border gold-border p-2 rounded text-white">
        </div>
        <div>
            <label>Jumlah Malam</label>
            <input type="number" class="w-full bg-black border gold-border p-2 rounded" placeholder="1">
        </div>
        <button type="button" onclick="alert('Pesanan Berhasil!')" class="w-full gold-bg text-black font-bold py-2 rounded">Konfirmasi Pemesanan</button>
    </form>

    <div class="border gold-border p-6 rounded">
        <h3 class="gold-text font-bold mb-4">Kenapa Memilih Noxy Hotel?</h3>
        <ul class="space-y-2 text-gray-300">
            <li>✓ Layanan Butler 24 Jam</li>
            <li>✓ Sarapan Buffet Internasional</li>
            <li>✓ Akses VIP Lounge</li>
            <li>✓ Kebersihan Terjamin</li>
        </ul>
    </div>
</div>
@endsection