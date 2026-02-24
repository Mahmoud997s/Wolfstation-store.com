document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("th.sortable").forEach((header) => {
        const wrapper = document.createElement("div");
        wrapper.style.display = "inline-flex";
        wrapper.style.alignItems = "center";
        wrapper.style.gap = "5px";

        const textNode = document.createTextNode(header.textContent);
        header.textContent = "";

        const arrows = document.createElement("span");
        arrows.innerHTML =
            '<span class="sort-arrows" style="font-size:12px; opacity:0.5;">↑↓</span>';

        wrapper.appendChild(textNode);
        wrapper.appendChild(arrows);
        header.appendChild(wrapper);

        header.style.cursor = "pointer";
        header.style.whiteSpace = "nowrap";

        header.addEventListener("click", function () {
            const table = header.closest("table");
            const index = Array.from(header.parentElement.children).indexOf(
                header
            );
            const rows = Array.from(table.querySelectorAll("tbody tr")).filter(
                (r) => r.querySelectorAll("td").length > 0
            );

            const isAsc = header.classList.toggle("asc");
            header.classList.toggle("desc", !isAsc);

            table.querySelectorAll("th.sortable").forEach((th) => {
                if (th !== header) th.classList.remove("asc", "desc");
            });

            rows.sort((a, b) => {
                const cellA = a.children[index].textContent.trim();
                const cellB = b.children[index].textContent.trim();
                const numA = parseFloat(cellA.replace(/[^0-9.-]+/g, ""));
                const numB = parseFloat(cellB.replace(/[^0-9.-]+/g, ""));
                const dateA = new Date(cellA);
                const dateB = new Date(cellB);

                let result;
                if (!isNaN(numA) && !isNaN(numB)) {
                    result = numA - numB;
                } else if (!isNaN(dateA) && !isNaN(dateB)) {
                    result = dateA - dateB;
                } else {
                    result = cellA.localeCompare(cellB, "ar", {
                        sensitivity: "base",
                    });
                }

                return isAsc ? result : -result;
            });

            const tbody = table.querySelector("tbody");
            rows.forEach((row) => tbody.appendChild(row));

            document
                .querySelectorAll(".sort-arrows")
                .forEach((a) => (a.parentNode.style.opacity = "0.5"));
            arrows.firstChild.style.opacity = "1";
            arrows.firstChild.textContent = isAsc ? " ↑" : " ↓";
        });
    });
});
