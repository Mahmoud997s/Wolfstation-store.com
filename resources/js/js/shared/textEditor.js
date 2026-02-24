// ==========================
// Auto Initialize All Editors
// ==========================
document.addEventListener("DOMContentLoaded", function () {
    // Initialize all types of editors
    const editorSelectors = [
        "[id^='article_content_editor_']",
        "[id^='flight_description_editor_']",
    ];

    editorSelectors.forEach((selector) => {
        document.querySelectorAll(selector).forEach((editorElement) => {
            const editorId = editorElement.id;
            const hiddenInput = document.getElementById(
                "editor_content_input_" + editorId
            );

            if (!hiddenInput) {
                console.warn(`Hidden input not found for editor: ${editorId}`);
                return;
            }

            window.richEditors = window.richEditors || {};
            window.richEditors[editorId] = new RichTextEditor(editorId, {
                fontSizeId: "editor_fontsize_" + editorId,
                fontColorId: "editor_fontcolor_" + editorId,
                headerId: "editor_header_" + editorId,
                emojiId: "editor_emoji_select_" + editorId,
                contentInputId: hiddenInput.id,
            });
        });
    });
});

// ==========================
// Rich Text Editor Module
// ==========================
class RichTextEditor {
    constructor(editorId, options = {}) {
        this.editor = document.getElementById(editorId);
        this.fontSizeSelect = document.getElementById(
            options.fontSizeId || "editor_fontsize"
        );
        this.fontColorInput = document.getElementById(
            options.fontColorId || "editor_fontcolor"
        );
        this.headerSelect = document.getElementById(
            options.headerId || "editor_header"
        );
        this.emojiSelect = document.getElementById(
            options.emojiId || "editor_emoji_select"
        );
        this.contentInput = document.getElementById(
            options.contentInputId || "editor_content_input"
        );
        this.lastEnterTime = 0;
        this.savedRange = null;
        this.init();
    }

    init() {
        if (!this.editor) return;

        // ✅ الجديد: معالجة المحتوى الأولي إذا كان موجوداً
        this.processInitialContent();

        // إضافة سمات اتجاه النص لمنع مشاكل المؤشر
        this.editor.setAttribute("dir", "auto");
        this.editor.style.textAlign = "right";
        this.editor.style.direction = "rtl";

        this.setupListBehavior();
        this.setupFormSubmit();

        // Save selection on various events
        const saveSelectionEvents = [
            "mouseup",
            "keyup",
            "click",
            "select",
            "selectstart",
        ];
        saveSelectionEvents.forEach((event) => {
            this.editor.addEventListener(event, () => this.saveSelection());
        });

        // Handle input events with debouncing - IMPROVED
        let inputTimeout;
        this.editor.addEventListener("input", (e) => {
            // Don't process if we don't have focus
            if (document.activeElement !== this.editor) return;

            // Clear any pending updates
            clearTimeout(inputTimeout);

            // Save current selection immediately
            this.saveSelection();

            // Only process after a short delay
            inputTimeout = setTimeout(() => {
                // Check if content actually changed
                const currentContent = this.editor.innerHTML;
                if (currentContent !== this.lastContent) {
                    this.lastContent = currentContent;
                    this.handleHTMLContent();
                }
                // Always restore selection after input
                this.restoreSelection();
            }, 50); // Reduced delay for better responsiveness
        });

        // Track last content to prevent unnecessary updates
        this.lastContent = this.editor.innerHTML;

        // Handle paste event with better HTML handling
        this.editor.addEventListener("paste", (e) => {
            e.preventDefault();

            // Save selection before paste
            this.saveSelection();

            // Get both HTML and plain text versions
            const html = e.clipboardData.getData("text/html");
            const text = e.clipboardData.getData("text/plain");

            if (html) {
                // Create a temporary container for the pasted HTML
                const temp = document.createElement("div");
                temp.innerHTML = html;

                // Clean up the pasted HTML
                this.cleanPastedContent(temp);

                // Insert the cleaned HTML
                const cleanedHTML = temp.innerHTML;
                document.execCommand("insertHTML", false, cleanedHTML);

                // Update the hidden input
                if (this.contentInput) {
                    this.contentInput.value = this.editor.innerHTML;
                }
            } else {
                // Fallback to plain text if no HTML
                document.execCommand("insertText", false, text);
            }

            // Process the content after a small delay
            setTimeout(() => {
                this.handleHTMLContent();
                this.restoreSelection(); // Restore after paste
            }, 50);
        });

        // Handle keydown events to prevent cursor jumping
        this.editor.addEventListener("keydown", (e) => {
            // Save selection on keydown for immediate actions
            if (
                e.key.length === 1 ||
                e.key === "Backspace" ||
                e.key === "Delete"
            ) {
                this.saveSelection();
            }
        });

        // Initial save of selection
        this.saveSelection();
    }

