@extends('layout')

@section('content')
<style>
    body {
        background-image: url('/img/bg-pattern.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    /* Glass effect */
    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    /* Pastel Salmon */
    .header-bg {
        background: linear-gradient(to right, #FFB6A9, #FFC7BF);
    }

    .btn-salmon {
        background-color: #FFB6A9;
    }
    .btn-salmon:hover {
        background-color: #FF9F92;
    }
</style>

<div class="min-h-screen p-10">
    <div class="max-w-5xl mx-auto glass-card p-10 rounded-3xl shadow-2xl border border-white/40">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-4xl font-extrabold text-[#FF8C7A] tracking-wide drop-shadow">
                Daftar Produk
            </h1>

            {{-- Tombol Tambah Produk --}}
            <a href="{{ route('produk.create') }}"
                class="btn-salmon text-white px-6 py-3 rounded-xl shadow-lg text-lg font-semibold transition transform hover:scale-105">
                + Tambah Produk
            </a>
        </div>

        {{-- Tabel --}}
        <div class="overflow-hidden rounded-2xl shadow-lg">
            <table class="w-full text-left">
                <thead>
                    <tr class="header-bg text-[#B85C56] text-lg font-semibold">
                        <th class="p-4">Foto</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white/60 backdrop-blur">
                    @foreach($produk as $item)
                    <tr class="border-b border-pink-200 hover:bg-pink-50 transition">

                        {{-- Foto --}}
                        <td class="p-4">
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                     class="w-16 h-16 rounded-xl object-cover shadow-md ring-2 ring-pink-300">
                            @else
                                <span class="text-gray-400 italic">Tidak ada</span>
                            @endif
                        </td>

                        {{-- Nama --}}
                        <td class="p-4 text-lg">{{ $item->nama }}</td>

                        {{-- Kategori --}}
                        <td class="p-4 text-lg">{{ $item->kategori }}</td>

                        {{-- Harga --}}
                        <td class="p-4 text-lg font-semibold text-pink-700">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        {{-- Stok --}}
                        <td class="p-4 text-lg">{{ $item->stok }}</td>

                        {{-- Aksi --}}
                        <td class="p-4 text-center">
                            <a href="{{ route('produk.edit', $item->id) }}"
                                class="text-blue-600 hover:text-blue-800 font-semibold hover:underline mr-2">
                                Edit
                            </a>

                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST"
                                class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-800 font-semibold hover:underline"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
