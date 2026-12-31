<x-filament-panels::page>
    <div class="space-y-7" dir="rtl">
        @include('filament.components.workspace-topbar', ['roleLabel' => $roleLabel])

        <section class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900 md:p-7">
            <div class="flex items-center gap-4">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300">
                    <x-filament::icon icon="heroicon-o-building-storefront" class="h-7 w-7" />
                </span>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">مساحة عمل الفرع</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-gray-950 dark:text-white">{{ $branch->name }}</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $branch->company?->name }} · رمز الفرع: <span class="font-semibold">{{ $branch->code }}</span></p>
                </div>
            </div>
            <a href="{{ \App\Filament\Pages\Dashboard::getUrl() }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 no-underline transition hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
                <x-filament::icon icon="heroicon-m-arrow-right" class="h-4 w-4" />
                العودة إلى قائمة الفروع
            </a>
        </section>

        <section aria-labelledby="branch-actions-heading">
            <div class="mb-4">
                <h2 id="branch-actions-heading" class="text-xl font-bold text-gray-950 dark:text-white">إجراءات الفرع</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">تعرض هذه القائمة الوحدات التي يتيحها دورك وصلاحياتك.</p>
            </div>

            @if (count($actions))
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($actions as $action)
                        @php
                            $iconClasses = [
                                'blue' => 'bg-blue-100 text-blue-700 dark:bg-blue-400/15 dark:text-blue-300',
                                'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300',
                                'emerald' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-300',
                                'violet' => 'bg-violet-100 text-violet-700 dark:bg-violet-400/15 dark:text-violet-300',
                                'slate' => 'bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-300',
                                'rose' => 'bg-rose-100 text-rose-700 dark:bg-rose-400/15 dark:text-rose-300',
                            ];
                            $cardClasses = 'group flex min-h-56 flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-200 dark:border-white/10 dark:bg-gray-900';
                            $cardClasses .= $action['url'] ? ' hover:-translate-y-1 hover:border-amber-400 hover:shadow-lg' : ' opacity-80';
                        @endphp
                        @if ($action['url'])
                            <a href="{{ $action['url'] }}" class="{{ $cardClasses }} text-gray-950 no-underline dark:text-white">
                        @else
                            <div class="{{ $cardClasses }} text-gray-950 dark:text-white">
                        @endif
                            <div class="flex items-start justify-between gap-4">
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $iconClasses[$action['color']] ?? $iconClasses['slate'] }}">
                                    <x-filament::icon :icon="$action['icon']" class="h-6 w-6" />
                                </span>
                                @if (! empty($action['comingSoon']))
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-white/10 dark:text-gray-300">قريباً</span>
                                @else
                                    <x-filament::icon icon="heroicon-m-arrow-left" class="h-5 w-5 text-gray-400 transition group-hover:-translate-x-1 group-hover:text-amber-600" />
                                @endif
                            </div>
                            <h3 class="mt-5 text-lg font-bold">{{ $action['label'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-400">{{ $action['description'] }}</p>
                        @if ($action['url'])
                            </a>
                        @else
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-gray-300 px-6 py-12 text-center dark:border-white/20">
                    <x-filament::icon icon="heroicon-o-lock-closed" class="mx-auto h-10 w-10 text-gray-400" />
                    <h3 class="mt-3 font-semibold text-gray-900 dark:text-white">لا توجد وحدات مسندة لهذا الفرع</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">راجع مدير النظام لإسناد الأدوار والصلاحيات المناسبة.</p>
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>
