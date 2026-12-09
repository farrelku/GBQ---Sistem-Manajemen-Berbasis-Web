<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;

class TagihanSiswaController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with('mahasiswa')
            ->whereHas('mahasiswa', function ($query) {
                $query->where('id_user', Auth::id());
            })
            ->orderBy('idTagihan', 'desc')
            ->paginate(10);

        return view('siswa.tagihan.index', compact('tagihan'));
    }
}