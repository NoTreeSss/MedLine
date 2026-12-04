<x-layouts::auth :title="__('Вход в личный кабинет — МедЛайн')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="'Вход в личный кабинет'"
            :description="'Введите ваш email и пароль для входа в систему клиники «МедЛайн»'"
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                label="Электронная почта"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="patient@medline.ru"
            />

            <div class="relative">
                <flux:input
                    name="password"
                    label="Пароль"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Введите пароль"
                    viewable
                />
            </div>

            <flux:checkbox name="remember" label="Запомнить меня" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full bg-teal-600 hover:bg-teal-700" data-test="login-button">
                    Войти
                </flux:button>
            </div>
        </form>

        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs text-slate-600 space-y-1">
            <div class="font-semibold text-slate-800">Тестовые учётные записи:</div>
            <div>Пациент: <span class="font-mono">patient@medline.ru</span> / <span class="font-mono">password</span></div>
            <div>Админ: <span class="font-mono">admin@medline.ru</span> / <span class="font-mono">password</span></div>
        </div>

        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600">
                <span>Нет аккаунта?</span>
                <flux:link :href="route('register')" wire:navigate>Зарегистрироваться</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
