@extends('layouts.app')

@section('title', 'Абонементи | FitCenter')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Абонементи</h2>
            <p class="text-muted mb-0">
                Перелік доступних абонементів фітнес-центру
            </p>
        </div>

        <a href="{{ route('memberships.web.create') }}"
           class="btn text-white"
           style="background-color: #0d2b36;">
            + Додати абонемент
        </a>
    </div>

    <div class="row g-4">
        @forelse ($memberships as $membership)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold">
                            {{ $membership->name }}
                        </h5>

                        <h3 class="my-3" style="color: #1f5f63;">
                            {{ number_format($membership->price, 2, ',', ' ') }} грн
                        </h3>

                        <p class="text-muted">
                            {{ $membership->description }}
                        </p>

                        <div class="small text-secondary">
                            <p class="mb-1">
                                Тривалість: {{ $membership->duration }} днів
                            </p>
                            <p class="mb-0">
                                Кількість клієнтів: {{ $membership->clients_count }}
                            </p>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <a href="{{ route('memberships.web.edit', $membership->id) }}"
                                class="btn btn-outline-primary btn-sm">
                                 Редагувати
                            </a>

                            <form action="{{ route('memberships.web.destroy', $membership->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Ви впевнені, що хочете видалити цей абонемент?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    Видалити
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Абонементи поки що відсутні.
                </div>
            </div>
        @endforelse
    </div>
@endsection
