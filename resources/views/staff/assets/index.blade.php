@extends('layouts.app')

@section('title', 'Manajemen Aset')
@section('page-title', 'Manajemen Aset')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <h3 class="card-title">
            <i class="fas fa-box"></i> Daftar Aset
        </h3>

        <a href="{{ route('staff.assets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Aset
        </a>
    </div>

    <div class="card-body">
        @if($assets->count() === 0)
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                Belum ada data aset.
            </div>
        @else
            <div style="overflow-x:auto;">
                <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse: collapse;">
                    <thead style="background:var(--bg-card);">
                        <tr>
                            <th>#</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Tanggal Perolehan</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assets as $index => $asset)
                            <tr style="border-bottom:1px solid var(--pink-100);">
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $asset->asset_code }}</strong></td>
                                <td>{{ $asset->name }}</td>
                                <td>{{ $asset->category->name ?? '-' }}</td>
                                <td>
                                    @if($asset->condition === 'good')
                                        <span class="btn btn-success btn-sm">Baik</span>
                                    @elseif($asset->condition === 'damaged')
                                        <span class="btn btn-warning btn-sm">Rusak</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Tidak Layak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($asset->status === 'active')
                                        <span class="btn btn-success btn-sm">Aktif</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Nonaktif</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($asset->purchase_date)->format('d M Y') }}</td>
                                <td style="text-align:center;">
                                    <a href="{{ route('staff.assets.show', $asset->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('staff.assets.edit', $asset->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('staff.assets.destroy', $asset->id) }}" 
                                          method="POST" 
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
