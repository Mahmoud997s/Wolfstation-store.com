document.addEventListener("DOMContentLoaded", function () {
    const loadingImages = [
        "/imgs/loading/cross.png",
        "/imgs/loading/circle.png",
        "/imgs/loading/triangle.png",
        "/imgs/loading/square.png",
    ];

    let shuffledImages = loadingImages.sort(() => Math.random() - 0.5);
    let loadingContainer = document.getElementById("loading-images");

    shuffledImages.forEach((src) => {
        let img = document.createElement("img");
        img.src = src;
        loadingContainer.appendChild(img);
    });

    window.addEventListener("load", function () {
        let loading = document.getElementById("loading-container");
        let app = document.getElementById("App");
        app.style.display = "none";

        setTimeout(function () {
            loading.style.display = "none";
            app.style.display = "block";
        }, 10);
    });
});
