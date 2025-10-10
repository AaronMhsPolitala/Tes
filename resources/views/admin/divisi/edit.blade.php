@extends('layouts.admin')

@section('title', 'Edit Divisi')

@section('content')
    <h1>Edit Divisi</h1>

    <div class="form-container">
        <form action="{{ route('admin.divisi.update', $divisi) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama_divisi">Nama Divisi</label>
                <input type="text" id="nama_divisi" name="nama_divisi" value="{{ old('nama_divisi', $divisi->nama_divisi) }}" required>
                @error('nama_divisi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="6" required>{{ old('deskripsi', $divisi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="gambar_divisi">Gambar Divisi (Kosongkan jika tidak ingin diubah)</label>
                <input type="file" id="gambar_divisi" name="gambar_divisi" accept="image/*">
                @error('gambar_divisi')
                    <div class="error-message">{{ $message }}</div>
                @enderror
                <div style="margin-top:12px;">
                    <img src="{{ asset('storage/' . $divisi->gambar_divisi) }}" alt="Gambar saat ini" width="150">
                </div>
            </div>

            <button type="submit" class="btn-submit">Perbarui</button>
        </form>
    </div>
@endsection

@push('styles')
<style>
.form-container {background-color: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);}
.form-group {margin-bottom: 20px;}
.form-group label {display: block; margin-bottom: 8px; font-weight: 600; color: #4b5563;}
.form-group input[type="text"], .form-group textarea, .form-group input[type="file"] {width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px;}
.form-group .error-message {color: #ef4444; font-size: 0.875rem; margin-top: 6px;}
.btn-submit {background-color: #eab308; color: #fff; padding: 12px 20px; border: 0; border-radius: 8px; font-weight: 600; cursor: pointer;}
</style>
@endpush

@push('scripts')
<script>
    CKEDITOR.replace('deskripsi', { versionCheck: false });
</script>
@endpush
