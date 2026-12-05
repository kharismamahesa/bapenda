@extends('errors.layout')

@section('title', 'Permintaan Tidak Valid')
@section('code', '400')
@section('heading', 'Permintaan Tidak Valid')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9" />
        <path d="M12 8v4" />
        <path d="M12 16h.01" />
    </svg>
@endsection

@section('message', 'Permintaan yang Anda kirim tidak dapat diproses karena formatnya tidak sesuai. Silakan periksa kembali data yang Anda masukkan.')

@section('hint', 'Kembali ke halaman sebelumnya, lalu ulangi permintaan Anda.')
