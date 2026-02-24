@php
  $login = session('login');
  if ($login != 1) {
    header("Location: /login");
    exit(0);
  }
@endphp

<label class="formGroupExampleInput">القسم الفرعي</label>
<select class="custom-select" name="bab_id">
  @foreach ($babs as $bab)
    <option value="{{$bab->bab_id}}">{{$bab->name}}</option>
  @endforeach
</select></br></br>

<label class="formGroupExampleInput">الماركة</label>
<select class="custom-select" name="brand_id">
  @foreach ($brands as $brand)
    <option value="{{$brand->brand_id}}">{{$brand->name}}</option>
  @endforeach
</select></br></br>