import { basicSetup } from "codemirror";
import { keymap, EditorView } from "@codemirror/view";
import { indentWithTab } from "@codemirror/commands";
import { javascript } from "@codemirror/lang-javascript";
import { json } from "@codemirror/lang-json";
import { php } from "@codemirror/lang-php";
import { html } from "@codemirror/lang-html";
import { css } from "@codemirror/lang-css";
import { Livewire } from '../../../../vendor/livewire/livewire/dist/livewire.esm';

window._editors = [];
window._codemirrorElements = [];
window._codemirrorReader = [];

const _linters = {
    'javascript': javascript(),
    'json': json(),
    'php': php(),
    'html': html(),
    'css': css()
};

// Initialize the code editors
function initCodeEditors() {
    // Get all code editor elements
    const codeEditorElements = document.querySelectorAll('.code-editor');
    codeEditorElements.forEach((element) => {
        initCodeEditorFor(element);
    });

    // Get all code display elements
    const codeDisplayElements = document.querySelectorAll('.code-display');
    codeDisplayElements.forEach((element) => {
        initCodeReaderFor(element);
    });

    // console.log([codeDisplayElements])
}

function reinitCodeEditors() {
    window._editors = [];
    window._codemirrorElements = [];
    window._codemirrorReader = [];
    initCodeEditors();

    // console.log("Codemirror reinit");
}

function initCodeEditorFor(element) {
    var language = element.dataset.language;
    let langExtension = [];

    if (Object.keys(_linters).includes(language)) {
        langExtension.push(_linters[language]);
    }

    if (!window._codemirrorElements.includes(element)) {
        window._editors.push(
            new EditorView({
                doc: getDoc(element),
                extensions: [
                    basicSetup,
                    keymap.of([indentWithTab]),
                    EditorView.updateListener.of(function (e) {
                        syncTextArea(element, e.state.doc.toString());
                    })
                ].concat(langExtension),
                parent: element,
            })
        );
        window._codemirrorElements.push(element);
    }
}

function initCodeReaderFor(element) {
    const language = element.dataset.language;
    let langExtension = [];

    if (_linters[language]) {
        langExtension.push(_linters[language]);
    }

    if (!window._codemirrorReader.includes(element)) {
        let docContent = element.dataset.code?.trim() || "";

        const editor = new EditorView({
            doc: docContent,
            extensions: [
                basicSetup,
                EditorView.editable.of(false), // Read-only mode
                ...langExtension, // Apply syntax highlighting
            ],
            parent: element,
        });

        window._codemirrorReader.push(element);
    }
}

function getTextArea(element) {
    const textareaId = element.id
        .replace('-editor', '')
        .replace(']', '\\]')
        .replace('[', '\\[');

    return document.getElementById(textareaId);
}

function getDoc(element) {
    return getTextArea(element).value;
}

function syncTextArea(element, value) {
    const textarea = getTextArea(element);
    if (textarea) {
        textarea.value = value;
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    } else {
        console.warn("Textarea not found for element:", element);
    }
}

// Initialize all code editors when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', function () {
    reinitCodeEditors();
});
document.addEventListener('reinitCodeEditors', function () {
    reinitCodeEditors();
});
