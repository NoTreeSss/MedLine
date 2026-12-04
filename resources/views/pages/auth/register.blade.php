<x-layouts::auth :title="__('Регистрация пациента — МедЛайн')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="'Регистрация пациента'"
            :description="'Создайте аккаунт для онлайн-записи на приём к врачам клиники «МедЛайн»'"
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="name"
                label="ФИО"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                placeholder="Иванов Иван Иванович"
            />

            <flux:input
                name="email"
                label="Электронная почта"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="example@mail.ru"
            />

            <flux:input
                name="password"
                label="Пароль"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Минимум 8 символов"
                viewable
            />

            <flux:input
                name="password_confirmation"
                label="Подтверждение пароля"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Повторите пароль"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full bg-teal-600 hover:bg-teal-700" data-test="register-user-button">
                    Создать аккаунт
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600">
            <span>Уже зарегистрированы?</span>
            <flux:link :href="route('login')" wire:navigate>Войти</flux:link>
        </div>
    </div>
</x-layouts::auth>
