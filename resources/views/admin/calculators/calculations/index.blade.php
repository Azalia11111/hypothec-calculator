
@extends('layouts.app')

@section('content')
    <h4>Результаты расчётов</h4>
    <a href="{{ route('admin.calculations.export') }}" class="btn btn-sm btn-success mb-2">Экспорт CSV</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Тип</th>
                <th>Email</th>
                <th>Параметры</th>
                <th>Результат</th>
                <th>Дата</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i)
                <tr>
                    <td>{{ $i->id }}</td>
                    <td>{{ $i->type }}</td>
                    <td>{{ $i->user_email }}</td>
                    <td>
                        <pre>{{ json_encode($i->params, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                    </td>
                    <td>
                        <pre>{{ json_encode($i->result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</pre>
                    </td>
                    <td>{{ $i->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $items->links() }}
@endsection
