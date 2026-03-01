document.addEventListener("DOMContentLoaded", function () {
    const loadingImages = [
        "/imgs/loading/cross.png",
        "/imgs/loading/circle.png",
        "/imgs/loading/triangle.png",
        "/imgs/loading/square.png",
    ];

    let loadingContainer = document.getElementById("loading-images");
    if (loadingContainer) {
        let shuffledImages = loadingImages.sort(() => Math.random() - 0.5);
        shuffledImages.forEach((src) => {
            let img = document.createElement("img");
            img.src = src;
            loadingContainer.appendChild(img);
        });
    }

    function hideLoader() {
        let loading = document.getElementById("loading-container");
        let app = document.getElementById("App");
        if (loading) loading.style.display = "none";
        if (app) app.style.display = "block";
    }

    // If the page is already fully loaded (race condition), hide immediately
    if (document.readyState === "complete") {
        hideLoader();
    } else {
        window.addEventListener("load", function () {
            setTimeout(hideLoader, 10);
        });
    }
});
