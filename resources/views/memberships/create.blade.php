@extends('layouts.app')

@section('title', 'Додавання абонемента | FitCenter')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="fw-bold mb-4">Новий абонемент</h2>

            <form action="{{ route('memberships.web.store') }}" method="POST">
                @csrf

                <x-form.input
                    name="name"
                    label="Назва абонемента"
                    required
                />

                <x-form.input
                    name="price"
                    label="Ціна (грн)"
                    type="number"
                    required
                    min="0"
                    step="0.01"
                />

                <x-form.input
                    name="duration_days"
                    label="Тривалість (днів)"
                    type="number"
                    required
                    min="1"
                />

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Опис абонемента
                    </label>

                    <textarea
                        name="description"
                        id="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        required
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn text-white"
                        style="background-color: #0d2b36;">
                    Зберегти абонемент
                </button>

                <a href="{{ route('memberships.web.index') }}"
                   class="btn btn-outline-secondary">
                    Скасувати
                </a>
            </form>
        </div>
    </div>
@endsection
