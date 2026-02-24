(function () {
    document.addEventListener("contextmenu", function (e) {
        e.preventDefault();
    });
    document.addEventListener("keydown", function (e) {
        if (e.keyCode === 123) e.preventDefault();
        if (
            e.ctrlKey &&
            e.shiftKey &&
            (e.keyCode === 73 ||
                e.keyCode === 74 ||
                e.keyCode === 67 ||
                e.keyCode === 75)
        )
            e.preventDefault();
        if (e.ctrlKey && e.keyCode === 85) e.preventDefault();
        if (e.metaKey && e.altKey && e.keyCode === 73) e.preventDefault();
    });
    var protectElems = function () {
        var nodes = document.querySelectorAll("a, link, script, img");
        nodes.forEach(function (n) {
            n.setAttribute("draggable", "false");
        });
    };
    protectElems();
    document.addEventListener("selectstart", function (e) {
        e.preventDefault();
    });
    window.addEventListener("blur", function () {});
})();
