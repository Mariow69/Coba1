<nav class="navbar navbar-expand-lg navbar-sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('recipes.index') }}">
        <i class="bi bi-book-half"></i> KATALOGIA
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('recipes.index') ? 'active' : '' }}" href="{{ route('recipes.index') }}">Semua Resep</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('recipes.favorites') ? 'active' : '' }}" href="{{ route('recipes.favorites') }}">Resep Favorit</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-primary text-white ms-lg-2" href="{{ route('recipes.create') }}"><i class="bi bi-plus-circle-fill"></i> Tambah Resep</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
