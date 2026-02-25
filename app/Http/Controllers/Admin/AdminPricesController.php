<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Price;
use App\Models\Post;
use App\Models\Currency; // إضافة هذا السطر
use Illuminate\Http\Request;

class AdminPricesController extends Controller {
    public function index(Request $request) {
        $perPage = $request->get('per_page', 10);
        $prices = Price::with(['post', 'currency']) // إضافة currency هنا
            ->orderByDesc('price_id')
            ->paginate($perPage);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.prices.partial.table', compact('prices'))->render(),
                'pagination' => view('admin.pages.prices.partial.pagination', compact('prices'))->render(),
                'info' => view('admin.pages.prices.partial.info', compact('prices'))->render(),
                'total' => $prices->total(),
                'current_page' => $prices->currentPage(),
                'last_page' => $prices->lastPage()
            ]);
        }

        $posts = Post::all();
        $currencies = Currency::all(); // إضافة هذا السطر
        return view('admin.pages.prices.index', compact('prices', 'posts', 'currencies'));
    }

    public function create() {
        $posts = Post::all();
        $currencies = Currency::all(); // إضافة هذا السطر
        return view('admin.pages.prices.create', compact('posts', 'currencies'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'currencie_id' => 'required|exists:currencies,currencie_id', // إضافة هذا السطر
            'post_id' => 'required|exists:posts,post_id',
            'cost' => 'required|numeric|min:0',
        ], [
            'currencie_id.required' => 'حقل العملة مطلوب', // إضافة هذا السطر
            'currencie_id.exists' => 'العملة المحددة غير موجودة', // إضافة هذا السطر
            'post_id.required' => 'حقل المنتج مطلوب',
            'post_id.exists' => 'المنتج المحدد غير موجود',
            'cost.required' => 'حقل السعر مطلوب',
            'cost.numeric' => 'يجب أن يكون السعر رقماً',
            'cost.min' => 'يجب أن يكون السعر أكبر من أو يساوي 0',
        ]);

        try {
            $price = new Price();
            $price->currencie_id = $validated['currencie_id']; // إضافة هذا السطر
            $price->post_id = $validated['post_id'];
            $price->cost = $validated['cost'];
            $price->is_active = 1;
            $price->save();
            return redirect()->route('admin.prices.index')
                ->with('success', 'تم إضافة السعر بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage());
        }
    }

    public function edit($id) {
        $price = Price::where('price_id', $id)->firstOrFail();
        $posts = Post::all();
        $currencies = Currency::all(); // إضافة هذا السطر
        return view('admin.pages.prices.edit', compact('price', 'posts', 'currencies'));
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'currencie_id' => 'required|exists:currencies,currencie_id', // إضافة هذا السطر
            'post_id' => 'required|exists:posts,post_id',
            'cost' => 'required|numeric|min:0',
        ], [
            'currencie_id.required' => 'حقل العملة مطلوب', // إضافة هذا السطر
            'currencie_id.exists' => 'العملة المحددة غير موجودة', // إضافة هذا السطر
            'post_id.required' => 'حقل المنتج مطلوب',
            'post_id.exists' => 'المنتج المحدد غير موجود',
            'cost.required' => 'حقل السعر مطلوب',
            'cost.numeric' => 'يجب أن يكون السعر رقماً',
            'cost.min' => 'يجب أن يكون السعر أكبر من أو يساوي 0',
        ]);

        try {
            $price = Price::where('price_id', $id)->firstOrFail();
            $price->currencie_id = $validated['currencie_id']; // إضافة هذا السطر
            $price->post_id = $validated['post_id'];
            $price->cost = $validated['cost'];
            $price->save();

            return redirect()->route('admin.prices.index')
                ->with('success', 'تم تحديث السعر بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage());
        }
    }

    public function destroy($id) {
        $currentPage = request('page', 1);
        $perPage = request('per_page', 10);
        \DB::transaction(function () use ($id) {
            // Delete related DB records here if any exist in the future
            Price::where('price_id', $id)->delete();
        });
        $prices = Price::orderByDesc('price_id')->paginate($perPage, ['*'], 'page', $currentPage);
        if ($prices->isEmpty() && $currentPage > 1) {
            $prices = Price::orderByDesc('price_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.prices.partial.table', compact('prices'))->render(),
                'pagination' => view('admin.pages.prices.partial.pagination', compact('prices'))->render(),
                'info' => view('admin.pages.prices.partial.info', compact('prices'))->render(),
                'total' => $prices->total(),
                'current_page' => $prices->currentPage(),
                'last_page' => $prices->lastPage()
            ]);
        }

        return redirect()->route('admin.prices.index')
            ->with('success', 'تم حذف السعر بنجاح');
    }

    public function changeStatus(Request $request, $id) {
        try {
            $price = Price::findOrFail($id);
            $request->validate(['status' => 'required|in:0,1']);
            
            $price->is_active = (bool) $request->status;
            $price->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $price->is_active,
                    'message' => 'تم تغيير حالة السعر بنجاح'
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

        \DB::transaction(function () use ($ids) {
            // Delete related DB records here if any exist in the future
            Price::whereIn('price_id', $ids)->delete();
        });

        $prices = Price::orderByDesc('price_id')->paginate($perPage, ['*'], 'page', $currentPage);

        if ($prices->isEmpty() && $currentPage > 1) {
            $prices = Price::orderByDesc('price_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.prices.partial.table', compact('prices'))->render(),
                'pagination' => view('admin.pages.prices.partial.pagination', compact('prices'))->render(),
                'info' => view('admin.pages.prices.partial.info', compact('prices'))->render(),
                'total' => $prices->total(),
                'current_page' => $prices->currentPage(),
                'last_page' => $prices->lastPage()
            ]);
        }

        return redirect()->route('admin.prices.index')
            ->with('success', 'تم حذف الأسعار المحددة بنجاح');
    }
}
