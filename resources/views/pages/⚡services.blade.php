<?php

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Услуги и цены — Клиника «МедЛайн»')] class extends Component
{
    public string $search = '';
    public string $category = '';

    public function with(): array
    {
        $query = Service::with('doctors')->where('is_active', true);

        if ($this->search !== '') {
            $query->where('title', 'like', '%'.$this->search.'%');
        }

        if ($this->category !== '') {
            $query->where('category', $this->category);
        }

        return [
            'services' => $query->orderBy('category')->orderBy('title')->get(),
            'categories' => Service::where('is_active', true)->distinct()->pluck('category'),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Услуги и цены</h1>
        <p class="text-slate-600 mt-1">Выберите направление или найдите нужную медицинскую услугу по названию</p>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 mb-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="text" wire:model.live.debounce.300ms="search"
               placeholder="Поиск услуги (например, УЗИ, терапевт)..."
               class="md:col-span-2 w-full rounded-xl border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">

        <select wire:model.live="category"
                class="w-full rounded-xl border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
            <option value="">Все направления</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach
        </select>
    </div>

    @if($services->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            По вашему запросу услуги не найдены. Попробуйте изменить параметры фильтра.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($services as $service)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between shadow-sm">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-semibold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-md">
                                {{ $service->category }}
                            </span>
                            <span class="text-xs text-slate-500">Длительность: {{ $service->duration_minutes }} мин.</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 mb-2">{{ $service->title }}</h2>
                        <p class="text-sm text-slate-600 mb-4">{{ $service->description }}</p>

                        @if($service->doctors->isNotEmpty())
                            <div class="text-xs text-slate-500 mb-4">
                                <span class="font-semibold text-slate-700">Принимают врачи:</span>
                                {{ $service->doctors->pluck('full_name')->join(', ') }}
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="text-2xl font-bold text-slate-900">
                            {{ number_format($service->price, 0, ',', ' ') }} ₽
                        </div>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" wire:navigate
                           class="bg-teal-600 text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-teal-700 transition">
                            Записаться
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
