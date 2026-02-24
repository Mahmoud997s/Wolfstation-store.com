<?php

/**
 * الحصول على المسار الحقيقي لمجلد الصور
 * على السيرفر: public_html/imgs/...
 * محلياً: public/imgs/...
 */
if (!function_exists('imgs_path')) {
    function imgs_path($subfolder = '') {
        // على Hostinger: wolfstation_app هو مجلد التطبيق و public_html هو الويب روت
        $serverPublicHtml = base_path('../public_html');
        
        if (is_dir($serverPublicHtml)) {
            $path = $serverPublicHtml . '/imgs';
        } else {
            $path = public_path('imgs');
        }
        
        if ($subfolder) {
            $path .= '/' . trim($subfolder, '/');
        }

        // إنشاء المجلد لو مش موجود
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        
        return $path;
    }
}
