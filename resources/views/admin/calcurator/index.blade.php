@extends('layouts.app')
@section('content')
<h4>Калькуляторы</h4>
<table class="table">
<thead><tr><th>Key</th><th>Название</th><th>Ставка</th><th>Действия</th></tr></thead>
<tbody>
@foreach($calcs as $c)
<tr>
<td>{{ $c->key }}</td>
<td>{{ $c->name }}</td>
<td>{{ $c->annual_rate }}</td>
<td>
<form method="POST" action="{{ route('admin.calculators.destroy',$c) }}">@csrf @method('DELETE')
<a class="btn btn-sm btn-primary" href="{{ route('admin.calculators.edit',$c) }}">Редактировать</a>
<button class="btn btn-sm btn-danger">Удалить</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
@endsection
