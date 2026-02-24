    // دالة لإرجاع بيانات المنظمة التعليمية
function getEducationalOrganizationData(homeData) {
    return {
        "@context": "https://schema.org",
        "@type": "EducationalOrganization",
        "name": homeData.title || 'اسم المؤسسة',
        "description": homeData.describe || 'وصف المؤسسة',
        "image": homeData.img ? `/imgs/homes/${homeData.img}` : '',
        "@id": window.location.origin,
        "url": window.location.origin,
        "telephone": homeData.phone || '',
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "العصافره شارع ٤٥ خلف كنيسة ميكسموس برج الانطوانى",
            "addressLocality": "محافظة الإسكندرية",
            "postalCode": "21539",
            "addressCountry": "EG"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 31.2156,
            "longitude": 29.9553
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
            "opens": "00:00",
            "closes": "23:59"
        },
        "sameAs": homeData.socials || [],
        "logo": {
            "@type": "ImageObject",
            "url": homeData.img ? `${window.location.origin}/imgs/homes/${homeData.img}` : ''
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": homeData.phone || '',
            "contactType": "customer service",
            "areaServed": "EG",
            "availableLanguage": "Arabic"
        }
    };
}

// دالة لإرجاع بيانات الموقع
function getWebsiteData(homeData) {
    return {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": homeData.title || 'اسم الموقع',
        "description": homeData.describe || 'وصف الموقع',
        "url": window.location.origin,
        "potentialAction": {
            "@type": "SearchAction",
            "target": {
                "@type": "EntryPoint",
                "urlTemplate": `${window.location.origin}/search?q={search_term_string}`
            },
            "query-input": "required name=search_term_string"
        }
    };
}

// دالة لإرجاع بيانات قائمة التصفح
function getBreadcrumbListData(homeData) {
    return {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [{
            "@type": "ListItem",
            "position": 1,
            "name": homeData.title || 'الرئيسية',
            "item": window.location.origin
        }]
    };
}

// دالة لإنشاء عناصر البيانات المنظمة في الـ head
function generateStructuredData() {
    // الحصول على البيانات من خصائص البيانات (data attributes) في العنصر الرئيسي
    const appData = document.documentElement.dataset;
    
    // إنشاء كائن يحتوي على البيانات المطلوبة
    const homeData = {
        title: appData.title || document.title,
        describe: appData.description || document.querySelector('meta[name="description"]')?.content || '',
        img: appData.image || '',
        phone: appData.phone || '',
        socials: appData.socials ? JSON.parse(appData.socials) : []
    };

    // إنشاء عناصر البيانات المنظمة
    const schemas = [
        getEducationalOrganizationData(homeData),
        getWebsiteData(homeData),
        getBreadcrumbListData(homeData)
    ];

    // إضافة العناصر إلى الـ head
    schemas.forEach(schema => {
        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.textContent = JSON.stringify(schema);
        document.head.appendChild(script);
    });
}

// تنفيذ الدالة عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', generateStructuredData);