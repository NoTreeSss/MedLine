<?php

use App\Models\Doctor;
use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Отзывы пациентов — Клиника «МедЛайн»')] class extends Component
{
    public ?int $doctor_id = null;
    public int $rating = 5;
    public string $text = '';
    public bool $saved = false;

    public function submitReview(): void
    {
        if (! auth()->check()) {
            $this->redirectRoute('login');
            return;
        }

        $this->validate([
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'text.required' => 'Напишите текст отзыва.',
            'text.min' => 'Отзыв должен содержать минимум 10 символов.',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'doctor_id' => $this->doctor_id ?: null,
            'rating' => $this->rating,
            'text' => $this->text,
            'is_published' => true,
        ]);

        $this->reset(['doctor_id', 'text']);
        $this->rating = 5;
        $this->saved = true;
    }

    public function with(): array
    {
        return [
            'reviews' => Review::with(['user', 'doctor'])->where('is_published', true)->latest()->get(),
            'doctors' => Doctor::where('is_active', true)->get(),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Отзывы пациентов</h1>
        <p class="text-slate-600 mt-1">Мнения пациентов о работе врачей и качестве обслуживания</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            @forelse($reviews as $review)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <span class="font-bold text-slate-900">{{ $review->user->name }}</span>
                            <span class="text-xs text-slate-400 ml-2">{{ $review->created_at->format('d.m.Y') }}</span>
                        </div>
                        <div class="text-amber-500 font-bold">{{ str_repeat('★', $review->rating) }}</div>
                    </div>

                    @if($review->doctor)
                        <div class="text-xs font-semibold text-teal-700 mb-2">
                            Специалист: {{ $review->doctor->full_name }}
                        </div>
                    @endif

                    <p class="text-sm text-slate-700 leading-relaxed">{{ $review->text }}</p>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
                    Пока нет опубликованных отзывов. Будьте первым!
                </div>
            @endforelse
        </div>

        <div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm sticky top-24">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Оставить отзыв</h2>

                @auth
                    @if($saved)
                        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                            Спасибо! Ваш отзыв опубликован.
                        </div>
                    @endif

                    <form wire:submit="submitReview" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Врач (необязательно)</label>
                            <select wire:model="doctor_id" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">Общий отзыв о клинике</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->full_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Оценка</label>
                            <select wire:model="rating" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="5">5 — Отлично</option>
                                <option value="4">4 — Хорошо</option>
                                <option value="3">3 — Удовлетворительно</option>
                                <option value="2">2 — Плохо</option>
                                <option value="1">1 — Очень плохо</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Текст отзыва</label>
                            <textarea wire:model="text" rows="4" placeholder="Поделитесь впечатлениями о визите..."
                                      class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                            @error('text') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="w-full bg-teal-600 text-white font-semibold py-2.5 rounded-xl hover:bg-teal-700 transition">
                            Опубликовать отзыв
                        </button>
                    </form>
                @else
                    <p class="text-sm text-slate-600 mb-4">
                        Чтобы оставить отзыв о клинике или специалисте, войдите в личный кабинет.
                    </p>
                    <a href="{{ route('login') }}" wire:navigate
                       class="block text-center bg-teal-600 text-white font-semibold py-2.5 rounded-xl hover:bg-teal-700 transition">
                        Войти и написать отзыв
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
