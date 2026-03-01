<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;


use App\Models\Verify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;


class MainAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('home.auth.login');
    }

    public function showRegisterForm()
    {
        return view('home.auth.register');
    }
    public function showForgetPassword()
    {
        return view('home.auth.forget');
    }
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|max:255'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ]);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !$this->checkPassword($request->password, $user)) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.credentials_invalid')
                ]);
            }
            return redirect()->back()->withErrors(['email' => __('auth.credentials_invalid')])->withInput();
        }

        if ($user->shoo == 0) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => __('auth.account_inactive')
                ]);
            }
            return redirect()->back()->withErrors(['email' => __('auth.account_inactive')])->withInput();
        }

        Auth::login($user);

        $user->update(['onlin' => '1']);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('auth.login_success'),
                'redirect' => url('/')
            ]);
        }

        return redirect()->intended('/');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|min:6|max:255',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ]);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'pass' => Hash::make($request->input('password')),
            'onlin' => '1',
            'shoo' => '1',
        ]);

        Auth::login($user);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => __('auth.register_success'),
                'redirect' => url('/')
            ]);
        }

        return redirect('/');
    }

    public function logout()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $user->update(['onlin' => '0']);
            Auth::logout();
        }
        return redirect('/');
    }
    public function forgetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'يجب إدخال بريد إلكتروني صحيح',
            'email.exists' => 'البريد الإلكتروني غير مسجل لدينا',
        ]);

        $this->sendVerificationCode($request->email);
        session(['reset_password_email' => $request->email]);

        return redirect()->route('student.verify-forget.form')
            ->with('status', 'تم إرسال كود التحقق إلى بريدك الإلكتروني. يرجى التحقق من صندوق الوارد.');
    }
    private function sendVerificationCode(string $email)
    {
        $verificationCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        Verify::updateOrCreate(
            ['email' => $email],
            ['code' => $verificationCode]
        );
        Mail::to($email)->send(new VerificationCodeMail($verificationCode, $email));
    }

    // Google Auth Methods
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            // البحث عن المستخدم بالبريد الإلكتروني
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // إنشاء مستخدم جديد
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'phone' => '0000000000', // قيمة افتراضية لأن الهاتف مطلوب
                    'pass' => Hash::make(\Illuminate\Support\Str::random(16)), // كلمة مرور عشوائية
                    'shoo' => '1', // مفعل
                    'onlin' => '1',
                ]);
            } else {
                $user->update(['onlin' => '1']);
            }

            Auth::login($user);
            return redirect('/');

        } catch (\Exception $e) {
            return redirect()->route('user.login')->with('error', 'فشل تسجيل الدخول بواسطة Google: ' . $e->getMessage());
        }
    }

    /**
     * Check password against bcrypt (new) or SHA1 (legacy).
     * Auto-upgrades SHA1 hashes to bcrypt on successful match.
     */
    private function checkPassword(string $plaintext, User $user): bool
    {
        $hash = $user->pass;

        // Try bcrypt first (new format)
        if (Hash::check($plaintext, $hash)) {
            return true;
        }

        // Fallback to legacy SHA1
        if ($hash === sha1($plaintext)) {
            // Auto-upgrade to bcrypt
            $user->update(['pass' => Hash::make($plaintext)]);
            return true;
        }

        return false;
    }
}
