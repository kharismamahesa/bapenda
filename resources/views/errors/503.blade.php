@extends('errors.layout')

@section('title', 'Layanan Dalam Perawatan')
@section('code', '503')
@section('heading', 'Layanan Sedang Dalam Perawatan')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.3 2.3-2.4-2.4 2.3-2.3Z" />
    </svg>
@endsection

@section('message', 'Website sedang dalam proses pemeliharaan untuk meningkatkan layanan. Kami akan segera kembali. Terima kasih atas kesabaran Anda.')

@section('hint', 'Silakan kunjungi kembali beberapa saat lagi.')
