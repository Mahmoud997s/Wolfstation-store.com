<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Home;
use App\Models\Cat;
use Illuminate\Http\Request;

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

    public function store(Request $request) {
        $validated = $request->validate([
            'home_id' => 'required|exists:homes,id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:cats,url',
            'text' => 'nullable|string',
            'img' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ], [
            'home_id.required' => 'حقل الموقع مطلوب',
            'home_id.exists' => 'الموقع المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'title.max' => 'يجب ألا يزيد العنوان عن 255 حرف',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.max' => 'يجب ألا يزيد الوصف عن 1000 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم القسم مطلوب',
            'name.max' => 'يجب ألا يزيد اسم القسم عن 255 حرف',
            'url.required' => 'حقل الرابط مطلوب',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرف',
            'url.unique' => 'هذا الرابط مستخدم بالفعل',
            'text.string' => 'يجب أن يكون النص نصيًا',
            'img.required' => 'صورة القسم مطلوبة',
            'img.image' => 'يجب أن يكون الملف صورة',
            'img.mimes' => 'الصيغ المدعومة: JPG, PNG, GIF, WEBP',
            'img.max' => 'أقصى حجم للصورة 2 ميجابايت'
        ]);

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

    public function update(Request $request, $catid) {
        $validated = $request->validate([
            'home_id' => 'required|exists:homes,id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:cats,url,' . $catid . ',cat_id',
            'text' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ], [
            'home_id.required' => 'حقل الموقع مطلوب',
            'home_id.exists' => 'الموقع المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'title.max' => 'يجب ألا يزيد العنوان عن 255 حرف',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.max' => 'يجب ألا يزيد الوصف عن 1000 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم القسم مطلوب',
            'name.max' => 'يجب ألا يزيد اسم القسم عن 255 حرف',
            'url.required' => 'حقل الرابط مطلوب',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرف',
            'url.unique' => 'هذا الرابط مستخدم بالفعل',
            'text.string' => 'يجب أن يكون النص نصيًا',
            'img.image' => 'يجب أن يكون الملف صورة',
            'img.mimes' => 'الصيغ المدعومة: JPG, PNG, GIF, WEBP',
            'img.max' => 'أقصى حجم للصورة 2 ميجابايت'
        ]);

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

    public function changeStatus(Request $request, $id) {
        try {
            $cat = Cat::where('cat_id', $id)->firstOrFail();
            $request->validate([
                'status' => 'required|in:0,1'
            ]);
            
            $cat->is_active = (bool) $request->status;
            $babSaved = $cat->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $cat->is_active,
                    'message' => 'تم تغيير حالة القسم بنجاح'
                ]);
            }
            return back()->with('success', 'تم تغيير الحالة بنجاح');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'حدث خطأ أثناء تغيير الحالة']);
            }
            return back()->with('error', 'حدث خطأ');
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
