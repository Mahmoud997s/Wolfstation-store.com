@php
  $login = session('login');
  if ($login != 1) {
    header("Location: /login");
    exit(0);
  }
@endphp



<label class="formGroupExampleInput">خيارات المنتج</label>
<select class="custom-select" name="post_con_id">
  @foreach ($post_cons as $post_con)
    <option value="">اختر</option>
    <option value="{{$post_con->post_con_id}}">{{$post_con->name}}</option>

  @endforeach
</select></br></br>