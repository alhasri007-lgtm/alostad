<x-filament-panels::page>
    <div class="space-y-7" dir="rtl">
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

        <section aria-labelledby="company-list-heading">
            <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="company-list-heading" class="text-xl font-bold text-gray-950 dark:text-white">المؤسسات والفروع</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">اختر الفرع الذي تريد العمل عليه من داخل المؤسسة.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">{{ $companies->count() }} مؤسسات</span>
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">{{ $branches->count() }} فروع</span>
                </div>
            </div>

            @if ($companies->isNotEmpty())
                <div class="space-y-8" style="display: flex; flex-direction: column; gap: 2rem;">
                    @foreach ($companies as $company)
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4 dark:border-white/10">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300">
                                        <x-filament::icon icon="heroicon-o-building-office-2" class="h-6 w-6" />
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-950 dark:text-white">{{ $company->name }}</h3>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $company->branches->count() }} فروع</p>
                                    </div>
                                </div>

                                @if (\App\Filament\Resources\Companies\CompanyResource::canView($company))
                                    <a href="{{ \App\Filament\Resources\Companies\CompanyResource::getUrl('view', ['record' => $company]) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-gray-200 px-3 py-1.5 text-sm font-semibold text-gray-700 no-underline transition hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5">
                                        عرض المؤسسة
                                        <x-filament::icon icon="heroicon-m-arrow-left" class="h-4 w-4" />
                                    </a>
                                @endif
                            </div>

                            @if ($company->branches->isNotEmpty())
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($company->branches as $branch)
                                        <article class="group flex flex-col rounded-xl border border-gray-200 bg-gray-50/50 p-6 transition duration-200 hover:border-amber-400 hover:bg-white hover:shadow-md dark:border-white/10 dark:bg-white/5 dark:hover:border-amber-400/70 dark:hover:bg-gray-900">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-300">
                                                    <x-filament::icon icon="heroicon-o-building-storefront" class="h-5 w-5" />
                                                </div>
                                                <span @class([
                                                    'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                                    'bg-success-50 text-success-700 dark:bg-success-400/10 dark:text-success-400' => $branch->is_active,
                                                    'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300' => ! $branch->is_active,
                                                ])>{{ $branch->is_active ? 'نشط' : 'غير نشط' }}</span>
                                            </div>

                                            <div class="mt-4 flex-1">
                                                <h4 class="text-base font-bold text-gray-950 dark:text-white">{{ $branch->name }}</h4>
                                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">رمز الفرع: <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $branch->code }}</span></p>
                                            </div>

                                            @if ($branch->is_active)
                                                <a href="{{ \App\Filament\Resources\Branches\BranchResource::getUrl('workspace', ['record' => $branch->getKey()]) }}" class="mt-4 inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-2 text-sm font-bold text-white no-underline transition hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                                    دخول إلى الفرع
                                                    <x-filament::icon icon="heroicon-m-arrow-left" class="h-4 w-4" />
                                                </a>
                                            @else
                                                <span aria-disabled="true" class="mt-4 inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-gray-100 px-4 py-2 text-sm font-bold text-gray-500 dark:bg-white/5 dark:text-gray-400">
                                                    الفرع غير نشط
                                                </span>
                                            @endif
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500 dark:text-gray-400">لا توجد فروع مضافة لهذه المؤسسة حتى الآن.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-gray-300 px-6 py-12 text-center dark:border-white/20">
                    <x-filament::icon icon="heroicon-o-building-office-2" class="mx-auto h-10 w-10 text-gray-400" />
                    <h3 class="mt-3 font-semibold text-gray-900 dark:text-white">لا توجد مؤسسات أو فروع متاحة</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">يمكنك البدء بإضافة مؤسسة جديدة من قسم إدارة النظام أعلاه.</p>
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>
