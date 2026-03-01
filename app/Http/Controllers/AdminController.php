<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Stevebauman\Location\Facades\Location;
class AdminController extends Controller
{
    public function offline()
    {
        $id=session()->get('admin_id');
        $admindhds = Admin::where('admin_id',$id);
        $admindhds->update(['onlin' =>'0']);
        session()->put('login','0');

        return back();
    }
    public function online()
    {
        $id=session()->get('admin_id');
        $admindhds = Admin::where('admin_id',$id);
        $admindhds->update(['onlin' =>'1']);
        session()->put('login','1');

        return back();
    }
    public function index()
    {
     $admins = Admin::get();
     return view('admin.cp.admin.admin', compact('admins'));

    }
    public function create()
    {
        return view('admin.sinup');
    }
    public function store(Request $request)
    {
        $request->validate([
        'email' => 'required|email:rfc|unique:admins|max:255',
        'name' => 'required|max:255',
        'phone' => 'Numeric|required|unique:admins',
        'pass' => 'min:8|required|max:255'
        ]);
        $admin= new admin();
        $admin->email = $request->email;
        $admin->name = $request->name;
        $admin->phone = $request->phone;
        $admin->pass = Hash::make($request->pass);
        $admin->save();

        return back();

    }
    public function show(Admin $admin)
    {
    }
    public function edit($admin_id)
    {
        $admins=Admin::where('admin_id',$admin_id);
        return view('admin.cp.admin.editmyadmin',compact('admins'));

    }
    public function update(Request $request, Admin $admin)
    {
    }
   
    public function login()
    {
      return view('admin.login');

    }
    public function logingo(Request $request)
    {
        $ghjhjk=0;
       $request->validate(['email' => 'required|max:255','pass' => 'min:8|required|max:255']);
        $email=$request->input('email');
        $admin = Admin::where('email',$email)->first();
        
        if ($admin && strlen($admin->pass) == 40 && $admin->pass === sha1($request->input('pass'))) {
            // Auto-upgrade legacy SHA1 to bcrypt
            $admin->update(['pass' => Hash::make($request->input('pass'))]);
        }

        if ($admin && Hash::check($request->input('pass'), $admin->pass)) {
            $admins = [$admin]; // Wrap in array to maintain the foreach loop below if needed, or refactor
            foreach ($admins as $admin){
                if($admin->shoo==1){
                $admindhds = Admin::where('admin_id',$admin->admin_id);
                $admindhds->update(['onlin' =>'1']);
                $session_id= Session::getId();
                session()->put('admin_id',$admin->admin_id);
                session()->put('email',$admin->email);
                session()->put('img_admin',$admin->img);
                session()->put('phone',$admin->phone);
                session()->put('admin_name',$admin->admin_name);
                session()->put('pass',$request->pass);
                session()->put('User-Agent',$request->header('User-Agent'));
                session()->put('session_id',$session_id);
                $ip = request()->ip();
                session()->put('login','1');
                session()->put('ip_address',$ip);
                //$data = \Location::get($ip);
                //session()->put('countryName',$data->countryName);
                //session()->put('countryCode',$data->countryCode);
                //session()->put('regionCode',$data->regionCode);
                //session()->put('regionName',$data->regionName);
                //session()->put('cityName',$data->cityName);
                //session()->put('zipCode',$data->zipCode);
                //session()->put('latitude',$data->latitude);
                //session()->put('longitude',$data->longitude);
               return redirect('cpanall');
                }else{
                echo'</br></br></br><h1 style="color:#ff1f1f;text-align:center;direction:rtl;">الحساب غير نشط تواصل معنا عبر الهاتف  </h1>';
                $ghjhjk=1;
                }
            }
        }
        if($ghjhjk==0){echo'</br></br></br><h1 style="color:#ff1f1f;text-align:center;direction:rtl;">بيانات دخول خطاء برجاء اعادة المحاولة</h1>';}


    }
    public function cpanall()
    {
      return view('admin.cp.index');
    }
    public function logout()
    {
        $id = session('admin_id') ;
        $admindhds = Admin::where('admin_id',$id);
        $admindhds->update(['onlin' =>'0']);
       session()->put('login','0');
       return redirect('login');
    }
    public function editmyadmin()
    {
        $id = session('admin_id') ;
        $admins = Admin::where('admin_id',$id)->get();
        return view('admin.cp.admin.editmyadmin' ,compact('admins'));
    }
    public function updatemyadmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc|max:255',
            'admin_name' => 'required|max:255',
            'phone' => 'Numeric|required'
        ]);
        $id = session('admin_id') ;
        if ($request->pass == null){
            $admins = Admin::where('admin_id',$id);
            $admins->update([
                'admin_name'    =>$request->admin_name,
                'phone'   =>$request->phone,
                'email'   =>$request->email
            ]);
            session()->put('email',$request->email);
            session()->put('phone',$request->phone);
            session()->put('admin_name',$request->admin_name);
        }
        else {
            $admins = Admin::where('admin_id', $id);
            $admins->update([
                'admin_name' => $request->admin_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'pass' => Hash::make($request->pass)
            ]);
            session()->put('email',$request->email);
            session()->put('phone',$request->phone);
            session()->put('admin_name',$request->admin_name);
            session()->put('pass',$request->pass);
        }
            return back() ;
    }

    public function img(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('admins',$imageName,'img');
        $admins = Admin::where('admin_id',$id)->get();
        foreach ($admins as $key => $admin) {$imgename=$admin->img;}
        $imgeeedt='imgs/admins/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $admin= Admin::where('admin_id',$id);
        $admin->update([
            'img' => $imageName
        ]);
        session()->put('img_admin',$imageName);

        return back();
    }
    

    public function destroy($admin_id)
    {
        Admin::where('admin_id',$admin_id)->delete();
        return redirect()->back();
    }
}