    // ✅ دالة جديدة: معالجة المحتوى الأولي
    processInitialContent() {
        const initialContent = this.editor.innerHTML.trim();

        if (!initialContent) return;

        // إذا كان المحتوى يحتوي على HTML entities (مثل &lt; &gt;)
        if (
            initialContent.includes("&lt;") ||
            initialContent.includes("&gt;")
        ) {
            this.decodeHTMLContent(initialContent);
        }
        // إذا كان المحتوى يحتوي على tags HTML عادية
        else if (initialContent.includes("<") && initialContent.includes(">")) {
            this.cleanAndDisplayContent(initialContent);
        }
        // إذا كان نصاً عادياً
        else {
            this.formatPlainText(initialContent);
        }
    }

    // ✅ فك تشفير HTML entities
    decodeHTMLContent(content) {
        const textarea = document.createElement("textarea");
        textarea.innerHTML = content;
        const decodedContent = textarea.value;
        this.cleanAndDisplayContent(decodedContent);
    }

    // ✅ تنظيف وعرض المحتوى
    cleanAndDisplayContent(content) {
        const temp = document.createElement("div");
        temp.innerHTML = content;

        // تنظيف السمات غير المرغوب فيها
        this.cleanPastedContent(temp);

        // تحديث المحرر بالمحتوى النظيف
        this.editor.innerHTML = temp.innerHTML;

        // تحديث الحقل المخفي
        if (this.contentInput) {
            this.contentInput.value = this.editor.innerHTML;
        }

        // تحديث المحتوى الأخير
        this.lastContent = this.editor.innerHTML;
    }

