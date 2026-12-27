@extends('layouts.app')

@section('title', 'الأسئلة الشائعة')

@section('content')
    <h1 class="mb-3">الأسئلة الشائعة</h1>

    <div class="mb-3">
        <h5>هل المنتجات أصلية وبضمان؟</h5>
        <p class="text-muted">نعم، جميع المنتجات أصلية وتأتي بضمان لمدة عام كامل.</p>
    </div>

    <div class="mb-3">
        <h5>متى تظهر شارة «عرض خاص»؟</h5>
        <p class="text-muted">تظهر شارة «عرض خاص» تلقائياً على أي منتج يقل سعره عن 50 دولاراً.</p>
    </div>

    <div class="mb-3">
        <h5>كيف يمكنني تصفية المنتجات حسب التصنيف؟</h5>
        <p class="text-muted">من خلال أزرار التصنيفات الموجودة في <a href="{{ route('products.index') }}">صفحة المنتجات</a>.</p>
    </div>
@endsection
