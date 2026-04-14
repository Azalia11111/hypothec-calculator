<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ config('app.name','BankCalc') }}</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
  --bg:#f4f7fb;
  --card:#ffffff;
  --primary-start:#4f46e5;
  --primary-end:#06b6d4;
  --accent:#ff7a59;
  --muted:#6b7280;
}
html,body{height:100%;font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial;}
body{background:linear-gradient(180deg,var(--bg) 0%, #ffffff 60%);color:#0f172a;}
.header {
  background: linear-gradient(90deg,var(--primary-start),var(--primary-end));
  padding:18px 0;
  box-shadow: 0 6px 18px rgba(15,23,42,0.08);
}
.header .container{display:flex;align-items:center;justify-content:space-between;}
.brand-badge{display:inline-flex;align-items:center;gap:10px;color:#fff;text-decoration:none;}
.brand-badge .logo{
  width:44px;height:44px;border-radius:10px;
  background:linear-gradient(135deg,rgba(255,255,255,0.12),rgba(255,255,255,0.06));
  display:flex;align-items:center;justify-content:center;font-weight:700;
  box-shadow: 0 4px 14px rgba(2,6,23,0.15);
}
.main-container{margin-top:28px;margin-bottom:48px;}
.card-modern{
  border:0;border-radius:14px;background:var(--card);
  box-shadow: 0 8px 30px rgba(2,6,23,0.06);
}
.form-control:focus{box-shadow:0 0 0 0.15rem rgba(79,70,229,0.12);border-color:rgba(79,70,229,0.6);}
.btn-gradient{
  background:linear-gradient(90deg,var(--primary-start),var(--primary-end));
  border:0;color:#fff;border-radius:10px;padding:10px 16px;font-weight:600;
}
.info-card{background:linear-gradient(180deg, rgba(6,182,212,0.06), rgba(79,70,229,0.03));border:1px solid rgba(6,182,212,0.08)}
.result-card{border-left:6px solid var(--accent);padding:16px;border-radius:10px;background:linear-gradient(180deg,#fff,#fbfdff);}
.kv{display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px dashed #f1f5f9;}
.kv b{color:#0f172a}
.small-muted{color:var(--muted);font-size:13px}
</style>
</head>
<body>
<header class="header">
  <div class="container">
    <a class="brand-badge" href="/">
      <div class="logo">BC</div>
      <div>
        <div style="font-size:16px">{{ config('app.name') }}</div>
        <div class="small-muted">Удобные банковские калькуляторы</div>
      </div>
    </a>

    <nav>
      <ul class="nav align-items-center">
        @guest
          <li class="nav-item"><a class="nav-link text-white" href="/login">Войти</a></li>
        @else
          <li class="nav-item"><a class="nav-link text-white" href="#">{{ auth()->user()->name }}</a></li>
          <li class="nav-item">
            <form method="POST" action="/logout" class="d-inline">@csrf
              <button class="btn btn-sm btn-outline-light ms-2">Выход</button>
            </form>
          </li>
        @endguest
      </ul>
    </nav>
  </div>
</header>

<div class="container main-container">
  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
