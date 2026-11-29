import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import ApexCharts from 'apexcharts';

function initCharts() {
    document.querySelectorAll('[data-chart]').forEach((el) => {
        if (el.dataset.chartInitialized) {
            return;
        }

        el.dataset.chartInitialized = 'true';

        const options = JSON.parse(el.dataset.chartOptions);

        new ApexCharts(el, options).render();
    });
}

document.addEventListener('DOMContentLoaded', initCharts);

function initRichTextEditors() {
    document.querySelectorAll('[data-rich-text]').forEach((wrapper) => {
        if (wrapper.dataset.richTextInitialized) {
            return;
        }

        wrapper.dataset.richTextInitialized = 'true';

        const mount = wrapper.querySelector('[data-rich-text-mount]');
        const input = wrapper.querySelector('[data-rich-text-input]');

        const quill = new Quill(mount, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ list: 'ordered' }, { list: 'bullet' }, { indent: '-1' }, { indent: '+1' }],
                    [{ align: [] }],
                    ['blockquote', 'code-block', 'link'],
                    ['clean'],
                ],
            },
        });

        quill.root.innerHTML = input.value;

        quill.on('text-change', () => {
            input.value = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
        });

        wrapper.closest('form')?.addEventListener('submit', () => {
            input.value = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
        });
    });
}

document.addEventListener('DOMContentLoaded', initRichTextEditors);

function initSkuGenerators() {
    document.querySelectorAll('[data-generate-sku]').forEach((button) => {
        if (button.dataset.generateSkuInitialized) {
            return;
        }

        button.dataset.generateSkuInitialized = 'true';

        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.target);

            if (!target) {
                return;
            }

            button.disabled = true;

            fetch(button.dataset.url, { headers: { Accept: 'application/json' } })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    return response.json();
                })
                .then((data) => {
                    target.value = data.sku;
                    target.dispatchEvent(new Event('input', { bubbles: true }));
                    target.focus();
                })
                .catch(() => {
                    alert('Could not generate a SKU. Please try again.');
                })
                .finally(() => {
                    button.disabled = false;
                });
        });
    });
}

document.addEventListener('DOMContentLoaded', initSkuGenerators);

document.addEventListener('alpine:init', () => {
    Alpine.data('dropzone', (config = {}) => ({
        multiple: config.multiple ?? false,
        dragging: false,
        files: [],
        dataTransfer: new DataTransfer(),

        init() {
            if (this.$refs.input.files.length) {
                this.syncPreviews();
            }
        },

        handleDrop(event) {
            this.dragging = false;
            this.addFiles(event.dataTransfer.files);
        },

        handleBrowse(event) {
            this.addFiles(event.target.files);
        },

        addFiles(fileList) {
            const incoming = Array.from(fileList).filter((file) => file.type.startsWith('image/'));

            if (incoming.length === 0) {
                return;
            }

            if (!this.multiple) {
                this.dataTransfer = new DataTransfer();
            }

            incoming.forEach((file) => this.dataTransfer.items.add(file));

            this.$refs.input.files = this.dataTransfer.files;
            this.syncPreviews();
        },

        removeFile(index) {
            const remaining = Array.from(this.$refs.input.files).filter((_, i) => i !== index);

            this.dataTransfer = new DataTransfer();
            remaining.forEach((file) => this.dataTransfer.items.add(file));

            this.$refs.input.files = this.dataTransfer.files;
            this.syncPreviews();
        },

        syncPreviews() {
            this.files.forEach((file) => URL.revokeObjectURL(file.previewUrl));

            this.files = Array.from(this.$refs.input.files).map((file, index) => ({
                id: `${file.name}-${file.size}-${index}`,
                name: file.name,
                sizeLabel: this.formatSize(file.size),
                previewUrl: URL.createObjectURL(file),
                dimensionsLabel: null,
            }));

            this.files.forEach((preview) => {
                const image = new Image();
                image.onload = () => {
                    preview.dimensionsLabel = `${image.naturalWidth}×${image.naturalHeight}`;
                };
                image.src = preview.previewUrl;
            });
        },

        formatSize(bytes) {
            if (bytes < 1024) {
                return `${bytes} B`;
            }

            if (bytes < 1024 * 1024) {
                return `${(bytes / 1024).toFixed(1)} KB`;
            }

            return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
        },
    }));
});
