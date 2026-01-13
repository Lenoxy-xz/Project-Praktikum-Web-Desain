@extends('layouts.app')
@section('content')
<h2 class="text-3xl font-bold gold-text mb-6">Riwayat Pemesanan Anda</h2>
<div class="overflow-x-auto border gold-border rounded">
    <table class="w-full text-left">
        <thead class="bg-zinc-900 gold-text">
            <tr>
                <th class="p-4">Tanggal</th>
                <th class="p-4">Tipe Kamar</th>
                <th class="p-4">Total Pembayaran</th>
                <th class="p-4">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $item)
            <tr class="border-t border-zinc-800">
                <td class="p-4">{{ $item['tgl'] }}</td>
                <td class="p-4">{{ $item['kamar'] }}</td>
                <td class="p-4 font-bold text-white">{{ $item['total'] }}</td>
                <td class="p-4">
                    <span class="bg-green-900 text-green-300 px-3 py-1 rounded-full text-xs">
                        {{ $item['status'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection