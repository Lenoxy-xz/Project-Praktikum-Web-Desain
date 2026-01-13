@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold gold-text">Kelola Kamar</h2>
    <button class="gold-bg text-black px-4 py-2 rounded font-bold">+ Tambah Kamar</button>
</div>
<table class="w-full border-collapse border gold-border">
    <thead class="gold-bg text-black">
        <tr>
            <th class="p-3 text-left">Nama Kamar</th>
            <th class="p-3 text-left">Harga</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rooms as $room)
        <tr class="border-b gold-border">
            <td class="p-3">{{ $room['nama'] }}</td>
            <td class="p-3">{{ $room['harga'] }}</td>
            <td class="p-3">{{ $room['status'] }}</td>
            <td class="p-3 text-center">
                <button class="text-blue-400 mr-2">Edit</button>
                <button class="text-red-500">Hapus</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection