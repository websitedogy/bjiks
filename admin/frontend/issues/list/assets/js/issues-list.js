tinymce.init({
    selector: '#issueContent',
    height: 400,
    plugins: ['advlist','autolink','lists','link','image','charmap','preview','anchor',
              'searchreplace','visualblocks','code','fullscreen','insertdatetime',
              'media','table','help','wordcount'],
    toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | preview media | help',
    content_style: 'body{font-family:DM Sans,sans-serif;font-size:14px;}'
});
