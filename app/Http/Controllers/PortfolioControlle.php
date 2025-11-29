<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioControlle extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'message' => 'required|min:10'
        ]);

        // Di sini Anda bisa simpan ke database atau kirim email
        // Untuk contoh ini, kita redirect dengan pesan sukses
        
        return redirect()->route('contact')->with('success', 'Pesan Anda berhasil dikirim!');
    }
}