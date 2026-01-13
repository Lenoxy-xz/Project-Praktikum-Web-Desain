<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KonsumenController extends Controller
{
    public function index() { 
        return view('konsumen.index'); 
    }

    public function rooms() { 
        return view('konsumen.rooms'); 
    }

    public function facilities() { 
        return view('konsumen.facilities'); 
    }

    public function booking() { 
        return view('konsumen.booking'); 
    }

    public function history() {
        // Data Riwayat (Simulasi)
        $history = [
            [
                'tgl' => '12 Januari 2026', 
                'kamar' => 'Deluxe Gold Suite', 
                'total' => 'Rp 2.500.000', 
                'status' => 'Selesai'
            ],
            [
                'tgl' => '20 Desember 2025', 
                'kamar' => 'Executive Onyx Room', 
                'total' => 'Rp 1.800.000', 
                'status' => 'Selesai'
            ]
        ];
        return view('konsumen.history', compact('history'));
    }
}