<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class AdminCurrencysController extends Controller {
    public function index(Request $request) {
        $perPage = $request->get('per_page', 10);
        $currencys = Currency::orderByDesc('currencie_id')->paginate($perPage);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.currencys.partial.table', compact('currencys'))->render(),
                'pagination' => view('admin.pages.currencys.partial.pagination', compact('currencys'))->render(),
                'info' => view('admin.pages.currencys.partial.info', compact('currencys'))->render(),
                'total' => $currencys->total(),
                'current_page' => $currencys->currentPage(),
                'last_page' => $currencys->lastPage()
            ]);
        }

        return view('admin.pages.currencys.index', compact('currencys'));
    }

    public function create() {
        return view('admin.pages.currencys.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'logo' => 'required|string|max:50'
        ], [
            'name.required' => 'حقل اسم العملة مطلوب',
            'name.max' => 'يجب ألا يزيد اسم العملة عن 255 حرف',
            'cost.required' => 'حقل السعر مطلوب',
            'cost.numeric' => 'يجب أن يكون السعر رقماً',
            'cost.min' => 'يجب أن يكون السعر أكبر من أو يساوي 0',
            'logo.required' => 'حقل الرمز مطلوب',
            'logo.max' => 'يجب ألا يزيد الرمز عن 50 حرف'
        ]);

        try {
            $currency = new Currency();
            $currency->name = $validated['name'];
            $currency->cost = $validated['cost'];
            $currency->logo = $validated['logo'];
            $currency->is_active = 0;
            $currency->save();

            return redirect()->route('admin.currencys.index')
                ->with('success', 'تم إضافة العملة بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage());
        }
    }

    public function edit($currency) {
        $currency = Currency::where('currencie_id', $currency)->firstOrFail();
        return view('admin.pages.currencys.edit', compact('currency'));
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'logo' => 'required|string|max:50'
        ], [
            'name.required' => 'حقل اسم العملة مطلوب',
            'name.max' => 'يجب ألا يزيد اسم العملة عن 255 حرف',
            'cost.required' => 'حقل السعر مطلوب',
            'cost.numeric' => 'يجب أن يكون السعر رقماً',
            'cost.min' => 'يجب أن يكون السعر أكبر من أو يساوي 0',
            'logo.required' => 'حقل الرمز مطلوب',
            'logo.max' => 'يجب ألا يزيد الرمز عن 50 حرف'
        ]);

        try {
            $currency = Currency::where('currencie_id', $id)->firstOrFail();
            $currency->name = $validated['name'];
            $currency->cost = $validated['cost'];
            $currency->logo = $validated['logo'];
            $currency->save();

            return redirect()->route('admin.currencys.index')
                ->with('success', 'تم تحديث العملة بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage());
        }
    }

    public function destroy($id) {
        $currentPage = request('page', 1);
        $perPage = request('per_page', 10);
        Currency::where('currencie_id', $id)->delete();
        $currencys = Currency::orderByDesc('currencie_id')->paginate($perPage, ['*'], 'page', $currentPage);
        if ($currencys->isEmpty() && $currentPage > 1) {
            $currencys = Currency::orderByDesc('currencie_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.currencys.partial.table', compact('currencys'))->render(),
                'pagination' => view('admin.pages.currencys.partial.pagination', compact('currencys'))->render(),
                'info' => view('admin.pages.currencys.partial.info', compact('currencys'))->render(),
                'total' => $currencys->total(),
                'current_page' => $currencys->currentPage(),
                'last_page' => $currencys->lastPage()
            ]);
        }

        return redirect()->route('admin.currencys.index')
            ->with('success', 'تم حذف العملة بنجاح');
    }

    public function changeStatus(Request $request, $id) {
        try {
            $currency = Currency::findOrFail($id);
            $request->validate(['status' => 'required|in:0,1']);
            
            $currency->is_active = (bool) $request->status;
            $currency->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $currency->is_active,
                    'message' => 'تم تغيير حالة العملة بنجاح'
                ]);
            }
            return back();
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'حدث خطأ']);
            }
            return back();
        }
    }

    public function deleteMultiple(Request $request) {
        $ids = explode(',', $request->ids);
        $currentPage = request('page', 1);
        $perPage = request('per_page', 10);

        Currency::whereIn('currencie_id', $ids)->delete();

        $currencys = Currency::orderByDesc('currencie_id')->paginate($perPage, ['*'], 'page', $currentPage);

        if ($currencys->isEmpty() && $currentPage > 1) {
            $currencys = Currency::orderByDesc('currencie_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.currencys.partial.table', compact('currencys'))->render(),
                'pagination' => view('admin.pages.currencys.partial.pagination', compact('currencys'))->render(),
                'info' => view('admin.pages.currencys.partial.info', compact('currencys'))->render(),
                'total' => $currencys->total(),
                'current_page' => $currencys->currentPage(),
                'last_page' => $currencys->lastPage()
            ]);
        }

        return redirect()->route('admin.currencys.index')
            ->with('success', 'تم حذف العملات المحددة بنجاح');
    }
}
