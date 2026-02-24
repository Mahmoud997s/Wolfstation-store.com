<?php

namespace App\Http\Controllers\Main;

use Illuminate\Http\Request;
use App\Models\Language;
use App\Models\Currency;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class MainLocalizationController extends Controller
{
    public function setLocale(Request $request)
    {
        // التحقق من البيانات (في حالة GET ممكن ما يكونش فيه language_id)
        $languageId = $request->input('language_id');
        
        if ($languageId) {
            $language = Language::where('id', $languageId)->first();
            if ($language) {
                $locale = strtolower($language->ramz);
                Session::put('locale', $locale);
                Session::put('language_id', $languageId);
                Session::put('language_name', $language->name);
                App::setLocale($locale);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('main.language_changed_success')
            ]);
        }

        return redirect()->back()->with('success', __('main.language_changed_success'));
    }

    public function setCurrency(Request $request)
    {
        $currencyId = $request->input('currency_id');
        
        if ($currencyId) {
            $currency = Currency::where('currencie_id', $currencyId)->first();
            if ($currency) {
                Session::put('currencie_id', $currencyId);
                Session::put('currencie_cost', $currency->cost);
                Session::put('currencie_name', $currency->name);
                Session::put('currencie_logo', $currency->logo);
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('main.currency_changed_success')
            ]);
        }

        return redirect()->back()->with('success', __('main.currency_changed_success'));
    }
}
