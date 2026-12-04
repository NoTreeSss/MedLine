<?php

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Управление услугами — Админ-панель')] class extends Component
{
    public ?int $editingId = null;
    public string $title = '';
    public string $category = '';
    public string $price = '';
    public int $duration_minutes = 30;
    public string $description = '';
    public bool $is_active = true;
    public string $flashMessage = '';

    public function saveService(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'category' => ['required', 'string', 'min:2', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:300'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            Service::findOrFail($this->editingId)->update($data);
            $this->flashMessage = 'Услуга обновлена.';
        } else {
            Service::create($data);
            $this->flashMessage = 'Новая услуга добавлена.';
        }

        $this->resetForm();
    }

    public function editService(int $id): void
    {
        $service = Service::findOrFail($id);
        $this->editingId = $service->id;
        $this->title = $service->title;
        $this->category = $service->category;
        $this->price = (string) $service->price;
        $this->duration_minutes = $service->duration_minutes;
        $this->description = (string) $service->description;
        $this->is_active = $service->is_active;
    }

    public function deleteService(int $id): void
    {
        Service::findOrFail($id)->delete();
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $this->flashMessage = 'Услуга удалена.';
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'category', 'price', 'description']);
        $this->duration_minutes = 30;
        $this->is_active = true;
    }

    public function with(): array
    {
        return [
            'services' => Service::orderBy('category')->orderBy('title')->get(),
        ];
    }
};
?>

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Управление услугами и ценами</h1>
        <p class="text-sm text-slate-600 mt-0.5">Добавление, редактирование стоимости и публикация медицинских услуг</p>
    </div>

    @if($flashMessage !== '')
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-4">
                    {{ $editingId ? 'Редактировать услугу' : 'Добавить услугу' }}
                </h2>

                <form wire:submit="saveService" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Название услуги *</label>
                        <input type="text" wire:model="title" class="w-full rounded-xl border-slate-300 text-sm">
                        @error('title') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Направление (категория) *</label>
                        <input type="text" wire:model="category" placeholder="Терапия, Диагностика..."
                               class="w-full rounded-xl border-slate-300 text-sm">
                        @error('category') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Цена (₽) *</label>
                            <input type="number" step="0.01" wire:model="price" class="w-full rounded-xl border-slate-300 text-sm">
                            @error('price') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Длительность (мин) *</label>
                            <input type="number" wire:model="duration_minutes" class="w-full rounded-xl border-slate-300 text-sm">
                            @error('duration_minutes') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Описание</label>
                        <textarea wire:model="description" rows="3" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="is_active" class="rounded border-slate-300 text-teal-600">
                        <span>Активна (отображается на сайте)</span>
                    </label>

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 bg-teal-600 text-white font-semibold py-2.5 rounded-xl hover:bg-teal-700 transition text-sm">
                            {{ $editingId ? 'Сохранить' : 'Добавить' }}
                        </button>
                        @if($editingId)
                            <button type="button" wire:click="resetForm"
                                    class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-medium hover:bg-slate-200">
                                Отмена
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                            <th class="py-3.5 px-4">Услуга</th>
                            <th class="py-3.5 px-4">Направление</th>
                            <th class="py-3.5 px-4">Цена</th>
                            <th class="py-3.5 px-4">Статус</th>
                            <th class="py-3.5 px-4 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($services as $service)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">{{ $service->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $service->duration_minutes }} мин.</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700">{{ $service->category }}</td>
                                <td class="py-3.5 px-4 font-bold whitespace-nowrap">{{ number_format($service->price, 0, ',', ' ') }} ₽</td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $service->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $service->is_active ? 'Активна' : 'Скрыта' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-3">
                                    <button wire:click="editService({{ $service->id }})" class="text-xs font-semibold text-teal-600 hover:text-teal-800">
                                        Изменить
                                    </button>
                                    <button wire:click="deleteService({{ $service->id }})" wire:confirm="Удалить эту услугу?"
                                            class="text-xs font-semibold text-red-600 hover:text-red-800">
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
