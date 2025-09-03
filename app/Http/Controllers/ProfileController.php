<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $detail = null;

        switch ($user->role) {
            case 'user':
                // Ambil detail pasien berdasarkan user_id
                $detail = Pasien::where('user_id', $user->id)->first();
                break;

            case 'dokter':
                // Ambil detail dokter berdasarkan user_id
                $detail = Dokter::where('user_id', $user->id)->first();
                break;

            default:
                $detail = null;
                break;
        }

        return view('profile.index', [
            'user' => $user,
            'detail' => $detail,
        ]);
    }
}
