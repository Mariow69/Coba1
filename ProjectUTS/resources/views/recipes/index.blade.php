@extends('layouts.app')

@section('title', 'Semua Resep')

@section('content')
    <div class="text-center mb-5">
        <h1>Selamat Datang di Katalog Resep Digital</h1>
        <p class="lead">Temukan inspirasi masakan lezat untuk setiap hari.</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($recipes as $recipe)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <!-- Ubah cara menampilkan gambar -->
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
                                    <i class="bi {{ $recipe->is_favorite ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada resep yang ditambahkan. <a href="{{ route('recipes.create') }}">Jadilah yang pertama!</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center mt-5">
        {{ $recipes->links() }}
    </div>
@endsection
