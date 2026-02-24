export function setupCurrencySelect(currencySelect, csrf_token) {
    currencySelect.addEventListener("change", function () {
        fetch("/change-currency", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf_token,
            },
            body: JSON.stringify({
                currency_id: this.value,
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
