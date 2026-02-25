<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrdersController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        
        $orders = Order::with('user')
            ->when($request->has('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($request->has('sort'), function ($query) use ($request) {
                $sort = $request->get('sort');
                $direction = $request->get('direction', 'asc');
                $query->orderBy($sort, $direction);
            }, function ($query) {
                $query->orderByDesc('order_id');
            })
            ->paginate($perPage);

        $users = User::orderByDesc('user_id')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.orders.partial.table', compact('orders', 'users'))->render(),
                'pagination' => view('admin.pages.orders.partial.pagination', compact('orders'))->render(),
                'info' => view('admin.pages.orders.partial.info', compact('orders'))->render(),
                'total' => $orders->total(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage()
            ]);
        }

        return view('admin.pages.orders.index', compact('orders', 'users'));
    }

    public function show($id)
    {
        // Redirect to the existing showorder route/method or implement detailed view here
        return redirect()->route('showorder', $id);
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        // Implement edit if needed, or link to existing edit logic
        return view('admin.pages.orders.edit', compact('order'));
    }

    public function destroy($id, Request $request)
    {
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        try {
            $order = Order::where('order_id', $id)->first();
            if ($order) {
                $imageToDelete = $order->img_pay;

                DB::transaction(function () use ($id, $order) {
                    // Delete details first
                    \App\Models\Order_con::where('order_id', $id)->delete();
                    $order->delete();
                });

                // Delete proof image if exists (Only if transaction succeeded)
                if ($imageToDelete && file_exists(public_path('/imgs/posts/' . $imageToDelete))) {
                    unlink(public_path('/imgs/posts/' . $imageToDelete));
                }
            }
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء حذف الطلب: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'حدث خطأ أثناء حذف الطلب: ' . $e->getMessage());
        }

        $orders = Order::with('user')
            ->orderByDesc('order_id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($orders->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $orders = Order::with('user')
                ->orderByDesc('order_id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.orders.partial.table', compact('orders'))->render(),
                'pagination' => view('admin.pages.orders.partial.pagination', compact('orders'))->render(),
                'info' => view('admin.pages.orders.partial.info', compact('orders'))->render(),
                'total' => $orders->total(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage()
            ]);
        }

        return redirect()->route('admin.orders.index');
    }

    public function deleteMultiple(Request $request)
    {
        $ids = explode(',', $request->ids);
        $currentPage = $request->page ?: 1;
        $perPage = $request->per_page ?: 10;

        try {
            // Retrieve images before transaction
            $orderImages = Order::whereIn('order_id', $ids)->whereNotNull('img_pay')->pluck('img_pay')->toArray();

            DB::transaction(function () use ($ids) {
                \App\Models\Order_con::whereIn('order_id', $ids)->delete();
                Order::whereIn('order_id', $ids)->delete();
            });
            
            // Delete images AFTER successful transaction
            foreach($orderImages as $img) {
                if (file_exists(public_path('/imgs/posts/' . $img))) {
                    unlink(public_path('/imgs/posts/' . $img));
                }
            }
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء حذف الطلبات: ' . $e->getMessage()
                ], 500);
            }
            return back()->with('error', 'حدث خطأ أثناء حذف الطلبات: ' . $e->getMessage());
        }

        $orders = Order::with('user')
            ->orderByDesc('order_id')
            ->paginate($perPage, ['*'], 'page', $currentPage);

        if ($orders->isEmpty() && $currentPage > 1) {
            $currentPage = $currentPage - 1;
            $orders = Order::with('user')
                ->orderByDesc('order_id')
                ->paginate($perPage, ['*'], 'page', $currentPage);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.pages.orders.partial.table', compact('orders'))->render(),
                'pagination' => view('admin.pages.orders.partial.pagination', compact('orders'))->render(),
                'info' => view('admin.pages.orders.partial.info', compact('orders'))->render(),
                'total' => $orders->total(),
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage()
            ]);
        }

        return back();
    }
}
