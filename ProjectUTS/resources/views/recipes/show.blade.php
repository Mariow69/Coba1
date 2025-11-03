@extends('layouts.app')

@section('title', $recipe->title)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning text-black text-center py-3">
                    <h1 class="mb-0">{{ $recipe->title }}</h1>
                </div>
                <!-- Ubah cara menampilkan gambar -->
                <img src="{{ $recipe->image ? asset('storage/recipes/' . $recipe->image) : 'https://placehold.co/800x600/EAEAEA/31343C?text=Detail+Resep' }}"
                    class="card-img-top" alt="{{ $recipe->title }}" style="height : 500px; width : 100%; object-fit: cover;">
                <div class="card-body p-4 p-md-5">
                    <p class="lead">{{ $recipe->description }}</p>
                    <hr>

                    <div class="row">
                        <div class="col-md-5">
                            <h3 class="mb-3">Bahan-bahan</h3>
                            <div class="p-3 bg-light rounded">
                                {!! nl2br(e($recipe->ingredients)) !!}
                            </div>
                        </div>
                        <div class="col-md-7 mt-4 mt-md-0">
                            <h3 class="mb-3">Langkah-langkah</h3>
                            <div class="p-3">
                                {!! nl2br(e($recipe->instructions)) !!}
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex gap-2 mb-2 mb-md-0">
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-primary"><i
                                    class="bi bi-pencil-square"></i> Edit</a>
                            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus resep ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"><i class="bi bi-trash-fill"></i>
                                    Hapus</button>
                            </form>
                        </div>
                        <form action="{{ route('recipes.toggleFavorite', $recipe) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger d-flex align-items-center">
                                <i class="bi {{ $recipe->is_favorite ? 'bi-heart-fill' : 'bi-heart' }} me-2"></i>
                                {{ $recipe->is_favorite ? 'Hapus dari Favorit' : 'Tambah ke Favorit' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
