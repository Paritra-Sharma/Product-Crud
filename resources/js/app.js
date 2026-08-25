import './bootstrap';
import '../css/app.css';

import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

window.ClassicEditor = ClassicEditor;

document.addEventListener('DOMContentLoaded', () => {

    const editors = document.querySelectorAll('.ckeditor');

    editors.forEach((editor) => {
        ClassicEditor
            .create(editor, {

                toolbar: [
                    'undo',
                    'redo',
                    '|',
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    
                    '|',
                    'link',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'insertTable',
                    'blockQuote',
                    '|',
                    'imageUpload',
                    'mediaEmbed',
                   
                    '|',
                    'outdent',
                    'indent'
                ],

                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells'
                    ]
                }

            })
            .catch(error => {
                console.error(error);
            });

    });

});