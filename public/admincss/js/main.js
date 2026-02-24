
let toglle_menu_large = document.getElementById("toglle_menu_large");
let toglle_menu = document.getElementById("toglle_menu");
let nav_sidebar = document.getElementById("nav_sidebar");
let allssssss = document.getElementById("content");
let nasaaaaa = document.getElementById("nasaaaaa");

if (toglle_menu_large) {
    toglle_menu_large.addEventListener("click", function () {
        if (nav_sidebar) nav_sidebar.classList.toggle("nav_sidebar-colse");
        if (allssssss) allssssss.classList.toggle("sssaaaaddff");
        if (nasaaaaa) nasaaaaa.classList.toggle("sssaaaaddff");
    });
}

if (toglle_menu && nav_sidebar) {
    toglle_menu.addEventListener("click", function () {
        nav_sidebar.classList.toggle("open_nav_sidebar");
    });
}

function clearAll() {
    let clear = document.getElementById("clear");
    if (clear) clear.classList.add("clear_2");
}

function Preview() {
    let Preview = document.getElementById("Preview");
    if (Preview) Preview.classList.add("Show_Preview");
}

function Close_Preview() {
    let Preview = document.getElementById("Preview");
    if (Preview) Preview.classList.remove("Show_Preview");
}
