
@extends('layouts.app')

@section('content')
    <h1>Редактирование калькулятора: {{ $calculator->name }}</h1>

    {{-- Передаем объект $calculator в файл формы --}}
    @include('admin.calculators.form', ['model' => $calculator])

@endsection

