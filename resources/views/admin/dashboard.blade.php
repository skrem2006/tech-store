@extends('layouts.app')

@section('title', 'لوحة الإدارة')

@section('content')
    <h1 class="mb-3">لوحة الإدارة</h1>

    <div class="card">
        <div class="card-body">
            <p class="card-text">عدد العناصر الكلي: {{ $productsCount }}</p>
            <p class="card-text">عدد العروض الخاصة (أقل من 50$): {{ $offersCount }}</p>
            <p class="card-text">إجمالي المخزون: {{ $totalStock }}</p>
            <a href="{{ route('admin.products') }}" class="btn btn-primary">عرض قائمة الإدارة</a>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">صفحة المنتجات</a>
        </div>
    </div>
@endsection
