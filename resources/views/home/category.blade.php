@extends('layouts.home')

@section('styles')
    <link href="{{ asset('css/main/home/category_cards.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
@endsection

@section('content')
    <section class="intro_pages">
        <div class="container">
            <div class="links_1 mt-5 position-relative d-flex flex-column align-items-center">
                <!-- صورة القسم - تكبير وتغليف داخل برواز زجاجي (Glassmorphism) -->
                <div class="glass-panel p-2 mb-0" style="width: 65%; max-width: 800px; border-radius: 20px; border: 1px solid rgba(212, 175, 55, 0.3); background: rgba(0, 0, 0, 0.4); box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
                    <img src="{{ url('imgs/cats', $cat->img) }}" alt="{{ $cat->name }}" class="img-fluid w-100" style="border-radius: 15px; object-fit: cover; max-height: 350px;">
                </div>

                <!-- حاوية العناوين الطائرة (نصفها على الصورة ونصفها خارجها) -->
                <div class="titles-flying-container d-flex flex-column align-items-center" style="margin-top: -25px; z-index: 10;">
                    <!-- عنوان القسم الرئيسي (دورات وكتب رقمية) -->
                    <div class="glass-panel text-center" style="padding: 12px 45px; border-radius: 50px; border: 1px solid rgba(212, 175, 55, 0.5); background: rgba(20, 20, 20, 0.85); box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
                        <h1 class="mb-0 m-0 text-white" style="font-weight: 700; font-size: 1.4rem; text-shadow: 0 2px 10px rgba(0,0,0,0.8);">{{ $cat->name }}</h1>
                    </div>
                    
                    <!-- عنوان (جميع الأقسام) تحتها بـ 3 بكسل تماماً، مصغر بنسبة 20% -->
                    <div class="glass-panel text-center" style="margin-top: 3px; padding: 6px 30px; border-radius: 50px; border: 1px solid rgba(212, 175, 55, 0.25); background: rgba(10, 10, 10, 0.7); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px);">
                        <h2 class="mb-0 m-0 text-gold" style="font-size: 1.15rem; font-weight: 700; text-shadow: 0 2px 8px rgba(0,0,0,0.8);">@lang('category.all_categories')</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="products S4_home pt-5">
        <div class="container">

            <div class="row">
                @forelse ($all_babs as $all_bab)
                    <?php
                    $amrwaae = ['%20', ' '];
                    $titel = $all_bab->url;
                    $urlbab = str_replace($amrwaae, '-', $titel);
                    $urlbab = $urlbab . '.html';
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="glass-panel h-100 d-flex flex-column p-3" style="border-radius: 16px; border: 1px solid rgba(212, 175, 55, 0.15); background: rgba(20, 20, 20, 0.6); box-shadow: 0 8px 25px rgba(0,0,0,0.2); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.borderColor='rgba(212, 175, 55, 0.4)'; this.style.boxShadow='0 12px 30px rgba(212, 175, 55, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(212, 175, 55, 0.15)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.2)';">
                            <a href="{{ route('group', $urlbab) }}" class="d-block w-100 h-100 text-decoration-none d-flex flex-column">
                                <!-- Image Container -->
                                <div class="position-relative w-100 overflow-hidden mb-3" style="height: 180px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                                    <img src="{{ url('imgs/babs', $all_bab->img) }}" alt="{{ $all_bab->name }}"
                                        class="w-100 h-100" style="object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.08)';" onmouseout="this.style.transform='scale(1)'">
                                </div>

                                <!-- Content -->
                                <div class="mt-auto text-center w-100 pb-1">
                                    <h3 class="mb-0 text-white" style="font-size: 1.15rem; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                                        {{ $all_bab->name }}
                                    </h3>
                                </div>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-4 d-flex justify-content-center align-items-center" style="min-height: 30vh;">
                        <div class="glass-panel text-center p-4 mx-auto" style="max-width: 380px; width: 100%; border-radius: 16px; border: 1px solid rgba(212, 175, 55, 0.15); background: rgba(20, 20, 20, 0.6); box-shadow: 0 8px 25px rgba(0,0,0,0.4); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
                            <div class="mb-3">
                                <i class="fas fa-box-open mb-2" style="color: rgba(212, 175, 55, 0.85); font-size: 3rem; filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.3));"></i>
                            </div>
                            <h3 class="text-white mb-2" style="font-weight: 600; font-size: 1.2rem;">@lang('category.no_products')</h3>
                            <p class="mb-0" style="font-size: 0.9rem; color: rgba(255, 255, 255, 0.4); line-height: 1.5;">عفواً، لا توجد منتجات متوفرة في هذا القسم حالياً، يرجى تصفح الأقسام الأخرى.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
