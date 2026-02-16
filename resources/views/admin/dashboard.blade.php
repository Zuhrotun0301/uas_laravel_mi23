@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')
    <h1 class="mb-3">Selamat datang, {{ $user->name }}</h1>
    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center" style="background: var(--gradient2);">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-box-seam"></i> Produk</h5>
                    <p class="card-text fs-4 fw-bold">{{ $counts['products'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center" style="background: var(--gradient2);">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-tags"></i> Kategori</h5>
                    <p class="card-text fs-4 fw-bold">{{ $counts['categories'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center" style="background: var(--gradient2);">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people"></i> User</h5>
                    <p class="card-text fs-4 fw-bold">{{ $counts['users'] }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection