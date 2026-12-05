@extends('errors.layout')

@section('title', 'Kesalahan Server')
@section('code', '500')
@section('heading', 'Terjadi Kesalahan Server')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <path d="M12 9v4" />
        <path d="M12 17h.01" />
        <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
    </svg>
@endsection

@section('message', 'Maaf, terjadi kesalahan pada server kami. Tim teknis telah menerima laporan dan akan segera menindaklanjutinya. Silakan coba beberapa saat lagi.')

@section('hint', 'Jika masalah berlanjut, silakan hubungi administrator melalui bapenda@riau.go.id.')
