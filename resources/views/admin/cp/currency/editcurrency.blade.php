@extends('admin.cp.head')
@section('title')
    العملات
@endsection
@section('head')
@endsection
@section('app')

    <div class="Add" id="Add">
        <div class="content">
            <div class="form_add">
                @foreach ($currencys  as $currency )

                <form class="form-signin" action="{{route('currencys.update',$currency->currencie_id)}}" method="post">
                    @csrf
                    @method('PUT')
                @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <h6>اسم العمله</h6>
                    <input name="name" type="text" placeholder="اسم العمله" value="{{$currency->name}}">
                    <h6>سعرها</h6>
                    <input name="cost" type="text" placeholder="سعرها" value="{{$currency->cost}}">
                    <h6>الرمز</h6>
                    <input name="logo" type="text" placeholder="الرمز" value="{{$currency->logo}}">
                    <input type="submit" value="تعديل">
                </form>

            </div>

        </div>
    </div>
    @endforeach

@endsection
