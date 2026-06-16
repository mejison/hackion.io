<script>
    function initQuill() {
        $('.quill-minimal').each(function () {
            let el = $(this);
            let editor = new Quill(this, {
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        ['blockquote', {'list': 'bullet'}],
                        [{'header': 1}, {'header': 2}, {'header': [3, 4, 5, 6, false]}],
                        [{'align': []}],
                        ['clean'],
                        ['html']
                    ]
                },
                theme: 'snow'
            });

            editor.on('text-change', function () {
                let value = el.find('.ql-editor').html();
                let wireModel = el.data('field');
                let target = $('#' + wireModel)
                target.val(value);
                target.get(0).dispatchEvent(new Event('input'));
            });

            const htmlButton = el.parent().get(0).querySelector('.ql-html');

            htmlButton.addEventListener('click', function () {
                let htmlEditor = el.parent().get(0).querySelector('.ql-html-editor');
                if (htmlEditor) {
                    editor.root.innerHTML = htmlEditor.value.replace(/\n/g, "");
                    editor.container.removeChild(htmlEditor);
                } else {
                    const options = {
                        "indent": "auto",
                        "indent-spaces": 2,
                        "wrap": 80,
                        "markup": true,
                        "output-xml": false,
                        "numeric-entities": true,
                        "quote-marks": true,
                        "quote-nbsp": false,
                        "show-body-only": true,
                        "quote-ampersand": false,
                        "break-before-br": true,
                        "uppercase-tags": false,
                        "uppercase-attributes": false,
                        "drop-font-tags": true,
                        "tidy-mark": false
                    }

                    htmlEditor = document.createElement("textarea");
                    htmlEditor.className = 'ql-editor ql-html-editor'
                    htmlEditor.innerHTML = tidy_html5(el.find('.ql-editor').html(), options).replace(/\n\n/g, "\n");
                    editor.container.appendChild(htmlEditor);
                }
            });
        });
    }

    initQuill();
</script>
