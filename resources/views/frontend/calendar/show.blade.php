@extends('layouts.frontend')

@section('title', $exhibition->title)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('frontend.calendar.index') }}">Kalender</a></li>
            <li class="breadcrumb-item"><a href="{{ route('frontend.calendar.list') }}">Daftar Pameran</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $exhibition->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <!-- Exhibition Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="badge rounded-pill fs-6 mb-2" 
                                  style="background-color: {{ $exhibition->category_color }}">
                                {{ ucfirst($exhibition->category) }}
                            </span>
                            <span class="badge bg-{{ $exhibition->status == 'upcoming' ? 'warning' : 'success' }} fs-6 ms-2">
                                {{ $exhibition->status == 'upcoming' ? 'Akan Datang' : 'Berlangsung' }}
                            </span>
                        </div>
                        @if($exhibition->is_featured)
                        <span class="badge bg-warning text-dark fs-6">
                            <i class="bi bi-star-fill"></i> Unggulan
                        </span>
                        @endif
                    </div>
                    
                    <h1 class="display-6 fw-bold mb-3">{{ $exhibition->title }}</h1>
                    
                    <div class="mb-4">
                        <h4 class="text-primary">
                            <i class="bi bi-person-circle"></i> {{ $exhibition->artist_name }}
                        </h4>
                        @if($exhibition->artist_bio)
                        <p class="text-muted">{{ $exhibition->artist_bio }}</p>
                        @endif
                    </div>

                    <!-- Featured Image -->
                    @if($exhibition->featured_image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $exhibition->featured_image) }}" 
                             class="img-fluid rounded shadow-sm" 
                             alt="{{ $exhibition->title }}"
                             style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                    @endif

                    <!-- Description -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-card-text"></i> Deskripsi</h5>
                        <p class="lead">{{ $exhibition->description }}</p>
                    </div>

                    <!-- Additional Info -->
                    @if($exhibition->additional_info)
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> Informasi Tambahan</h5>
                            <p>{{ $exhibition->additional_info }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Related Exhibitions -->
            @if($relatedExhibitions->count() > 0)
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-calendar2-event"></i> Pameran Terkait</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($relatedExhibitions as $related)
                        <div class="col-md-6 mb-3">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <span class="badge rounded-pill mb-2" 
                                          style="background-color: {{ $exhibition->category_color }}">
                                        {{ ucfirst($related->category) }}
                                    </span>
                                    <h6 class="card-title">{{ $related->title }}</h6>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-person"></i> {{ $related->artist_name }}<br>
                                        <i class="bi bi-calendar"></i> {{ $related->date_range }}
                                    </p>
                                    <a href="{{ route('frontend.calendar.show', $related->id) }}" 
                                       class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Details Card -->
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-info-square"></i> Detail Pameran</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="bi bi-calendar"></i> Tanggal</h6>
                        <p class="mb-0">{{ $exhibition->date_range }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="bi bi-clock"></i> Waktu</h6>
                        <p class="mb-0">{{ $exhibition->time_range ?? '09:00 - 18:00' }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="bi bi-geo-alt"></i> Lokasi</h6>
                        <p class="mb-0">{{ $exhibition->location }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="bi bi-cash-coin"></i> Harga Tiket</h6>
                        <p class="fs-4 fw-bold text-success mb-0">
                            {{ $exhibition->ticket_price ? 'Rp ' . number_format($exhibition->ticket_price, 0, ',', '.') : 'Gratis' }}
                        </p>
                    </div>
                    
                    <!-- Capacity -->
                    @if($exhibition->capacity)
                    <div class="mb-4">
                        <h6 class="fw-bold"><i class="bi bi-people"></i> Kuota Peserta</h6>
                        <div class="d-flex justify-content-between mb-1">
                            <small>Tersedia</small>
                            <small>{{ $exhibition->registered_participants }} / {{ $exhibition->capacity }}</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" 
                                 role="progressbar" 
                                 style="width: {{ $exhibition->capacity_percentage }}%"
                                 aria-valuenow="{{ $exhibition->capacity_percentage }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <small class="text-muted">
                            @if($exhibition->registered_participants >= $exhibition->capacity)
                            <span class="text-danger">Kuota penuh</span>
                            @else
                            {{ $exhibition->capacity - $exhibition->registered_participants }} kursi tersisa
                            @endif
                        </small>
                    </div>
                    @endif
                    
                    <!-- Registration Button -->
                    <div class="d-grid gap-2">
                        @if($exhibition->status === 'upcoming' || $exhibition->status === 'ongoing')
                            @if($exhibition->capacity && $exhibition->registered_participants >= $exhibition->capacity)
                            <button class="btn btn-danger" disabled>
                                <i class="bi bi-x-circle"></i> Kuota Penuh
                            </button>
                            @else
                            <button class="btn btn-primary btn-lg" onclick="registerForEvent({{ $exhibition->id }})">
                                <i class="bi bi-ticket-perforated"></i> Daftar Sekarang
                            </button>
                            @endif
                        @else
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-calendar-x"></i> Pendaftaran Ditutup
                        </button>
                        @endif
                        
                        <button class="btn btn-outline-secondary" onclick="shareEvent()">
                            <i class="bi bi-share"></i> Bagikan
                        </button>
                        
                        <a href="{{ route('frontend.calendar.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-calendar"></i> Kembali ke Kalender
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function registerForEvent(eventId) {
    if(confirm('Apakah Anda yakin ingin mendaftar untuk pameran ini?')) {
        try {
            const response = await fetch(`/api/exhibitions/${eventId}/register`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            
            const data = await response.json();
            
            if(data.success) {
                alert('Pendaftaran berhasil!');
                location.reload();
            } else {
                alert('Pendaftaran gagal: ' + data.message);
            }
        } catch(error) {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        }
    }
}

function shareEvent() {
    const url = window.location.href;
    const title = '{{ $exhibition->title }}';
    
    if(navigator.share) {
        navigator.share({
            title: title,
            text: 'Lihat pameran seni menarik ini!',
            url: url
        });
    } else {
        navigator.clipboard.writeText(url)
            .then(() => alert('Link berhasil disalin ke clipboard!'))
            .catch(() => prompt('Salin link berikut:', url));
    }
}
</script>
@endpush