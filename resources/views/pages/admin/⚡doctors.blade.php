<?php

use App\Models\Doctor;
use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Управление врачами — Админ-панель')] class extends Component
{
    public ?int $editingId = null;
    public string $full_name = '';
    public string $specialty = '';
    public int $experience_years = 5;
    public string $bio = '';
    public bool $is_active = true;
    public array $selectedServices = [];
    public string $flashMessage = '';

    public function saveDoctor(): void
    {
        $data = $this->validate([
            'full_name' => ['required', 'string', 'min:3', 'max:255'],
            'specialty' => ['required', 'string', 'min:2', 'max:255'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:70'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'is_active' => ['boolean'],
        ]);

        if ($this->editingId) {
            $doctor = Doctor::findOrFail($this->editingId);
            $doctor->update($data);
            $doctor->services()->sync($this->selectedServices);
            $this->flashMessage = 'Карточка врача обновлена.';
        } else {
            $doctor = Doctor::create($data);
            $doctor->services()->sync($this->selectedServices);
            $this->flashMessage = 'Новый специалист добавлен.';
        }

        $this->resetForm();
    }

    public function editDoctor(int $id): void
    {
        $doctor = Doctor::with('services')->findOrFail($id);
        $this->editingId = $doctor->id;
        $this->full_name = $doctor->full_name;
        $this->specialty = $doctor->specialty;
        $this->experience_years = $doctor->experience_years;
        $this->bio = (string) $doctor->bio;
        $this->is_active = $doctor->is_active;
        $this->selectedServices = $doctor->services->pluck('id')->map(fn ($id) => (string) $id)->toArray();
    }

    public function deleteDoctor(int $id): void
    {
        Doctor::findOrFail($id)->delete();
        if ($this->editingId === $id) {
            $this->resetForm();
        }
        $this->flashMessage = 'Специалист удалён.';
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'full_name', 'specialty', 'bio', 'selectedServices']);
        $this->experience_years = 5;
        $this->is_active = true;
    }

    public function with(): array
    {
        return [
            'doctors' => Doctor::with('services')->orderBy('full_name')->get(),
            'allServices' => Service::orderBy('title')->get(),
        ];
    }
};
?>

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Управление врачами</h1>
        <p class="text-sm text-slate-600 mt-0.5">Добавление специалистов, редактирование профиля и назначение оказываемых услуг</p>
    </div>

    @if($flashMessage !== '')
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-4">
                    {{ $editingId ? 'Редактировать врача' : 'Добавить врача' }}
                </h2>

                <form wire:submit="saveDoctor" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">ФИО врача *</label>
                        <input type="text" wire:model="full_name" class="w-full rounded-xl border-slate-300 text-sm">
                        @error('full_name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Специальность *</label>
                            <input type="text" wire:model="specialty" class="w-full rounded-xl border-slate-300 text-sm">
                            @error('specialty') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Стаж (лет) *</label>
                            <input type="number" wire:model="experience_years" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">О враче (квалификация)</label>
                        <textarea wire:model="bio" rows="3" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">Оказываемые услуги</label>
                        <div class="max-h-40 overflow-y-auto border border-slate-200 rounded-xl p-3 space-y-2">
                            @foreach($allServices as $service)
                                <label class="flex items-center gap-2 text-xs text-slate-700">
                                    <input type="checkbox" wire:model="selectedServices" value="{{ $service->id }}"
                                           class="rounded border-slate-300 text-teal-600">
                                    <span>{{ $service->title }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="is_active" class="rounded border-slate-300 text-teal-600">
                        <span>Активен (ведёт приём)</span>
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

        <div class="lg:col-span-7 space-y-4">
            @foreach($doctors as $doctor)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900">{{ $doctor->full_name }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $doctor->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $doctor->is_active ? 'Активен' : 'Скрыт' }}
                            </span>
                        </div>
                        <div class="text-xs text-teal-700 font-medium mt-0.5">{{ $doctor->specialty }} • стаж {{ $doctor->experience_years }} лет</div>
                        @if($doctor->services->isNotEmpty())
                            <div class="text-xs text-slate-500 mt-1">
                                Услуги: {{ $doctor->services->pluck('title')->join(', ') }}
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <button wire:click="editDoctor({{ $doctor->id }})" class="text-xs font-semibold text-teal-600 hover:text-teal-800">
                            Изменить
                        </button>
                        <button wire:click="deleteDoctor({{ $doctor->id }})" wire:confirm="Удалить врача?"
                                class="text-xs font-semibold text-red-600 hover:text-red-800">
                            Удалить
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
