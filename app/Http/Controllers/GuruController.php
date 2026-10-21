<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $guru = Guru::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('mataPelajaran', 'like', '%' . $search . '%')
                      ->orWhere('noTelepon', 'like', '%' . $search . '%')
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('nama', 'like', '%' . $search . '%')
                                    ->orWhere('email', 'like', '%' . $search . '%');
                      });
                });
            })
            ->orderBy('idGuru', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.guru', compact('guru'));
    }
}