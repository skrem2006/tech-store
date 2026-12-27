@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')
    <h1 class="mb-3">المنتجات</h1>

    @if (count($products) > 0)
        <p class="text-muted">عدد المنتجات: {{ count($products) }}</p>
    @endif

    <div class="mb-3">
        <a href="{{ route('products.index') }}" @class(['btn btn-sm', 'btn-primary' => $currentCategory === null, 'btn-outline-primary' => $currentCategory !== null])>الكل</a>
        <a href="{{ route('products.category', 'audio') }}" @class(['btn btn-sm', 'btn-primary' => $currentCategory === 'audio', 'btn-outline-primary' => $currentCategory !== 'audio'])>صوتيات</a>
        <a href="{{ route('products.category', 'smart') }}" @class(['btn btn-sm', 'btn-primary' => $currentCategory === 'smart', 'btn-outline-primary' => $currentCategory !== 'smart'])>أجهزة ذكية</a>
        <a href="{{ route('products.category', 'accessories') }}" @class(['btn btn-sm', 'btn-primary' => $currentCategory === 'accessories', 'btn-outline-primary' => $currentCategory !== 'accessories'])>إكسسوارات</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المنتج</th>
                <th>التصنيف</th>
                <th>الشركة</th>
                <th>السعر</th>
                <th>التفاصيل</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $id => $product)
                <tr @class(['table-warning' => $loop->first])>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product['name'] }}</td>
                    <td>{{ $product['category_name'] }}</td>
                    <td>{{ $product['brand'] }}</td>
                    <td>
                        ${{ $product['price'] }}
                        @if ($product['price'] < 50)
                            <span class="badge bg-success">عرض خاص</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.show', $id) }}" class="btn btn-sm btn-primary">التفاصيل</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">لا يوجد عناصر حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
