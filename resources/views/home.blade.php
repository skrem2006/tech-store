@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <h1 class="mb-3">مرحباً بكم في {{ $storeName }}</h1>
    <p class="text-muted">متجر متخصص في بيع الأجهزة الذكية والصوتيات والإكسسوارات التقنية بأسعار مناسبة.</p>

    <p>يضم المتجر حالياً {{ $productsCount }} منتجات في {{ $categoriesCount }} تصنيفات مختلفة.</p>

    <a href="{{ route('products.index') }}" class="btn btn-primary">عرض المنتجات</a>
    <a href="{{ route('about') }}" class="btn btn-secondary">من نحن</a>
@endsection
