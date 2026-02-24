@extends('admin.cp.head')
@section('title')
    الصفحة الرئيسية
@endsection
@section('head')
@endsection
@section('app')


    <form class="form-signin" action="{{ route('homes.store') }}" method="post">
        @csrf
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label class="formGroupExampleInput">اللغة</label>
        <select class="custom-select" name="language_id" id="inputGroupSelect01">
            @foreach ($languages as $language)
                <option value="{{ $language->language_id }}">{{ $language->name }}</option>
            @endforeach
        </select></br></br>

        <label class="formGroupExampleInput">الظهور على جوجل</label>
        <input type="text" class="form-control" name="title" placeholder="العنوان فى جوجل">
        <textarea class="form-control" name="describe" rows="3" placeholder="الوصف الخاص بجوجل (meta tag)"></textarea>
        </textarea>
        <textarea class="form-control" name="kyword" rows="3" placeholder="الكلمات الداله الخاص بجوجل (kyword)"></textarea></br>

        <label class="formGroupExampleInput">التواصل</label>
        <input type="text" class="form-control" name="phone" placeholder="رقم الهاتف">
        <input type="text" class="form-control" name="email" placeholder="الايميل">
        <input type="text" class="form-control" name="adress" placeholder="العنوان"></br>

        <label class="formGroupExampleInput">مواقع التواصل الاجتماعى</label>
        <input type="text" class="form-control" name="facebook" placeholder="facebook">
        <input type="text" class="form-control" name="instagram" placeholder="instagram">
        <input type="text" class="form-control" name="twitter" placeholder="twitter">
        <input type="text" class="form-control" name="linkedin" placeholder="linkedin">
        <input type="text" class="form-control" name="pinterest" placeholder="pinterest">
        <input type="text" class="form-control" name="youtube" placeholder="youtube">
        <input type="text" class="form-control" name="googleplay" placeholder="googleplay"></br>

        <button type="submit" class="btn btn-lg btn-primary btn-block">اضافة الموقع</button></br></br>

    </form>




    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
