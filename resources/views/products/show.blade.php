@extends('layouts.app')

@section('title', $product['name'])

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">{{ $product['name'] }}</h1>
            <p class="card-text">التصنيف: {{ $product['category_name'] }}</p>
            <p class="card-text">الشركة: {{ $product['brand'] }}</p>
            <p class="card-text">
                السعر: ${{ $product['price'] }}
                @if ($product['price'] < 50)
                    <span class="badge bg-success">عرض خاص</span>
                @endif
            </p>
            <p class="card-text">الكمية المتوفرة: {{ $product['stock'] }}</p>
            <p class="card-text">الوصف: {{ $product['description'] }}</p>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">العودة للقائمة</a>
        </div>
    </div>
@endsection
