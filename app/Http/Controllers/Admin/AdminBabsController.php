<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bab;
use App\Models\Cat;
use Illuminate\Http\Request;

class AdminBabsController extends Controller {
    public function index() {
        $perPage = request('per_page', 10);
        $babs = Bab::orderByDesc('updated_at')->paginate($perPage);
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.babs.partial.table', compact('babs'))->render(),
                'pagination' => view('admin.pages.babs.partial.pagination', compact('babs'))->render(),
                'info' => view('admin.pages.babs.partial.info', compact('babs'))->render(),
                'total' => $babs->total(),
                'current_page' => $babs->currentPage(),
                'last_page' => $babs->lastPage()
            ]);
        }
        return view('admin.pages.babs.index', compact('babs'));
    }
    public function create() {
        $cats = Cat::orderByDesc('updated_at')->get();
        return view('admin.pages.babs.create', compact('cats'));
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'cat_id' => 'required|exists:cats,cat_id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:babs,url',
            'text' => 'nullable|string'
        ], [
            'cat_id.required' => 'حقل القسم الرئيسي مطلوب',
            'cat_id.exists' => 'القسم المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'title.string' => 'يجب أن يكون العنوان نصًا',
            'title.max' => 'يجب ألا يزيد العنوان عن 255 حرفًا',
            'describe.required' => 'حقل الوصف مطلوب',
            'describe.string' => 'يجب أن يكون الوصف نصًا',
            'describe.max' => 'يجب ألا يزيد الوصف عن 1000 حرف',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'kyword.string' => 'يجب أن تكون الكلمات المفتاحية نصًا',
            'name.required' => 'حقل الاسم مطلوب',
            'name.string' => 'يجب أن يكون الاسم نصًا',
            'name.max' => 'يجب ألا يزيد الاسم عن 255 حرفًا',
            'url.required' => 'حقل الرابط مطلوب',
            'url.string' => 'يجب أن يكون الرابط نصًا',
            'url.max' => 'يجب ألا يزيد الرابط عن 255 حرفًا',
            'url.unique' => 'هذا الرابط مستخدم من قبل',
            'text.string' => 'يجب أن يكون النص نصًا'
        ]);
        try {
            $bab = new Bab();
            $bab->cat_id = $validated['cat_id'];
            $bab->title = $validated['title'];
            $bab->describe = $validated['describe'];
            $bab->kyword = $validated['kyword'];
            $bab->name = $validated['name'];
            $bab->url = $validated['url'];
            $bab->text = $validated['text'] ?? '';
            $bab->is_active = 1;
            $bab->save();
            return redirect()->route('admin.babs.index')
                ->with('success', 'تم إضافة القسم الفرعي بنجاح')
                ->with('next_step_route', route('admin.posts.create', ['cat_id' => $bab->cat_id, 'bab_id' => $bab->bab_id]));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات');
        }
    }
    public function edit($id) {
        $cats = Cat::orderByDesc('updated_at')->get();
        $bab = Bab::where('bab_id', $id)->firstOrFail();
        return view('admin.pages.babs.edit', compact('bab', 'cats'));
    }
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'cat_id' => 'required|exists:cats,cat_id',
            'title' => 'required|string|max:255',
            'describe' => 'required|string|max:1000',
            'kyword' => 'required|string',
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255|unique:babs,url,' . $id . ',bab_id',
            'text' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ], [
            'cat_id.required' => 'حقل القسم الرئيسي مطلوب',
            'cat_id.exists' => 'القسم المحدد غير صالح',
            'title.required' => 'حقل العنوان مطلوب',
            'describe.required' => 'حقل الوصف مطلوب',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل الاسم مطلوب',
            'url.required' => 'حقل الرابط مطلوب',
            'url.unique' => 'هذا الرابط مستخدم من قبل',
            'img.image' => 'يجب أن يكون الملف صورة',
            'img.mimes' => 'الصيغ المدعومة: JPG, PNG, GIF, WEBP',
            'img.max' => 'أقصى حجم للصورة 2 ميجابايت'
        ]);
        try {
            $bab = Bab::where('bab_id', $id)->firstOrFail();
            $bab->cat_id = $validated['cat_id'];
            $bab->title = $validated['title'];
            $bab->describe = $validated['describe'];
            $bab->kyword = $validated['kyword'];
            $bab->name = $validated['name'];
            $bab->url = $validated['url'];
            $bab->text = $validated['text'] ?? '';

            // حذف الصورة بدون استبدال
            if ($request->has('delete_img') && $request->delete_img == '1' && !$request->hasFile('img')) {
                if ($bab->img && file_exists(imgs_path('babs') . '/' . $bab->img)) {
                    unlink(imgs_path('babs') . '/' . $bab->img);
                }
                $bab->img = null;
            }

            // رفع صورة جديدة
            if ($request->hasFile('img')) {
                if ($bab->img && file_exists(imgs_path('babs') . '/' . $bab->img)) {
                    unlink(imgs_path('babs') . '/' . $bab->img);
                }
                $image = $request->file('img');
                $slug = str_replace(' ', '-', $validated['url']);
                $imageName = time() . '-' . $slug . '.' . $image->getClientOriginalExtension();
                $image->move(imgs_path('babs'), $imageName);
                $bab->img = $imageName;
            }

            $bab->save();
            return redirect()->route('admin.babs.index')
                ->with('success', 'تم تحديث القسم الفرعي بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات');
        }
    }
    public function destroy($id) {
        $currentPage = request('page', 1);
        $perPage = request('per_page', 10);
        Bab::where('bab_id', $id)->delete();
        $babs = Bab::orderByDesc('updated_at')->paginate($perPage, ['*'], 'page', $currentPage);
        if ($babs->isEmpty() && $currentPage > 1) {
            $babs = Bab::orderByDesc('updated_at')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.babs.partial.table', compact('babs'))->render(),
                'pagination' => view('admin.pages.babs.partial.pagination', compact('babs'))->render(),
                'info' => view('admin.pages.babs.partial.info', compact('babs'))->render(),
                'total' => $babs->total(),
                'current_page' => $babs->currentPage(),
                'last_page' => $babs->lastPage()
            ]);
        }
        return redirect()->route('admin.babs.index');
    }
    public function changeStatus(Request $request, $id) {
        try {
            $bab = Bab::where('bab_id', $id)->firstOrFail();
            $request->validate(['status' => 'required|in:0,1']);
            
            $bab->is_active = (bool) $request->status;
            $bab->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $bab->is_active,
                    'message' => 'تم تغيير حالة القسم الفرعي بنجاح'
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
        Bab::whereIn('bab_id', $ids)->delete();
        $babs = Bab::orderByDesc('updated_at')->paginate($perPage, ['*'], 'page', $currentPage);
        if ($babs->isEmpty() && $currentPage > 1) {
            $babs = Bab::orderByDesc('updated_at')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.babs.partial.table', compact('babs'))->render(),
                'pagination' => view('admin.pages.babs.partial.pagination', compact('babs'))->render(),
                'info' => view('admin.pages.babs.partial.info', compact('babs'))->render(),
                'total' => $babs->total(),
                'current_page' => $babs->currentPage(),
                'last_page' => $babs->lastPage()
            ]);
        }
        return redirect()->route('admin.babs.index');
    }
}
