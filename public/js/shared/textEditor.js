document.addEventListener("DOMContentLoaded", function () {
    const editorElements = document.querySelectorAll(
        "[id^='home_content_editor']"
    );

    editorElements.forEach((editorElement) => {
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

class RichTextEditor {
    constructor(editorId, options = {}) {
        this.editor = document.getElementById(editorId);
        this.fontSizeSelect = document.getElementById(options.fontSizeId);
        this.fontColorInput = document.getElementById(options.fontColorId);
        this.headerSelect = document.getElementById(options.headerId);
        this.emojiSelect = document.getElementById(options.emojiId);
        this.contentInput = document.getElementById(options.contentInputId);
        this.lastEnterTime = 0;
        this.savedRange = null;
        this.init();
    }

    init() {
        if (!this.editor) return;

        this.processInitialContent();

        this.editor.setAttribute("dir", "auto");
        this.editor.style.textAlign = "right";
        this.editor.style.direction = "rtl";

        this.setupListBehavior();
        this.setupFormSubmit();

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

        let inputTimeout;
        this.editor.addEventListener("input", (e) => {
            if (document.activeElement !== this.editor) return;

            clearTimeout(inputTimeout);
            this.saveSelection();

            inputTimeout = setTimeout(() => {
                const currentContent = this.editor.innerHTML;
                if (currentContent !== this.lastContent) {
                    this.lastContent = currentContent;
                    this.handleHTMLContent();
                }
                this.restoreSelection();
            }, 50);
        });

        this.lastContent = this.editor.innerHTML;

        this.editor.addEventListener("paste", (e) => {
            e.preventDefault();
            this.saveSelection();

            const html = e.clipboardData.getData("text/html");
            const text = e.clipboardData.getData("text/plain");

            if (html) {
                const temp = document.createElement("div");
                temp.innerHTML = html;
                this.cleanPastedContent(temp);
                const cleanedHTML = temp.innerHTML;
                document.execCommand("insertHTML", false, cleanedHTML);
                if (this.contentInput) {
                    this.contentInput.value = this.editor.innerHTML;
                }
            } else {
                document.execCommand("insertText", false, text);
            }

            setTimeout(() => {
                this.handleHTMLContent();
                this.restoreSelection();
            }, 50);
        });

        this.editor.addEventListener("keydown", (e) => {
            if (
                e.key.length === 1 ||
                e.key === "Backspace" ||
                e.key === "Delete"
            ) {
                this.saveSelection();
            }
        });

        this.saveSelection();
    }

    processInitialContent() {
        const initialContent = this.editor.innerHTML.trim();
        if (!initialContent) return;

        if (
            initialContent.includes("&lt;") ||
            initialContent.includes("&gt;")
        ) {
            this.decodeHTMLContent(initialContent);
        } else if (
            initialContent.includes("<") &&
            initialContent.includes(">")
        ) {
            this.cleanAndDisplayContent(initialContent);
        } else {
            this.formatPlainText(initialContent);
        }
    }

    decodeHTMLContent(content) {
        const textarea = document.createElement("textarea");
        textarea.innerHTML = content;
        const decodedContent = textarea.value;
        this.cleanAndDisplayContent(decodedContent);
    }

    cleanAndDisplayContent(content) {
        const temp = document.createElement("div");
        temp.innerHTML = content;
        this.cleanPastedContent(temp);
        this.editor.innerHTML = temp.innerHTML;
        if (this.contentInput) {
            this.contentInput.value = this.editor.innerHTML;
        }
        this.lastContent = this.editor.innerHTML;
    }

    formatPlainText(content) {
        const lines = content.split("\n").filter((line) => line.trim());
        if (lines.length === 0) return;

        let formattedHTML = "";
        lines.forEach((line) => {
            const trimmedLine = line.trim();
            if (trimmedLine) {
                if (trimmedLine.length < 60 || /^[#\d]/.test(trimmedLine)) {
                    formattedHTML += `<h3 style="margin: 15px 0; color: #2c3e50;">${trimmedLine}</h3>`;
                } else {
                    formattedHTML += `<p style="margin: 10px 0; line-height: 1.6;">${trimmedLine}</p>`;
                }
            }
        });

        if (formattedHTML) {
            this.editor.innerHTML = formattedHTML;
            if (this.contentInput) {
                this.contentInput.value = this.editor.innerHTML;
            }
            this.lastContent = this.editor.innerHTML;
        }
    }

    handleHTMLContent() {
        if (document.activeElement !== this.editor) return;
        const savedSelection = this.savedRange;
        const selection = window.getSelection();
        const range = selection.rangeCount > 0 ? selection.getRangeAt(0) : null;
        let content = this.editor.innerHTML;

        if (!content.trim()) return;

        if (content.includes("&lt;") && content.includes("&gt;")) {
            const scrollTop = this.editor.scrollTop;
            const textarea = document.createElement("textarea");
            textarea.innerHTML = content;
            content = textarea.value;

            if (content !== this.editor.innerHTML) {
                const temp = document.createElement("div");
                temp.innerHTML = content;
                this.editor.innerHTML = temp.innerHTML;
                if (this.contentInput) {
                    this.contentInput.value = this.editor.innerHTML;
                }
                this.editor.scrollTop = scrollTop;
            }
            return;
        }

        const temp = document.createElement("div");
        temp.innerHTML = content;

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

        const processNode = (node) => {
            if (node.nodeType !== Node.ELEMENT_NODE) return;
            const tagName = node.tagName.toLowerCase();

            if (allowedTags.includes(tagName)) {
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

                if (node.childNodes && node.childNodes.length > 0) {
                    const children = Array.from(node.childNodes);
                    for (const child of children) {
                        processNode(child);
                    }
                }
            } else {
                const fragment = document.createDocumentFragment();
                while (node.firstChild) {
                    fragment.appendChild(node.firstChild);
                }
                node.parentNode.replaceChild(fragment, node);
            }
        };

        const children = Array.from(temp.childNodes);
        for (const child of children) {
            processNode(child);
        }

        const cleanedHTML = temp.innerHTML.trim();
        if (cleanedHTML !== this.editor.innerHTML) {
            this.editor.innerHTML = cleanedHTML;
            if (this.contentInput) {
                this.contentInput.value = cleanedHTML;
            }
        }

        this.savedRange = savedSelection;
        this.restoreSelection();
    }

    cleanPastedContent(element) {
        const removeAttributes = ["style", "class", "id", "data-*"];
        const cleanNode = (node) => {
            if (node.nodeType === Node.ELEMENT_NODE) {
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
                Array.from(node.childNodes || []).forEach(cleanNode);
            }
        };
        cleanNode(element);
        return element;
    }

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

    restoreSelection() {
        if (!this.savedRange) {
            this.moveCursorToEnd();
            return;
        }

        const sel = window.getSelection();
        const range = document.createRange();

        try {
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
            this.moveCursorToEnd();
        }

        this.editor.focus();
    }

    moveCursorToEnd() {
        const sel = window.getSelection();
        const range = document.createRange();
        range.selectNodeContents(this.editor);
        range.collapse(false);
        sel.removeAllRanges();
        sel.addRange(range);
        this.editor.focus();
    }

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
}

if (typeof module !== "undefined" && module.exports) {
    module.exports = RichTextEditor;
}
