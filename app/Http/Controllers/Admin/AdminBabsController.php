<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bab;
use App\Models\Cat;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBabRequest;
use App\Http\Requests\UpdateBabRequest;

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
    public function store(StoreBabRequest $request) {
        $validated = $request->validated();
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
    public function update(UpdateBabRequest $request, $id) {
        $validated = $request->validated();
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
