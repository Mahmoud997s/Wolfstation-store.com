@php
  $login = session('login');
  if ($login != 1) {
    header("Location: /login");
    exit(0);
  }
@endphp

<label class="formGroupExampleInput">link</label>
<select class="custom-select" name="link">
  @foreach ($cats as $cat)
    <option value="{{$cat->url}}">{{$cat->name}}</option>
  @endforeach
</select>

</br></br>