<?php

use App\Livewire\Actions\Logout;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')] #[Title('Личный кабинет — Клиника «МедЛайн»')] class extends Component
{
    public ?int $service_id = null;
    public ?int $doctor_id = null;
    public string $appointment_date = '';
    public string $appointment_time = '';
    public string $patient_name = '';
    public string $patient_phone = '';
    public string $comment = '';
    public string $flashMessage = '';

    public function mount(): void
    {
        $this->patient_name = auth()->user()->name;
        $this->appointment_date = now()->addDay()->toDateString();
    }

    public function updatedServiceId(): void
    {
        $this->doctor_id = null;
    }

    public function bookAppointment(): void
    {
        $this->validate([
            'service_id' => ['required', 'exists:services,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', Rule::in($this->availableSlots())],
            'patient_name' => ['required', 'string', 'min:2', 'max:255'],
            'patient_phone' => ['required', 'string', 'min:6', 'max:30'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'service_id.required' => 'Выберите медицинскую услугу.',
            'doctor_id.required' => 'Выберите врача.',
            'appointment_date.after_or_equal' => 'Дата приёма не может быть в прошлом.',
            'appointment_time.required' => 'Выберите время приёма.',
            'appointment_time.in' => 'Выбранное время уже занято или недоступно.',
            'patient_name.required' => 'Укажите ФИО пациента.',
            'patient_phone.required' => 'Укажите контактный телефон.',
        ]);

        $alreadyTaken = Appointment::where('doctor_id', $this->doctor_id)
            ->whereDate('appointment_date', $this->appointment_date)
            ->where('appointment_time', $this->appointment_time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($alreadyTaken) {
            $this->addError('appointment_time', 'Это время у выбранного врача только что заняли. Выберите другой слот.');
            return;
        }

        Appointment::create([
            'user_id' => auth()->id(),
            'service_id' => $this->service_id,
            'doctor_id' => $this->doctor_id,
            'appointment_date' => $this->appointment_date,
            'appointment_time' => $this->appointment_time,
            'status' => 'pending',
            'patient_name' => $this->patient_name,
            'patient_phone' => $this->patient_phone,
            'comment' => $this->comment ?: null,
        ]);

        $this->reset(['service_id', 'doctor_id', 'appointment_time', 'comment']);
        $this->flashMessage = 'Вы успешно записаны на приём! Статус заявки можно отслеживать в списке справа.';
    }

    public function cancelAppointment(int $id): void
    {
        $appointment = Appointment::where('user_id', auth()->id())->findOrFail($id);

        if (in_array($appointment->status, ['pending', 'confirmed'], true)) {
            $appointment->update(['status' => 'cancelled']);
            $this->flashMessage = 'Запись на приём отменена.';
        }
    }

    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }

    public function availableSlots(): array
    {
        $allSlots = ['09:00', '10:00', '10:30', '11:30', '13:00', '14:00', '15:30', '17:00', '18:30'];

        if (! $this->doctor_id || ! $this->appointment_date) {
            return $allSlots;
        }

        $busySlots = Appointment::where('doctor_id', $this->doctor_id)
            ->whereDate('appointment_date', $this->appointment_date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('appointment_time')
            ->map(fn ($time) => substr((string) $time, 0, 5))
            ->toArray();

        return array_values(array_diff($allSlots, $busySlots));
    }

    public function with(): array
    {
        $doctorsQuery = Doctor::where('is_active', true);

        if ($this->service_id) {
            $doctorsQuery->whereHas('services', fn ($q) => $q->where('services.id', $this->service_id));
        }

        return [
            'services' => Service::where('is_active', true)->orderBy('title')->get(),
            'doctors' => $doctorsQuery->orderBy('full_name')->get(),
            'slots' => $this->availableSlots(),
            'appointments' => Appointment::with(['doctor', 'service'])
                ->where('user_id', auth()->id())
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time')
                ->get(),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Шапка кабинета --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Личный кабинет пациента</h1>
            <p class="text-sm text-slate-600 mt-0.5">
                Добро пожаловать, <span class="font-semibold text-slate-900">{{ auth()->user()->name }}</span> ({{ auth()->user()->email }})
            </p>
        </div>

        <div class="flex items-center gap-3">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.appointments') }}" wire:navigate
                   class="text-sm font-semibold text-amber-800 bg-amber-100 px-4 py-2 rounded-xl hover:bg-amber-200 transition">
                    Перейти в админ-панель
                </a>
            @endif
            <button wire:click="logout"
                    class="text-sm font-medium text-slate-700 bg-slate-100 px-4 py-2 rounded-xl hover:bg-slate-200 transition">
                Выйти из аккаунта
            </button>
        </div>
    </div>

    @if($flashMessage !== '')
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ $flashMessage }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Форма онлайн-записи --}}
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Онлайн-запись на приём</h2>

                <form wire:submit="bookAppointment" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">1. Выберите услугу *</label>
                        <select wire:model.live="service_id" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">— Выберите услугу —</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->title }} ({{ number_format($service->price, 0, ',', ' ') }} ₽)
                                </option>
                            @endforeach
                        </select>
                        @error('service_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">2. Выберите специалиста *</label>
                        <select wire:model.live="doctor_id" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">— Выберите врача —</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->full_name }} ({{ $doctor->specialty }})</option>
                            @endforeach
                        </select>
                        @error('doctor_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">3. Дата приёма *</label>
                            <input type="date" wire:model.live="appointment_date" min="{{ now()->toDateString() }}"
                                   class="w-full rounded-xl border-slate-300 text-sm">
                            @error('appointment_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">4. Свободное время *</label>
                            <select wire:model="appointment_time" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="">— Время —</option>
                                @foreach($slots as $slot)
                                    <option value="{{ $slot }}">{{ $slot }}</option>
                                @endforeach
                            </select>
                            @error('appointment_time') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">ФИО пациента *</label>
                        <input type="text" wire:model="patient_name" class="w-full rounded-xl border-slate-300 text-sm">
                        @error('patient_name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Контактный телефон *</label>
                        <input type="text" wire:model="patient_phone" placeholder="+7 (900) 000-00-00"
                               class="w-full rounded-xl border-slate-300 text-sm">
                        @error('patient_phone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Комментарий или жалобы</label>
                        <textarea wire:model="comment" rows="2" placeholder="Необязательно"
                                  class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full bg-teal-600 text-white font-semibold py-2.5 rounded-xl hover:bg-teal-700 transition">
                        Подтвердить запись на приём
                    </button>
                </form>
            </div>
        </div>

        {{-- История и активные записи пациента --}}
        <div class="lg:col-span-7">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Мои записи на приём ({{ $appointments->count() }})</h2>

            @if($appointments->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
                    У вас пока нет записей на приём. Воспользуйтесь формой слева, чтобы выбрать услугу и врача.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($appointments as $item)
                        @php
                            $badgeClasses = match($item->status) {
                                'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'confirmed' => 'bg-teal-50 text-teal-800 border-teal-200',
                                'completed' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp

                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full border {{ $badgeClasses }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                    <span class="text-sm font-bold text-slate-900">
                                        {{ $item->appointment_date->format('d.m.Y') }} в {{ substr((string) $item->appointment_time, 0, 5) }}
                                    </span>
                                </div>

                                <div class="text-base font-bold text-slate-900">{{ $item->service->title }}</div>
                                <div class="text-sm text-teal-700 font-medium">Врач: {{ $item->doctor->full_name }}</div>
                                <div class="text-xs text-slate-500">
                                    Стоимость: {{ number_format($item->service->price, 0, ',', ' ') }} ₽ • Пациент: {{ $item->patient_name }} ({{ $item->patient_phone }})
                                </div>
                                @if($item->comment)
                                    <div class="text-xs text-slate-500 italic">Комментарий: {{ $item->comment }}</div>
                                @endif
                            </div>

                            @if(in_array($item->status, ['pending', 'confirmed'], true))
                                <div class="shrink-0">
                                    <button wire:click="cancelAppointment({{ $item->id }})"
                                            wire:confirm="Вы уверены, что хотите отменить эту запись?"
                                            class="text-xs font-semibold text-red-600 bg-red-50 border border-red-200 px-3.5 py-2 rounded-xl hover:bg-red-100 transition">
                                        Отменить запись
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
