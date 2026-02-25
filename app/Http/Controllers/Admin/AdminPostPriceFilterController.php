<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Price;
use App\Models\Post;
use App\Models\Currency;
use Illuminate\Http\Request;

class AdminPostPriceFilterController extends Controller {
    public function index(Request $request, $post_id) {
        $perPage = $request->get('per_page', 10);
        $post = Post::findOrFail($post_id);
        $prices = Price::with(['post', 'currency'])
            ->where('post_id', $post_id) // الفلتر حسب المنتج
            ->when($request->has('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->whereHas('currency', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('logo', 'like', "%{$search}%");
                })
                    ->orWhere('cost', 'like', "%{$search}%");
            })
            ->when($request->has('sort'), function ($query) use ($request) {
                $sort = $request->get('sort');
                $direction = $request->get('direction', 'asc');

                if (in_array($sort, ['post.title', 'currency.name'])) {
                    if ($sort === 'post.title') {
                        $query->join('posts', 'prices.post_id', '=', 'posts.post_id')
                            ->orderBy('posts.title', $direction);
                    } elseif ($sort === 'currency.name') {
                        $query->join('currencies', 'prices.currency_id', '=', 'currencies.currency_id')
                            ->orderBy('currencies.name', $direction);
                    }
                } else {
                    $query->orderBy($sort, $direction);
                }
            }, function ($query) {
                $query->orderByDesc('price_id');
            })
            ->paginate($perPage);

        $currencies = Currency::where('is_active', 1)->orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.post_filter.partial.table', compact('prices', 'post', 'currencies'))->render(),
                'pagination' => view('admin.pages.post_filter.partial.pagination', compact('prices', 'post'))->render(),
                'info' => view('admin.pages.post_filter.partial.info', compact('prices', 'post'))->render(),
                'total' => $prices->total(),
                'current_page' => $prices->currentPage(),
                'last_page' => $prices->lastPage()
            ]);
        }

        return view('admin.pages.post_filter.index', compact('prices', 'post', 'currencies'));
    }

    public function changeStatus(Request $request, $post_id, $id) {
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

    public function destroy($post_id, $id, Request $request) {
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        Price::where('price_id', $id)->where('post_id', $post_id)->delete();

        $prices = Price::with(['post', 'currency'])
            ->where('post_id', $post_id)
            ->orderByDesc('price_id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($prices->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $prices = Price::with(['post', 'currency'])
                ->where('post_id', $post_id)
                ->orderByDesc('price_id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        $post = Post::findOrFail($post_id);
        $currencies = Currency::where('is_active', 1)->orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.post_filter.partial.table', compact('prices', 'post', 'currencies'))->render(),
                'pagination' => view('admin.pages.post_filter.partial.pagination', compact('prices', 'post'))->render(),
                'info' => view('admin.pages.post_filter.partial.info', compact('prices', 'post'))->render(),
                'total' => $prices->total(),
                'current_page' => $prices->currentPage(),
                'last_page' => $prices->lastPage()
            ]);
        }

        return redirect()->route('admin.post_filter.filter', $post_id);
    }

    public function deleteMultiple(Request $request, $post_id) {
        $ids = explode(',', $request->ids);
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        Price::whereIn('price_id', $ids)->where('post_id', $post_id)->delete();

        $prices = Price::with(['post', 'currency'])
            ->where('post_id', $post_id)
            ->orderByDesc('price_id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($prices->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $prices = Price::with(['post', 'currency'])
                ->where('post_id', $post_id)
                ->orderByDesc('price_id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        $post = Post::findOrFail($post_id);
        $currencies = Currency::where('is_active', 1)->orderBy('name')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.post_filter.partial.table', compact('prices', 'post', 'currencies'))->render(),
                'pagination' => view('admin.pages.post_filter.partial.pagination', compact('prices', 'post'))->render(),
                'info' => view('admin.pages.post_filter.partial.info', compact('prices', 'post'))->render(),
                'total' => $prices->total(),
                'current_page' => $prices->currentPage(),
                'last_page' => $prices->lastPage()
            ]);
        }

    }

    public function autoCalculate(Request $request, $post_id) {
        $validated = $request->validate([
            'usd_price' => 'required|numeric|min:0',
        ]);

        try {
            $post = Post::findOrFail($post_id);
            $usdPrice = $validated['usd_price'];
            $currencies = Currency::where('is_active', 1)->get();

            foreach ($currencies as $currency) {
                // حساب السعر بناءً على الـ cost (سعر الصرف)
                // إذا كان USD (cost = 1) فالسعر هو نفسه usdPrice
                // إذا كان EGP (cost = 50) فالسعر هو usdPrice * 50
                $calculatedCost = $usdPrice * $currency->cost;

                Price::updateOrCreate(
                    [
                        'post_id' => $post_id,
                        'currencie_id' => $currency->currencie_id,
                    ],
                    [
                        'cost' => $calculatedCost,
                        'is_active' => 1,
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'تم توزيع السعر على جميع العملات بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}
