@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto mt-20 border gold-border p-8 rounded bg-zinc-900">
    <h2 class="text-2xl font-bold gold-text mb-6 text-center">LOGIN ADMIN</h2>
    <form action="{{ route('admin.dashboard') }}" method="GET">
        <div class="mb-4">
            <label class="block mb-2">Username</label>
            <input type="text" class="w-full bg-black border gold-border p-2 rounded focus:outline-none" placeholder="admin_noxy">
        </div>
        <div class="mb-6">
            <label class="block mb-2">Password</label>
            <input type="password" class="w-full bg-black border gold-border p-2 rounded focus:outline-none" placeholder="******">
        </div>
        <button type="submit" class="w-full gold-bg text-black font-bold py-2 rounded hover:bg-yellow-600 transition">MASUK</button>
    </form>
</div>
@endsection