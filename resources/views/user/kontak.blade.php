@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<div class="container py-5">

    <h1 class="text-center text-success mb-4">
        Hubungi Kami
    </h1>

    <div class="row">

        <div class="col-md-6">

            <h4>Informasi Kontak</h4>

            <p><strong>Email:</strong> herbalcare@gmail.com</p>
            <p><strong>WhatsApp:</strong> 0812-3456-7890</p>
            <p><strong>Alamat:</strong> Surabaya, Jawa Timur</p>

        </div>

        <div class="col-md-6">

            <form>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Pesan</label>
                    <textarea class="form-control" rows="4"></textarea>
                </div>

                <button class="btn btn-success">
                    Kirim Pesan
                </button>

            </form>

        </div>

    </div>

</div>
