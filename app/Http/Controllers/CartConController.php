<?php

namespace App\Http\Controllers;

use App\Models\CartCon;
use App\Models\Post_con;
use App\Models\Post_con_in;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\DB;

class CartConController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function addcartcon(Request $request ,$post_id)
    {
        $post_con_id = $request->select;

        if(session('user_login') == '1'){
            $user_id = session('user_id');
        } else {
            $session_id = Session::getId();
            $user_id = $session_id;
        }

        $cart = Cart::where('user_id', $user_id)->first();
        if (!$cart) {
            return redirect()->back();
        }

        $post_con = Post_con::where('post_id', $post_id)->first();
        $post_con_ins = Post_con_in::where('post_con_id', $post_con->post_con_id ?? 0)->get();
        
        $optionsJson = $cart->options_json ?? [];

        foreach($post_con_ins as $post_con_in) {
            $value = "text" . $post_con_in->post_con_in_id;
            if ($request->has($value) && !empty($request->$value)) {
                $optionsJson[$post_con_in->placeholder] = $request->$value;
            }
        }

        if ($request->has('selectoption') && !empty($request->selectoption)) {
            $optionsJson['تحديد'] = $request->selectoption;
        }

        $cart->options_json = !empty($optionsJson) ? $optionsJson : null;
        $cart->options_hash = hash('sha256', json_encode($optionsJson));
        $cart->save();

        $cartsCount = Cart::where('user_id', $user_id)->count();
        session()->put('countcart', $cartsCount);

        return redirect()->back();
    }
    public function addcartconc(Request $request ,$post_id)
    {
        $user_id=0;
        if(session('user_login') == '1'){
            $user_id = session('user_id');
        } elseif(session('user_login') == '0'){
            $session_id= Session::getId();
            $user_id = $session_id;
        }

        $post_con_id = $request->select; 
        $post_con = Post_con::find($post_con_id); 

        $optionsJson = [];
        
        if ($post_con) {
            $optionsJson['النوع'] = $post_con->name;
        }

        if ($request->has('selectoption') && !empty($request->selectoption)) {
            $selectOptionVal = $request->selectoption;
            // دعم المصفوفات إذا كانت Checkbox متعددة (تم تحديثها لتشمل أسماء المجموعات كـ Keys)
            if (is_array($selectOptionVal)) {
                $isAssoc = array_keys($selectOptionVal) !== range(0, count($selectOptionVal) - 1);
                if ($isAssoc) {
                    foreach ($selectOptionVal as $groupName => $values) {
                        $optionsJson[$groupName] = is_array($values) ? (count($values) == 1 ? $values[0] : $values) : $values;
                    }
                } else {
                    $optionsJson['تحديد'] = count($selectOptionVal) == 1 ? $selectOptionVal[0] : $selectOptionVal;
                }
            } else {
                $optionsJson['تحديد'] = $selectOptionVal;
            }
        }

        $post_con_ins = Post_con_in::where('post_con_id', $post_con_id)->get();
        foreach($post_con_ins as $post_con_in) {
            $key_name = 'text' . $post_con_in->post_con_in_id;
            if ($request->has($key_name) && !empty($request->$key_name)) {
                $optionsJson[$post_con_in->placeholder] = $request->$key_name;
            }
            if ($post_con_in->input == 'checkbox' && $request->has('yes') && !empty($request->yes)) {
                $optionsJson[$post_con_in->placeholder] = 'نعم';
            }
        }

        $optionsHash = hash('sha256', json_encode($optionsJson));

        // Check for existing cart item
        $existingCart = Cart::where('user_id', $user_id)
            ->where('post_id', $post_id)
            ->where('options_hash', $optionsHash)
            ->first();

        if ($existingCart) {
            $existingCart->add += 1;
            $existingCart->save();
        } else {
            $cart = new Cart();
            $cart->user_id = $user_id;
            $cart->post_id = $post_id;
            $cart->cost = $request->cost;
            $cart->add = 1;
            
            $cart->options_json = !empty($optionsJson) ? $optionsJson : null;
            $cart->options_hash = $optionsHash;
            $cart->options_extra = 0; // Cost already includes base option cost
            $cart->save();
        }

        $carts = Cart::where('user_id',$user_id)->count();
        session()->put('countcart', $carts);

        return redirect()->back()->with('success', 'تم إضافة المنتج والمواصفات للسلة بنجاح.');
    }
    public function ajaw(Request $request)
    {
         if($request->ajax())
        {
            $post_con_ins=DB::table('post_con_ins')->where('post_con_id',$request->search)->get();
            if($post_con_ins)
            {
                $output='';

                $dghds='<label style="color: aliceblue">كود الاختيارات</label><input class="nav-link inp myInput"  type="text" value="'.$request->search.'" id="selectle" name="select"   readonly style="width:60px;"><br>';
           
                foreach ($post_con_ins as $key => $post_con_in) {

              
                if($post_con_in->input != 'checkbox'&&$post_con_in->input != 'select'){
                        $output=$output.'<label style="color: aliceblue">'.$post_con_in->placeholder.' <span style="color:red">*</span> </label><br> 
                        <input class="nav-link inp myInput"  type="'.$post_con_in->input.'" name="text'.$post_con_in->post_con_in_id.'"  placeholder="'.$post_con_in->placeholder.'"   required> 
                        ';
                    }elseif($post_con_in->input == 'checkbox'){
                        $output=$output.'<input class=" mycheck" type="checkbox" id="yes" name="yes" value="yes" required   role="switch">
<label style="color: aliceblue"  for="yes">'.$post_con_in->placeholder.' </label><br>
';
                    }
            
                }
                $output=$dghds.$output;
                return Response($output);
            }
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(CartCon $cartCon)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CartCon $cartCon)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CartCon $cartCon)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CartCon $cartCon)
    {
        //
    }
}
