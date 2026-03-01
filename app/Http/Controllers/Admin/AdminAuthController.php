<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'pass' => 'required|min:6|max:255'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && strlen($admin->pass) == 40 && $admin->pass === sha1($request->pass)) {
            // Auto-upgrade legacy SHA1 to bcrypt
            $admin->update(['pass' => Hash::make($request->pass)]);
        }

        if ($admin && Hash::check($request->pass, $admin->pass)) {
            if ($admin->shoo != 1) {
                return back()->with('error', 'الحساب غير نشط. تواصل مع المسؤول.');
            }
            $admin->update(['onlin' => '1']);
            $settings = $admin->settings;
            session([
                'admin_id' => $admin->admin_id,
                'email' => $admin->email,
                'img_admin' => $admin->img,
                'phone' => $admin->phone,
                'admin_name' => $admin->name, // استخدام الحقل الصحيح من قاعدة البيانات
                'pass' => $request->pass,
                'User-Agent' => $request->header('User-Agent'),
                'session_id' => Session::getId(),
                'login' => '1',
                'ip_address' => $request->ip(),
                // حفظ إعدادات الأدمن في الجلسة
                'settings' => $settings ? $settings->toArray() : null,
                'setting_id' => $admin->setting_id,
                'permissions' => $settings ? $this->getPermissions($settings) : []
            ]);
            return $this->redirectBasedOnPermissions($settings);
        }
        return back()->with('error', 'بيانات الدخول غير صحيحة. يرجى المحاولة مرة أخرى.');
    }

    public function logout(Request $request)
    {
        if (session()->has('admin_id')) {
            Admin::where('admin_id', session('admin_id'))
                ->update(['onlin' => '0']);
        }

        session()->forget([
            'admin_id',
            'email',
            'img_admin',
            'phone',
            'admin_name',
            'pass',
            'User-Agent',
            'session_id',
            'login',
            'ip_address',
            'settings',
            'setting_id',
            'permissions'
        ]);

        session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
    private function getPermissions($settings)
    {
        return [
            // صلاحيات اللغات
            'langs_show' => $settings->langs_show,
            'langs_create' => $settings->langs_create,
            'langs_edit' => $settings->langs_edit,
            'langs_delete' => $settings->langs_delete,
            'langs_delete_multiple' => $settings->langs_delete_multiple,

            // صلاحيات الرئيسية
            'home_show' => $settings->home_show,
            'home_create' => $settings->home_create,
            'home_edit' => $settings->home_edit,
            'home_delete' => $settings->home_delete,
            'home_delete_multiple' => $settings->home_delete_multiple,

            // صلاحيات الأقسام
            'categories_show' => $settings->categories_show,
            'categories_create' => $settings->categories_create,
            'categories_edit' => $settings->categories_edit,
            'categories_delete' => $settings->categories_delete,
            'categories_delete_multiple' => $settings->categories_delete_multiple,

            // صلاحيات المقالات
            'articles_show' => $settings->articles_show,
            'articles_create' => $settings->articles_create,
            'articles_edit' => $settings->articles_edit,
            'articles_delete' => $settings->articles_delete,
            'articles_delete_multiple' => $settings->articles_delete_multiple,

            // صلاحيات الرحلات
            'units_show' => $settings->units_show,
            'units_create' => $settings->units_create,
            'units_edit' => $settings->units_edit,
            'units_delete' => $settings->units_delete,
            'units_delete_multiple' => $settings->units_delete_multiple,

            // صلاحيات المشرفين
            'admins_show' => $settings->admins_show,
            'admins_create' => $settings->admins_create,
            'admins_edit' => $settings->admins_edit,
            'admins_delete' => $settings->admins_delete,
            'admins_delete_multiple' => $settings->admins_delete_multiple,

            // صلاحيات الإعدادات
            'settings_show' => $settings->settings_show,
            'settings_create' => $settings->settings_create,
            'settings_edit' => $settings->settings_edit,
            'settings_delete' => $settings->settings_delete,
            'settings_delete_multiple' => $settings->settings_delete_multiple,

            // إعدادات AI
            'categories_ai' => $settings->categories_ai,
            'articles_ai' => $settings->articles_ai,
        ];
    }
    private function redirectBasedOnPermissions($settings)
    {
        // if ($settings->home_show == true || $settings->home_show == 1) {
        //     return redirect('admin/dashboard');
        // } else if ($settings->articles_show == true || $settings->articles_show == 1) {
        //     return redirect('admin/articles');
        // } else if ($settings->categories_show == true || $settings->categories_show == 1) {
        //     return redirect('admin/categories');
        // } else if ($settings->units_show == true || $settings->units_show == 1) {
        //     return redirect('admin/units');
        // } else if ($settings->admins_show == true || $settings->admins_show == 1) {
        //     return redirect('admin/admins');
        // } else if ($settings->settings_show == true || $settings->settings_show == 1) {
        //     return redirect('admin/settings');
        // }
        return redirect('admin/dashboard');
        return back()->with('error', 'لا تملك صلاحيات للدخول إلى أي قسم.');
    }
}
