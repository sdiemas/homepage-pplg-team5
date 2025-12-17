@extends('admin.layouts.app')
@section('title','Edit Kelas')

@section('content')
<div class="p-6 max-w-xl">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Kelas</h1>

    <div class="bg-white rounded-xl shadow-sm p-4">
        <form method="POST" action="{{ route('admin.kelas.update', $kelas->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input name="nama" value="{{ old('nama', $kelas->nama) }}"
                       class="form-control rounded-lg" required>
                @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-warning rounded-lg">Update</button>
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-light rounded-lg">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
