@extends('layouts.app')

@section('title', isset($recipe) ? 'Edit Resep' : 'Tambah Resep Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3>{{ isset($recipe) ? 'Edit Resep' : 'Form Tambah Resep Baru' }}</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- PENTING: Tambahkan enctype untuk upload file -->
                    <form action="{{ isset($recipe) ? route('recipes.update', $recipe) : route('recipes.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($recipe))
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="title" class="form-label">Nama Resep</label>
                            <input type="text" class="form-control" id="title" name="title"
                                value="{{ old('title', $recipe->title ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Gambar Resep</label>
                            <input class="form-control" type="file" id="image" name="image">
                            @if (isset($recipe) && $recipe->image)
                                <div class="mt-2">
                                    <small>Gambar saat ini:</small><br>
                                    <img src="{{ asset('storage/recipes/' . $recipe->image) }}" alt="{{ $recipe->title }}"
                                        width="150">
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $recipe->description ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="ingredients" class="form-label">Bahan-bahan</label>
                            <textarea class="form-control" id="ingredients" name="ingredients" rows="5" required
                                placeholder="Tulis setiap bahan di baris baru">{{ old('ingredients', $recipe->ingredients ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="instructions" class="form-label">Langkah-langkah Memasak</label>
                            <textarea class="form-control" id="instructions" name="instructions" rows="7" required
                                placeholder="Tulis setiap langkah di baris baru">{{ old('instructions', $recipe->instructions ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('recipes.index') }}" class="btn btn-secondary text-white me-2">Batal</a>
                            <button type="submit"
                                class="btn btn-primary text-white">{{ isset($recipe) ? 'Simpan Perubahan' : 'Tambah Resep' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
