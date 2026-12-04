<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Клиника «МедЛайн» — Современная медицина' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">
    {{-- Шапка сайта --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2.5 font-bold text-xl text-teal-700">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-teal-600 text-white text-lg">+</span>
                <span>МедЛайн</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-700">
                <a href="{{ route('home') }}" wire:navigate class="{{ request()->routeIs('home') ? 'text-teal-600 font-semibold' : 'hover:text-teal-600' }}">Главная</a>
                <a href="{{ route('services') }}" wire:navigate class="{{ request()->routeIs('services') ? 'text-teal-600 font-semibold' : 'hover:text-teal-600' }}">Услуги и цены</a>
                <a href="{{ route('doctors') }}" wire:navigate class="{{ request()->routeIs('doctors') ? 'text-teal-600 font-semibold' : 'hover:text-teal-600' }}">Врачи</a>
                <a href="{{ route('reviews') }}" wire:navigate class="{{ request()->routeIs('reviews') ? 'text-teal-600 font-semibold' : 'hover:text-teal-600' }}">Отзывы</a>
                <a href="{{ route('contacts') }}" wire:navigate class="{{ request()->routeIs('contacts') ? 'text-teal-600 font-semibold' : 'hover:text-teal-600' }}">Контакты</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.appointments') }}" wire:navigate class="text-sm font-medium text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-lg hover:bg-amber-100">
                            Админ-панель
                        </a>
                    @endif
                    <a href="{{ route('dashboard') }}" wire:navigate class="text-sm font-semibold text-white bg-teal-600 px-4 py-2 rounded-lg hover:bg-teal-700 transition">
                        Личный кабинет
                    </a>
                @else
                    <a href="{{ route('login') }}" wire:navigate class="text-sm font-medium text-slate-700 hover:text-teal-600 px-2 py-1.5">
                        Войти
                    </a>
                    <a href="{{ route('register') }}" wire:navigate class="text-sm font-semibold text-white bg-teal-600 px-4 py-2 rounded-lg hover:bg-teal-700 transition">
                        Записаться
                    </a>
                @endauth
            </div>
        </div>

        {{-- Мобильное меню --}}
        <div class="md:hidden border-t border-slate-100 px-4 py-2 flex items-center justify-between text-xs font-medium text-slate-600 overflow-x-auto gap-4">
            <a href="{{ route('home') }}" wire:navigate class="{{ request()->routeIs('home') ? 'text-teal-600 font-semibold' : '' }}">Главная</a>
            <a href="{{ route('services') }}" wire:navigate class="{{ request()->routeIs('services') ? 'text-teal-600 font-semibold' : '' }}">Услуги</a>
            <a href="{{ route('doctors') }}" wire:navigate class="{{ request()->routeIs('doctors') ? 'text-teal-600 font-semibold' : '' }}">Врачи</a>
            <a href="{{ route('reviews') }}" wire:navigate class="{{ request()->routeIs('reviews') ? 'text-teal-600 font-semibold' : '' }}">Отзывы</a>
            <a href="{{ route('contacts') }}" wire:navigate class="{{ request()->routeIs('contacts') ? 'text-teal-600 font-semibold' : '' }}">Контакты</a>
        </div>
    </header>

    {{-- Основной контент --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Подвал сайта --}}
    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2 font-bold text-lg text-white mb-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-teal-600 text-white">+</span>
                    <span>Клиника «МедЛайн»</span>
                </div>
                <p class="text-slate-400 leading-relaxed">
                    Многопрофильный медицинский центр. Современная диагностика, приём врачей высшей категории и онлайн-запись без очередей.
                </p>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-3">Навигация</h3>
                <ul class="space-y-2 text-slate-400">
                    <li><a href="{{ route('services') }}" wire:navigate class="hover:text-white">Услуги и цены</a></li>
                    <li><a href="{{ route('doctors') }}" wire:navigate class="hover:text-white">Наши специалисты</a></li>
                    <li><a href="{{ route('reviews') }}" wire:navigate class="hover:text-white">Отзывы пациентов</a></li>
                    <li><a href="{{ route('contacts') }}" wire:navigate class="hover:text-white">Контакты и режим работы</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-3">Контакты</h3>
                <ul class="space-y-2 text-slate-400">
                    <li>г. Челябинск, пр. Ленина, д. 54</li>
                    <li>Телефон: +7 (351) 240-00-10</li>
                    <li>Пн–Сб: 08:00 – 21:00, Вс: 09:00 – 18:00</li>
                    <li>Email: info@medline.ru</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-xs text-slate-500">
            © {{ date('Y') }} Медицинский центр «МедЛайн». Все права защищены.
        </div>
    </footer>

    @fluxScripts
</body>
</html>
