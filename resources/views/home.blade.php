@extends('layouts.app')

@section('title', 'Головна | FitCenter')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <div class="container-fluid py-4">
            <h1 class="display-5 fw-bold">Ласкаво просимо до FitCenter!</h1>

            <p class="col-md-8 fs-5 text-muted">
                Система управління фітнес-центром допомагає переглядати
                абонементи, керувати їхніми параметрами та організовувати
                роботу фітнес-центру.
            </p>

            <a href="{{ route('memberships.web.index') }}"
               class="btn btn-lg text-white"
               style="background-color: #0d2b36;">
                Переглянути абонементи
            </a>
        </div>
    </div>
@endsection
