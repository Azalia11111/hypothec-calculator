
{{-- Этот файл используется как при создании, так и при редактировании --}}

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Определяем, для какого действия форма: создание или обновление --}}
@if (isset($model) && $model->exists) {{-- Редактирование --}}
    <form action="{{ route('admin.calculators.update', $model->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Или используйте POST с отдельным маршрутом --}}
@else {{-- Создание --}}
    <form action="{{ route('admin.calculators.store') }}" method="POST">
        @csrf
@endif

    <div class="mb-3">
        <label for="key" class="form-label">Ключ (уникальный)</label>
        <input type="text" class="form-control" id="key" name="key" value="{{ old('key', $model->key ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Название</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $model->name ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label for="annual_rate" class="form-label">Годовая ставка (опционально)</label>
        <input type="number" step="0.01" class="form-control" id="annual_rate" name="annual_rate" value="{{ old('annual_rate', $model->annual_rate ?? '') }}">
    </div>

    <button type="submit" class="btn btn-primary">
        @if (isset($model) && $model->exists)
            Сохранить изменения
        @else
            Создать калькулятор
        @endif
    </button>
    <a href="{{ route('admin.calculators.index') }}" class="btn btn-secondary">Отмена</a>
</form>
