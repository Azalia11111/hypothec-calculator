
@extends('layouts.app') {{-- Предполагаем, что у вас есть базовый шаблон --}}

@section('content')
    <h1>Список калькуляторов</h1>

    <a href="{{ route('admin.calculators.create') }}" class="btn btn-primary mb-3">Создать новый калькулятор</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ключ</th>
                <th>Название</th>
                <th>Годовая ставка</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calcs as $calc)
                <tr>
                    <td>{{ $calc->id }}</td>
                    <td>{{ $calc->key }}</td>
                    <td>{{ $calc->name }}</td>
                    <td>{{ $calc->annual_rate ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('admin.calculators.edit', $calc->id) }}" class="btn btn-sm btn-warning">Редактировать</a>
                        {{-- Кнопка удаления должна быть в форме, чтобы отправлять DELETE-запрос --}}
                        <form action="{{ route('admin.calculators.destroy', $calc->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Вы уверены, что хотите удалить этот калькулятор?');">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
