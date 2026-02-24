<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

class AdminBannarsController extends Controller {
    public function index() {
        $Bannars = Banner::orderByDESC('updated_at')->paginate(10);
        return view('admin.pages.bannars.index', compact('Bannars'));
    }

    public function create() {
        return view('admin.pages.bannars.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'link' => 'required|string',
            'describe' => 'nullable|string',
            'img' => 'required|image',
        ], [
            'link.required' => 'حقل الرابط مطلوب',
            'link.string' => 'يجب أن يكون الرابط نصيًا',
            'describe.string' => 'يجب أن يكون الوصف نصيًا',
            'img.required' => 'حقل الصورة مطلوب',
            'img.image' => 'الملف المرفوع يجب أن يكون صورة',
        ]);
        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(imgs_path('Bannars'), $imageName);
            $validated['img'] = $imageName;
        }
        $validated['is_active'] = 1;
        Banner::create($validated);
        return redirect()
            ->route('admin.bannars.index')
            ->with('success', 'تم إضافة البانر بنجاح');
    }

    public function edit($id) {
        $Bannar = Banner::findOrFail($id);
        return view('admin.pages.bannars.edit', compact('Bannar'));
    }

    public function update(Request $request, $id) {
        $Bannar = Banner::findOrFail($id);
        $validated = $request->validate([
            'link' => 'required|string',
            'describe' => 'nullable|string',
            'img' => 'nullable|image',
        ], [
            'link.required' => 'حقل الرابط مطلوب',
            'link.string' => 'يجب أن يكون الرابط نصيًا',
            'describe.string' => 'يجب أن يكون الوصف نصيًا',
            'img.required' => 'حقل الصورة مطلوب',
            'img.image' => 'الملف المرفوع يجب أن يكون صورة',
        ]);

        if ($request->hasFile('img')) {
            if ($Bannar->img && File::exists(imgs_path('Bannars') . '/' . $Bannar->img)) {
                File::delete(imgs_path('Bannars') . '/' . $Bannar->img);
            }
            $image = $request->file('img');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(imgs_path('Bannars'), $imageName);
            $validated['img'] = $imageName;
        }
        $Bannar->update($validated);
        return redirect()
            ->route('admin.bannars.index')
            ->with('success', 'تم تحديث البانر بنجاح');
    }
    public function changeStatus(Request $request, $id) {
        $Bannar = Banner::findOrFail($id);
        $request->validate([
            'status' => 'required|in:0,1'
        ]);
        $newStatus = $request->status;
        $Bannar->is_active = $newStatus;
        $Bannar->save();

        $statusText = $newStatus == 1 ? 'نشط' : 'غير نشط';
        return response()->json([
            'success' => true,
            'message' => "تم تغيير حالة البانر إلى '{$statusText}' بنجاح",
            'is_active' => $newStatus
        ]);
    }
    public function destroy($id) {
        $Bannar = Banner::findOrFail($id);
        if ($Bannar->img && File::exists(imgs_path('Bannars') . '/' . $Bannar->img)) {
            File::delete(imgs_path('Bannars') . '/' . $Bannar->img);
        }
        $Bannar->delete();
        if (request()->ajax()) {
            $Bannars = Banner::orderBy('Bannar_id', 'desc')->get();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف البانر بنجاح',
                'bannars' => $Bannars
            ]);
        }

        return redirect()
            ->route('admin.bannars.index')
            ->with('success', 'تم حذف البانر بنجاح');
    }

    public function deleteMultiple(Request $request) {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم تحديد أي بانرات للحذف',
            ]);
        }

        $existingIds = Banner::whereIn('Bannar_id', $ids)->pluck('Bannar_id')->toArray();
        $notFound = array_diff($ids, $existingIds);

        // Delete images first
        $banners = Banner::whereIn('Bannar_id', $existingIds)->get();
        foreach ($banners as $banner) {
            if ($banner->img && File::exists(imgs_path('Bannars') . '/' . $banner->img)) {
                File::delete(imgs_path('Bannars') . '/' . $banner->img);
            }
        }

        Banner::destroy($existingIds);

        $remainingBanners = Banner::orderBy('Bannar_id', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف البانرات المحددة بنجاح',
            'deletedCount' => count($existingIds),
            'not_found' => array_values($notFound),
            'bannars' => $remainingBanners,
        ]);
    }

    public function toggleStatus($id, $type) {
        $Bannar = Banner::findOrFail($id);

        if ($type === 'shoo') {
            $Bannar->shoo = !$Bannar->shoo;
            $message = $Bannar->shoo ? 'تم نشر البانر بنجاح' : 'تم إلغاء نشر البانر بنجاح';
        } elseif ($type === 'instok') {
            $Bannar->instok = !$Bannar->instok;
            $message = $Bannar->instok ? 'تم تفعيل البانر بنجاح' : 'تم تعطيل البانر بنجاح';
        }

        $Bannar->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'banner' => $Bannar
            ]);
        }

        return back()->with('success', $message);
    }

    public function preview($id) {
        $Bannar = Banner::findOrFail($id);

        return response()->json([
            'success' => true,
            'banner' => $Bannar
        ]);
    }
}
