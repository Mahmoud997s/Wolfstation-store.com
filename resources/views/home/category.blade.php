@extends('layouts.home')

@section('styles')
    <link href="{{ asset('css/main/home/category_cards.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/main/home/products_slider.css') }}">
@endsection

@section('content')
    <section class="intro_pages">
        <div class="container">
            <div class="links_1 mt-5">
                <img src="{{ url('imgs/cats', $cat->img) }}" alt="{{ $cat->name }}" class="img-fluid rounded">
                <div class="mt-4">
                    <h1 class="text-dark dark-mode-text">{{ $cat->name }}</h1>
                    <ul class="breadcrumb d-flex gap-2 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}"
                                class="text-decoration-none dark-mode-text dark-mode-link">@lang('category.home')</a>
                        </li>
                        <li class="dark-mode-text">></li>
                        <li>
                            <a href="#"
                                class="text-decoration-none dark-mode-text dark-mode-link">{{ $cat->name }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="products S4_home">
        <div class="container">
            <div class="section-title">
                <h2>@lang('category.categories')</h2>
                <p>@lang('category.all_categories')</p>
            </div>

            <div class="row">
                @forelse ($all_babs as $all_bab)
                    <?php
                    $amrwaae = ['%20', ' '];
                    $titel = $all_bab->url;
                    $urlbab = str_replace($amrwaae, '-', $titel);
                    $urlbab = $urlbab . '.html';
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="product-card-login-style h-100">
                            <!-- Image Container -->
                            <div class="product-img-wrapper position-relative d-block overflow-hidden" style="height: 220px; padding: 0;">
                                <a href="{{ route('group', $urlbab) }}" class="d-block w-100 h-100">
                                    <img src="{{ url('imgs/babs', $all_bab->img) }}" alt="{{ $all_bab->name }}"
                                        class="product-img w-100 h-100 object-fit-cover">
                                </a>
                            </div>

                            <!-- Content -->
                            <div class="p-3 text-center d-flex align-items-center justify-content-center" style="min-height: 60px;">
                                <h3 class="product-title mb-0 text-center" style="font-size: 1.1rem;">
                                    <a href="{{ route('group', $urlbab) }}" class="text-decoration-none text-white">
                                        {{ $all_bab->name }}
                                    </a>
                                </h3>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i>
                            @lang('category.no_products')
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
