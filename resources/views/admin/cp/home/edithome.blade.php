?@extends('admin.cp.head')
@section('title')
    ุงู?ุตูุญุฉ ุงู?ุฑุฆู?ุณู?ุฉ
@endsection
@section('head')

@endsection
@section('app')



    @foreach ($homes as $home)
            <?php if($home->img!=null){?>
        <img style="height:100px;width:100px;border-radius:50%;" src="{{url('imgs/homes/',$home->img)}}" />
            <?php
        }else {?>
        <img style="width:100px;border-radius:50%;" src="{{url('imgs/homes/avatar1.png')}}" />
            <?php
        }
            ?></br></br>
        <form class="form-signin" action="{{route('homes.update_image',$home->home_id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <input type="file" name="imges" class="form-control-file" ></br>
                <button type="submit" class="btn btn-lg btn-primary btn-block">ุชุนุฏู?ู? ุงู?ุตู?ุฑุฉ</button>
            </div>
        </form>
        </br>
    @endforeach


    @foreach ($homes  as $home )
    <form class="form-signin" action="{{route('homes.update',$home->home_id)}}" method="post">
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
        <label class="formGroupExampleInput">ุงู?ู?ุบุฉ</label>
        <select class="custom-select" name="language_id" id="inputGroupSelect01">
            @foreach ($languages as $language)
                <option value="{{$language->language_id}}">{{$language->name}}</option>
            @endforeach
        </select></br></br>

        <label class="formGroupExampleInput">ุงู?ุธู?ู?ุฑ ุนู?ู? ุฌู?ุฌู?</label>
        <input type="text"  class="form-control" name="title" placeholder="ุงู?ุนู?ู?ุงู? ูู? ุฌู?ุฌู?" value="{{$home->title}}">
        <textarea class="form-control" name="describe" rows="3" placeholder="ุงู?ู?ุตู ุงู?ุฎุงุต ุจุฌู?ุฌู? (meta tag)">{{$home->describe}}</textarea>
        </textarea>
        <textarea class="form-control" name="kyword" rows="3" placeholder="ุงู?ู?ู?ู?ุงุช ุงู?ุฏุงู?ู? ุงู?ุฎุงุต ุจุฌู?ุฌู? (kyword)">{{$home->kyword}}</textarea></br>

        <label class="formGroupExampleInput">ุงู?ุชู?ุงุตู?</label>
        <input type="text"  class="form-control" name="phone" placeholder="ุฑู?ู? ุงู?ู?ุงุชู" value="{{$home->phone}}">
        <input type="text"  class="form-control" name="email" placeholder="ุงู?ุงู?ู?ู?ู?" value="{{$home->email}}">
        <input type="text"  class="form-control" name="adress" placeholder="ุงู?ุนู?ู?ุงู?" value="{{$home->adress}}"></br>

        <label class="formGroupExampleInput">ู?ู?ุงู?ุน ุงู?ุชู?ุงุตู? ุงู?ุงุฌุชู?ุงุนู?</label>
        <input type="text"  class="form-control" name="facebook" placeholder="facebook" value="{{$home->facebook}}">
        <input type="text"  class="form-control" name="instagram" placeholder="instagram" value="{{$home->instagram}}">
        <input type="text"  class="form-control" name="twitter" placeholder="twitter" value="{{$home->twitter}}">
        <input type="text"  class="form-control" name="linkedin" placeholder="linkedin" value="{{$home->linkedin}}">
        <input type="text"  class="form-control" name="pinterest" placeholder="pinterest" value="{{$home->pinterest}}">
        <input type="text"  class="form-control" name="youtube" placeholder="youtube" value="{{$home->youtube}}">
        <input type="text"  class="form-control" name="googleplay" placeholder="googleplay" value="{{$home->googleplay}}"></br>

        <button type="submit" class="btn btn-lg btn-primary btn-block">ุชุนุฏู?ู? ุงู?ู?ู?ู?ุน</button></br></br>

    </form>
    @endforeach



    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection


