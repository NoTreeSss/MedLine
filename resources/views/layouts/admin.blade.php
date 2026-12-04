<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Админ-панель — Клиника «МедЛайн»' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen flex flex-col bg-slate-100 text-slate-900 antialiased">
    <header class="bg-slate-900 text-white border-b border-slate-800 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.appointments') }}" wire:navigate class="flex items-center gap-2 font-bold text-lg text-white">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-teal-600 text-white">+</span>
                    <span>МедЛайн • Админ</span>
                </a>

                <nav class="hidden md:flex items-center gap-5 text-sm font-medium">
                    <a href="{{ route('admin.appointments') }}" wire:navigate
                       class="{{ request()->routeIs('admin.appointments') ? 'text-teal-400 font-semibold' : 'text-slate-300 hover:text-white' }}">
                        Записи на приём
                    </a>
                    <a href="{{ route('admin.services') }}" wire:navigate
                       class="{{ request()->routeIs('admin.services') ? 'text-teal-400 font-semibold' : 'text-slate-300 hover:text-white' }}">
                        Услуги и цены
                    </a>
                    <a href="{{ route('admin.doctors') }}" wire:navigate
                       class="{{ request()->routeIs('admin.doctors') ? 'text-teal-400 font-semibold' : 'text-slate-300 hover:text-white' }}">
                        Врачи
                    </a>
                    <a href="{{ route('admin.reviews') }}" wire:navigate
                       class="{{ request()->routeIs('admin.reviews') ? 'text-teal-400 font-semibold' : 'text-slate-300 hover:text-white' }}">
                        Отзывы
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('dashboard') }}" wire:navigate class="text-slate-300 hover:text-white">
                    Кабинет пациента
                </a>
                <a href="{{ route('home') }}" wire:navigate class="bg-slate-800 hover:bg-slate-700 text-white px-3.5 py-1.5 rounded-lg transition">
                    На сайт →
                </a>
            </div>
        </div>

        <div class="md:hidden border-t border-slate-800 px-4 py-2 flex items-center gap-4 text-xs overflow-x-auto">
            <a href="{{ route('admin.appointments') }}" wire:navigate class="{{ request()->routeIs('admin.appointments') ? 'text-teal-400 font-semibold' : 'text-slate-300' }}">Записи</a>
            <a href="{{ route('admin.services') }}" wire:navigate class="{{ request()->routeIs('admin.services') ? 'text-teal-400 font-semibold' : 'text-slate-300' }}">Услуги</a>
            <a href="{{ route('admin.doctors') }}" wire:navigate class="{{ request()->routeIs('admin.doctors') ? 'text-teal-400 font-semibold' : 'text-slate-300' }}">Врачи</a>
            <a href="{{ route('admin.reviews') }}" wire:navigate class="{{ request()->routeIs('admin.reviews') ? 'text-teal-400 font-semibold' : 'text-slate-300' }}">Отзывы</a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{ $slot }}
    </main>

    @fluxScripts
</body>
</html>
