<?php

use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Модерация отзывов — Админ-панель')] class extends Component
{
    public string $flashMessage = '';

    public function togglePublish(int $id): void
    {
        $review = Review::findOrFail($id);
        $review->update(['is_published' => ! $review->is_published]);
        $this->flashMessage = $review->is_published ? 'Отзыв опубликован.' : 'Отзыв снят с публикации.';
    }

    public function deleteReview(int $id): void
    {
        Review::findOrFail($id)->delete();
        $this->flashMessage = 'Отзыв удалён.';
    }

    public function with(): array
    {
        return [
            'reviews' => Review::with(['user', 'doctor'])->latest()->get(),
        ];
    }
};
?>

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Модерация отзывов пациентов</h1>
        <p class="text-sm text-slate-600 mt-0.5">Публикация, скрытие и удаление отзывов на сайте клиники</p>
    </div>

    @if($flashMessage !== '')
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($reviews as $review)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-slate-900">{{ $review->user->name }}</span>
                        <span class="text-amber-500 text-sm font-bold">{{ str_repeat('★', $review->rating) }}</span>
                        <span class="text-xs text-slate-400">{{ $review->created_at->format('d.m.Y H:i') }}</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $review->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $review->is_published ? 'Опубликован' : 'Скрыт' }}
                        </span>
                    </div>

                    @if($review->doctor)
                        <div class="text-xs font-medium text-teal-700">Врач: {{ $review->doctor->full_name }}</div>
                    @endif

                    <p class="text-sm text-slate-700">{{ $review->text }}</p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <button wire:click="togglePublish({{ $review->id }})"
                            class="text-xs font-semibold px-3 py-1.5 rounded-lg border {{ $review->is_published ? 'border-slate-300 text-slate-700 hover:bg-slate-50' : 'border-teal-600 bg-teal-600 text-white hover:bg-teal-700' }}">
                        {{ $review->is_published ? 'Скрыть' : 'Опубликовать' }}
                    </button>

                    <button wire:click="deleteReview({{ $review->id }})" wire:confirm="Удалить отзыв?"
                            class="text-xs font-semibold text-red-600 hover:text-red-800">
                        Удалить
                    </button>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
                Отзывов пока нет.
            </div>
        @endforelse
    </div>
</div>
