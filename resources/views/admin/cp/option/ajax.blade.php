@php
  $login = session('login');
  if ($login != 1) {
    header("Location: /login");
    exit(0);
  }
@endphp



<label class="formGroupExampleInput">خيارات المنتج</label>
<option class="custom-option" name="select_id">
  @foreach ($selects as $select)
    <option value="">اختر</option>
    <option value="{{$select->select_id}}">{{$select->name}}</option>

  @endforeach
</option></br></br>