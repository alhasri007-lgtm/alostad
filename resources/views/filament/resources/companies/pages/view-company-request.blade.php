<x-filament-panels::page>
    <style>
        .ostad-thread {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .ostad-panel {
            border-radius: 1rem;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .dark .ostad-panel {
            background: #18181b;
            border-color: #27272a;
        }
        .ostad-thread-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .ostad-status-open { background: #d1fae5; color: #065f46; }
        .ostad-status-closed { background: #f3f4f6; color: #374151; }
        .dark .ostad-status-open { background: rgba(16, 185, 129, 0.2); color: #6ee7b7; }
        .dark .ostad-status-closed { background: #27272a; color: #d4d4d8; }
        .ostad-thread-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.5rem;
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 0.5rem;
        }
        .dark .ostad-thread-meta {
            color: #a1a1aa;
        }
        .ostad-body {
            margin-top: 1rem;
            font-size: 0.96rem;
            line-height: 1.75;
            white-space: pre-wrap;
            color: #1f2937;
        }
        .dark .ostad-body {
            color: #e4e4e7;
        }
        .ostad-attachments {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            margin-top: 1rem;
        }
        .ostad-att-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 0.8rem;
            border-radius: 0.65rem;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            color: #1d4ed8;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
        }
        .ostad-att-chip:hover {
            border-color: #f59e0b;
            color: #b45309;
        }
        .dark .ostad-att-chip {
            background: #27272a;
            border-color: #3f3f46;
            color: #93c5fd;
        }
        .ostad-reply {
            padding: 1.1rem 1.25rem;
            border-radius: 0.85rem;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-right: 4px solid #f59e0b;
        }
        .dark .ostad-reply {
            background: #202024;
            border-color: #2f2f35;
            border-right-color: #f59e0b;
        }
        .ostad-textarea {
            width: 100%;
            min-height: 110px;
            border-radius: 0.75rem;
            border: 1px solid #d1d5db;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            background: #ffffff;
            color: #111827;
            resize: vertical;
        }
        .ostad-textarea:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.25);
        }
        .dark .ostad-textarea {
            background: #09090b;
            border-color: #3f3f46;
            color: #f4f4f5;
        }
        .ostad-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            border-radius: 0.65rem;
            background: #f59e0b;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
        }
        .ostad-btn:hover {
            background: #d97706;
        }
        .ostad-error {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: 0.35rem;
        }
    </style>

    @if($companyRequest)
        <div class="ostad-thread">
            {{-- بطاقة الطلب --}}
            <div class="ostad-panel">
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                    <h2 style="font-size: 1.2rem; font-weight: 800; margin: 0;">{{ $companyRequest->title }}</h2>
                    <span class="ostad-thread-badge {{ $companyRequest->status === 'open' ? 'ostad-status-open' : 'ostad-status-closed' }}">
                        {{ $companyRequest->status === 'open' ? 'مفتوح' : 'مغلق' }}
                    </span>
                </div>

                <div class="ostad-thread-meta">
                    <span>المرسل: <strong>{{ $companyRequest->creator?->name ?? '—' }}</strong></span>
                    <span>موجّه إلى: <strong>{{ $companyRequest->assignee?->name ?? '—' }}</strong></span>
                    <span>التاريخ: <strong>{{ $companyRequest->created_at?->format('Y-m-d H:i') }}</strong></span>
                </div>

                <div class="ostad-body">{{ $companyRequest->description }}</div>

                @if(! empty($companyRequest->attachments))
                    <div style="margin-top: 1.25rem; font-size: 0.85rem; font-weight: 700;">مرفقات الطلب:</div>
                    <div class="ostad-attachments">
                        @foreach($companyRequest->attachments as $path)
                            <a href="{{ $this->attachmentUrl($path) }}" target="_blank" rel="noopener noreferrer" class="ostad-att-chip">
                                <span>{{ $this->isImage($path) ? '🖼️' : '📎' }}</span>
                                <span>{{ basename($path) }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- قائمة الردود --}}
            <div class="ostad-panel">
                <div style="font-size: 1.05rem; font-weight: 700; margin-bottom: 1rem;">
                    الردود ({{ $companyRequest->replies->count() }})
                </div>

                @if($companyRequest->replies->isEmpty())
                    <div style="color: #6b7280; font-size: 0.9rem; padding: 0.5rem 0;">لا توجد ردود على هذا الطلب بعد.</div>
                @else
                    <div style="display: flex; flex-direction: column; gap: 0.9rem;">
                        @foreach($companyRequest->replies as $reply)
                            <div class="ostad-reply">
                                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0.5rem; font-size: 0.84rem; color: #6b7280;">
                                    <strong style="color: inherit;">{{ $reply->author?->name ?? 'مستخدم' }}</strong>
                                    <span>{{ $reply->created_at?->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="ostad-body" style="margin-top: 0.5rem;">{{ $reply->body }}</div>

                                @if(! empty($reply->attachments))
                                    <div class="ostad-attachments">
                                        @foreach($reply->attachments as $path)
                                            <a href="{{ $this->attachmentUrl($path) }}" target="_blank" rel="noopener noreferrer" class="ostad-att-chip">
                                                <span>{{ $this->isImage($path) ? '🖼️' : '📎' }}</span>
                                                <span>{{ basename($path) }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- إضافة رد جديد --}}
            <div class="ostad-panel">
                <div style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.85rem;">إضافة رد</div>

                <form wire:submit="submitReply" style="display: flex; flex-direction: column; gap: 0.9rem;">
                    <div>
                        <textarea
                            wire:model="replyBody"
                            class="ostad-textarea"
                            placeholder="اكتب ردك هنا..."
                        ></textarea>
                        @error('replyBody')
                            <div class="ostad-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">
                            مرفقات الرد (اختياري — صور أو PDF أو Office، بحد أقصى 5 ميجا لكل ملف)
                        </label>
                        <input
                            type="file"
                            wire:model="replyAttachments"
                            multiple
                            accept=".pdf,.jpg,.jpeg,.png,.webp,.gif,.doc,.docx,.xls,.xlsx"
                            style="font-size: 0.85rem;"
                        />
                        <div wire:loading wire:target="replyAttachments" style="font-size: 0.82rem; color: #b45309; margin-top: 0.25rem;">
                            جارٍ رفع الملفات...
                        </div>
                        @error('replyAttachments.*')
                            <div class="ostad-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="ostad-btn" wire:loading.attr="disabled">
                            <span>إرسال الرد</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-filament-panels::page>
