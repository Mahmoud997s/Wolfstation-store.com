@extends('layouts.home')
@section('content')
    <div class="user_packeges">

        <div class="row">
            @foreach ($plans as $plan)
                @if ($plan->shoo == 1)
                    @if ($plan->instok == 1)
                        <div class="col-lg-3 col-md-6">
                            <div class="box">
                                <img src="{{ url('imgs/plans', $plan->img) }}" alt="">
                                <h3> {{ $plan->title }}</h3>
                                <h3> {{ $plan->plan_id }}</h3>
                                <p>
                                    {{ $plan->describe }}
                                </p>
                                <p>
                                    {{ $plan->le }}
                                </p>
                                <p>
                                    {{ $plan->discount }}%
                                </p>
                                <form class="Login_form" action="{{ route('add', $plan->plan_id) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <button class="add-to-cart"> ترقيه </button>
                                </form>

                            </div>
                        </div>
                    @endif
                @endif
            @endforeach

        </div>
    </div>
@endsection
