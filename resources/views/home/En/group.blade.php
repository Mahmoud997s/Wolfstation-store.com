@extends('home.En.head')
@section('content')
    @foreach ($babs as $bab)
        <?php
            $amrwaae = ['%20', ' '];
            $titel = $bab->name;
            $urlbab = str_replace($amrwaae, '-', $titel);
            $urlbab = $bab->bab_id . '-' . $urlbab . '.html';
                ?>
        <section class="intro_pages">
            <div class="container">

                <div class="links_1 mt-5">
                    <img src="{{ url('imgs/babs', $bab->img) }}" alt="">
                    <div class="">
                        <h1>{{ $bab->name }}</h1>
                        <ul>
                            <li> <a href="{{ url('/') }}">الصفحة الرئيسية</a> </li>
                            >>
                            @foreach ($all_cats as $all_cat)
                                @if ($all_cat->cat_id == $bab->cat_id)
                                            <?php
                                    $amrwaae = ['%20', ' '];
                                    $titel = $all_cat->name;
                                    $urlcat = str_replace($amrwaae, '-', $titel);
                                    $urlcat = $all_cat->cat_id . '-' . $urlcat . '.html';
                                                            ?>
                                            <li> <a href="{{ route('category', $urlcat) }}">{{ $all_cat->name }}</a> </li>
                                            >>
                                @endif
                            @endforeach
                            <li> <a href="{{ route('group', $urlbab) }}">{{ $bab->name }}</a> </li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>


        <section class="products S4_home">
            <div class="container">
                <div class="row">

                <div class="row mb-5 mt-4 justify-content-center">
                    <div class="col-lg-10">
                        <div class="products-search-bar-floating d-flex flex-wrap gap-3 align-items-center" style="background: transparent; border: none; padding: 0;">
                            <div class="search-input-wrapper flex-grow-1 position-relative">
                                <i class="fa-solid fa-magnifying-glass position-absolute text-gold" style="top:50%; transform:translateY(-50%); right: 15px; color: #d4af37;"></i>
                                <input type="text" class="products-search-input wolf-input-style"
                                    placeholder=" Search for a product... " 
                                    style="padding-right: 45px; background: rgba(30,30,30,0.5); border: 1px solid rgba(212,175,55,0.3); color: #fff; width: 100%; border-radius: 30px; height: 50px;">
                            </div>
                            <div class="sort-select-wrapper">
                                <select class="products-sort-select wolf-select-style" 
                                    style="background: rgba(30,30,30,0.5); border: 1px solid rgba(212,175,55,0.3); color: #fff; border-radius: 30px; height: 50px; padding: 0 20px;">
                                    <option selected>Sort by</option>
                                    <option value="1">Price</option>
                                    <option value="2">Best Selling</option>
                                    <option value="3">Top Rated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                    @foreach ($all_posts as $all_post)
                            <?php        $conid = ''; ?>

                            <?php
                        $amrwaae = ['%20', ' '];
                        $titel = $all_post->url;
                        $urlpost = str_replace($amrwaae, '-', $titel);
                        $urlpost = $all_post->post_id . '-' . $urlpost . '.html';
                                        ?>
                            <div class="col-lg-2">
                                <div class=" box ">
                                    <div class="item">
                                        <?php
                        $amrwaae = ['%20', ' '];
                        $titel = $all_post->url;
                        $urlpost = str_replace($amrwaae, '-', $titel);
                        $urlpost = $all_post->post_id . '-' . $urlpost . '.html';
                                                    ?>
                                        <a href="{{ route('product', $urlpost) }}"><img style="width:;height:150px;"
                                                src="{{ url('imgs/posts', $all_post->img) }}" alt=""></a>
                                        @if ($all_post->shoo != 1)
                                            <div class="sold_out">
                                                نفذت الكميه
                                            </div>
                                        @endif
                                        {{ $all_post->post_id }}
                                        @foreach ($all_cats as $all_cat)
                                            @if ($all_cat->cat_id == $all_post->cat_id)
                                                <span>{{ $all_cat->name }}</span>
                                            @endif
                                        @endforeach
                                        <h3> <a href="{{ route('product', $urlpost) }}">{{ $all_post->name }}</a> </h3>
                                        <?php        $tre = 0; ?>
                                        @foreach ($post_cons as $post_con)
                                            @if (($post_con->post_id == $all_post->post_id) & ($tre == 0))
                                                        <span>{{ $post_con->name }}</span>
                                                        <span>{{ number_format($post_con->le / session('currencie_cost'), 2, '.', '') }}
                                                            {{ session('currencie_name') }}</span>
                                                        <?php                $conid = $post_con->post_con_id;
                                                $tre = 1; ?>
                                                        @if ($all_post->le)
                                                            <button onclick="addcart{{ $conid }}()" class="link_button add-to-cart">اضف السله </button>

                                                            <button onclick="addfav{{ $conid }}()" class="link_button heart"> <i
                                                                    class="fa-regular fa-heart"></i> </button>
                                                        @endif
                                            @endif
                                        @endforeach


                                    </div>
                                </div>
                            </div>
                            <script type="text/javascript">
                                function addcart{{ $conid }}() {
                                    $.ajax({
                                        type: 'POST',
                                        url: '{{ route('addcartpost', $conid) }}',
                                        data: {
                                            _token: '{{ csrf_token() }}'
                                        },
                                        success: function (data) {
                                            if (data >= 1) {
                                                $("#cartnum").text(data);
                                            }
                                        }
                                    });
                                }

                                function addfav{{ $conid }}() {
                                    $.ajax({
                                        type: 'POST',
                                        url: '{{ route('addfavtpost', $conid) }}',
                                        data: {
                                            _token: '{{ csrf_token() }}'
                                        },
                                        success: function (datae) {
                                            if (datae >= 1) {
                                                $("#favnum").text(datae);
                                            }
                                        }
                                    });
                                }
                            </script>
                    @endforeach
                </div>
            </div>
            </div>
        </section>
    @endforeach


    <div id="popup">
        <button class="btn btn-dark" id="out"
            style="color:white!important;  background-color: rgb(245, 107, 107);border:none"> <i class="fa-solid fa-x"></i>
        </button>

        <span id="popupMessage"></span>

    </div>
@endsection