<?php

namespace App\Http\Controllers\Admin;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

class AdminLanguagesController extends Controller {
    public function index() {
        $languages = Language::orderByDESC('updated_at')->get();
        return view('admin.pages.langs.index', compact('languages'));
    }
    public function create() {
        return view('admin.pages.langs.create');
    }
    public function store(Request $request) {
        $validated = $request->validate(
            [
                'ramz' => 'required|string|max:10|unique:languages,ramz',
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

        Language::create([
            'ramz' => $validated['ramz'],
            'name' => $validated['name'],
            'name_site' => $validated['name_site']
        ]);

        return redirect()
            ->route('admin.languages.index')
            ->with('success', 'تم إضافة اللغة بنجاح');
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
    public function changeStatus(Request $request, $id) {
        try {
            $lang = Language::findOrFail($id);
            $request->validate(['status' => 'required|in:0,1']);
            
            $lang->is_active = (bool) $request->status;
            $lang->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $lang->is_active,
                    'message' => 'تم تغيير حالة اللغة بنجاح'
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
    public function destroy($id) {
        Language::destroy($id);
        if (request()->ajax()) {
            $languages = Language::orderBy('id', 'desc')->get();
            if ($languages->count() > 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف اللغة بنجاح',
                    'languages' => $languages
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف اللغة بنجاح',
                    'languages' => []
                ]);
            }
        }
        return redirect()
            ->route('admin.languages.index')
            ->with('success', 'تم حذف اللغة بنجاح');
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
    public function visible($id)
    {
        $language = Language::findOrFail($id);
        $language->update(['is_active' => 1]);
        $languages = Language::where('language_id', $id)->get();
        // Return JSON for AJAX or View? 
        // The original view uses AJAX and updates specific element.
        // But the controller usually returns a view partial 'shoo'.
        // Let's assume there is a 'shoo' partial or similar.
        // Wait, AdminLanguagesController usually returns JSON in 'changeStatus'.
        // But the legacy view expects a partial view response.
        // We will return the text "Publish" / "Unpublish" or the toggle switch HTML?
        // The original logic returned "view('admin.cp....shoo')". 
        // We lack 'admin.pages.langs.shoo'.
        // So we should probably just return the raw HTML or a view if it exists.
        // Let's check if 'admin.pages.langs.shoo' exists.
        // If not, we might be breaking the view if we return view().
        // Let's simply return the NEW TOGGLE HTML so the AJAX updates the div.
        // Or better, creating the view 'admin/pages/langs/shoo.blade.php'.
        
        // Actually, the simplest fix is to return the same HTML logic as in the view.
        return '<div class="d-inline" id="shoo'.$id.'">
                الغاء النشر <label class="switch">
                    <input type="checkbox" checked onchange="noshoo'.$id.'()">
                    <span class="slider round"></span>
                </label>
            </div>
            <script>
            function noshoo'.$id.'() {
                const xhttp = new XMLHttpRequest();
                xhttp.onload = function() {
                    document.getElementById("shoo'.$id.'").innerHTML = this.responseText;
                }
                xhttp.open("GET","'.route('admin.languages.hidden',$id).'");
                xhttp.send();
            }
            </script>';
    }

    public function hidden($id)
    {
        $language = Language::findOrFail($id);
        $language->update(['is_active' => 0]);
        // Return HTML for "Visible" state
        return '<div class="d-inline" id="shoo'.$id.'">
                نشر <label class="switch">
                    <input type="checkbox" onchange="shoo'.$id.'()">
                    <span class="slider round"></span>
                </label>
            </div>
            <script>
            function shoo'.$id.'() {
                const xhttp = new XMLHttpRequest();
                xhttp.onload = function() {
                    document.getElementById("shoo'.$id.'").innerHTML = this.responseText;
                }
                xhttp.open("GET","'.route('admin.languages.visible',$id).'");
                xhttp.send();
            }
            </script>';
    }

    public function touch($id)
    {
        $language = Language::findOrFail($id);
        $language->touch();
        return back();
    }
}
