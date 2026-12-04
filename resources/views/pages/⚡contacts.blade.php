<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Контакты — Клиника «МедЛайн»')] class extends Component
{
    //
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Контакты и режим работы</h1>
        <p class="text-slate-600 mt-1">Мы находимся в центре города и работаем без выходных</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-teal-700">Адрес клиники</div>
                <div class="text-lg font-bold text-slate-900 mt-1">г. Челябинск, проспект Ленина, д. 54</div>
                <div class="text-sm text-slate-500">Вход со стороны проспекта, бесплатная парковка для пациентов</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-teal-700">Регистратура и запись</div>
                <div class="text-lg font-bold text-slate-900 mt-1">+7 (351) 240-00-10</div>
                <div class="text-sm text-slate-500">Email: info@medline.ru</div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-teal-700">Часы работы</div>
                <ul class="text-sm text-slate-700 mt-1 space-y-1">
                    <li><span class="font-semibold">Понедельник – Суббота:</span> 08:00 – 21:00</li>
                    <li><span class="font-semibold">Воскресенье:</span> 09:00 – 18:00</li>
                    <li><span class="font-semibold">Забор анализов:</span> ежедневно с 07:30 до 12:00</li>
                </ul>
            </div>
        </div>

        <div class="bg-slate-200 rounded-2xl border border-slate-300 p-8 flex flex-col justify-between min-h-[280px]">
            <div>
                <span class="inline-block bg-teal-600 text-white text-xs font-semibold px-3 py-1 rounded-full mb-3">
                    Схема проезда
                </span>
                <h2 class="text-xl font-bold text-slate-900">Остановка «Площадь Революции»</h2>
                <p class="text-sm text-slate-700 mt-2 leading-relaxed">
                    3 минуты пешком от остановки общественного транспорта. Рядом расположены аптечный пункт и диагностический корпус.
                </p>
            </div>
            <div class="mt-6">
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" wire:navigate
                   class="inline-block bg-teal-600 text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-teal-700 transition">
                    Записаться онлайн
                </a>
            </div>
        </div>
    </div>
</div>
