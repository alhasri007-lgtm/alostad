@php
    $user = auth()->user();
    $profileUrl = \Filament\Facades\Filament::getProfileUrl();
    $dashboardUrl = \App\Filament\Pages\Dashboard::getUrl();
    $isDashboard = request()->routeIs('filament.admin.pages.dashboard');
    $resolvedRoleLabel = $roleLabel ?? ($user?->roles()->pluck('label')->filter()->unique()->implode('، ') ?: 'مستخدم');
@endphp

<header dir="rtl" class="mb-6 grid grid-cols-1 items-center gap-4 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-sm dark:border-white/10 dark:bg-gray-900 md:grid-cols-[1fr_auto_1fr] md:px-7">
    <div class="flex flex-wrap items-center justify-center gap-3 md:justify-start">
        <a href="{{ $dashboardUrl }}" class="flex items-center text-gray-950 no-underline dark:text-white">
            @include('filament.brand-logo')
        </a>

        @if (! $isDashboard)
            <div class="flex items-center gap-2 border-r border-gray-200 pr-3 dark:border-white/10">
                <button type="button" onclick="window.history.back()" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 px-3 py-1.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
                    <x-filament::icon icon="heroicon-m-arrow-right" class="h-4 w-4" />
                    رجوع
                </button>
                <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-50 px-3 py-1.5 text-sm font-semibold text-amber-700 no-underline transition hover:bg-amber-100 dark:bg-amber-400/15 dark:text-amber-300 dark:hover:bg-amber-400/25">
                    <x-filament::icon icon="heroicon-o-home" class="h-4 w-4" />
                    الرئيسية
                </a>
            </div>
        @endif
    </div>

    <div class="order-first text-center md:order-none">
        <p class="text-lg font-bold text-gray-950 dark:text-white">مرحباً، {{ $user?->name }} <span class="font-medium text-gray-500 dark:text-gray-400">({{ $resolvedRoleLabel }})</span></p>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">نتمنى لك يوم عمل موفقاً</p>
    </div>

    <details class="group relative justify-self-center md:justify-self-end">
        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
            <x-filament::icon icon="heroicon-o-user-circle" class="h-5 w-5" />
            <span>{{ $user?->name }}</span>
            <x-filament::icon icon="heroicon-m-chevron-down" class="h-4 w-4 text-gray-400" />
        </summary>
        <div class="absolute left-0 z-20 mt-2 w-52 overflow-hidden rounded-xl border border-gray-200 bg-white p-1 shadow-lg dark:border-white/10 dark:bg-gray-900">
            @if ($profileUrl)
                <a href="{{ $profileUrl }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:text-gray-200 dark:hover:bg-white/5">
                    <x-filament::icon icon="heroicon-o-identification" class="h-4 w-4" /> الملف الشخصي
                </a>
            @endif
            <form method="POST" action="{{ \Filament\Facades\Filament::getLogoutUrl() }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-danger-600 hover:bg-danger-50 dark:text-danger-400 dark:hover:bg-danger-400/10">
                    <x-filament::icon icon="heroicon-o-arrow-left-on-rectangle" class="h-4 w-4" /> تسجيل الخروج
                </button>
            </form>
        </div>
    </details>
</header>
