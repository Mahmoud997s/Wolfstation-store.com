// Schema.org JSON-LD Scripts

// Add schema.org JSON-LD for Travel Agency 1
const schema1 = document.createElement("script");
schema1.type = "application/ld+json";
schema1.textContent = JSON.stringify({
    "@context": "https://schema.org",
    "@type": "TravelAgency",
    name: "ليموزين اسكندرية",
    image: document.querySelector('meta[property="og:image"]')?.content || "",
    "@id": window.location.href,
    url: window.location.origin,
    telephone:
        document.querySelector('meta[property="og:phone_number"]')?.content ||
        "",
    priceRange: "$",
    address: {
        "@type": "PostalAddress",
        streetAddress: "العصافره شارع ٤٥ خلف كنيسة ميكسموس برج الانطوانى",
        addressLocality: "محافظة الإسكندرية",
        postalCode: "11133",
        addressCountry: "EG",
    },
    geo: {
        "@type": "GeoCoordinates",
        latitude: 30.0555717,
        longitude: 31.402741,
    },
    openingHoursSpecification: {
        "@type": "OpeningHoursSpecification",
        dayOfWeek: [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday",
            "Sunday",
        ],
        opens: "00:00",
        closes: "23:59",
    },
    sameAs: [document.querySelector('meta[property="og:url"]')?.content || ""],
});

document.head.appendChild(schema1);

// Add schema.org JSON-LD for Travel Agency 2
const schema2 = document.createElement("script");
schema2.type = "application/ld+json";
schema2.textContent = JSON.stringify({
    "@context": "https://schema.org",
    "@type": "TravelAgency",
    name: "ليموزين اسكندرية",
    image: document.querySelector('meta[property="og:image"]')?.content || "",
    "@id": window.location.href,
    url: window.location.origin,
    telephone:
        document.querySelector('meta[property="og:phone_number"]')?.content ||
        "",
    priceRange: "$",
    address: {
        "@type": "PostalAddress",
        streetAddress: "العصافره شارع ٤٥ خلف كنيسة ميكسموس برج الانطوانى",
        addressLocality: "محافظة الإسكندرية",
        postalCode: "21539",
        addressCountry: "EG",
    },
    geo: {
        "@type": "GeoCoordinates",
        latitude: 30.0815604,
        longitude: 31.2599763,
    },
    openingHoursSpecification: {
        "@type": "OpeningHoursSpecification",
        dayOfWeek: [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday",
            "Sunday",
        ],
        opens: "00:00",
        closes: "23:59",
    },
    sameAs: [document.querySelector('meta[property="og:url"]')?.content || ""],
});

document.head.appendChild(schema2);

// Add BreadcrumbList schema
const breadcrumbSchema = document.createElement("script");
breadcrumbSchema.type = "application/ld+json";
breadcrumbSchema.textContent = JSON.stringify({
    "@context": "https://schema.org/",
    "@type": "BreadcrumbList",
    itemListElement: [
        {
            "@type": "ListItem",
            position: 1,
            name: "ليموزين اسكندرية",
            item: window.location.origin,
        },
    ],
});

document.head.appendChild(breadcrumbSchema);
