<x-filament-panels::page>
    <div class="space-y-7" dir="rtl">
        @include('filament.components.workspace-topbar', ['roleLabel' => $roleLabel])

        <section aria-labelledby="branch-list-heading">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="branch-list-heading" class="text-xl font-bold text-gray-950 dark:text-white">اختر الفرع الذي تريد العمل عليه</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">ستظهر لك الإجراءات والبيانات المسموح بها في الفرع المحدد.</p>
                </div>
                <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">{{ $branches->count() }} فروع</span>
            </div>

            @if ($branches->isNotEmpty() || $canCreateBranch)
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($branches as $branch)
                        <article class="group flex flex-col rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-amber-400 hover:shadow-lg dark:border-white/10 dark:bg-gray-900 dark:hover:border-amber-400/70">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300">
                                    <x-filament::icon icon="heroicon-o-building-storefront" class="h-6 w-6" />
                                </div>
                                <span @class([
                                    'inline-flex rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-success-50 text-success-700 dark:bg-success-400/10 dark:text-success-400' => $branch->is_active,
                                    'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300' => ! $branch->is_active,
                                ])>{{ $branch->is_active ? 'نشط' : 'غير نشط' }}</span>
                            </div>

                            <div class="mt-5 flex-1">
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $branch->company?->name }}</p>
                                <h3 class="mt-1 text-lg font-bold text-gray-950 dark:text-white">{{ $branch->name }}</h3>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">رمز الفرع: <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $branch->code }}</span></p>
                            </div>

                            @if ($branch->is_active)
                                <a href="{{ \App\Filament\Resources\Branches\BranchResource::getUrl('workspace', ['record' => $branch->getKey()]) }}" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-2 text-sm font-bold text-white no-underline transition hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                    دخول إلى الفرع
                                    <x-filament::icon icon="heroicon-m-arrow-left" class="h-4 w-4" />
                                </a>
                            @else
                                <span aria-disabled="true" class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-gray-100 px-4 py-2 text-sm font-bold text-gray-500 dark:bg-white/5 dark:text-gray-400">
                                    الفرع غير نشط
                                </span>
                            @endif
                        </article>
                    @endforeach

                    @if ($canCreateBranch)
                        <a href="{{ \App\Filament\Resources\Branches\BranchResource::getUrl('create') }}" class="group flex min-h-64 flex-col items-center justify-center rounded-2xl border-2 border-dashed border-gray-300 bg-white/60 p-6 text-center text-gray-600 no-underline transition hover:border-primary-500 hover:bg-primary-50/60 hover:text-primary-700 dark:border-white/20 dark:bg-gray-900/50 dark:text-gray-300 dark:hover:border-primary-400 dark:hover:bg-primary-400/5 dark:hover:text-primary-300">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 transition group-hover:bg-primary-100 dark:bg-white/10 dark:group-hover:bg-primary-400/15">
                                <x-filament::icon icon="heroicon-o-plus" class="h-7 w-7" />
                            </span>
                            <span class="mt-4 text-lg font-bold">إضافة فرع جديد</span>
                            <span class="mt-1 text-sm opacity-75">إنشاء مساحة عمل جديدة</span>
                        </a>
                    @endif
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-gray-300 px-6 py-12 text-center dark:border-white/20">
                    <x-filament::icon icon="heroicon-o-map-pin" class="mx-auto h-10 w-10 text-gray-400" />
                    <h3 class="mt-3 font-semibold text-gray-900 dark:text-white">لا توجد فروع مسندة إلى حسابك</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">اطلب من مدير النظام إسناد فرع ودور إلى حسابك.</p>
                </div>
            @endif
        </section>

        @if (count($adminCards))
            <section aria-labelledby="admin-actions-heading">
                <div class="mb-4">
                    <h2 id="admin-actions-heading" class="text-xl font-bold text-gray-950 dark:text-white">إدارة النظام</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">إجراءات الإدارة المتاحة لحسابك.</p>
                </div>
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($adminCards as $card)
                        <a href="{{ $card['url'] }}" class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 text-gray-950 no-underline shadow-sm transition hover:-translate-y-1 hover:border-amber-400 hover:shadow-lg dark:border-white/10 dark:bg-gray-900 dark:text-white dark:hover:border-amber-400/70">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300">
                                <x-filament::icon :icon="$card['icon']" class="h-6 w-6" />
                            </span>
                            <span>
                                <span class="block font-bold">{{ $card['label'] }}</span>
                                <span class="mt-1 block text-sm text-gray-500 dark:text-gray-400">{{ $card['description'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-filament-panels::page>
