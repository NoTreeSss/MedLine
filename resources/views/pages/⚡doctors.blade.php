<?php

use App\Models\Doctor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Врачи — Клиника «МедЛайн»')] class extends Component
{
    public function with(): array
    {
        return [
            'doctors' => Doctor::with('services')->where('is_active', true)->get(),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Наши врачи</h1>
        <p class="text-slate-600 mt-1">Специалисты клиники «МедЛайн» с многолетним клиническим опытом</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($doctors as $doctor)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-14 h-14 rounded-2xl bg-teal-600 text-white font-bold text-xl flex items-center justify-center shrink-0">
                            {{ mb_substr($doctor->full_name, 0, 1) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">{{ $doctor->full_name }}</h2>
                            <p class="text-sm font-semibold text-teal-700">{{ $doctor->specialty }}</p>
                            <p class="text-xs text-slate-500 mt-1">Стаж работы: {{ $doctor->experience_years }} лет</p>
                        </div>
                    </div>

                    <p class="text-sm text-slate-600 leading-relaxed mb-4">{{ $doctor->bio }}</p>

                    @if($doctor->services->isNotEmpty())
                        <div class="mb-5">
                            <div class="text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Оказываемые услуги:</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($doctor->services as $service)
                                    <span class="text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                                        {{ $service->title }} ({{ number_format($service->price, 0, ',', ' ') }} ₽)
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" wire:navigate
                       class="bg-teal-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-teal-700 transition">
                        Записаться к врачу
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
