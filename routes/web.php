<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan halaman beranda.
     *
     * @return \Illuminate\View\View
     */
    public function beranda()
    {
        return view('user.beranda'); // Pastikan file view ini ada di resources/views/user/beranda.blade.php
    }

    /**
     * Menampilkan halaman produk.
     *
     * @return \Illuminate\View\View
     */
    public function produk()
    {
        return view('user.produk'); // Pastikan file view ini ada di resources/views/user/produk.blade.php
    }

    /**
     * Menampilkan halaman tentang.
     *
     * @return \Illuminate\View\View
     */
    public function tentang()
    {
        return view('user.tentang'); // Pastikan file view ini ada di resources/views/user/tentang.blade.php
    }

    /**
     * Menampilkan halaman testimoni.
     *
     * @return \Illuminate\View\View
     */
    public function testimoni()
    {
        return view('user.testimoni'); // Pastikan file view ini ada di resources/views/user/testimoni.blade.php
    }

    /**
     * Menampilkan halaman kontak.
     *
     * @return \Illuminate\View\View
     */
    public function kontak()
    {
        return view('user.kontak'); // Pastikan file view ini ada di resources/views/user/kontak.blade.php
    }
}