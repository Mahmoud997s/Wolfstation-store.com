<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminCollectionsController extends Controller {
    public function index() {
        $perPage = request('per_page', 10);
        $collections = Collection::orderByDesc('collection_id')->paginate($perPage);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.collections.partial.table', compact('collections'))->render(),
                'pagination' => view('admin.pages.collections.partial.pagination', compact('collections'))->render(),
                'info' => view('admin.pages.collections.partial.info', compact('collections'))->render(),
                'total' => $collections->total(),
                'current_page' => $collections->currentPage(),
                'last_page' => $collections->lastPage()
            ]);
        }

        return view('admin.pages.collections.index', compact('collections'));
    }

    public function create() {
        return view('admin.pages.collections.create');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'describe' => 'required',
            'kyword' => 'required',
            'name' => 'required',
            'url' => 'required'
        ], [
            'title.required' => 'حقل العنوان مطلوب',
            'describe.required' => 'حقل الوصف مطلوب',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم المجموعة مطلوب',
            'url.required' => 'حقل الرابط مطلوب',
        ]);

        try {
            $collection = new Collection();
            $collection->title = $request->title;
            $collection->describe = $request->describe;
            $collection->kyword = $request->kyword;
            $collection->name = $request->name;
            $collection->text = $request->text ?? '';
            $collection->url = $request->url;
            $collection->is_active = 0;
            $collection->save();

            return redirect()->route('admin.collections.index')
                ->with('success', 'تم إضافة المجموعة بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ البيانات: ' . $e->getMessage());
        }
    }

    public function edit($collection) {
        $collection = Collection::where('collection_id', $collection)->firstOrFail();
        return view('admin.pages.collections.edit', compact('collection'));
    }

    public function update(Request $request, $collectionid) {
        $request->validate([
            'title' => 'required',
            'describe' => 'required',
            'kyword' => 'required',
            'name' => 'required',
            'url' => 'required'
        ], [
            'title.required' => 'حقل العنوان مطلوب',
            'describe.required' => 'حقل الوصف مطلوب',
            'kyword.required' => 'حقل الكلمات المفتاحية مطلوب',
            'name.required' => 'حقل اسم المجموعة مطلوب',
            'url.required' => 'حقل الرابط مطلوب',
        ]);

        try {
            $collection = Collection::where('collection_id', $collectionid)->firstOrFail();
            $collection->update([
                'title' => $request->title,
                'describe' => $request->describe,
                'kyword' => $request->kyword,
                'url' => $request->url,
                'name' => $request->name,
                'text' => $request->text ?? '',
            ]);

            return redirect()->route('admin.collections.index')
                ->with('success', 'تم تحديث المجموعة بنجاح');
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
            \DB::table('collection_cons')->where('collection_id', $id)->delete();
            Collection::where('collection_id', $id)->delete();
        });

        $collections = Collection::orderByDesc('collection_id')->paginate($perPage, ['*'], 'page', $currentPage);

        if ($collections->isEmpty() && $currentPage > 1) {
            $collections = Collection::orderByDesc('collection_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.collections.partial.table', compact('collections'))->render(),
                'pagination' => view('admin.pages.collections.partial.pagination', compact('collections'))->render(),
                'info' => view('admin.pages.collections.partial.info', compact('collections'))->render(),
                'total' => $collections->total(),
                'current_page' => $collections->currentPage(),
                'last_page' => $collections->lastPage()
            ]);
        }

        return redirect('collections');
    }

    public function changeStatus(Request $request, $id) {
        try {
            $collection = Collection::where('collection_id', $id)->firstOrFail();
            $request->validate(['status' => 'required|in:0,1']);
            
            $collection->is_active = (bool) $request->status;
            $collection->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $collection->is_active,
                    'message' => 'تم تغيير حالة المجموعة بنجاح'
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
            \DB::table('collection_cons')->whereIn('collection_id', $ids)->delete();
            Collection::whereIn('collection_id', $ids)->delete();
        });
        $collections = Collection::orderByDesc('collection_id')->paginate($perPage, ['*'], 'page', $currentPage);
        if ($collections->isEmpty() && $currentPage > 1) {
            $collections = Collection::orderByDesc('collection_id')->paginate($perPage, ['*'], 'page', $currentPage - 1);
        }
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.collections.partial.table', compact('collections'))->render(),
                'pagination' => view('admin.pages.collections.partial.pagination', compact('collections'))->render(),
                'info' => view('admin.pages.collections.partial.info', compact('collections'))->render(),
                'total' => $collections->total(),
                'current_page' => $collections->currentPage(),
                'last_page' => $collections->lastPage()
            ]);
        }

        return back();
    }

    public function img(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $request->file('imges')->storeAs('collections', $imageName, 'img');

        $collection = Collection::where('collection_id', $id)->first();
        if ($collection && $collection->img) {
            $imgeeedt = 'imgs/collections/' . $collection->img;
            if (File::exists($imgeeedt)) {
                File::delete($imgeeedt);
            }
        }

        $collection->update([
            'img' => $imageName
        ]);

        return back()->with('success', 'تم رفع الصورة بنجاح');
    }
}
