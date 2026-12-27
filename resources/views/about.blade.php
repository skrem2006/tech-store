@extends('layouts.app')

@section('title', 'من نحن')

@section('content')
    <h1 class="mb-3">من نحن</h1>
    <p>تأسس {{ $storeName }} عام {{ $foundedYear }} لتوفير أحدث الأجهزة والإكسسوارات التقنية بجودة عالية وأسعار مناسبة.</p>
    <p class="text-muted">يتوفر لدينا حالياً {{ $productsCount }} منتجات مع عروض خاصة على المنتجات التي يقل سعرها عن 50 دولاراً.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary">تصفح المنتجات</a>
@endsection
