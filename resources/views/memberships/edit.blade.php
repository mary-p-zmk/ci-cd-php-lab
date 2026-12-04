@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="mb-4">Редагування абонемента</h2>

                    <form action="{{ route('memberships.web.update', $membership->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <x-form.input
                            name="name"
                            label="Назва абонемента"
                            :value="$membership->name"
                        />

                        <x-form.input
                            name="price"
                            label="Вартість (грн)"
                            type="number"
                            :value="$membership->price"
                        />

                        <x-form.input
                            name="duration_days"
                            label="Тривалість (днів)"
                            type="number"
                            :value="$membership->duration"
                        />

                        <div class="mb-3">
                            <label for="description" class="form-label">Опис</label>
                            <textarea
                                name="description"
                                id="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="4"
                            >{{ old('description', $membership->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Зберегти зміни
                            </button>

                            <a href="{{ route('memberships.web.index') }}" class="btn btn-outline-secondary">
                                Скасувати
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection