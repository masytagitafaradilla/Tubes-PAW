<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class DaftarController extends Controller
{
    public function tampilkanForm()
    {
        return view('auth.daftar');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:40',
            'nama_pengguna' => 'required|alpha_dash|unique:users,nama_pengguna',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'ktm' => 'required|file|mimes:png,pdf|max:2048',
        ], [
            'required' => ':Attribute harus diisi.',
            'unique' => ':Attribute sudah dipakai.',
            'alpha_dash' => 'Username tidak boleh memakai spasi atau simbol @.',
            'min' => 'Kata sandi minimal 6 karakter.',
            'mimes' => 'KTM harus PNG atau PDF.',
            'max' => ':Attribute terlalu besar.',
        ]);

        $berkas = $request->file('ktm');
        $berkas->store('ktm', 'local');

        $pengguna = new User;
        $pengguna->name = $request->nama;
        $pengguna->nama_pengguna = $request->nama_pengguna;
        $pengguna->email = $request->email;
        $pengguna->password = bcrypt($request->password);
        $pengguna->peran = 'anggota';
        $pengguna->status_verifikasi = 'menunggu';
        $pengguna->ktm_asli = $berkas->getClientOriginalName();
        $pengguna->ktm_acak = $berkas->hashName();
        $pengguna->save();

        Auth::login($pengguna);
        $request->session()->regenerate();
        Alert::success('Pendaftaran berhasil', 'Akunmu menunggu verifikasi admin.');

        return redirect()->route('home');
    }
}
