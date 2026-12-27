@extends('layouts.app')

@section('title', 'إدارة المنتجات')

@section('content')
    <h1 class="mb-3">إدارة المنتجات</h1>
    <p class="text-muted">عدد العناصر: {{ count($products) }}</p>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المنتج</th>
                <th>التصنيف</th>
                <th>السعر</th>
                <th>المخزون</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $id => $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('products.show', $id) }}">{{ $product['name'] }}</a></td>
                    <td>{{ $product['category_name'] }}</td>
                    <td>${{ $product['price'] }}</td>
                    <td>{{ $product['stock'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">لا يوجد عناصر حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">العودة للوحة الإدارة</a>
@endsection
