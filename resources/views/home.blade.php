<x-guest-layout>
    <h1 class="text-3xl font-bold mb-6 text-gray-900 dark:text-gray-100">
        Storage of Things
    </h1>

    <p class="mb-4 text-gray-700 dark:text-gray-300">
        Это веб-приложение для организации хранения вещей.
        Вы можете создавать вещи, назначать места хранения
        и передавать их другим зарегистрированным пользователям.
    </p>

    <ul class="space-y-3 mt-6">
        <li>
            <a href="{{ route('login') }}" class="block text-blue-600 hover:underline">
                🔐 Войти
            </a>
        </li>
        <li>
            <a href="{{ route('register') }}" class="block text-blue-600 hover:underline">
                📝 Регистрация
            </a>
        </li>
    </ul>
</x-guest-layout>
