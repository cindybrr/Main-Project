@extends('layouts.app')

@section('title', 'Pengaturan - Asset Management')
@section('page-title', 'Pengaturan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cog"></i> Pengaturan Aplikasi</h3>
    </div>

    <table class="table" style="width:100%; border-collapse:collapse;">
        <tbody>
            <tr style="border-bottom:1px solid var(--border-color);">
                <td style="padding:14px 10px; font-weight:600; width:240px;">Nama Aplikasi</td>
                <td style="padding:14px 10px;">{{ config('app.name') }}</td>
            </tr>
            <tr style="border-bottom:1px solid var(--border-color);">
                <td style="padding:14px 10px; font-weight:600;">Environment</td>
                <td style="padding:14px 10px;">{{ app()->environment() }}</td>
            </tr>
            <tr style="border-bottom:1px solid var(--border-color);">
                <td style="padding:14px 10px; font-weight:600;">Timezone</td>
                <td style="padding:14px 10px;">{{ config('app.timezone') }}</td>
            </tr>
            <tr style="border-bottom:1px solid var(--border-color);">
                <td style="padding:14px 10px; font-weight:600;">Locale</td>
                <td style="padding:14px 10px;">{{ config('app.locale') }}</td>
            </tr>
            <tr>
                <td style="padding:14px 10px; font-weight:600;">Versi Laravel</td>
                <td style="padding:14px 10px;">{{ app()->version() }}</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    Halaman ini menampilkan konfigurasi dasar aplikasi. Pengaturan lanjutan dapat ditambahkan sesuai kebutuhan.
</div>
@endsection
