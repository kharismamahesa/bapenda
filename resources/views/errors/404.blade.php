@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')
@section('code', '404')
@section('heading', 'Halaman Tidak Ditemukan')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <circle cx="11" cy="11" r="7" />
        <path d="m20 20-3.5-3.5" />
        <path d="M8 11h6" />
    </svg>
@endsection

@section('message', 'Halaman yang Anda cari tidak tersedia atau mungkin sudah dipindahkan. Periksa kembali alamat URL atau gunakan menu navigasi di beranda.')

@section('hint', 'Jika Anda yakin alamat ini benar, silakan hubungi administrator melalui bapenda@riau.go.id.')
