<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Home extends Model {
    use HasFactory;

    protected $table = 'homes';

    protected $primaryKey = 'id';

    protected $fillable = [
        'language_id',
        'title',
        'describe',
        'kyword',
        'phone',
        'email',
        'adress',
        'facebook',
        'instagram',
        'twitter',
        'linkedin',
        'pinterest',
        'youtube',
        'googleplay',
        'img',
        'text',
        'shoo',
        'instok',
        'updated'
    ];

    protected $casts = [
        'shoo' => 'boolean',
        'instok' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * العلاقة مع جدول اللغات
     */
    public function language() {
        return $this->belongsTo(Language::class, 'language_id', 'id');
    }

    /**
     * سكوب للحصول على الصفحات المنشورة فقط
     */
    public function scopePublished($query) {
        return $query->where('shoo', true);
    }

    /**
     * سكوب للحصول على الصفحات المتاحة فقط
     */
    public function scopeAvailable($query) {
        return $query->where('instok', true);
    }

    /**
     * سكوب للبحث في الصفحات
     */
    public function scopeSearch($query, $search) {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('describe', 'LIKE', "%{$search}%")
                ->orWhere('kyword', 'LIKE', "%{$search}%");
        });
    }

    /**
     * الحصول على رابط الصورة
     */
    public function getImageUrlAttribute() {
        if ($this->img) {
            return asset('imgs/homes/' . $this->img);
        }
        return asset('imgs/homes/avatar1.png');
    }

    /**
     * التحقق مما إذا كانت الصفحة منشورة
     */
    public function isPublished() {
        return $this->shoo == true;
    }

    /**
     * التحقق مما إذا كانت الصفحة متاحة
     */
    public function isAvailable() {
        return $this->instok == true;
    }

    /**
     * تحديث وقت التحديث
     */
    public function updateTimestamp() {
        $this->update(['updated' => now()]);
    }

    /**
     * الحصول على تاريخ التحديث المنسق
     */
    public function getFormattedUpdatedAttribute() {
        return $this->updated ? $this->updated->format('Y-m-d H:i:s') : 'N/A';
    }

    /**
     * الحصول على وصف مختصر
     */
    public function getExcerptAttribute($length = 150) {
        $text = strip_tags($this->describe ?: '');
        if (strlen($text) > $length) {
            return substr($text, 0, $length) . '...';
        }
        return $text;
    }

    /**
     * الحصول على الكلمات المفتاحية كمصفوفة
     */
    public function getKeywordsArrayAttribute() {
        if (!$this->kyword) {
            return [];
        }

        return array_map('trim', explode(',', $this->kyword));
    }
}
