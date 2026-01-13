<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() { 
        return view('admin.dashboard'); 
    }
    
    public function manageRooms() {
        // Data Kamar (Simulasi)
        $rooms = [
            ['nama' => 'Deluxe Gold Suite', 'harga' => 'Rp 2.500.000', 'status' => 'Tersedia'],
            ['nama' => 'Executive Onyx Room', 'harga' => 'Rp 1.800.000', 'status' => 'Penuh'],
            ['nama' => 'Noxy Royal King', 'harga' => 'Rp 4.500.000', 'status' => 'Tersedia'],
        ];
        return view('admin.rooms', compact('rooms'));
    }

    public function manageFacilities() {
        // Data Fasilitas (Simulasi)
        $facilities = [
            'Kolam Renang Infinity', 
            'Royal Spa & Sauna', 
            'Lounge & Bar Eksklusif', 
            'Pusat Kebugaran (Gym)'
        ];
        return view('admin.facilities', compact('facilities'));
    }

    public function transactions() {
        // Data Transaksi (Simulasi)
        $orders = [
            ['id' => 'NX-777', 'nama' => 'Rizky Pratama', 'kamar' => 'Deluxe Gold', 'status' => 'Lunas', 'total' => 'Rp 2.500.000'],
            ['id' => 'NX-888', 'nama' => 'Siti Aisyah', 'kamar' => 'Executive Onyx', 'status' => 'Menunggu Pembayaran', 'total' => 'Rp 1.800.000'],
        ];
        return view('admin.transactions', compact('orders'));
    }
}