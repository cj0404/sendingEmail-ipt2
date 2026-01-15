@extends('layout')

@section('title', 'Flower Catalog - Bloom & Petals')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">
            <i class="fas fa-leaf text-success"></i> Our Flower Collection
        </h1>
        <p class="lead text-muted">Discover the beauty of nature with our premium flower selection</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @foreach($flowers as $flower)
        <div class="col-md-6 col-lg-4">
            <div class="card flower-card h-100">
                <div class="flower-image">
                    🌸
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $flower['name'] }}</h5>
                    <p class="text-muted small fst-italic mb-2">{{ $flower['scientific_name'] }}</p>
                    <p class="card-text">{{ Str::limit($flower['description'], 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="h4 text-primary mb-0">${{ number_format($flower['price'], 2) }}</span>
                        <span class="badge bg-success">{{ $flower['availability'] }}</span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('flowers.show', $flower['id']) }}" class="btn btn-primary">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection