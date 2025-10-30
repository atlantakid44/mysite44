<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Питомцы рядом — приют</title>
  <meta name="description" content="Найди питомца: кошки, собаки, птицы. OLED тёмная тема, адаптивный дизайн, быстрый поиск и заявки." />
  <meta name="theme-color" content="#000000" id="meta-theme-color" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='48' fill='%23ffffff'/%3E%3Cpath d='M30 55c0-10 8-18 18-18s18 8 18 18-8 18-18 18S30 65 30 55z' fill='%23000'/%3E%3C/svg%3E" />
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-theme="dark">
  <a class="skip-link" href="#mainContent">Пропустить к контенту</a>

  <!-- Fixed header -->
  <header class="appbar" role="banner" aria-label="Шапка сайта">
    <div class="container">
      <div style="display:flex;gap:12px;align-items:center">
        <div class="logo" aria-hidden="true">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 13c2.5 0 4.5 2 4.5 4.5S14.5 22 12 22s-4.5-2-4.5-4.5S9.5 13 12 13z" fill="#fff"/><path d="M6 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zM18 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4z" fill="#fff" opacity="0.9"/></svg>
        </div>
        <div class="brand">
          <div>
            <div style="font-weight:800;white-space:nowrap">Питомцы рядом</div>
            <div style="font-size:12px;color:var(--muted)">Найди друга или отдай питомца</div>
          </div>
        </div>
      </div>

      <nav class="mainnav" aria-label="Основное меню" style="gap:8px">
        <a href="#cards">Главная</a>
        <a href="#" id="navGiveBtn">Отдать питомца</a>
      </nav>

      <div class="controls" style="margin-left:12px">
        <div style="display:flex;flex-direction:column;text-align:right;margin-right:6px">
          <div id="summary" class="muted" style="font-size:12px">Загрузка…</div>
          <div id="countPill" style="font-weight:800;font-size:13px">— питомцев</div>
        </div>
        <button class="btn" id="themeToggle" title="Переключить тему" aria-pressed="false">🌑 / ☀️</button>
        <button class="btn" id="openGiveBtn">Отдать питомца</button>
      </div>
    </div>
  </header>

  <!-- Main page body (под шапкой) -->
  <div class="page-body" role="main">
