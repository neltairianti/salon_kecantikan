@extends('layout')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-pink-50 p-8 shadow-xl rounded-2xl border border-pink-100">

    <h2 class="text-3xl font-bold text-pink-600 mb-6 text-center">
        ✨ Edit Produk
    </h2>

    <form action="{{ route('produk.update', $produk->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <label class="block mb-2 font-semibold text-pink-700">Nama Produk</label>
        <input type="text" name="nama" value="{{ $produk->nama }}"
            class="w-full p-3 border border-pink-200 bg-white rounded-lg mb-4 focus:ring-2 ring-pink-300">

        {{-- Kategori --}}
        <label class="block mb-2 font-semibold text-pink-700">Kategori</label>
        <input type="text" name="kategori" value="{{ $produk->kategori }}"
            class="w-full p-3 border border-pink-200 bg-white rounded-lg mb-4 focus:ring-2 ring-pink-300">

        {{-- Harga --}}
        <label class="block mb-2 font-semibold text-pink-700">Harga</label>
        <input type="number" name="harga" value="{{ $produk->harga }}"
            class="w-full p-3 border border-pink-200 bg-white rounded-lg mb-4 focus:ring-2 ring-pink-300">

        {{-- Stok --}}
        <label class="block mb-2 font-semibold text-pink-700">Stok</label>
        <input type="number" name="stok" value="{{ $produk->stok }}"
            class="w-full p-3 border border-pink-200 bg-white rounded-lg mb-6 focus:ring-2 ring-pink-300">

        {{-- Foto Produk --}}
        <label class="block mb-2 font-semibold text-pink-700">Foto Produk</label>

        {{-- Preview Foto Lama --}}
        @if ($produk->foto)
            <div class="mb-3">
                <p class="text-sm text-pink-600 mb-1">Foto saat ini:</p>
                <img src="{{ asset('storage/' . $produk->foto) }}"
                     class="w-32 rounded-lg shadow border border-pink-200">
            </div>
        @endif

        <input type="file" name="foto"
            class="w-full p-3 border border-pink-200 bg-white rounded-lg mb-6 focus:ring-2 ring-pink-300">

        <button type="submit"
            class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-lg shadow-lg transition font-semibold">
            Update Produk
        </button>

        <a href="{{ route('produk.index') }}"
            class="block text-center mt-4 text-pink-500 hover:underline font-medium">
            Kembali
        </a>
    </form>

</div>
@endsection
