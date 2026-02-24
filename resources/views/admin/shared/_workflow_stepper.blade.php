{{-- ================================================================
     Shared Workflow Stepper — يُستخدم في صفحات الإضافة الأربع
     المتغيرات المطلوبة:
       $currentStep  : int (1..4) — الخطوة الحالية
       $prevRoute    : string optional — رابط الخطوة السابقة
     ================================================================ --}}
@php
    $steps = [
        1 => ['label' => 'قسم رئيسي',   'icon' => 'fa-folder-open',  'route' => 'admin.cats.index'],
        2 => ['label' => 'قسم فرعي',    'icon' => 'fa-folder',       'route' => 'admin.cats.index'],
        3 => ['label' => 'منتج',        'icon' => 'fa-box',          'route' => 'admin.posts.index'],
        4 => ['label' => 'سعر',         'icon' => 'fa-tags',         'route' => 'admin.prices.index'],
    ];
@endphp

<div class="wf-stepper" dir="rtl" aria-label="خطوات الإضافة">
    <div class="wf-stepper__track">
        @foreach ($steps as $n => $step)
            @php
                $state = $n < $currentStep ? 'done'
                       : ($n == $currentStep ? 'active' : 'upcoming');
            @endphp

            {{-- Step node --}}
            <div class="wf-step wf-step--{{ $state }}" title="{{ $step['label'] }}">
                <div class="wf-step__circle">
                    @if ($state === 'done')
                        <i class="fas fa-check"></i>
                    @else
                        <i class="fas {{ $step['icon'] }}"></i>
                    @endif
                </div>
                <span class="wf-step__label">{{ $step['label'] }}</span>
            </div>

            {{-- Connector (not after last) --}}
            @if (!$loop->last)
                <div class="wf-step__connector wf-step__connector--{{ $state === 'done' ? 'filled' : 'empty' }}"></div>
            @endif
        @endforeach
    </div>

    {{-- Helper text --}}
    <p class="wf-stepper__hint">
        <i class="fas fa-info-circle me-1"></i>
        الخطوة {{ $currentStep }} من 4 —
        @if ($currentStep < 4)
            بعد الحفظ يمكنك المتابعة إلى الخطوة التالية مباشرة
        @else
            هذه هي الخطوة الأخيرة في رحلة الإضافة 🎉
        @endif
    </p>
</div>
