@extends('errors.layout')

@section('title', 'Sesi Halaman Kedaluwarsa')
@section('code', '419')
@section('heading', 'Halaman Kedaluwarsa')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9" />
        <path d="M12 7v5l3 2" />
    </svg>
@endsection

@section('message', 'Sesi Anda telah berakhir karena halaman dibiarkan terlalu lama. Untuk alasan keamanan, silakan muat ulang halaman lalu coba kembali.')

@section('actions')
    <div class="actions">
        <a class="btn btn-primary" href="{{ url()->current() }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                <path d="M21 3v6h-6" />
            </svg>
            Muat Ulang Halaman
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

@section('hint', 'Pastikan cookie dan JavaScript aktif di browser Anda, lalu coba kirim ulang formulir.')
