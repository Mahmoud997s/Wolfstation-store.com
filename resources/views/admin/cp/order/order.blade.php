@extends('layouts.admin')
@section('title')
    الطلبات
@endsection

@section('app')
    <div class="card mb-4">
        <div class="card-header">

            <div class="sss">
                <button> <a target="_blank" style="color: aliceblue;" href="./Add.html">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>

            <div class="rrr">
                قائمه الطلبات
                <i class="fas fa-table me-1"></i>

            </div>


        </div>

        <div class="card-body" dir="rtl">
            <style>
                /* فرض RTL على DataTables */
                .dataTable-wrapper.no-footer .dataTable-container {
                    border-bottom: none;
                }
                .dataTable-table > thead > tr > th {
                    text-align: right !important;
                }
                .dataTable-table > tbody > tr > td {
                    text-align: right !important;
                }
                .dataTable-info {
                    float: right !important;
                }
                .dataTable-pagination {
                    float: left !important;
                }
            </style>
            <table id="datatablesSimple" class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%;">اختر</th>
                        <th style="width: 15%;">رقم الطلب</th>
                        <th style="width: 20%;">الاسم</th>
                        <th style="width: 15%;">رقم التليفون</th>
                        <th style="width: 15%;">الإجمالي</th>
                        <th style="width: 15%;">حالة الطلب</th>
                        <th class="text-center" style="width: 15%;">إجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($orders as $order)
                        <tr style="transition: all 0.3s;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='transparent'">
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault">
                                </div>
                            </td>
                            <td class="fw-bold" style="color: #6c757d;">{{ $order->order_number ?? '#' . $order->order_id }}</td>
                            <td>{{ $order->name ?? 'غير معروف' }}</td>
                            <td><span class="badge bg-secondary rounded-pill px-3">{{ $order->phone ?? 'غير معروف' }}</span></td>
                            <td class="fw-bold text-success"><span dir="ltr">{{ number_format($order->total_amount, 2) }} {{ session('currencie_name', 'USD') }}</span></td>
                            
                            <!-- عمود حالة الطلب الجديد -->
                            <td>
                                @if($order->track == 1)
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem;"><i class="fa-solid fa-clock me-1"></i> قيد المراجعة</span>
                                @elseif($order->track == 2)
                                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem;"><i class="fa-solid fa-money-check-dollar me-1"></i> تحقق الدفع</span>
                                @elseif($order->track == 3)
                                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem;"><i class="fa-solid fa-truck-fast me-1"></i> جاري التنفيذ</span>
                                @elseif($order->track == 4)
                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem;"><i class="fa-solid fa-check-circle me-1"></i> مكتمل</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem;"><i class="fa-solid fa-question me-1"></i> غير محدد</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <!-- دمج الأزرار في لوحة تحكم واحدة راقية -->
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('orders.edit', $order->order_id) }}" class="btn btn-sm text-white px-3 shadow-sm d-flex align-items-center gap-2" style="background: linear-gradient(135deg, #d4af37, #aa8318); border-radius: 8px;">
                                        <i class="fa-solid fa-gears"></i> معالجة
                                    </a>
                                    
                                    <button class="btn btn-sm btn-outline-danger px-3 shadow-sm d-flex align-items-center" data-bs-target="#exampleModalToggle_search{{ $order->order_id }}" data-bs-toggle="modal" style="border-radius: 8px;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>


                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $order->order_id }}"
                            aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">

                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متاكد من حذف {{ $order->name }}
                                    </div>

                                    <form action="{{ route('orders.destroy', $order->order_id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-danger" href="">نعم</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    @endforeach


                </tbody>

            </table>
        </div>
    </div>


    </div>
@endsection