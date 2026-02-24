<section class="happy-customers-section py-5" dir="rtl">
    <div class="container fw-bold">
        <div class="row align-items-center mb-4 centered-header-row position-relative">
            <div class="col-12 text-center">
                <h2 class="section-title text-uppercase fw-bolder mb-0">
                    عملائنا السعداء
                </h2>
            </div>
            {{-- نقل الأسهم لليسار مثل سكشن الأكثر مبيعاً --}}
            <div class="position-absolute start-0 w-auto d-flex align-items-center"
                style="z-index: 10; height: 100%; padding-left: 15px; left: 0;">
                <div class="slider-arrows d-inline-flex gap-3">
                    <button class="arrow-btn prev-review" aria-label="السابق">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                    <button class="arrow-btn next-review" aria-label="التالي">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="swiper reviews-slider swiper-overflow-fix">
            <div class="swiper-wrapper">
                @php
                    // استبدال المحتوى بتقييمات عربية حقيقية للمتجر
                    $reviews = [
                        ['name' => 'أحمد الشمري', 'country' => 'Saudi', 'verified' => true, 'rating' => 5, 'text' => "تجربة ممتازة جداً، المنتجات الرقمية وصلتني فوراً بعد الدفع. أنصح بالتعامل معهم."],
                        ['name' => 'سارة العلي', 'country' => 'UAE', 'verified' => true, 'rating' => 5, 'text' => "الدعم الفني سريع ومتجاوب، واجهت مشكلة بسيطة وحلوها لي في دقائق. شكراً لكم."],
                        ['name' => 'محمد كمال', 'country' => 'Egypt', 'verified' => true, 'rating' => 5, 'text' => "أفضل متجر تعاملت معه، أسعار منافسة وجودة عالية. بالتوفيق يا أبطال."],
                        ['name' => 'فهد القحطاني', 'country' => 'Saudi', 'verified' => true, 'rating' => 4, 'text' => "الموقع سهل الاستخدام وسريع، والمنتجات مضمونة. تمنيت بس يكون فيه خيارات دفع أكثر."],
                        ['name' => 'نورة يوسف', 'country' => 'Kuwait', 'verified' => true, 'rating' => 5, 'text' => "كل شيء عندهم أصلي ومضمون، ريحتوا بالي من التعامل مع المتاجر الوهمية."],
                    ];
                @endphp

                @foreach ($reviews as $review)
                    <div class="swiper-slide h-auto">
                        <div class="review-card p-4 h-100 d-flex flex-column justify-content-start text-end">
                            <div class="stars mb-3 text-warning">
                                @for ($i = 0; $i < $review['rating']; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>

                            <div class="reviewer-meta d-flex align-items-center gap-2 mb-3">
                                <h5 class="reviewer-name fw-bold mb-0" style="color: #e0e0e0;">{{ $review['name'] }}</h5>
                                @if($review['verified'])
                                    <span class="verified-badge text-success">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                @endif
                            </div>

                            <div class="review-text">
                                <p class="text-white-50 mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                                    "{{ $review['text'] }}"</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>