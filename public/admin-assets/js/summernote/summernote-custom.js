$('.summernote').summernote({
    placeholder: 'Enter your content here...',
    tabsize: 2,
    height: 180,
    toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['fontname', ['fontname']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['height', ['height']],
    ],
    styleTags: ['p', 'h1', 'h2', 'h3', 'h4'],
    fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Merriweather', 'Times New Roman', 'Verdana'],
    fontSizes: ['8', '9', '10', '11', '12', '14', '16', '18', '20', '24', '28', '32', '36', '48', '64', '72'],
    height: 300
});

$('.summernote').each(function () {
    const label = $(this).prev('label');
    if (label.length) {
        $('<small style="color:#666; font-size:11px; display:block;">(Content will be saved in the font size you select. Please choose the appropriate size before typing.)</small>').insertAfter(label);
    } else {
        // fallback if no <label> before editor
        $('<small style="color:#666; font-size:11px; display:block;">(Content will be saved in the font size you select. Please choose the appropriate size before typing.)</small>').insertBefore($(this));
    }
});