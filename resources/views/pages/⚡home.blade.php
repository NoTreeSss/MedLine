<?php

use App\Models\Doctor;
use App\Models\Review;
use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Клиника «МедЛайн» — Главная')] class extends Component
{
    public function with(): array
    {
        return [
            'services' => Service::where('is_active', true)->take(3)->get(),
            'doctors' => Doctor::where('is_active', true)->take(3)->get(),
            'reviews' => Review::with(['user', 'doctor'])->where('is_published', true)->latest()->take(2)->get(),
        ];
    }
};
?>

<div>
    {{-- Hero-блок --}}
    <section class="bg-gradient-to-br from-teal-700 via-teal-600 to-emerald-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div>
                <span class="inline-block bg-white/15 text-teal-50 text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full mb-4">
                    Медицинский центр нового поколения
                </span>
                <h1 class="text-3xl sm:text-5xl font-bold leading-tight mb-5">
                    Забота о вашем здоровье без очередей и ожидания
                </h1>
                <p class="text-teal-50 text-base sm:text-lg mb-8 leading-relaxed">
                    Приём врачей высшей категории, точная лабораторная и УЗИ-диагностика, прозрачные цены и удобная онлайн-запись за 1 минуту.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" wire:navigate
                       class="bg-white text-teal-700 font-semibold px-6 py-3 rounded-xl shadow hover:bg-teal-50 transition">
                        Записаться на приём
                    </a>
                    <a href="{{ route('services') }}" wire:navigate
                       class="border border-white/40 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10 transition">
                        Смотреть услуги и цены
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-6">
                    <div class="text-3xl font-bold mb-1">15+ лет</div>
                    <div class="text-sm text-teal-100">Средний стаж наших специалистов</div>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-6">
                    <div class="text-3xl font-bold mb-1">24/7</div>
                    <div class="text-sm text-teal-100">Онлайн-запись в личном кабинете</div>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-6">
                    <div class="text-3xl font-bold mb-1">100%</div>
                    <div class="text-sm text-teal-100">Доказательная медицина без лишних назначений</div>
                </div>
                <div class="bg-white/10 backdrop-blur border border-white/15 rounded-2xl p-6">
                    <div class="text-3xl font-bold mb-1">4.9 ★</div>
                    <div class="text-sm text-teal-100">Средняя оценка клиники по отзывам</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Популярные услуги --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Популярные услуги</h2>
                <p class="text-slate-600 mt-1">Актуальный прайс-лист клиники «МедЛайн»</p>
            </div>
            <a href="{{ route('services') }}" wire:navigate class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                Все услуги →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($services as $service)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-sm">
                    <div>
                        <span class="inline-block text-xs font-semibold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-md mb-3">
                            {{ $service->category }}
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $service->title }}</h3>
                        <p class="text-sm text-slate-600 mb-4">{{ $service->description }}</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-xl font-bold text-slate-900">{{ number_format($service->price, 0, ',', ' ') }} ₽</div>
                            <div class="text-xs text-slate-500">{{ $service->duration_minutes }} мин.</div>
                        </div>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" wire:navigate
                           class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                            Записаться →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Наши врачи --}}
    <section class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Ведущие специалисты</h2>
                    <p class="text-slate-600 mt-1">Опытные врачи с подтверждённой квалификацией</p>
                </div>
                <a href="{{ route('doctors') }}" wire:navigate class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                    Все врачи →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($doctors as $doctor)
                    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6">
                        <div class="w-12 h-12 rounded-full bg-teal-600 text-white font-bold flex items-center justify-center text-lg mb-4">
                            {{ mb_substr($doctor->full_name, 0, 1) }}
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $doctor->full_name }}</h3>
                        <p class="text-sm font-medium text-teal-700 mt-0.5">{{ $doctor->specialty }}</p>
                        <p class="text-xs text-slate-500 mt-1">Стаж: {{ $doctor->experience_years }} лет</p>
                        <p class="text-sm text-slate-600 mt-3 line-clamp-3">{{ $doctor->bio }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Последние отзывы --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="flex items-end justify-between mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Отзывы пациентов</h2>
                <p class="text-slate-600 mt-1">Реальные впечатления о приёме в клинике</p>
            </div>
            <a href="{{ route('reviews') }}" wire:navigate class="text-sm font-semibold text-teal-600 hover:text-teal-700">
                Все отзывы →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($reviews as $review)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="font-bold text-slate-900">{{ $review->user->name }}</div>
                        <div class="text-amber-500 font-semibold text-sm">{{ str_repeat('★', $review->rating) }}</div>
                    </div>
                    @if($review->doctor)
                        <div class="text-xs text-teal-700 font-medium mb-2">Врач: {{ $review->doctor->full_name }}</div>
                    @endif
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $review->text }}</p>
                </div>
            @endforeach
        </div>
    </section>
</div>
