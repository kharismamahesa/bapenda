@extends('errors.layout')

@section('title', 'Perlu Autentikasi')
@section('code', '401')
@section('heading', 'Perlu Masuk Terlebih Dahulu')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="8" r="4" />
        <path d="M4 21a8 8 0 0 1 16 0" />
    </svg>
@endsection

@section('message', 'Halaman ini hanya dapat diakses setelah Anda masuk. Silakan login menggunakan akun yang terdaftar.')

@section('actions')
    <div class="actions">
        <a class="btn btn-primary" href="{{ url('/login') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                <path d="M10 17l5-5-5-5" />
                <path d="M15 12H3" />
            </svg>
            Masuk
        </a>
        <a class="btn btn-ghost" href="{{ url('/') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M3 9.5 12 3l9 6.5" />
                <path d="M5 10v10h14V10" />
                <path d="M9 20v-6h6v6" />
            </svg>
            Kembali ke Beranda
        </a>
    </div>
@endsection

@section('hint', 'Belum memiliki akun? Hubungi administrator untuk mendapatkan akses.')
