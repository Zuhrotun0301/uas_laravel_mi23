@extends('layouts.app')

@section('title','Katalog Produk')

@section('content')
    <div class="py-5 text-center" style="background: var(--gradient2); border-radius: 1rem;">
        <h1 class="mb-3">Katalog Produk</h1>
        <p class="text-muted">Jelajahi koleksi produk kami yang terus berkembang.</p>
    </div>

    @if($products->isEmpty())
        <p class="text-muted mt-4">Tidak ada produk saat ini.</p>
    @else
        <div class="row mt-4">
            @foreach($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="https://via.placeholder.com/400x200?text={{ urlencode($product->name) }}" class="card-img-top" alt="">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-secondary flex-grow-1">{{ $product->description }}</p>
                            <a href="#" class="btn btn-primary mt-3 align-self-start">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection