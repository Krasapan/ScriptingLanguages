<!DOCTYPE html>
<html lang="uk">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Лабораторний практикум')</title>

    <style>
        /* Загальні налаштування сторінки */
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #222222;

            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Головний контейнер пагінації: вирівнюємо все по одній лінії */
        nav[role="navigation"] {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
            font-size: 14px;
        }

        /* Вирівнювання внутрішніх блоків (текст «Showing...» та кнопки) */
        nav[role="navigation"] > div {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Стиль для всіх кнопок, посилань та неактивних елементів пагінації */
        nav[role="navigation"] a,
        nav[role="navigation"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 12px;
            border-radius: 4px;
            text-decoration: none;
            box-sizing: border-box;
            transition: background 0.2s, color 0.2s;
        }

        /* 1. КОЛІР НЕАКТИВНОГО ТЕКСТУ ТА ПОСИЛАНЬ (звичайні цифри, Previous, Next) */
        nav[role="navigation"] a {
            color: #ffffff !important; /* Білий текст, щоб було видно на темному фоні */
            background-color: rgba(255, 255, 255, 0.1); /* Легкий фон для клікабельних елементів */
        }

        /* Ефект наведення миші на неактивне посилання */
        nav[role="navigation"] a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Текст інформації (наприклад, "Showing 1 to 5 of 6 results") */
        nav[role="navigation"] p.text-sm {
            color: #cccccc !important; /* Світло-сірий колір для загального тексту */
            margin: 0;
        }

        /* 2. КОЛІР АКТИВНОГО ЕЛЕМЕНТА (поточна сторінка, наприклад, "2") */
        nav[role="navigation"] span[aria-current="page"] span,
        nav[role="navigation"] span.active {
            background-color: #6c63ff !important; /* Фіолетовий колір активної сторінки */
            color: #ffffff !important;            /* Білий текст активної сторінки */
            font-weight: bold;
        }

        /* 3. НЕАКТИВНІ КНОПКИ (коли перелистувати далі неможливо) */
        nav[role="navigation"] span[aria-disabled="true"] {
            color: #777777 !important;            /* Приглушений сірий колір */
            background-color: rgba(255, 255, 255, 0.05);
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Обмеження розміру стрілок SVG всередині пагінації */
        nav[role="navigation"] svg {
            width: 32px !important;
            height: 32px !important;
        }


        /* =========================
           ГОЛОВНЕ МЕНЮ
           ========================= */

        nav {
            background-color: #2d3a4d;
            height: 45px;

            display: flex;
            align-items: center;

            padding-left: 27px;
        }

        nav a {
            color: #eeeeee;
            text-decoration: none;

            font-size: 14px;
            font-weight: 300;

            margin-right: 28px;
        }

        nav a:hover {
            color: #ffffff;
        }


        /* =========================
           ОСНОВНИЙ ВМІСТ
           ========================= */

        main {
            width: 100%;
            max-width: 1200px;

            margin: 0 auto;
            padding: 40px 30px;

            box-sizing: border-box;

            flex: 1;
        }

        main h1 {
            margin: 0 0 18px 0;

            font-size: 28px;
            font-weight: 300;
        }

        main p {
            margin: 0 0 8px 0;

            font-size: 16px;
            line-height: 1.4;
        }


        /* =========================
           FOOTER
           ========================= */

        footer {
            background-color: #2d3a4d;
            color: #eeeeee;

            text-align: center;

            padding: 18px 20px;

            font-size: 14px;

            margin-top: auto;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin: 24px 0;
        }
        .blog-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            background: white;
        }
        .blog-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }
        .blog-card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .blog-card-body {
            padding: 16px;
        }
        .blog-category {
            font-size: 13px;
            color: #2563eb;
            text-transform: uppercase;
        }
        .blog-meta {
            font-size: 13px;
            color: #666;
            margin: 5px 0 10px;
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}">Головна</a>
    <a href="{{ route('blog.index') }}">Блог</a>
    <a href="{{ route('site.about') }}">Про компанію</a>
    <a href="{{ route('site.contact') }}">Контакти</a>

    @auth
        <a href="{{ route('dashboard') }}">Особистий кабінет</a>
        <a href="{{ route('blog.admin') }}">Блог (Адмінка)</a>

        @role('admin')
        <a href="{{ route('beta-testers.index') }}">Бета-тестери</a>
        <a href="{{ route('filters.index') }}">Мітки</a>
        <a href="{{ route('stats.pages') }}">Статистика</a>
        <a href="{{ route('users.index') }}">Користувачі</a>
        @endrole
    @endauth

    {{-- Блок з мовою та профілем, притиснутий до правого краю --}}
    <div style="margin-left: auto; display: flex; align-items: center; gap: 15px;">

        {{-- Перемикач мов --}}
        @php
            $currentLang = app()->getLocale();
            $locales = ['uk' => 'Українська', 'en' => 'English', 'fr' => 'Français'];
        @endphp
        <form method="GET" action="{{ url()->current() }}" style="margin: 0;">
            {{-- Зберігаємо всі поточні параметри (фільтри, пошук, пагінацію) --}}
            @foreach(request()->except('lang') as $key => $value)
                @if(is_array($value))
                    @foreach($value as $k => $v)
                        <input type="hidden" name="{{ $key }}[{{ $k }}]" value="{{ $v }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
            @endforeach

            <select name="lang" onchange="this.form.submit()" style="background: #1e293b; color: white; border: 1px solid #475569; padding: 4px 8px; border-radius: 4px; font-size: 14px; cursor: pointer;">
                @foreach($locales as $code => $name)
                    <option value="{{ $code }}" @selected($currentLang == $code)>{{ $name }}</option>
                @endforeach
            </select>
        </form>

        @auth
            <span style="color: #a0aec0; font-size: 14px; border-left: 1px solid #475569; padding-left: 15px;">
                {{ auth()->user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline-block; margin: 0;">
                @csrf
                <button type="submit" style="background: none; border: none; color: #eeeeee; cursor: pointer; font-size: 14px; font-weight: 300; padding: 0;">
                    Вийти
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" style="border-left: 1px solid #475569; padding-left: 15px;">Увійти</a>
            <a href="{{ route('register') }}">Реєстрація</a>
        @endauth
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} Krasapan's Games | Кучеров Іван РІ-п51
</footer>

</body>
</html>
