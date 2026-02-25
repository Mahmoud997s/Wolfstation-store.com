@extends('layouts.admin')

@section('title')
    فرز المنتجات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .salla-modal .modal-content {
            background: #1a1a1a;
            border: 1px solid rgba(170, 131, 24, 0.3);
            border-radius: 15px;
            color: #fff;
        }
        .salla-modal .modal-header {
            border-bottom: 1px solid rgba(170, 131, 24, 0.2);
            padding: 20px 25px;
        }
        .salla-modal .modal-footer {
            border-top: 1px solid rgba(170, 131, 24, 0.2);
            padding: 15px 25px;
        }
        .salla-modal .modal-title {
            color: #aa8318;
            font-weight: bold;
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-filter me-3 text-gold"></i>
            <div>
                <span>أسعار المنتج: {{ $post->title }}</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إدارة فلاتر الأسعار والخصومات</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
             <a href="{{ route('admin.posts.index') }}" class="btn-salla-danger d-flex align-items-center">
                <i class="fas fa-arrow-right me-2"></i> رجوع
            </a>
            <button id="tableBulkDelete" class="btn-salla-danger d-flex align-items-center" disabled>
                <i class="fas fa-trash me-2"></i> حذف المحدد (<span id="tableSelectedCount">0</span>)
            </button>
            <button type="button" class="btn-salla d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#autoPriceModal">
                <i class="fas fa-magic me-2"></i> تسعير بالدولار فوري
            </button>
        </div>
    </div>

    <!-- Auto Price Modal -->
    <div class="modal fade salla-modal" id="autoPriceModal" tabindex="-1" aria-labelledby="autoPriceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title" id="autoPriceModalLabel"><i class="fas fa-dollar-sign me-2"></i> تسعير آلي بالدولار</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="autoPriceForm">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="alert alert-salla-success mb-4 p-3 small" style="background: rgba(170, 131, 24, 0.05);">
                            <i class="fas fa-info-circle me-1 text-gold"></i> سيتم مسح الأسعار القديمة لهذا المنتج واستبدالها بالأسعار المحسوبة من الدولار لكل العملات النشطة.
                        </div>
                        <div class="form-group mb-0">
                            <label for="usd_price" class="salla-label">السعر الأساسي (USD)</label>
                            <div class="position-relative mt-2">
                                <input type="number" step="0.01" class="salla-input w-100 ps-5" id="usd_price" name="usd_price" placeholder="0.00" required>
                                <span class="position-absolute text-gold" style="left: 15px; top: 50%; transform: translateY(-50%);">$</span>
                            </div>
                            <small class="text-white-50 mt-2 d-block small">سيتم الضرب في سعر صرف كل عملة أوتوماتيكياً بناءً على السعر المدخل.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-salla-danger border-0" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn-salla px-4" id="saveAutoPriceBtn">
                            <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                            تنفيذ التسعير الآن
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="salla-card p-4">
        @if (session('success'))
            <div class="alert alert-salla-success mb-4 p-3">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-salla-danger mb-4 p-3">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="salla-toolbar mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="position-relative">
                        <input type="text" id="tableSearch" class="salla-input w-100 ps-5" placeholder="ابحث في فلاتر الأسعار...">
                        <i class="fas fa-search position-absolute text-gold" style="right: 15px; top: 50%; transform: translateY(-50%);"></i>
                    </div>
                </div>
            </div>
        </div>

        <div id="table-container">
            @include('admin.pages.post_filter.partial.table')
        </div>

        <div id="pagination-container" class="salla-pagination-container mt-4">
            @include('admin.pages.post_filter.partial.table_footer')
        </div>
    </div>

@section('scripts')
    <script src="{{ asset('js/shared/search.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
    
    <script src="{{ asset('js/shared/sort.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post-prices-filter/delete_one.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post-prices-filter/delete_multiple.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post-prices-filter/change_active.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Admin/post-prices-filter/pagination.js') }}?v={{ time() }}"></script>

    <script>
        $(document).ready(function() {
            $('#autoPriceForm').on('submit', function(e) {
                e.preventDefault();
                
                const btn = $('#saveAutoPriceBtn');
                const spinner = btn.find('.spinner-border');
                const post_id = "{{ $post->post_id }}";
                
                btn.prop('disabled', true);
                spinner.removeClass('d-none');

                $.ajax({
                    url: "{{ route('admin.posts.prices.filter.auto-calculate', $post->post_id) }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'نجاح!',
                                text: response.message,
                                confirmButtonColor: '#aa8318',
                                confirmButtonText: 'تمام'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('خطأ!', response.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('خطأ!', 'حدث خطأ غير متوقع، يرجى المحاولة لاحقاً', 'error');
                        console.error(xhr);
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                        spinner.addClass('d-none');
                        $('#autoPriceModal').modal('hide');
                    }
                });
            });
        });
    </script>
@endsection
