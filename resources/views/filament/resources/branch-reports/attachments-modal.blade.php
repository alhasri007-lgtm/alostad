@php
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
@endphp

<div dir="rtl" x-data="{ previewUrl: null, previewType: null }" class="space-y-4">
    @if (empty($attachments))
        <p class="py-6 text-center text-sm text-gray-500 dark:text-gray-400">لا توجد مرفقات لهذا التقرير.</p>
    @else
        <ul class="divide-y divide-gray-200 rounded-xl border border-gray-200 dark:divide-white/10 dark:border-white/10">
            @foreach ($attachments as $path)
                @php
                    $url = $disk->url($path);
                    $name = basename($path);
                    $isPdf = \Illuminate\Support\Str::endsWith(strtolower($name), '.pdf');
                @endphp
                <li class="flex items-center justify-between gap-3 px-4 py-3">
                    <span class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ $name }}</span>
                    <div class="flex shrink-0 items-center gap-2">
                        <button
                            type="button"
                            @click="previewUrl = @js($url); previewType = @js($isPdf ? 'pdf' : 'image')"
                            title="معاينة المرفق"
                            aria-label="معاينة المرفق"
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-700 transition hover:bg-amber-50 hover:text-amber-700 dark:border-white/10 dark:text-gray-200 dark:hover:bg-amber-400/15 dark:hover:text-amber-300"
                        >
                            <x-filament::icon icon="heroicon-o-eye" class="h-5 w-5" />
                        </button>
                        <a
                            href="{{ $url }}"
                            download="{{ $name }}"
                            title="تنزيل المرفق"
                            aria-label="تنزيل المرفق"
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-700 no-underline transition hover:bg-primary-50 hover:text-primary-700 dark:border-white/10 dark:text-gray-200 dark:hover:bg-primary-400/15 dark:hover:text-primary-300"
                        >
                            <x-filament::icon icon="heroicon-o-arrow-down-tray" class="h-5 w-5" />
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>

        <template x-if="previewUrl">
            <div class="space-y-2 rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-white/10 dark:bg-gray-950">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">معاينة المرفق</span>
                    <button type="button" @click="previewUrl = null" class="text-xs font-semibold text-danger-600 hover:underline dark:text-danger-400">إغلاق المعاينة</button>
                </div>
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" alt="معاينة المرفق" class="mx-auto max-h-[65vh] rounded-lg object-contain" />
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="h-[65vh] w-full rounded-lg border-0"></iframe>
                </template>
            </div>
        </template>
    @endif
</div>
