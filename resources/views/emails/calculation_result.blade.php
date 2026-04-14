<h3>Результат расчёта: {{ $type }}</h3>
<p>Параметры:</p>
<ul>
    @foreach($params as $k => $v)
        <li>{{ $k }}: {{ $v }}</li>
    @endforeach
</ul>
<p>Результаты:</p>
<ul>
    @foreach($result as $k => $v)
        <li>{{ $k }}: {{ $v }}</li>
    @endforeach
</ul>
