@php
    $statusLabels = [
        'in_progress' => 'W realizacji',
        'planned' => 'Zaplanowane',
        'completed' => 'Zakończone',
    ];

    $perPage = 6;
    $totalItems = $assignments->count();
    $totalPages = max(1, (int) ceil($totalItems / $perPage));
@endphp

@if ($assignments->isEmpty())
    <p class="text-sm text-gray-600 dark:text-gray-400">
        Ta maszyna nie jest obecnie przypisana do żadnego zadania.
    </p>
@else
    <div
        x-data="{
            page: 1,
            perPage: {{ $perPage }},
            totalItems: {{ $totalItems }},
            totalPages: {{ $totalPages }},
            footerTarget: null,
            init() {
                this.$nextTick(() => {
                    const modal = this.$el.closest('.fi-modal-window') || this.$el.closest('[role=dialog]');
                    this.footerTarget = modal?.querySelector('.fi-modal-footer') ?? null;
                });
            },
            prev() {
                if (this.page > 1) {
                    this.page--;
                }
            },
            next() {
                if (this.page < this.totalPages) {
                    this.page++;
                }
            },
            isVisible(index) {
                const start = (this.page - 1) * this.perPage;
                return index >= start && index < start + this.perPage;
            }
        }"
    >
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;">
            @foreach ($assignments as $index => $item)
                @php
                    $rawStatus = (string) ($item['status'] ?? '');
                    $statusLabel = $statusLabels[$rawStatus] ?? ($rawStatus !== '' ? $rawStatus : 'Brak statusu');
                    $plannedStart = $item['planned_at'] ?? null;
                    $plannedEnd = $item['planned_end_at'] ?? null;
                @endphp

                <div
                    x-show="isVisible({{ $index }})"
                    style="padding: 16px; border-radius: 10px; border: 1px solid rgba(156, 163, 175, 0.35); background-color: rgba(255, 255, 255, 0.02); display: flex; flex-direction: column; justify-content: space-between; gap: 12px;"
                >
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <div style="font-weight: 600; font-size: 14px; line-height: 1.35;">
                            {{ $item['task_type'] }} — {{ $item['field_name'] }}
                        </div>

                        <div style="font-size: 12px; opacity: 0.85;">
                            <span>Operator: <strong>{{ $item['operator_name'] }}</strong></span>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 4px; font-size: 12px; opacity: 0.85; padding-top: 2px;">
                            <div>
                                <span>Planowane rozpoczęcie:</span>
                                <strong style="white-space: nowrap;">
                                    {{ $plannedStart ? \Illuminate\Support\Carbon::parse($plannedStart)->format('d-m-Y H:i') : 'Brak' }}
                                </strong>
                            </div>
                            <div>
                                <span>Planowane zakończenie:</span>
                                <strong style="white-space: nowrap;">
                                    {{ $plannedEnd ? \Illuminate\Support\Carbon::parse($plannedEnd)->format('d-m-Y H:i') : 'Brak' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div style="padding-top: 10px; margin-top: 2px; border-top: 1px solid rgba(156, 163, 175, 0.25); display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                        <div style="font-size: 12px; opacity: 0.85;">
                            <span>Status: <strong>{{ $statusLabel }}</strong></span>
                        </div>

                        @if (! empty($item['task_url']))
                            <a
                                href="{{ $item['task_url'] }}"
                                style="color: #89b329; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; white-space: nowrap;"
                            >
                                Przejdź do zadania
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div
            x-show="totalItems > perPage"
            x-init="
                $nextTick(() => {
                    const modal = $el.closest('.fi-modal-window') || $el.closest('[role=dialog]') || document;
                    const closeBtn = Array.from(modal.querySelectorAll('button')).find(
                        (btn) => btn.textContent?.trim().toLowerCase() === 'zamknij'
                    );
                    footerTarget =
                        modal.querySelector('.fi-modal-footer') ||
                        modal.querySelector('[class*=&quot;modal-footer&quot;]') ||
                        closeBtn?.parentElement ||
                        null;
                });
            "
            x-effect="
                if (footerTarget && $refs.pagerControls && $refs.pagerControls.parentElement !== footerTarget) {
                    footerTarget.style.display = 'flex';
                    footerTarget.style.alignItems = 'center';
                    footerTarget.style.width = '100%';
                    footerTarget.append($refs.pagerControls);
                }
            "
            style="margin-top: 14px; display: flex; align-items: center; justify-content: flex-end; width: 100%;"
        >
            <div
                x-ref="pagerControls"
                style="display: inline-flex; align-items: center; gap: 10px; margin-left: auto; padding: 4px 8px; border-radius: 10px; background-color: rgba(255, 255, 255, 0.04); border: 1px solid rgba(156, 163, 175, 0.25);"
            >
                <button
                    type="button"
                    @click="prev()"
                    :disabled="page <= 1"
                    :style="page <= 1
                        ? 'opacity: 0.3; cursor: not-allowed; background-color: transparent; border-color: rgba(156, 163, 175, 0.2);'
                        : 'opacity: 1; cursor: pointer; background-color: rgba(22, 101, 52, 0.35); border-color: rgba(137, 179, 41, 0.65); box-shadow: 0 0 0 1px rgba(22, 101, 52, 0.25);'"
                    style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; border-width: 1px; border-style: solid; color: #f3f4f6; font-size: 15px; font-weight: 700; transition: all 0.15s ease;"
                    title="Poprzednia strona"
                >
                    &larr;
                </button>

                <span
                    x-text="`${page} / ${totalPages}`"
                    style="font-size: 12px; font-weight: 600; color: #e5e7eb; padding: 0 6px; white-space: nowrap; letter-spacing: 0.02em;"
                ></span>

                <button
                    type="button"
                    @click="next()"
                    :disabled="page >= totalPages"
                    :style="page >= totalPages
                        ? 'opacity: 0.3; cursor: not-allowed; background-color: transparent; border-color: rgba(156, 163, 175, 0.2);'
                        : 'opacity: 1; cursor: pointer; background-color: rgba(22, 101, 52, 0.35); border-color: rgba(137, 179, 41, 0.65); box-shadow: 0 0 0 1px rgba(22, 101, 52, 0.25);'"
                    style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; border-width: 1px; border-style: solid; color: #f3f4f6; font-size: 15px; font-weight: 700; transition: all 0.15s ease;"
                    title="Następna strona"
                >
                    &rarr;
                </button>
            </div>
        </div>
    </div>
@endif