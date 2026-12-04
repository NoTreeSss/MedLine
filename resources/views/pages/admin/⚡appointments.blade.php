<?php

use App\Models\Appointment;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Управление записями — Админ-панель')] class extends Component
{
    public string $statusFilter = '';
    public string $dateFilter = '';
    public string $flashMessage = '';

    public function updateStatus(int $id, string $status): void
    {
        if (! in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            return;
        }

        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => $status]);
        $this->flashMessage = 'Статус записи #' . $id . ' обновлён.';
    }

    public function deleteAppointment(int $id): void
    {
        Appointment::findOrFail($id)->delete();
        $this->flashMessage = 'Запись #' . $id . ' удалена.';
    }

    public function with(): array
    {
        $query = Appointment::with(['user', 'doctor', 'service']);

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->dateFilter !== '') {
            $query->whereDate('appointment_date', $this->dateFilter);
        }

        return [
            'appointments' => $query->orderByDesc('appointment_date')->orderByDesc('appointment_time')->get(),
            'stats' => [
                'total' => Appointment::count(),
                'pending' => Appointment::where('status', 'pending')->count(),
                'confirmed' => Appointment::where('status', 'confirmed')->count(),
            ],
        ];
    }
};
?>

<div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Управление записями на приём</h1>
            <p class="text-sm text-slate-600 mt-0.5">Подтверждение заявок пациентов, контроль расписания и статусов визитов</p>
        </div>

        <div class="flex gap-3 text-xs font-semibold">
            <span class="bg-white border border-slate-200 px-3 py-2 rounded-xl">Всего: {{ $stats['total'] }}</span>
            <span class="bg-amber-50 text-amber-800 border border-amber-200 px-3 py-2 rounded-xl">Ожидают: {{ $stats['pending'] }}</span>
            <span class="bg-teal-50 text-teal-800 border border-teal-200 px-3 py-2 rounded-xl">Подтверждено: {{ $stats['confirmed'] }}</span>
        </div>
    </div>

    @if($flashMessage !== '')
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="bg-white p-4 rounded-2xl border border-slate-200 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Фильтр по статусу</label>
            <select wire:model.live="statusFilter" class="w-full rounded-xl border-slate-300 text-sm">
                <option value="">Все статусы</option>
                <option value="pending">Ожидает подтверждения</option>
                <option value="confirmed">Подтверждена</option>
                <option value="completed">Завершена</option>
                <option value="cancelled">Отменена</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Фильтр по дате</label>
            <input type="date" wire:model.live="dateFilter" class="w-full rounded-xl border-slate-300 text-sm">
        </div>

        <div class="flex items-end">
            <button type="button" wire:click="$set('statusFilter', ''); $set('dateFilter', '')"
                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium py-2 rounded-xl transition">
                Сбросить фильтры
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                    <th class="py-3.5 px-4">Дата и время</th>
                    <th class="py-3.5 px-4">Пациент</th>
                    <th class="py-3.5 px-4">Услуга и врач</th>
                    <th class="py-3.5 px-4">Статус</th>
                    <th class="py-3.5 px-4 text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($appointments as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900">{{ $item->appointment_date->format('d.m.Y') }}</div>
                            <div class="text-xs text-slate-500">{{ substr((string) $item->appointment_time, 0, 5) }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-slate-900">{{ $item->patient_name }}</div>
                            <div class="text-xs text-slate-500">{{ $item->patient_phone }}</div>
                            @if($item->comment)
                                <div class="text-xs text-slate-400 italic mt-0.5">{{ $item->comment }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-medium text-slate-900">{{ $item->service->title }}</div>
                            <div class="text-xs text-teal-700">{{ $item->doctor->full_name }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <select wire:change="updateStatus({{ $item->id }}, $event.target.value)"
                                    class="rounded-lg border-slate-300 text-xs font-medium">
                                <option value="pending" @selected($item->status === 'pending')>Ожидает подтверждения</option>
                                <option value="confirmed" @selected($item->status === 'confirmed')>Подтверждена</option>
                                <option value="completed" @selected($item->status === 'completed')>Завершена</option>
                                <option value="cancelled" @selected($item->status === 'cancelled')>Отменена</option>
                            </select>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <button wire:click="deleteAppointment({{ $item->id }})"
                                    wire:confirm="Удалить запись безвозвратно?"
                                    class="text-xs font-semibold text-red-600 hover:text-red-800">
                                Удалить
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500">
                            Записей по выбранным фильтрам нет.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
