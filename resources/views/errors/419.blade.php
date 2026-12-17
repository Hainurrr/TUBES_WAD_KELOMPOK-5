@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Halaman Kedaluwarsa')
@section('code_tone', 'tc-err-tone-amber')
@section('headline', 'Sesi formulir telah berakhir.')
@section('message', 'Halaman ini dibiarkan terbuka terlalu lama atau token keamanan sudah kedaluwarsa. Muat ulang halaman untuk mendapatkan sesi baru lalu kirim ulang formulir.')
@section('status_label', 'Sesi Kedaluwarsa')
@section('status_note', 'Token keamanan CSRF perlu diperbarui sebelum melanjutkan permintaan.')

@section('code_icon')
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="9" />
    <path d="M12 7v5l3 2" />
</svg>
@endsection

@section('recovery')
    <div class="tc-err-actions">
        <button type="button" class="tc-err-btn tc-err-btn-primary" onclick="window.location.reload()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                <path d="M21 3v6h-6" />
            </svg>
            Muat Ulang Halaman
        </button>
        <a href="{{ url('/login') }}" class="tc-err-btn tc-err-btn-ghost">Masuk ke Akun</a>
        <a href="{{ url('/') }}" class="tc-err-btn tc-err-btn-ghost">Kembali ke Beranda</a>
    </div>
    <p class="tc-err-dock-meta">Pastikan cookie browser aktif agar sesi login dan formulir tetap tersimpan.</p>
@endsection

@section('helper_tile')
    <aside class="tc-err-tile tc-err-helper-slate">
        <div>
            <h2 class="tc-err-helper-title">Pembaruan Token Keamanan</h2>
            <p class="tc-err-helper-copy">
                Untuk menjaga keamanan akun dan transaksi, formulir pada TelyuCan memvalidasi sesi aktif secara berkala.
            </p>
        </div>
        <span class="tc-err-status-pill">
            <span class="tc-err-dot" style="background-color: #F59E0B;"></span>
            Proteksi Sesi
        </span>
    </aside>
@endsection