    // ✅ تنسيق النص العادي
    formatPlainText(content) {
        // تقسيم النص إلى أسطر
        const lines = content.split("\n").filter((line) => line.trim());

        if (lines.length === 0) return;

        let formattedHTML = "";

        lines.forEach((line) => {
            const trimmedLine = line.trim();
            if (trimmedLine) {
                // إذا كان السطر يبدو كعنوان (قصير أو به كلمات مفتاحية)
                if (trimmedLine.length < 60 || /^[#\d]/.test(trimmedLine)) {
                    formattedHTML += `<h3 style="margin: 15px 0; color: #2c3e50;">${trimmedLine}</h3>`;
                } else {
                    formattedHTML += `<p style="margin: 10px 0; line-height: 1.6;">${trimmedLine}</p>`;
                }
            }
        });

        if (formattedHTML) {
            this.editor.innerHTML = formattedHTML;

            // تحديث الحقل المخفي
            if (this.contentInput) {
                this.contentInput.value = this.editor.innerHTML;
            }

            this.lastContent = this.editor.innerHTML;
        }
    }

    // Process HTML content and apply formatting - IMPROVED
    handleHTMLContent() {
        // Don't process if the editor doesn't have focus
        if (document.activeElement !== this.editor) return;

        // Save selection before any processing
        const savedSelection = this.savedRange;

        const selection = window.getSelection();
        const range = selection.rangeCount > 0 ? selection.getRangeAt(0) : null;

        // Get the current content
        let content = this.editor.innerHTML;

        // Only process if there's actual content
        if (!content.trim()) return;

        // If the content contains HTML tags that are being displayed as text
        if (content.includes("&lt;") && content.includes("&gt;")) {
            // Save current scroll position
            const scrollTop = this.editor.scrollTop;

            // Decode HTML entities first
            const textarea = document.createElement("textarea");
            textarea.innerHTML = content;
            content = textarea.value;

            // Only update if content actually changed
            if (content !== this.editor.innerHTML) {
                // Create a temporary container and set the decoded HTML
                const temp = document.createElement("div");
                temp.innerHTML = content;

                // Update the editor with the parsed HTML
                this.editor.innerHTML = temp.innerHTML;

                // Save the cleaned content to the hidden input
                if (this.contentInput) {
                    this.contentInput.value = this.editor.innerHTML;
                }

                // Restore scroll position
                this.editor.scrollTop = scrollTop;
            }
            return;
        }

        // Process regular HTML content
        const temp = document.createElement("div");
        temp.innerHTML = content;

        // List of allowed HTML tags
        const allowedTags = [
            "p",
            "h1",
            "h2",
            "h3",
            "h4",
            "h5",
            "h6",
            "strong",
            "b",
            "em",
            "i",
            "u",
            "a",
            "ul",
            "ol",
            "li",
            "br",
            "hr",
            "div",
            "span",
        ];

        // Process all elements
        const processNode = (node) => {
            // Skip text nodes and comments
            if (node.nodeType !== Node.ELEMENT_NODE) return;

            const tagName = node.tagName.toLowerCase();

            // Process allowed tags
            if (allowedTags.includes(tagName)) {
                // Clean up attributes but keep href for links and src for images
                if (node.hasAttributes && node.hasAttributes()) {
                    const attrs = Array.from(node.attributes);
                    for (const attr of attrs) {
                        if (
                            !["href", "target", "src", "alt"].includes(
                                attr.name
                            )
                        ) {
                            node.removeAttribute(attr.name);
                        }
                    }
                }

                // Process child nodes
                if (node.childNodes && node.childNodes.length > 0) {
                    const children = Array.from(node.childNodes);
                    for (const child of children) {
                        processNode(child);
                    }
                }
            } else {
                // For non-allowed tags, replace with their content
                const fragment = document.createDocumentFragment();
                while (node.firstChild) {
                    fragment.appendChild(node.firstChild);
                }
                node.parentNode.replaceChild(fragment, node);
            }
        };

        // Process all top-level nodes
        const children = Array.from(temp.childNodes);
        for (const child of children) {
            processNode(child);
        }

        // Update the editor content with cleaned HTML
        const cleanedHTML = temp.innerHTML.trim();

        // Only update if content actually changed
        if (cleanedHTML !== this.editor.innerHTML) {
            this.editor.innerHTML = cleanedHTML;

            // Update the hidden input if it exists
            if (this.contentInput) {
                this.contentInput.value = cleanedHTML;
            }
        }

        // Restore selection after content processing
        this.savedRange = savedSelection;
        this.restoreSelection();
    }

    // Clean pasted content from unwanted attributes and styles
    cleanPastedContent(element) {
        // Remove unwanted attributes
        const removeAttributes = ["style", "class", "id", "data-*", "data-*"];
        const cleanNode = (node) => {
            if (node.nodeType === Node.ELEMENT_NODE) {
                // Remove unwanted attributes
                removeAttributes.forEach((attr) => {
                    if (attr.endsWith("*")) {
                        const prefix = attr.slice(0, -1);
                        Array.from(node.attributes || []).forEach(
                            (attrNode) => {
                                if (attrNode.name.startsWith(prefix)) {
                                    node.removeAttribute(attrNode.name);
                                }
                            }
                        );
                    } else {
                        node.removeAttribute(attr);
                    }
                });

                // Clean child nodes
                Array.from(node.childNodes || []).forEach(cleanNode);
            }
        };

        cleanNode(element);
        return element;
    }

    // حفظ موقع المؤشر الحالي - IMPROVED
    saveSelection() {
        const sel = window.getSelection();
        if (sel.rangeCount > 0) {
            const range = sel.getRangeAt(0);
            this.savedRange = {
                startContainer: range.startContainer,
                startOffset: range.startOffset,
                endContainer: range.endContainer,
                endOffset: range.endOffset,
            };
        }
    }

    // استعادة المؤشر قبل الإدراج - IMPROVED
    restoreSelection() {
        if (!this.savedRange) {
            this.moveCursorToEnd();
            return;
        }

        const sel = window.getSelection();
        const range = document.createRange();

        try {
            // Try to restore the exact selection
            range.setStart(
                this.savedRange.startContainer,
                this.savedRange.startOffset
            );
            range.setEnd(
                this.savedRange.endContainer,
                this.savedRange.endOffset
            );

            sel.removeAllRanges();
            sel.addRange(range);
        } catch (e) {
            // If restoration fails, move cursor to end
            this.moveCursorToEnd();
        }

        this.editor.focus();
    }

    // Move cursor to the end of the content - IMPROVED
    moveCursorToEnd() {
        const sel = window.getSelection();
        const range = document.createRange();

        range.selectNodeContents(this.editor);
        range.collapse(false); // false means collapse to end

        sel.removeAllRanges();
        sel.addRange(range);
        this.editor.focus();
    }

    // تطبيق التنسيق
    async applyFormatting(type) {
        if (!this.editor) return;
        this.editor.focus();
        const selection = window.getSelection();
        const selectedText = selection.toString();

        const fontSize = this.fontSizeSelect
            ? this.fontSizeSelect.value
            : "16px";
        const fontColor = this.fontColorInput
            ? this.fontColorInput.value
            : "#000000";
        const header = this.headerSelect ? this.headerSelect.value : "h2";

        let htmlContent = "";

        switch (type) {
            case "paragraph":
                htmlContent = `<p style="font-size:${fontSize}; color:${fontColor}; margin:10px 0;">${
                    selectedText || "اكتب النص هنا"
                }</p>`;
                break;

            case "header":
                htmlContent = `<${header} style="color:${fontColor}; margin:15px 0;">${
                    selectedText || "عنوان"
                }</${header}>`;
                break;

            case "link":
                await SweetAlertHelper.ensureLoaded();
                const result = await SweetAlertHelper.getLinkInput(
                    selectedText || "",
                    ""
                );
                if (result.isConfirmed && result.value.url) {
                    const { url, text, newTab } = result.value;
                    const linkText = text || selectedText || "رابط";
                    const target = newTab ? "_blank" : "_self";
                    const htmlLink = `<a href="${url}" target="${target}" style="font-size:${fontSize}; text-decoration:underline;">${linkText}</a>`;
                    this.restoreSelection();
                    document.execCommand("insertHTML", false, htmlLink);
                }
                return;

            case "emoji":
                const emoji = this.emojiSelect ? this.emojiSelect.value : "😊";
                document.execCommand("insertHTML", false, emoji);
                return;

            default:
                break;
        }

        if (htmlContent) {
            document.execCommand("insertHTML", false, htmlContent);
        }
    }

    setupListBehavior() {
        if (!this.editor) return;
        if (!this.editor.getAttribute("contenteditable")) {
            this.editor.setAttribute("contenteditable", "true");
        }
    }

    setupFormSubmit() {
        if (!this.editor || !this.contentInput) return;
        const form = this.editor.closest("form");
        if (form) {
            form.addEventListener("submit", () => {
                this.contentInput.value = this.editor.innerHTML;
            });
        }
    }

    getContent() {
        return this.editor ? this.editor.innerHTML : "";
    }

    setContent(content) {
        if (this.editor) {
            this.editor.innerHTML = content;
        }
    }

    clearContent() {
        if (this.editor) {
            this.editor.innerHTML = "";
        }
    }

    // ✅ دالة جديدة لتصحيح المحتوى عند الضغط على Enter
    fixEnterBehavior() {
        if (!this.editor) return;

        this.editor.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();

                // حفظ التحديد الحالي
                this.saveSelection();

                // إدراج فقرة جديدة
                document.execCommand("formatBlock", false, "p");

                // إضافة فاصل زمني صغير ثم استعادة التحديد
                setTimeout(() => {
                    this.restoreSelection();
                }, 10);
            }
        });
    }
}

if (typeof module !== "undefined" && module.exports) {
    module.exports = RichTextEditor;
}
