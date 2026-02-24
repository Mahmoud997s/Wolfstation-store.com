// File Upload Functionality
class FileUploader {
    constructor(options) {
        this.options = {
            fileInputId: "lesson_file",
            cancelButtonId: "cancel-file-upload",
            progressBarId: "file-progress-bar",
            progressTextId: "file-progress-text",
            statusElementId: "file-upload-status",
            fileInfoElementId: "file-upload-info",
            filePathInputId: "file_path",
            uploadUrl: "/admin/lessons/upload-file",
            csrfToken: document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
            maxFileSize: 50 * 1024 * 1024, // 50MB
            allowedTypes: [
                "application/pdf",
                "application/msword",
                "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
                "application/vnd.ms-excel",
                "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                "application/vnd.ms-powerpoint",
                "application/vnd.openxmlformats-officedocument.presentationml.presentation",
                "application/zip",
                "application/x-rar-compressed",
                "application/x-7z-compressed",
            ],
            ...options,
        };

        this.elements = {
            fileInput: document.getElementById(this.options.fileInputId),
            cancelBtn: document.getElementById(this.options.cancelButtonId),
            progressBar: document.getElementById(this.options.progressBarId),
            progressText: document.getElementById(this.options.progressTextId),
            statusElement: document.getElementById(
                this.options.statusElementId
            ),
            fileInfoElement: document.getElementById(
                this.options.fileInfoElementId
            ),
            filePathInput: document.getElementById(
                this.options.filePathInputId
            ),
            progressContainer: document.getElementById("file-upload-progress"),
        };

        this.currentXhr = null;
        this.isUploading = false;

        this.initialize();
    }

    initialize() {
        if (!this.elements.fileInput) return;

        // Event listeners
        this.elements.fileInput.addEventListener("change", (e) =>
            this.handleFileSelect(e)
        );

        if (this.elements.cancelBtn) {
            this.elements.cancelBtn.addEventListener("click", () =>
                this.cancelUpload()
            );
        }
    }

    handleFileSelect(event) {
        const file = event.target.files[0];
        if (!file) return;

        this.uploadFile(file);
    }

    validateFile(file) {
        if (!file) {
            return { valid: false, error: "لم يتم تحديد ملف" };
        }
        return { valid: true };
    }

    formatFileSize(bytes) {
        if (bytes === 0) return "0 Bytes";
        const k = 1024;
        const sizes = ["Bytes", "KB", "MB", "GB"];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
    }

    showError(message) {
        this.elements.statusElement.innerHTML = `
            <i class="fas fa-exclamation-circle text-danger me-1"></i> ${message}
        `;
        this.elements.statusElement.classList.remove("d-none");
        this.elements.fileInfoElement.textContent = "";
        this.resetProgress();
    }

    showSuccess(message) {
        this.elements.statusElement.innerHTML = `
            <i class="fas fa-check-circle text-success me-1"></i> ${message}
        `;
        this.elements.statusElement.classList.remove("d-none");
    }

    updateProgress(percent) {
        if (this.elements.progressBar) {
            this.elements.progressBar.style.width = `${percent}%`;
            this.elements.progressBar.setAttribute("aria-valuenow", percent);
        }
        if (this.elements.progressText) {
            this.elements.progressText.textContent = `${Math.round(percent)}%`;
        }
    }

    resetProgress() {
        this.updateProgress(0);
        if (this.elements.progressContainer) {
            this.elements.progressContainer.style.display = "none";
        }
    }

    cancelUpload() {
        if (!this.currentXhr || !this.isUploading) return;

        if (confirm("هل أنت متأكد من إلغاء رفع الملف؟")) {
            this.currentXhr.abort();
            this.resetState();
            this.elements.fileInput.value = "";
        }
    }

    resetState() {
        this.currentXhr = null;
        this.isUploading = false;
        this.resetProgress();

        if (this.elements.cancelBtn) {
            this.elements.cancelBtn.style.display = "none";
        }

        this.elements.statusElement.innerHTML = "";
        this.elements.fileInfoElement.textContent = "";
    }

