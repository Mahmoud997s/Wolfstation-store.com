@extends('layouts.admin')
@section('title')
    إدارة صور المنتج: {{ $post->name }}
@endsection
@section('app')
    <style>
        .image-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            background: #fff;
            border: 1px solid #f1f3f5;
        }
        .image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .image-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .image-actions {
            position: absolute;
            top: 10px;
            right: 10px;
            display: flex;
            gap: 5px;
            opacity: 0;
            transition: 0.3s;
        }
        .image-card:hover .image-actions {
            opacity: 1;
        }
        .delete-btn {
            background: rgba(220, 53, 69, 0.9);
            color: #fff;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.2s;
        }
        .delete-btn:hover {
            background: #dc3545;
            transform: scale(1.1);
        }
        .upload-zone {
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            background: #f8f9fa;
            transition: 0.3s;
            cursor: pointer;
        }
        .upload-zone:hover {
            border-color: #0d6efd;
            background: #f1f3f5;
        }
        .upload-icon {
            font-size: 3rem;
            color: #adb5bd;
            margin-bottom: 15px;
        }
    </style>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(0,0,0,0.05);">
            <h5 class="mb-0 fw-bold" style="color: #2b3445;">
                <div class="d-inline-flex border border-primary text-primary justify-content-center align-items-center rounded-circle me-2" style="width: 35px; height: 35px; background: rgba(13,110,253,0.05);">
                    <i class="fas fa-images fs-6"></i>
                </div>
                إدارة صور المنتج: <span class="text-primary">{{ $post->name }}</span>
            </h5>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 8px;">
                <i class="fas fa-arrow-right ms-2"></i> رجوع
            </a>
        </div>
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <form action="{{ route('addImage', $post->post_id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                        @csrf
                        <div class="upload-zone" onclick="document.getElementById('imgInput').click()">
                            <input type="file" name="imges" id="imgInput" class="d-none" onchange="document.getElementById('uploadForm').submit()">
                            <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <h6 class="fw-bold mb-1">اضغط هنا لإضافة صور جديدة</h6>
                            <p class="text-muted small mb-0">يمكنك اختيار الصور من جهازك</p>
                        </div>
                    </form>
                </div>
                
                <div class="col-md-8">
                    <div class="row">
                        @php $hasImages = false; @endphp
                        @foreach ($imgposts as $imgpost)
                            @if ($imgpost->post_id == $post->post_id)
                                @php $hasImages = true; @endphp
                                <div class="col-sm-6 col-lg-4 mb-4">
                                    <div class="image-card">
                                        <img src="{{ url('imgs/imgposts/', $imgpost->img) }}" alt="product photo">
                                        <div class="image-actions">
                                            <form action="{{ route('deleteImage', $imgpost->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الصورة؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn" title="حذف">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        
                        @if (!$hasImages)
                            <div class="col-12 text-center py-5">
                                <div class="text-muted">
                                    <i class="far fa-images fa-4x mb-3"></i>
                                    <p class="fs-5">لا يوجد صور إضافية لهذا المنتج حالياً</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
