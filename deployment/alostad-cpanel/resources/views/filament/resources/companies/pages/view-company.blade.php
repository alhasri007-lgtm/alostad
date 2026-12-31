<x-filament-panels::page>
    <style>
        .ostad-hub {
            display: flex;
            flex-direction: column;
            gap: 1.75rem;
        }
        .ostad-hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1.25rem;
            padding: 1.25rem 1.5rem;
            border-radius: 1rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }
        .dark .ostad-hero {
            background: #18181b;
            border-color: #27272a;
        }
        .ostad-logo {
            width: 4.25rem;
            height: 4.25rem;
            border-radius: 0.9rem;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid #e5e7eb;
        }
        .ostad-logo-fallback {
            width: 4.25rem;
            height: 4.25rem;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-size: 1.75rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ostad-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.25rem;
            margin-top: 0.35rem;
            font-size: 0.875rem;
            color: #6b7280;
        }
        .dark .ostad-meta {
            color: #a1a1aa;
        }
        .ostad-section-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.9rem;
        }
        .dark .ostad-section-title {
            color: #f4f4f5;
        }
        .ostad-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }
        .ostad-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.75rem;
            padding: 1.75rem 1.25rem;
            border-radius: 1rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            text-decoration: none;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .ostad-card:hover {
            transform: translateY(-3px);
            border-color: #f59e0b;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.14);
        }
        .dark .ostad-card {
            background: #18181b;
            border-color: #27272a;
        }
        .dark .ostad-card:hover {
            border-color: #f59e0b;
        }
        .ostad-icon-box {
            width: 4rem;
            height: 4rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ostad-icon-amber { background: #fef3c7; color: #b45309; }
        .ostad-icon-blue { background: #dbeafe; color: #1d4ed8; }
        .ostad-icon-emerald { background: #d1fae5; color: #047857; }
        .ostad-icon-slate { background: #f1f5f9; color: #334155; }
        .dark .ostad-icon-amber { background: rgba(245, 158, 11, 0.18); color: #fbbf24; }
        .dark .ostad-icon-blue { background: rgba(59, 130, 246, 0.18); color: #60a5fa; }
        .dark .ostad-icon-emerald { background: rgba(16, 185, 129, 0.18); color: #34d399; }
        .dark .ostad-icon-slate { background: rgba(148, 163, 184, 0.16); color: #cbd5e1; }
        .ostad-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #111827;
        }
        .dark .ostad-card-title {
            color: #f4f4f5;
        }
        .ostad-card-desc {
            font-size: 0.85rem;
            color: #6b7280;
            line-height: 1.5;
        }
        .dark .ostad-card-desc {
            color: #a1a1aa;
        }
        .ostad-badges {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.4rem;
            margin-top: 0.25rem;
        }
        .ostad-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .ostad-badge-neutral { background: #f3f4f6; color: #374151; }
        .ostad-badge-warning { background: #fef3c7; color: #92400e; }
        .ostad-badge-success { background: #d1fae5; color: #065f46; }
        .ostad-badge-danger { background: #fee2e2; color: #991b1b; }
        .dark .ostad-badge-neutral { background: #27272a; color: #d4d4d8; }
        .dark .ostad-badge-warning { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
        .dark .ostad-badge-success { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
        .dark .ostad-badge-danger { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }
        .ostad-branches-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
        }
        .ostad-branch-card {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            padding: 1rem 1.1rem;
            border-radius: 0.9rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            color: #111827;
            text-decoration: none;
            transition: transform 0.14s ease, border-color 0.14s ease, box-shadow 0.14s ease;
        }
        .ostad-branch-card:hover {
            transform: translateY(-2px);
            border-color: #f59e0b;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        }
        .dark .ostad-branch-card {
            background: #18181b;
            border-color: #27272a;
            color: #f4f4f5;
        }
        .ostad-branch-icon {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .ostad-empty {
            padding: 2rem;
            text-align: center;
            border-radius: 1rem;
            border: 1px dashed #d1d5db;
            color: #6b7280;
        }
        .dark .ostad-empty {
            border-color: #3f3f46;
            color: #a1a1aa;
        }
    </style>

    <div class="ostad-hub">
        {{-- بيانات المؤسسة المختصرة --}}
        <div class="ostad-hero">
            @if($company->logo)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($company->logo) }}" alt="{{ $company->name }}" class="ostad-logo" />
            @else
                <div class="ostad-logo-fallback">{{ mb_substr($company->name, 0, 1) }}</div>
            @endif
            <div style="flex: 1; min-width: 200px;">
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.25rem; font-weight: 800;">{{ $company->name }}</span>
                    <span class="ostad-badge {{ $company->is_active ? 'ostad-badge-success' : 'ostad-badge-danger' }}">
                        {{ $company->is_active ? 'نشطة' : 'غير نشطة' }}
                    </span>
                </div>
                <div class="ostad-meta">
                    @if($company->legal_name)
                        <span>{{ $company->legal_name }}</span>
                    @endif
                    @if($company->commercial_register)
                        <span>السجل التجاري: <strong>{{ $company->commercial_register }}</strong></span>
                    @endif
                    @if($company->tax_number)
                        <span>الرقم الضريبي: <strong>{{ $company->tax_number }}</strong></span>
                    @endif
                    @if($company->currency)
                        <span>العملة: <strong>{{ $company->currency }}</strong></span>
                    @endif
                </div>
            </div>
        </div>

        {{-- الأيقونات الرئيسية الثلاث --}}
        <div>
            <div class="ostad-section-title">أقسام المؤسسة</div>
            <div class="ostad-grid-3">
                <a href="{{ $documentsUrl }}" class="ostad-card">
                    <div class="ostad-icon-box ostad-icon-amber">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 2rem; height: 2rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <div class="ostad-card-title">مستندات المؤسسة</div>
                    <div class="ostad-card-desc">السجل التجاري والرخص والمستندات الرسمية مع تواريخ الانتهاء والنسخ الورقية</div>
                    <div class="ostad-badges">
                        <span class="ostad-badge ostad-badge-neutral">{{ $documentsCount }} مستند</span>
                        @if($expiringDocumentsCount > 0)
                            <span class="ostad-badge ostad-badge-danger">{{ $expiringDocumentsCount }} قريب الانتهاء / منتهٍ</span>
                        @endif
                    </div>
                </a>

                <a href="{{ $reportsUrl }}" class="ostad-card">
                    <div class="ostad-icon-box ostad-icon-blue">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 2rem; height: 2rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                    </div>
                    <div class="ostad-card-title">التقارير اليومية</div>
                    <div class="ostad-card-desc">متابعة وإضافة التقارير اليومية للمؤسسة مع العنوان والوصف والتاريخ</div>
                    <div class="ostad-badges">
                        <span class="ostad-badge ostad-badge-neutral">{{ $reportsCount }} تقرير</span>
                        @if($todayReportsCount > 0)
                            <span class="ostad-badge ostad-badge-success">{{ $todayReportsCount }} اليوم</span>
                        @endif
                    </div>
                </a>

                <a href="{{ $requestsUrl }}" class="ostad-card">
                    <div class="ostad-icon-box ostad-icon-emerald">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 2rem; height: 2rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </div>
                    <div class="ostad-card-title">الطلبات</div>
                    <div class="ostad-card-desc">إرسال الطلبات وتوجيهها للمستخدمين مع الردود والمرفقات وحالة الطلب</div>
                    <div class="ostad-badges">
                        <span class="ostad-badge ostad-badge-neutral">{{ $requestsCount }} طلب</span>
                        @if($openRequestsCount > 0)
                            <span class="ostad-badge ostad-badge-warning">{{ $openRequestsCount }} مفتوح</span>
                        @endif
                    </div>
                </a>
            </div>
        </div>

        {{-- الفروع كأيقونات قابلة للدخول --}}
        <div>
            <div class="ostad-section-title">فروع المؤسسة ({{ $branches->count() }})</div>
            @if($branches->isEmpty())
                <div class="ostad-empty">لا توجد فروع مسجلة لهذه المؤسسة حتى الآن.</div>
            @else
                <div class="ostad-branches-grid">
                    @foreach($branches as $branch)
                        @php
                            $branchUrl = $canOpenBranch($branch)
                                ? \App\Filament\Resources\Branches\BranchResource::getUrl('edit', ['record' => $branch])
                                : null;
                        @endphp
                        <{{ $branchUrl ? 'a' : 'div' }} @if($branchUrl) href="{{ $branchUrl }}" @endif class="ostad-branch-card">
                            <div class="ostad-branch-icon {{ $branch->is_main ? 'ostad-icon-amber' : 'ostad-icon-slate' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width: 1.45rem; height: 1.45rem;">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                                </svg>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.4rem; flex-wrap: wrap;">
                                    <span style="font-weight: 700; font-size: 0.95rem; color: inherit;">{{ $branch->name }}</span>
                                    @if($branch->is_main)
                                        <span class="ostad-badge ostad-badge-warning" style="padding: 0.1rem 0.45rem; font-size: 0.7rem;">رئيسي</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.8rem; color: #6b7280; margin-top: 0.25rem;">
                                    رمز: {{ $branch->code }}
                                    @if($branch->phone)
                                        · {{ $branch->phone }}
                                    @endif
                                </div>
                                <div style="display: flex; gap: 0.35rem; margin-top: 0.45rem; flex-wrap: wrap;">
                                    <span class="ostad-badge ostad-badge-neutral" style="padding: 0.1rem 0.5rem; font-size: 0.72rem;">{{ $branch->warehouses_count }} مستودع</span>
                                    <span class="ostad-badge {{ $branch->is_active ? 'ostad-badge-success' : 'ostad-badge-danger' }}" style="padding: 0.1rem 0.5rem; font-size: 0.72rem;">
                                        {{ $branch->is_active ? 'نشط' : 'غير نشط' }}
                                    </span>
                                </div>
                            </div>
                        </{{ $branchUrl ? 'a' : 'div' }}>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
