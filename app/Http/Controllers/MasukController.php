<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class MasukController extends Controller
{
    public function tampilkanForm()
    {
        return view('auth.masuk', ['judulHalaman' => 'Masuk']);
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'nama_pengguna' => 'required',
            'password' => 'required',
        ], [
            'nama_pengguna.required' => 'Username harus diisi.',
            'password.required' => 'Kata sandi harus diisi.',
        ]);

        $kolom = str_contains($data['nama_pengguna'], '@') ? 'email' : 'nama_pengguna';

        if (Auth::attempt([$kolom => $data['nama_pengguna'], 'password' => $data['password']])) {
            $request->session()->regenerate();
            Alert::success('Berhasil', 'Selamat datang, ' . Auth::user()->name);

            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['nama_pengguna' => 'Username atau kata sandi salah.'])
            ->onlyInput('nama_pengguna');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
