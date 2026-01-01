@extends('layouts.frontend')

@section('title', 'Daftar Pameran')

@section('content')
<div class="container py-4">
    <h1 class="display-5 fw-bold text-primary mb-4">
        <i class="bi bi-list-ul"></i> Daftar Pameran
    </h1>
    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" class="form-control" placeholder="Cari pameran..." id="searchInput">
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <option value="lukisan">Lukisan</option>
                        <option value="patung">Patung</option>
                        <option value="fotografi">Fotografi</option>
                        <option value="digital">Digital Art</option>
                        <option value="instalasi">Instalasi</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row" id="exhibitionsList">
        @forelse($exhibitions as $exhibition)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="badge bg-primary mb-2">{{ ucfirst($exhibition->category) }}</span>
                    <h5 class="card-title">{{ $exhibition->title }}</h5>
                    <p class="card-text text-muted">
                        <i class="bi bi-person"></i> {{ $exhibition->artist_name }}
                    </p>
                    <p class="card-text">
                        <i class="bi bi-calendar"></i> {{ $exhibition->date_range }}<br>
                        <i class="bi bi-geo-alt"></i> {{ $exhibition->location }}
                    </p>
                    <a href="{{ route('frontend.calendar.show', $exhibition->id) }}" 
                       class="btn btn-primary w-100">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="bi bi-calendar-x"></i> Belum ada pameran yang tersedia.
            </div>
        </div>
        @endforelse
    </div>
    
    @if($exhibitions->hasPages())
    <div class="mt-4">
        {{ $exhibitions->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    
    function filterExhibitions() {
        const searchTerm = searchInput.value.toLowerCase();
        const categoryValue = categoryFilter.value;
        
        // This is a simple client-side filter
        // In production, you might want to implement server-side filtering
        const exhibitionCards = document.querySelectorAll('.col-md-4.mb-4');
        
        exhibitionCards.forEach(card => {
            const title = card.querySelector('.card-title').textContent.toLowerCase();
            const category = card.querySelector('.badge').textContent.toLowerCase();
            
            const matchesSearch = title.includes(searchTerm);
            const matchesCategory = !categoryValue || 
                                   category.includes(categoryValue.toLowerCase());
            
            if (matchesSearch && matchesCategory) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    if (searchInput) searchInput.addEventListener('input', filterExhibitions);
    if (categoryFilter) categoryFilter.addEventListener('change', filterExhibitions);
});
</script>
@endpush