@extends('errors.layout')

@section('title', 'Akses Ditolak')
@section('code', '403')
@section('heading', 'Akses Ditolak')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <rect x="4" y="10" width="16" height="10" rx="2" />
        <path d="M8 10V7a4 4 0 0 1 8 0v3" />
        <path d="M12 14v2" />
    </svg>
@endsection

@section('message', 'Anda tidak memiliki izin untuk mengakses halaman ini. Silakan masuk menggunakan akun yang memiliki hak akses sesuai.')

@section('hint', 'Merasa ini sebuah kesalahan? Hubungi administrator sistem untuk peninjauan hak akses.')
