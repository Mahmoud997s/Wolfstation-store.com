function updateUnreadMessagesCount() {
    const counterElement = document.getElementById("count_msg");

    // Show loading state
    counterElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

    // Make AJAX call to get unread messages count
    fetch("/admin/messages/count")
        .then((response) => response.json())
        .then((data) => {
            if (data.count > 0) {
                counterElement.innerHTML = data.count;
                counterElement.style.display = "inline-flex";
                counterElement.style.alignItems = "center";
                counterElement.style.justifyContent = "center";
                counterElement.style.minWidth = "20px";
                counterElement.style.height = "20px";
                counterElement.style.padding = "0 5px";
                counterElement.style.backgroundColor = "#ff4757";
                counterElement.style.color = "white";
                counterElement.style.borderRadius = "50%";
                counterElement.style.fontSize = "12px";
                counterElement.style.fontWeight = "bold";
            } else {
                counterElement.style.display = "none";
            }
        })
        .catch((error) => {
            console.error("Error fetching unread messages:", error);
            counterElement.style.display = "none";
        });
}

// Update immediately when the script loads
document.addEventListener("DOMContentLoaded", function () {
    updateUnreadMessagesCount();

    // Update every 30 seconds
    setInterval(updateUnreadMessagesCount, 30000);
});
