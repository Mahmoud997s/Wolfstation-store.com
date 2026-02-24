class ProductSearch {
    constructor() {
        this.searchInput = document.querySelector(".products-search-input");
        this.sortSelect = document.querySelector(".products-sort-select");
        this.productsGrid = document.querySelector(".products-grid");
        this.initializeEvents();
    }

    initializeEvents() {
        if (this.searchInput) {
            this.searchInput.addEventListener("input", (e) =>
                this.handleSearch(e)
            );
        }

        if (this.sortSelect) {
            this.sortSelect.addEventListener("change", (e) =>
                this.handleSort(e)
            );
        }
    }

    handleSearch(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        const allProducts = this.productsGrid.querySelectorAll(".product-card");

        if (searchTerm === "") {
            this.showAllProducts();
            return;
        }

        let visibleCount = 0;

        allProducts.forEach((product) => {
            const productName = product
                .querySelector(".product-title a")
                .textContent.toLowerCase();
            const productCategory = product
                .querySelector(".product-category")
                .textContent.toLowerCase();

            if (
                productName.includes(searchTerm) ||
                productCategory.includes(searchTerm)
            ) {
                product.style.display = "block";
                visibleCount++;
            } else {
                product.style.display = "none";
            }
        });

        this.updateVisibleCount(visibleCount, allProducts.length);
    }

    handleSort(e) {
        const sortValue = e.target.value;
        const productContainer = this.productsGrid.querySelector(".row");

        if (!productContainer) return;

        const products = Array.from(
            productContainer.querySelectorAll(".col-xl-3")
        );

        switch (sortValue) {
            case "1": // السعر
                products.sort((a, b) => this.sortByPrice(a, b));
                break;
            case "2": // الأكثر مبيعًا
                products.sort((a, b) => this.sortByBestSelling(a, b));
                break;
            case "3": // الأعلى تقييمًا
                products.sort((a, b) => this.sortByTopRated(a, b));
                break;
        }

        products.forEach((product) => productContainer.appendChild(product));
    }

    sortByPrice(a, b) {
        const priceA = this.extractPrice(a);
        const priceB = this.extractPrice(b);
        return priceA - priceB;
    }

    sortByBestSelling(a, b) {
        // هنا يمكنك إضافة منطق الفرز حسب المبيعات
        // حالياً نرجع ترتيب عشوائي أو حسب ترتيب معين
        return 0;
    }

    sortByTopRated(a, b) {
        // هنا يمكنك إضافة منطق الفرز حسب التقييمات
        // حالياً نرجع ترتيب عشوائي أو حسب ترتيب معين
        return 0;
    }

    extractPrice(productElement) {
        const priceText =
            productElement.querySelector(".product-price").textContent;
        const priceMatch = priceText.match(/[\d.,]+/);
        return priceMatch ? parseFloat(priceMatch[0].replace(",", "")) : 0;
    }

    showAllProducts() {
        const allProducts = this.productsGrid.querySelectorAll(".product-card");
        allProducts.forEach((product) => {
            product.style.display = "block";
        });
        this.hideVisibleCount();
    }

    updateVisibleCount(visible, total) {
        let counterElement = document.querySelector(
            ".visible-products-counter"
        );

        if (!counterElement) {
            counterElement = document.createElement("div");
            counterElement.className =
                "visible-products-counter alert alert-info mt-3";
            this.searchInput.parentNode.appendChild(counterElement);
        }

        counterElement.innerHTML = `
            <i class="fas fa-filter me-2"></i>
            عرض <strong>${visible}</strong> من أصل <strong>${total}</strong> منتج
            <button class="btn btn-sm btn-outline-primary ms-3" onclick="window.productSearch.clearSearch()">
                <i class="fas fa-times me-1"></i>
                إلغاء البحث
            </button>
        `;
    }

    hideVisibleCount() {
        const counterElement = document.querySelector(
            ".visible-products-counter"
        );
        if (counterElement) {
            counterElement.remove();
        }
    }

    clearSearch() {
        if (this.searchInput) {
            this.searchInput.value = "";
            this.showAllProducts();
            this.hideVisibleCount();
        }
    }
}
document.addEventListener("DOMContentLoaded", () => {
    window.productSearch = new ProductSearch();
});
