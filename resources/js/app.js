import './bootstrap';
import 'trix';
import 'trix/dist/trix.css';
import 'flatpickr';
import 'flatpickr/dist/flatpickr.css';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('trixEditor', (content) => ({
        content,

        init() {
            this.$nextTick(() => {
                const editor = this.$refs.editor;
                const initializeEditor = () => {
                    editor.editor.loadHTML(this.content ?? '');

                    editor.addEventListener('trix-change', () => {
                        this.content = editor.value;
                    });

                    this.$watch('content', (value) => {
                        if (editor.value !== (value ?? '')) {
                            editor.editor.loadHTML(value ?? '');
                        }
                    });
                };

                if (editor.editor) {
                    initializeEditor();
                } else {
                    editor.addEventListener('trix-initialize', initializeEditor, { once: true });
                }
            });
        },
    }));
});
