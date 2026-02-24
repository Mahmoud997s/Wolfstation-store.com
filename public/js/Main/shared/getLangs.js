export function setupLanguageSelect(languageSelect, csrf_token) {
    languageSelect.addEventListener("change", function () {
        fetch("/change-language", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf_token,
            },
            body: JSON.stringify({
                language_id: this.value,
            }),
        })
            .then((r) => r.json())
            .then((d) => {
                if (d.success) {
                    window.location.reload();
                }
            });
    });
}
