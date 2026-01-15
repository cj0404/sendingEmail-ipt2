@extends('layout')

@section('title', $flower['name'] . ' - Bloom & Petals')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('flowers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Catalog
        </a>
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

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card flower-card">
                <div class="flower-image" style="height: 400px; font-size: 120px;">
                    🌸
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card flower-card">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2">{{ $flower['name'] }}</h2>
                    <p class="text-muted fst-italic mb-3">{{ $flower['scientific_name'] }}</p>

                    <div class="mb-4">
                        <span class="h3 text-primary">${{ number_format($flower['price'], 2) }}</span>
                        <span class="badge bg-success ms-2">{{ $flower['availability'] }}</span>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold"><i class="fas fa-info-circle text-primary"></i> Description</h5>
                        <p>{{ $flower['description'] }}</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold"><i class="fas fa-heart text-danger"></i> Care Instructions</h5>
                        <p>{{ $flower['care'] }}</p>
                    </div>

                    <hr>

                    <div class="mt-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-envelope text-primary"></i> Email Flower Details
                        </h5>
                        <form action="{{ route('flowers.send') }}" method="POST">
                            @csrf
                            <input type="hidden" name="flower_id" value="{{ $flower['id'] }}">
                            <div class="input-group">
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="Enter your email address"
                                       required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Send Details
                                </button>
                            </div>
                            <small class="text-muted">We'll send complete information about this flower to your email</small>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection