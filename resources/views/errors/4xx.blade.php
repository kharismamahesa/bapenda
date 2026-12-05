@extends('errors.layout')

@section('title', 'Terjadi Kesalahan')
@section('code', '4xx')
@section('heading', 'Permintaan Tidak Dapat Diproses')

@section('icon')
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9" />
        <path d="M12 8v4" />
        <path d="M12 16h.01" />
    </svg>
@endsection

@section('message', 'Permintaan Anda tidak dapat kami proses. Silakan periksa kembali tindakan Anda atau kembali ke beranda.')

@section('hint', 'Jika masalah berlanjut, silakan hubungi administrator melalui bapenda@riau.go.id.')
