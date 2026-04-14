@extends('layouts.app')
@section('content')
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card-modern p-4">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
          <h4 class="mb-0">Калькулятор</h4>
          <div class="small-muted">Быстрый расчёт платежей и накоплений</div>
        </div>
        <div class="text-end small-muted">Выберите тип и введите параметры</div>
      </div>

      @if($calcs->isEmpty())
        <div class="alert alert-warning">Нет доступных калькуляторов. Запустите сидер.</div>
      @endif

      <form id="calcForm" class="row g-3">
        <div class="col-md-6">
          <label class="form-label small-muted">Тип</label>
          <select class="form-select" name="type" id="type">
            @foreach($calcs as $c)
              <option value="{{ $c->key }}">{{ $c->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label small-muted">Срок (лет)</label>
          <input type="number" name="term_years" class="form-control" value="20">
        </div>

        <div id="loanFields" class="col-12">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small-muted">Стоимость</label>
              <input type="number" name="cost" class="form-control" step="0.01" value="2000000">
            </div>
            <div class="col-md-6">
              <label class="form-label small-muted">Первоначальный взнос</label>
              <input type="number" name="down_payment" class="form-control" step="0.01" value="500000">
            </div>
          </div>
        </div>

        <div id="pensionFields" style="display:none" class="col-12">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small-muted">Ежемесячный взнос</label>
              <input type="number" name="monthly_contribution" class="form-control" step="0.01" value="5000">
            </div>
            <div class="col-md-6">
              <label class="form-label small-muted">Начальный баланс</label>
              <input type="number" name="initial_balance" class="form-control" step="0.01" value="0">
            </div>
            <div class="col-md-6">
              <label class="form-label small-muted">Годовая доходность (%)</label>
              <input type="number" name="annual_return" class="form-control" step="0.01" value="6">
            </div>
          </div>
        </div>

        <div class="col-md-8">
          <label class="form-label small-muted">E-mail (получить результат)</label>
          <input type="email" name="email" class="form-control">
        </div>

        <div class="col-md-4 d-flex align-items-end">
          <button class="btn-gradient w-100" type="submit">Рассчитать</button>
        </div>
      </form>

      <div id="result" class="mt-4"></div>
    </div>
  </div>

<div class="card-modern p-4 text-center">
  <h5 class="mb-3">Годовые ставки</h5>

  <div class="d-flex flex-column gap-2">
    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="background:linear-gradient(90deg,#fff0f6,#ffeef3);border-radius:10px;">
      <div class="small-muted">Ипотека</div>
      <div style="font-weight:700;font-size:20px;color:#ff4d87">9.6%</div>
    </div>

    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="background:linear-gradient(90deg,#f0fff6,#e9fff0);border-radius:10px;">
      <div class="small-muted">Автокредит</div>
      <div style="font-weight:700;font-size:20px;color:#18b678">3.5%</div>
    </div>

    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="background:linear-gradient(90deg,#fffdf0,#fff6e0);border-radius:10px;">
      <div class="small-muted">Потребительский</div>
      <div style="font-weight:700;font-size:20px;color:#ffb020">14.5%</div>
    </div>
  </div>
</div>
</div>

@push('scripts')
<script>
(function(){
  const loanFields = document.getElementById('loanFields');
  const pensionFields = document.getElementById('pensionFields');
  const typeEl = document.getElementById('type');

  function toggleFields(){
    const t = typeEl.value;
    loanFields.style.display = (t === 'pension') ? 'none' : 'block';
    pensionFields.style.display = (t === 'pension') ? 'block' : 'none';
  }
  typeEl.addEventListener('change', toggleFields);
  toggleFields();

  document.getElementById('calcForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const form = new FormData(this);
    const obj = {};
    form.forEach((v,k)=>obj[k]=v === '' ? null : v);

    const btn = this.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerText = 'Считаю...';

    try {
      const res = await fetch('/calculate', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(obj)
      });
      const json = await res.json();
      btn.disabled = false;
      btn.innerText = 'Рассчитать';

      if (json.status === 'ok') {
        const data = json.data;
        let html = '<div class="result-card mt-2">';
        html += '<h6 class="mb-2">Результат</h6>';
        for (const k in data) {
          const val = (typeof data[k] === 'number') ? data[k].toLocaleString('ru-RU') : data[k];
          html += `<div class="kv"><div class="small-muted">${k}</div><div><b>${val}</b></div></div>`;
        }
        html += `<div class="small-muted mt-2">ID расчёта: ${json.id}</div>`;
        html += '</div>';
        document.getElementById('result').innerHTML = html;
      } else {
        document.getElementById('result').innerHTML = '<div class="alert alert-danger">Ошибка при расчёте</div>';
      }
    } catch (err) {
      btn.disabled = false;
      btn.innerText = 'Рассчитать';
      document.getElementById('result').innerHTML = '<div class="alert alert-danger">Серверная ошибка</div>';
      console.error(err);
    }
  });
})();
</script>
@endpush
@endsection
