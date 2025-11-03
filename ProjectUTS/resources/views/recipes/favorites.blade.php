@extends('layouts.app')

@section('title', 'Resep Favorit Saya')

@section('content')
    <div class="text-center mb-5">
        <h1>Resep Favorit Anda</h1>
        <p class="lead">Kumpulan resep pilihan yang Anda simpan.</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($recipes as $recipe)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $recipe->image ? asset('storage/recipes/' . $recipe->image) : 'https://placehold.co/600x400/EEE/31343C?text=Resep' }}"
                        class="card-img-top" alt="{{ $recipe->title }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $recipe->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($recipe->description, 100) }}</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-warning">Lihat Resep</a>
                            <form action="{{ route('recipes.toggleFavorite', $recipe) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-link text-danger p-0 fs-4">
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Anda belum memiliki resep favorit. Tandai resep yang Anda suka dengan ikon hati!
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center mt-5">
        {{ $recipes->links() }}
    </div>
@endsection
