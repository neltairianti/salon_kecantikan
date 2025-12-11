@extends('layout')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-8 shadow-xl rounded-2xl">

    <h2 class="text-2xl font-bold text-pink-600 mb-6 text-center">
        Tambah Produk Baru
    </h2>

    <form action="{{ route('produk.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        {{-- NAMA PRODUK --}}
        <label class="block mb-2 font-semibold text-pink-700">Nama Produk</label>
        <input type="text" name="nama"
            class="w-full p-3 border rounded-lg mb-4 focus:ring-2 ring-pink-300">

        {{-- KATEGORI --}}
        <label class="block mb-2 font-semibold text-pink-700">Kategori</label>
        <input type="text" name="kategori"
            class="w-full p-3 border rounded-lg mb-4 focus:ring-2 ring-pink-300">

        {{-- HARGA --}}
        <label class="block mb-2 font-semibold text-pink-700">Harga</label>
        <input type="number" name="harga"
            class="w-full p-3 border rounded-lg mb-4 focus:ring-2 ring-pink-300">

        {{-- STOK --}}
        <label class="block mb-2 font-semibold text-pink-700">Stok</label>
        <input type="number" name="stok"
            class="w-full p-3 border rounded-lg mb-6 focus:ring-2 ring-pink-300">

        {{-- FOTO PRODUK --}}
        <label class="block mb-2 font-semibold text-pink-700">Foto Produk</label>
        <input type="file" name="foto"
            class="w-full p-3 border rounded-lg mb-6 bg-white focus:ring-2 ring-pink-300">

        <button type="submit"
            class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-lg shadow-lg transition">
            Simpan Produk
        </button>

        <a href="{{ route('produk.index') }}"
            class="block text-center mt-4 text-pink-500 hover:underline">
            Kembali
        </a>
    </form>

</div>
@endsection
