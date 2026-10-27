/* Import a skin (can be a custom skin instead of the default) */
import 'tinymce/skins/ui/oxide/content.css';
import 'tinymce/skins/ui/oxide/skin.css';

/* Import TinyMCE */
import tinymce from 'tinymce';

/* Default icons are required for TinyMCE 5.3 or above */
import 'tinymce/icons/default';

/* A theme is also required */
import 'tinymce/themes/silver';
import 'tinymce/models/dom';

/* Import the skin */
import 'tinymce/skins/ui/oxide/skin.css';

/* Import plugins */
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/code';
import 'tinymce/plugins/emoticons';
import 'tinymce/plugins/emoticons/js/emojis';
import 'tinymce/plugins/link';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/table';


window.tinymce = tinymce;

const tinyMceConfig = {
    remove_linebreaks: true,
    menubar: false,
    height: 150,
    // language: 'sk',
    skin: false,
    content_css: false,
    plugins: 'lists advlist code link table',
    toolbar:
        'undo redo | styles | removeformat | formatting | alignment | bullist numlist | table | link | code ',
    toolbar_groups: {
        formatting: {
            icon: 'bold',
            tooltip: 'Formatting',
            items: 'bold italic underline strikethrough | superscript subscript'
        },
        alignment: {
            icon: 'align-left',
            tooltip: 'Alignment',
            items: 'alignleft aligncenter alignright alignjustify | outdent indent'
        },
    },
    element_format: 'html',
    entity_encoding: 'raw',
};

window.initTinymce = (selector = '.richtext') => {
    if (window.tinymce) {
        let tinyConfig = JSON.parse(JSON.stringify(tinyMceConfig));
        tinyConfig.selector = '.richtext';

        window.tinymce.init(tinyConfig);
    }
};

initTinymce();

