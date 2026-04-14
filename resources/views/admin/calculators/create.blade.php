
@extends('layouts.app')

@section('content')
    <h1>Создание нового калькулятора</h1>

    {{-- Форма создания и редактирования часто очень похожи,
         можно вынести их в отдельный файл _form.blade.php
         и инклюдить сюда и в edit.blade.php --}}
    @include('admin.calculators.form', ['model' => $model])

@endsection
