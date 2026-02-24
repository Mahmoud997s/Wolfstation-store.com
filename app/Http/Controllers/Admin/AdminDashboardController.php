<?php

namespace App\Http\Controllers\Admin;

use App\Models\Language;
use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller {
    public function index() {
        $homes = Home::orderByDesc('updated_at')->get();
        $languages = Language::orderByDesc('id')->get();
        return view('admin.pages.dashboard.index', compact('homes', 'languages'));
    }
    public function create() {
        $languages = Language::orderByDesc('id')->get();
        return view('admin.pages.dashboard.create', compact('languages'));
    }
    public function store(Request $request) {
        $validated = $request->validate(
            [
                'language_id' => 'required|exists:languages,id',
                'title' => 'required|string|max:255',
                'describe' => 'nullable|string',
                'kyword' => 'nullable|string',
                'phone' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'adress' => 'nullable|string|max:255',
                'facebook' => 'nullable|url|max:255',
                'instagram' => 'nullable|url|max:255',
                'twitter' => 'nullable|url|max:255',
                'linkedin' => 'nullable|url|max:255',
                'pinterest' => 'nullable|url|max:255',
                'youtube' => 'nullable|url|max:255',
                'googleplay' => 'nullable|url|max:255',
                'img' => 'nullable|image'
            ],
            [
                'language_id.required' => 'حقل اللغة مطلوب.',
                'language_id.exists' => 'اللغة المحددة غير موجودة.',
                'title.required' => 'حقل العنوان مطلوب.',
                'title.max' => 'لا يمكن أن يزيد العنوان عن 255 حرف.',
                'email.email' => 'يجب أن يكون البريد الإلكتروني عنوان بريد إلكتروني صالح.',
                'facebook.url' => 'يجب أن يكون رابط Facebook رابطًا صالحًا.',
                'instagram.url' => 'يجب أن يكون رابط Instagram رابطًا صالحًا.',
                'twitter.url' => 'يجب أن يكون رابط Twitter رابطًا صالحًا.',
                'linkedin.url' => 'يجب أن يكون رابط LinkedIn رابطًا صالحًا.',
                'pinterest.url' => 'يجب أن يكون رابط Pinterest رابطًا صالحًا.',
                'youtube.url' => 'يجب أن يكون رابط YouTube رابطًا صالحًا.',
                'googleplay.url' => 'يجب أن يكون رابط Google Play رابطًا صالحًا.',
                'img.max' => 'لا يمكن أن تتجاوز الصورة 2 ميجابايت.'
            ]
        );

        $homeData = [
            'language_id' => $validated['language_id'],
            'title' => $validated['title'],
            'describe' => $validated['describe'] ?? null,
            'kyword' => $validated['kyword'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'adress' => $validated['adress'] ?? null,
            'facebook' => $validated['facebook'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'twitter' => $validated['twitter'] ?? null,
            'linkedin' => $validated['linkedin'] ?? null,
            'pinterest' => $validated['pinterest'] ?? null,
            'youtube' => $validated['youtube'] ?? null,
            'googleplay' => $validated['googleplay'] ?? null
        ];

        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(imgs_path('homes'), $imageName);
            $homeData['img'] = $imageName;
        }

        Home::create($homeData);

        return redirect()
            ->route('admin.dashboard.index')
            ->with('success', 'تم إضافة الصفحة الرئيسية بنجاح');
    }
    public function edit($id) {
        $language = Language::findOrFail($id);
        return view('admin.pages.langs.edit', compact('language'));
    }
    public function update(Request $request, $id) {
        $language = Language::findOrFail($id);
        $validated = $request->validate(
            [
                'ramz' => 'required|string|max:10|unique:languages,ramz,' . $id,
                'name' => 'required|string|max:50',
                'name_site' => 'required|string|max:100'
            ],
            [
                'ramz.required' => 'كود اللغة مطلوب',
                'ramz.max' => 'يجب ألا يزيد طول كود اللغة عن 10 أحرف',
                'ramz.unique' => 'كود اللغة هذا مستخدم بالفعل',
                'name.required' => 'اسم اللغة مطلوب',
                'name.max' => 'يجب ألا يزيد طول اسم اللغة عن 50 حرفاً',
                'name_site.required' => 'اسم الموقع مطلوب',
                'name_site.max' => 'يجب ألا يزيد طول اسم الموقع عن 100 حرف',
            ]
        );
        $language->update($validated);
        return redirect()
            ->route('admin.languages.index')
            ->with('success', 'تم تحديث اللغة بنجاح');
    }
    public function destroy($id) {
        Home::destroy($id);
        if (request()->ajax()) {
            $homes = Home::orderBy('id', 'desc')->get();
            if ($homes->count() > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف الصفحة الرئيسية بنجاح',
                    'homes' => $homes
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف الصفحة الرئيسية بنجاح',
                    'homes' => []
                ]);
            }
        }
        return redirect()
            ->route('admin.dashboard.index')
            ->with('success', 'تم حذف الصفحة الرئيسية بنجاح');
    }
    public function deleteMultiple(Request $request) {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم تحديد أي لغات للحذف',
            ]);
        }

        $existingIds = Language::whereIn('id', $ids)->pluck('id')->toArray();
        $notFound = array_diff($ids, $existingIds);
        Language::destroy($existingIds);
        $remainingLanguages = Language::orderBy('id', 'desc')->get();
        return response()->json([
            'success' => true,
            'message' => 'تم حذف اللغات المحددة بنجاح',
            'deletedCount' => count($existingIds),
            'not_found' => array_values($notFound),
            'languages' => $remainingLanguages,
        ]);
    }
}
