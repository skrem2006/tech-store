@extends('layouts.app')

@section('title', 'تواصل معنا')

@section('content')
    <h1 class="mb-3">تواصل معنا</h1>

    <div class="card">
        <div class="card-body">
            <p class="card-text">البريد الإلكتروني: {{ $email }}</p>
            <p class="card-text">رقم الهاتف: {{ $phone }}</p>
            <p class="card-text">العنوان: {{ $address }}</p>
            <a href="{{ route('faq') }}" class="btn btn-secondary">الأسئلة الشائعة</a>
        </div>
    </div>
@endsection
