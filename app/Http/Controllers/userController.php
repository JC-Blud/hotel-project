<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // (Request $request) : class yg digunakan untuk mengambil value request form get/post
        //validasi
        $request->validate([
            //name input => validasi
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            //email
            'email' => 'required|email:dns',
            'password' => 'required|min:8'
        ],[
            //custom tulisan error
            'first_name.required' => 'Nama depan HARUS and WAJIB hukumnya buat diisi',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang HARUS and WAJIB hukumnya buat diisi',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email HARUS and WAJIB hukumnya buat diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password HARUS and WAJIB hukumnya buat diisi',
            'password.min' => 'Password harus diisi minimal 8 karakter',
        ]);
        //name_input.validasi => 'pesan error'

        //proses kirim data
        //create() : membuat data baru
        // 'column' => $request->name_input
        $createUser = User::create([
            // . concat
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            // Hash : enkripsi data agar yg tersimpan di DB karakter acak, untuk menghindari kebocoran data password
            'password' => Hash::make($request->password),
            // role diisi langsung dengan user, agar tdk mengakses admin
            'role' => 'user'
        ]);

        //menentukan perpindahan alamat
        if ($createUser) {
            // redirect() : memindahkan halaman, route() : memanggilname route, with () mengirimkan session data, biasanya untuk nontifikasi
            return redirect()->route('login')->with('ok', 'Yeeeeeeyyyyyyyyyyyy kamu berhasil membuat akun ! Silahkan login :D');
        } else {
            //back() : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal membuat akun, silahkan coba lagi tahun depan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
