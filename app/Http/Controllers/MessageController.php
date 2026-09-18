<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Message;
use Illuminate\Support\Facades\Auth; 

class MessageController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('home'); 
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_tamu' => 'required|string', 
            'pesan' => 'required|string',
        ]);

        Message::create([
            'user_id' => Auth::id(), 
            'nama_tamu' => $request->nama_tamu,
            'pesan' => $request->pesan,
        ]);

        return redirect()->route('home')->with('success', 'Pesan berhasil dikirim!'); 
    }
}