@extends('layouts.app')

@section('title', 'الصفحة غير موجودة')

@section('content')
    <div class="text-center py-5">
        <h1>404 - الصفحة غير موجودة</h1>
        <p class="text-muted">عذراً، الصفحة غير موجودة.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">العودة للرئيسية</a>
    </div>
@endsection
