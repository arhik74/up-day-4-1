@extends('layouts.app')

@section('title', 'Главная — Учусь.РФ')

@section('content')
<div class="text-center py-5">
    <h1>Добро пожаловать на портал Учусь.РФ</h1>
    <p class="lead">Онлайн-курсы повышения квалификации и переподготовки</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Регистрация</a>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Войти</a>
    @endguest
</div>
@endsection