              <option value="000">اختر</option>
        
    @foreach($prices as $price)


<option value="{{number_format($price->cost/ session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name')}}" >{{$price->name}} ({{number_format($price->cost/ session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name')}})</option>
@endforeach