    uploadFile(file) {
        // Validate file
        const validation = this.validateFile(file);
        if (!validation.valid) {
            this.showError(validation.error);
            this.elements.fileInput.value = "";
            return;
        }

        // Update UI
        this.isUploading = true;
        this.elements.progressContainer.style.display = "block";
        this.elements.statusElement.innerHTML =
            '<i class="fas fa-upload me-1"></i> جاري رفع الملف...';
        this.elements.statusElement.classList.remove("d-none");
        this.elements.fileInfoElement.textContent = `${
            file.name
        } (${this.formatFileSize(file.size)})`;

        if (this.elements.cancelBtn) {
            this.elements.cancelBtn.style.display = "inline-block";
        }

        // Prepare form data
        const formData = new FormData();
        formData.append("file", file);
        formData.append("_token", this.options.csrfToken);

        // Create XHR
        const xhr = new XMLHttpRequest();
        this.currentXhr = xhr;

        // Progress handler
        xhr.upload.addEventListener("progress", (e) => {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                this.updateProgress(percentComplete);
            }
        });

        // Load handler
        xhr.onreadystatechange = () => {
            if (xhr.readyState === 4) {
                this.isUploading = false;

                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            if (this.elements.filePathInput) {
                                this.elements.filePathInput.value =
                                    response.path;
                            }
                            this.showSuccess("تم رفع الملف بنجاح");

                            // Update file info with download link
                            this.elements.fileInfoElement.innerHTML = `
                                <a href="${
                                    response.full_url
                                }" target="_blank" class="text-decoration-none">
                                    <i class="fas fa-download me-1"></i> ${
                                        response.original_name || file.name
                                    }
                                </a>
                                <span class="text-muted ms-2">(${this.formatFileSize(
                                    response.size || file.size
                                )})</span>
                            `;
                        } else {
                            this.showError(
                                response.error || "حدث خطأ أثناء رفع الملف"
                            );
                            this.elements.fileInput.value = "";
                        }
                    } catch (e) {
                        console.error("Error parsing response:", e);
                        this.showError("خطأ في معالجة الاستجابة من الخادم");
                        this.elements.fileInput.value = "";
                    }
                } else {
                    let errorMessage = "حدث خطأ في الاتصال بالخادم";
                    try {
                        const errorResponse = JSON.parse(xhr.responseText);
                        errorMessage =
                            errorResponse.message ||
                            errorResponse.error ||
                            errorMessage;
                    } catch (e) {
                        console.error("Error parsing error response:", e);
                    }
                    this.showError(errorMessage);
                    this.elements.fileInput.value = "";
                }

                if (this.elements.cancelBtn) {
                    this.elements.cancelBtn.style.display = "none";
                }
            }
        };

        // Error handler
        xhr.addEventListener("error", () => {
            this.showError(
                "حدث خطأ في الاتصال بالخادم. يرجى التحقق من اتصال الإنترنت والمحاولة مرة أخرى."
            );
            this.elements.fileInput.value = "";
            this.isUploading = false;

            if (this.elements.cancelBtn) {
                this.elements.cancelBtn.style.display = "none";
            }
        });

        // Abort handler
        xhr.addEventListener("abort", () => {
            if (this.elements.statusElement) {
                this.elements.statusElement.innerHTML =
                    '<i class="fas fa-times-circle text-secondary me-1"></i> تم إلغاء الرفع';
            }
            this.resetProgress();
            this.currentXhr = null;
            this.isUploading = false;
        });

        // Send request
        xhr.open("POST", this.options.uploadUrl, true);
        xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
        xhr.send(formData);
    }
}

// Initialize file uploader when DOM is loaded
document.addEventListener("DOMContentLoaded", () => {
    const fileUploader = new FileUploader({
        // You can override default options here if needed
    });
});
