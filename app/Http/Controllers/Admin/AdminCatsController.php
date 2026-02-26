<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Home;
use App\Models\Cat;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCatRequest;
use App\Http\Requests\UpdateCatRequest;

class AdminCatsController extends Controller {
    public function index() {
        $perPage = request('per_page', 10);
        $cats = Cat::orderByDesc('cat_id')->paginate($perPage);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.cats.partial.table', compact('cats'))->render(),
                'pagination' => view('admin.pages.cats.partial.pagination', compact('cats'))->render(),
                'info' => view('admin.pages.cats.partial.info', compact('cats'))->render(),
                'total' => $cats->total(),
                'current_page' => $cats->currentPage(),
                'last_page' => $cats->lastPage()
            ]);
        }

        return view('admin.pages.cats.index', compact('cats'));
    }

    public function create() {
        $homes = Home::orderByDesc('updated_at')->get();
        return view('admin.pages.cats.create', compact('homes'));
    }

    public function store(StoreCatRequest $request) {
        $validated = $request->validated();

        try {
            $cat = new Cat();
            $cat->home_id = $validated['home_id'];
            $cat->title = $validated['title'];
            $cat->describe = $validated['describe'];
            $cat->kyword = $validated['kyword'];
            $cat->name = $validated['name'];
            $cat->url = $validated['url'];
            $cat->text = $validated['text'] ?? '';
            $cat->is_active = 1;

            // حفظ الصورة
            if ($request->hasFile('img')) {
                $image = $request->file('img');
                $slug = str_replace(' ', '-', $validated['url']);
                $imageName = time() . '-' . $slug . '.' . $image->getClientOriginalExtension();
                $image->move(imgs_path('cats'), $imageName);
                $cat->img = $imageName;
            }

            $cat->save();

            return redirect()->route('admin.cats.index')
                ->with('success', 'تم إضافة القسم بنجاح')
                ->with('next_step_route', route('admin.babs.create', ['cat_id' => $cat->cat_id]));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage());
        }
    }

    public function edit($cat) {
        $homes = Home::orderByDesc('updated_at')->get();
        $cat = Cat::where('cat_id', $cat)->firstOrFail();
        return view('admin.pages.cats.edit', compact('cat', 'homes'));
    }

    public function update(UpdateCatRequest $request, $catid) {
        $validated = $request->validated();

        try {
            $cat = Cat::where('cat_id', $catid)->firstOrFail();
            $cat->home_id = $validated['home_id'];
            $cat->title = $validated['title'];
            $cat->describe = $validated['describe'];
            $cat->kyword = $validated['kyword'];
            $cat->name = $validated['name'];
            $cat->url = $validated['url'];
            $cat->text = $validated['text'] ?? '';

            // حذف الصورة بدون استبدال (زر مسح الصورة)
            if ($request->has('delete_img') && $request->delete_img == '1' && !$request->hasFile('img')) {
                if ($cat->img && file_exists(imgs_path('cats') . '/' . $cat->img)) {
                    unlink(imgs_path('cats') . '/' . $cat->img);
                }
                $cat->img = null;
            }

            // تحديث الصورة إذا تم رفع صورة جديدة
            if ($request->hasFile('img')) {
                // حذف الصورة القديمة إذا وجدت
                if ($cat->img && file_exists(imgs_path('cats') . '/' . $cat->img)) {
                    unlink(imgs_path('cats') . '/' . $cat->img);
                }
                $image = $request->file('img');
                $slug = str_replace(' ', '-', $validated['url']);
                $imageName = time() . '-' . $slug . '.' . $image->getClientOriginalExtension();
                $image->move(imgs_path('cats'), $imageName);
                $cat->img = $imageName;
            }

            $cat->save();

            return redirect()->route('admin.cats.index')
                ->with('success', 'تم تحديث القسم بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage());
        }
    }

    public function destroy($id) {
        $currentPage = request('page', 1);
        $perPage = request('per_page', 10);

        Cat::where('cat_id', $id)->delete();

        $cats = Cat::orderByDesc('cat_id')->paginate($perPage, ['*'], 'page', $currentPage);

        if ($cats->isEmpty() && $currentPage > 1) {
            $cats = Cat::orderByDesc('cat_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.cats.partial.table', compact('cats'))->render(),
                'pagination' => view('admin.pages.cats.partial.pagination', compact('cats'))->render(),
                'info' => view('admin.pages.cats.partial.info', compact('cats'))->render(),
                'total' => $cats->total(),
                'current_page' => $cats->currentPage(),
                'last_page' => $cats->lastPage()
            ]);
        }

        return redirect('cats');
    }

    public function changeStatus(Request $request) {
        $modelName = $request->model;
        $id = $request->id;
        $column = $request->column ?? 'is_active';
        $status = $request->status;

        $models = [
            'cat' => \App\Models\Cat::class,
            'coupon' => \App\Models\Coupon::class,
            'plan' => \App\Models\plan::class,
            'order' => \App\Models\Order::class,
            'bab' => \App\Models\Bab::class,
            'post' => \App\Models\Post::class,
            'collection' => \App\Models\Collection::class,
            'option' => \App\Models\option::class,
            'language' => \App\Models\Language::class,
            'bannar' => \App\Models\Bannar::class,
            'currency' => \App\Models\Currency::class,
            'offar' => \App\Models\Offar::class,
            'brand' => \App\Models\Brand::class,
            'promotion' => \App\Models\Promotion::class,
        ];

        if (!isset($models[$modelName])) {
            return response()->json(['success' => false, 'message' => 'Invalid model: ' . $modelName]);
        }

        $modelClass = $models[$modelName];
        $primaryKey = (new $modelClass)->getKeyName();

        try {
            $item = $modelClass::where($primaryKey, $id)->firstOrFail();
            
            // Handle status value based on request or toggle
            // If status is provided, use it. Otherwise toggle.
            if ($request->has('status')) {
                $val = (int)$status;
            } else {
                // Toggle logic if status not provided
                $current = $item->$column;
                $val = ($current == 1 || $current == '1') ? 0 : 1;
            }

            // Special handling for varchar(255) fields in this database
            // Some use '1'/null, some use 1/0
            if (in_array($column, ['shoo', 'instok'])) {
                $val = ($val == 1) ? '1' : null;
            }

            $item->$column = $val;
            $item->save();

            return response()->json([
                'success' => true,
                'status' => $val,
                'message' => 'تم التحديث بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteMultiple(Request $request) {
        $ids = explode(',', $request->ids);
        $currentPage = request('page', 1);
        $perPage = request('per_page', 10);
        Cat::whereIn('cat_id', $ids)->delete();
        $cats = Cat::orderByDesc('cat_id')->paginate($perPage, ['*'], 'page', $currentPage);
        if ($cats->isEmpty() && $currentPage > 1) {
            $cats = Cat::orderByDesc('cat_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.cats.partial.table', compact('cats'))->render(),
                'pagination' => view('admin.pages.cats.partial.pagination', compact('cats'))->render(),
                'info' => view('admin.pages.cats.partial.info', compact('cats'))->render(),
                'total' => $cats->total(),
                'current_page' => $cats->currentPage(),
                'last_page' => $cats->lastPage()
            ]);
        }

        return back();
    }
}
