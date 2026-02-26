<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostOption;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminPostOptionsController extends Controller {
    public function index(Request $request, Post $post) {
        $perPage = $request->get('per_page', 10);
        $postOptions = PostOption::with(['post'])
            ->where('post_id', $post->post_id)
            ->when($request->has('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            })
            ->when($request->has('sort'), function ($query) use ($request) {
                $sort = $request->get('sort');
                $direction = $request->get('direction', 'asc');
                $query->orderBy($sort, $direction);
            }, function ($query) {
                $query->orderByDesc('id');
            })
            ->paginate($perPage);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.post_options.partial.table', compact('postOptions', 'post'))->render(),
                'pagination' => view('admin.pages.post_options.partial.pagination', compact('postOptions'))->render(),
                'info' => view('admin.pages.post_options.partial.info', compact('postOptions'))->render(),
                'total' => $postOptions->total(),
                'current_page' => $postOptions->currentPage(),
                'last_page' => $postOptions->lastPage()
            ]);
        }

        return view('admin.pages.post_options.index', compact('postOptions', 'post'));
    }

    public function create(Post $post) {
        return view('admin.pages.post_options.create', compact('post'));
    }

    public function store(Request $request, Post $post) {
        $request->validate([
            'type' => 'required|in:options,input,select',
            'name' => 'required|string|max:255',
            'depends_on_option_id' => 'nullable|exists:post_options,id',
            'depends_on_value' => 'nullable|string|max:255',
        ], [
            'type.required' => 'نوع الخيار مطلوب',
            'type.in' => 'نوع الخيار غير صحيح',
            'name.required' => 'اسم الخيار مطلوب',
            'name.max' => 'اسم الخيار يجب ألا يزيد عن 255 حرف',
            'depends_on_option_id.exists' => 'الخيار التابع له غير موجود'
        ]);
        $postOption = new PostOption();
        $postOption->post_id = $post->post_id;
        $postOption->type = $request->type;
        $postOption->name = $request->name;
        $postOption->depends_on_option_id = $request->depends_on_option_id;
        $postOption->depends_on_value = $request->depends_on_value;
        $postOption->is_active = 1;
        $postOption->save();

        switch ($request->type) {
            case 'options':
                $this->storeOptions($request, $postOption);
                break;

            case 'select':
                $this->storeSelects($request, $postOption);
                break;

            case 'input':
                $this->storeInput($request, $postOption);
                break;
        }

        return redirect()->route('admin.posts.options.index', $post->post_id)
            ->with('success', 'تم إضافة الخيار بنجاح');
    }

    public function edit(Post $post, $id) {
        $postOption = PostOption::with(['options', 'selects', 'inputs'])
            ->where('id', $id)
            ->where('post_id', $post->post_id)
            ->firstOrFail();

        return view('admin.pages.post_options.edit', compact('post', 'postOption'));
    }

    public function update(Request $request, Post $post, $id) {
        $request->validate([
            'type' => 'required|in:options,input,select',
            'name' => 'required|string|max:255',
        ], [
            'type.required' => 'نوع الخيار مطلوب',
            'type.in' => 'نوع الخيار غير صحيح',
            'name.required' => 'اسم الخيار مطلوب',
            'name.max' => 'اسم الخيار يجب ألا يزيد عن 255 حرف'
        ]);

        $postOption = PostOption::where('id', $id)
            ->where('post_id', $post->post_id)
            ->firstOrFail();

        $postOption->type = $request->type;
        $postOption->name = $request->name;
        $postOption->depends_on_option_id = $request->depends_on_option_id;
        $postOption->depends_on_value = $request->depends_on_value;
        $postOption->save();

        $this->deleteOldOptions($postOption);

        switch ($request->type) {
            case 'options':
                $this->storeOptions($request, $postOption);
                break;

            case 'select':
                $this->storeSelects($request, $postOption);
                break;

            case 'input':
                $this->storeInput($request, $postOption);
                break;
        }

        return redirect()->route('admin.posts.options.index', $post->post_id)
            ->with('success', 'تم تحديث الخيار بنجاح');
    }

    private function deleteOldOptions($postOption) {
        $postOption->options()->delete();
        $postOption->selects()->delete();
        $postOption->inputs()->delete();
    }

    private function storeOptions($request, $postOption) {
        $request->validate([
            'options' => 'required|array|min:1',
            'options.*.name' => 'required|string|max:255',
            'options.*.price' => 'nullable|numeric|min:0',
        ], [
            'options.required' => 'يجب إضافة خيار واحد على الأقل',
            'options.array' => 'الخيارات يجب أن تكون مصفوفة',
            'options.min' => 'يجب إضافة خيار واحد على الأقل',
            'options.*.name.required' => 'اسم الخيار مطلوب',
            'options.*.name.max' => 'اسم الخيار يجب ألا يزيد عن 255 حرف',
            'options.*.price.numeric' => 'السعر يجب أن يكون رقم',
            'options.*.price.min' => 'السعر يجب أن يكون 0 أو أكثر'
        ]);

        foreach ($request->options as $option) {
            $postOption->options()->create([
                'name' => $option['name'],
                'price' => $option['price'] ?? null,
            ]);
        }
    }

    private function storeSelects($request, $postOption) {
        $request->validate([
            'selects' => 'required|array|min:1',
            'selects.*.name' => 'required|string|max:255',
        ], [
            'selects.required' => 'يجب إضافة عنصر واحد على الأقل',
            'selects.array' => 'العناصر يجب أن تكون مصفوفة',
            'selects.min' => 'يجب إضافة عنصر واحد على الأقل',
            'selects.*.name.required' => 'محتوى العنصر مطلوب',
            'selects.*.name.max' => 'محتوى العنصر يجب ألا يزيد عن 255 حرف'
        ]);

        foreach ($request->selects as $select) {
            $postOption->selects()->create([
                'name' => $select['name'],
            ]);
        }
    }

    private function storeInput($request, $postOption) {
        $request->validate([
            'input_placeholder' => 'required|string|max:255',
        ], [
            'input_placeholder.required' => 'تلميح الحقل النصي مطلوب',
            'input_placeholder.max' => 'تلميح الحقل النصي يجب ألا يزيد عن 255 حرف'
        ]);

        $postOption->inputs()->create([
            'name' => $request->input_placeholder,
        ]);
    }

    public function changeStatus(Request $request, Post $post, $id) {
        try {
            $postOption = PostOption::where('id', $id)->where('post_id', $post->post_id)->firstOrFail();
            $request->validate(['status' => 'required|in:0,1']);
            
            $postOption->is_active = (int) $request->status;
            $postOption->save();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'is_active' => $postOption->is_active,
                    'message' => 'تم تغيير حالة الخيار بنجاح'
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

    public function destroy(Post $post, $id, Request $request) {
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        PostOption::where('id', $id)->where('post_id', $post->post_id)->delete();

        $postOptions = PostOption::with(['post'])
            ->where('post_id', $post->post_id)
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($postOptions->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $postOptions = PostOption::with(['post'])
                ->where('post_id', $post->post_id)
                ->orderByDesc('id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.post_options.partial.table', compact('postOptions', 'post'))->render(),
                'pagination' => view('admin.pages.post_options.partial.pagination', compact('postOptions'))->render(),
                'info' => view('admin.pages.post_options.partial.info', compact('postOptions'))->render(),
                'total' => $postOptions->total(),
                'current_page' => $postOptions->currentPage(),
                'last_page' => $postOptions->lastPage()
            ]);
        }

        return back();
    }

    public function deleteMultiple(Request $request, Post $post) {
        $ids = explode(',', $request->ids);
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        PostOption::whereIn('id', $ids)->where('post_id', $post->post_id)->delete();

        $postOptions = PostOption::with(['post'])
            ->where('post_id', $post->post_id)
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($postOptions->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $postOptions = PostOption::with(['post'])
                ->where('post_id', $post->post_id)
                ->orderByDesc('id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.post_options.partial.table', compact('postOptions', 'post'))->render(),
                'pagination' => view('admin.pages.post_options.partial.pagination', compact('postOptions'))->render(),
                'info' => view('admin.pages.post_options.partial.info', compact('postOptions'))->render(),
                'total' => $postOptions->total(),
                'current_page' => $postOptions->currentPage(),
                'last_page' => $postOptions->lastPage()
            ]);
        }
        return back();
    }

    public function getValues($option_id) {
        $option = PostOption::with(['options', 'selects'])->findOrFail($option_id);
        $values = [];
        
        if ($option->type == 'options') {
            $values = $option->options->pluck('name');
        } elseif ($option->type == 'select') {
            $values = $option->selects->pluck('name');
        }

        return response()->json([
            'success' => true,
            'values' => $values
        ]);
    }
}
