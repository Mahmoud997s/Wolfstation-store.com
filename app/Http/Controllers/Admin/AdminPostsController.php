<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Cat;
use App\Models\Bab;
use App\Models\Currency;
use App\Models\Price;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

class AdminPostsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $posts = Post::with(['bab', 'bab.category'])
            ->when($request->has('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('describe', 'like', "%{$search}%");
            })
            ->when($request->has('sort'), function ($query) use ($request) {
                $sort = $request->get('sort');
                $direction = $request->get('direction', 'asc');
                $query->orderBy($sort, $direction);
            }, function ($query) {
                $query->orderByDesc('post_id');
            })
            ->paginate($perPage);

        $cats = Cat::orderByDesc('cat_id')->get();
        $babs = Bab::orderByDesc('bab_id')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.posts.partial.table', compact('posts', 'cats', 'babs'))->render(),
                'pagination' => view('admin.pages.posts.partial.pagination', compact('posts'))->render(),
                'info' => view('admin.pages.posts.partial.info', compact('posts'))->render(),
                'total' => $posts->total(),
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage()
            ]);
        }

        return view('admin.pages.posts.index', compact('posts', 'cats', 'babs'));
    }

    public function create()
    {
        $cats = Cat::orderByDesc('cat_id')->get();
        $babs = Bab::orderByDesc('bab_id')->get();
        return view('admin.pages.posts.create', compact('cats', 'babs'));
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        try {
            $post = new Post();
            $post->bab_id = $validated['bab_id']; // حفظ القسم الفرعي فقط
            $post->title = $validated['title'];
            $post->describe = $validated['describe'];
            $post->kyword = $validated['kyword'];
            $post->name = $validated['name'];
            $post->url = $validated['url'];
            $post->text = $validated['text'];
            $post->is_active = $request->has('is_active') ? 1 : 0;
            $post->is_best_seller = $request->has('is_best_seller') ? 1 : 0;
            $post->le = $validated['le'];
            $post->old_price = $validated['old_price'] ?? null;
            $post->iframe = $validated['iframe'] ?? null;
            $post->iframe2 = $validated['iframe2'] ?? null;
            $post->ask = $validated['ask'] ?? null;
            $post->sales_count = (int)$request->input('sales_count', 0);
            
            if ($request->hasFile('img')) {
                $image = $request->file('img');
                $imageName = time() . '_main.' . $image->extension();
                $image->move(imgs_path('posts'), $imageName);
                $post->img = $imageName;
            }
            if ($request->hasFile('imgdes')) {
                $image2 = $request->file('imgdes');
                $imageName2 = time() . '_des.' . $image2->extension();
                $image2->move(imgs_path('posts'), $imageName2);
                $post->imgdes = $imageName2;
            }
            
            $post->save();

            // تسعير فوري بالدولار وتوليد الأسعار بالعملات الأخرى
            $currencies = Currency::where('is_active', 1)->get();
            foreach ($currencies as $currency) {
                $priceRecord = Price::firstOrNew([
                    'post_id' => $post->post_id,
                    'currencie_id' => $currency->currencie_id
                ]);
                $priceRecord->cost = round($post->le / ($currency->cost > 0 ? $currency->cost : 1), 2);
                $priceRecord->is_active = 1;
                $priceRecord->save();
            }

            return redirect()->route('admin.posts.index')
                ->with('success', 'تم إضافة المنشور بنجاح وتسعيره تلقائياً');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage());
        }
    }
    public function edit($post)
    {
        $post = Post::with(['bab', 'bab.category'])->where('post_id', $post)->firstOrFail();
        $cats = Cat::orderByDesc('cat_id')->get();
        $babs = Bab::orderByDesc('bab_id')->get();
        return view('admin.pages.posts.edit', compact('post', 'cats', 'babs'));
    }

    public function show($id)
    {
        return redirect()->route('admin.posts.edit', $id);
    }

    public function update(UpdatePostRequest $request, $postid)
    {
        $validated = $request->validated();

        try {
            $post = Post::where('post_id', $postid)->firstOrFail();
            $post->bab_id = $validated['bab_id'];
            $post->title = $validated['title'];
            $post->describe = $validated['describe'];
            $post->kyword = $validated['kyword'];
            $post->name = $validated['name'];
            $post->url = $validated['url'];
            $post->text = $validated['text'];
            $post->le = $validated['le'];
            $post->old_price = $validated['old_price'] ?? null;
            $post->iframe = $validated['iframe'] ?? null;
            $post->iframe2 = $validated['iframe2'] ?? null;
            $post->ask = $validated['ask'] ?? null;
            $post->sales_count = $request->input('sales_count', 0);
            $post->is_active = $request->has('is_active') ? 1 : 0;
            $post->is_best_seller = $request->has('is_best_seller') ? 1 : 0;

            // حذف الصورة الرئيسية بدون استبدال
            if ($request->has('delete_img') && $request->delete_img == '1' && !$request->hasFile('img')) {
                if ($post->img && file_exists(imgs_path('posts') . '/' . $post->img)) {
                    unlink(imgs_path('posts') . '/' . $post->img);
                }
                $post->img = null;
            }

            // حذف صورة البانر بدون استبدال
            if ($request->has('delete_imgdes') && $request->delete_imgdes == '1' && !$request->hasFile('imgdes')) {
                if ($post->imgdes && file_exists(imgs_path('posts') . '/' . $post->imgdes)) {
                    unlink(imgs_path('posts') . '/' . $post->imgdes);
                }
                $post->imgdes = null;
            }

            if ($request->hasFile('img')) {
                // Delete old image if exists
                if ($post->img && file_exists(imgs_path('posts') . '/' . $post->img)) {
                    unlink(imgs_path('posts') . '/' . $post->img);
                }
                $image = $request->file('img');
                $imageName = time() . '_main.' . $image->extension();
                $image->move(imgs_path('posts'), $imageName);
                $post->img = $imageName;
            }
            if ($request->hasFile('imgdes')) {
                // Delete old image if exists
                if ($post->imgdes && file_exists(imgs_path('posts') . '/' . $post->imgdes)) {
                    unlink(imgs_path('posts') . '/' . $post->imgdes);
                }
                $image2 = $request->file('imgdes');
                $imageName2 = time() . '_des.' . $image2->extension();
                $image2->move(imgs_path('posts'), $imageName2);
                $post->imgdes = $imageName2;
            }

            $post->save();

            // تحديث الأسعار بمختلف العملات بناءً على السعر الأساسي الجديد
            $currencies = Currency::where('is_active', 1)->get();
            foreach ($currencies as $currency) {
                $priceRecord = Price::firstOrNew([
                    'post_id' => $post->post_id,
                    'currencie_id' => $currency->currencie_id
                ]);
                $priceRecord->cost = round($post->le / ($currency->cost > 0 ? $currency->cost : 1), 2);
                $priceRecord->is_active = 1;
                $priceRecord->save();
            }

            return redirect()->route('admin.posts.index')
                ->with('success', 'تم تحديث المنتج والأسعار بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage());
        }
    }

    public function destroy($id, Request $request)
    {
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        $post = Post::where('post_id', $id)->first();
        if ($post) {
            // Delete related records
            \App\Models\Price::where('post_id', $id)->delete();
            \App\Models\Imgpost::where('post_id', $id)->delete();
            \App\Models\Like::where('post_con_id', $id)->delete();
            \App\Models\Cart::where('post_id', $id)->delete();

            $options = \App\Models\PostOption::where('post_id', $id)->get();
            foreach ($options as $option) {
                \App\Models\PostOptionOption::where('post_option_id', $option->id)->delete();
                \App\Models\PostOptionInput::where('post_option_id', $option->id)->delete();
                \App\Models\PostOptionSelect::where('post_option_id', $option->id)->delete();
                $option->delete();
            }

            \App\Models\Order_con::where('post_id', $id)->update(['post_id' => null]);

            $post->delete();
        }

        $posts = Post::with(['bab', 'bab.category'])
            ->orderByDesc('post_id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($posts->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $posts = Post::with(['bab', 'bab.category'])
                ->orderByDesc('post_id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }
        $cats = Cat::orderByDesc('cat_id')->get();
        $babs = Bab::orderByDesc('bab_id')->get();
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.posts.partial.table', compact('posts', 'cats', 'babs'))->render(),
                'pagination' => view('admin.pages.posts.partial.pagination', compact('posts'))->render(),
                'info' => view('admin.pages.posts.partial.info', compact('posts'))->render(),
                'total' => $posts->total(),
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage()
            ]);
        }

        return redirect('posts');
    }

    public function changeStatus(Request $request, $id)
    {
        try {
            $post = Post::where('post_id', $id)->firstOrFail();
            $request->validate(['status' => 'required|in:0,1']);
            
            $post->is_active = (int) $request->status;
            $post->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $post->is_active,
                    'message' => 'تم تغيير حالة المنتج بنجاح'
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

    public function changeBestSeller(Request $request, $id)
    {
        try {
            $post = Post::where('post_id', $id)->firstOrFail();
            $request->validate(['status' => 'required|in:0,1']);
            
            $post->is_best_seller = (int) $request->status;
            $post->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_best_seller' => $post->is_best_seller,
                    'message' => 'تم تحديث حالة الأكثر مبيعاً'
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

    public function deleteMultiple(Request $request)
    {
        $ids = explode(',', $request->ids);
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        // Delete related records for multiple IDs
        \App\Models\Price::whereIn('post_id', $ids)->delete();
        \App\Models\Imgpost::whereIn('post_id', $ids)->delete();
        \App\Models\Like::whereIn('post_con_id', $ids)->delete();
        \App\Models\Cart::whereIn('post_id', $ids)->delete();

        $options = \App\Models\PostOption::whereIn('post_id', $ids)->get();
        foreach ($options as $option) {
            \App\Models\PostOptionOption::where('post_option_id', $option->id)->delete();
            \App\Models\PostOptionInput::where('post_option_id', $option->id)->delete();
            \App\Models\PostOptionSelect::where('post_option_id', $option->id)->delete();
            $option->delete();
        }

        \App\Models\Order_con::whereIn('post_id', $ids)->update(['post_id' => null]);

        Post::whereIn('post_id', $ids)->delete();

        $posts = Post::with(['bab', 'bab.category'])
            ->orderByDesc('post_id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($posts->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $posts = Post::with('category')
                ->orderByDesc('post_id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        $cats = Cat::orderByDesc('cat_id')->get();
        $babs = Bab::orderByDesc('bab_id')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.posts.partial.table', compact('posts', 'cats', 'babs'))->render(),
                'pagination' => view('admin.pages.posts.partial.pagination', compact('posts'))->render(),
                'info' => view('admin.pages.posts.partial.info', compact('posts'))->render(),
                'total' => $posts->total(),
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage()
            ]);
        }

        return back();
    }
}
