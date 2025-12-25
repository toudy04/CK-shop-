$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

//  Upload 1 file 
$('#file').on('change', function() {
    var formData = new FormData();
    var file = $('#file')[0].files[0];
    formData.append('file', file);

    $.ajax({
        url: '/admin/upload',
        processData: false, 
        dataType: 'json',
        data: formData,
        method: 'POST',
        contentType: false,
        success: function(result) {
            if(result.success) {
                var html = "<img src='" + result.path + "' alt='' style='max-width: 90px; padding: 12px 0'>";
                $("#input-file-img").html(html);
                $("#input-file-img-hiden").val(result.path);
            }
        },
    });
});

//  Upload nhiều file 
$('#files').on('change', function() {
    var formData = new FormData();
    var files = $('#files')[0].files;

    for (var i = 0; i < files.length; i++) {
        formData.append('files[]', files[i]);
    }

    $.ajax({
        url: '/admin/upload-multiple',
        method: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(result) {
            if(result.success) {
                var html = '';
                var paths = [];
                result.paths.forEach(function(path) {
                    html += "<img src='" + path + "' style='max-width: 90px; margin: 10px; padding: 12px 0' />";
                    paths.push(path);
                });
                $('#preview-images').html(html);
                $('#images-hidden').val(paths.join(','));
            } else {
                alert('Upload failed');
            }
        }
    });
});

//delete
 function removeRow(product_id,url){ 
    if(confirm('Bạn muốn xóa sản phẩm này?')){
        $.ajax ({
          url: url,
          data: {product_id},
          method: 'DELETE',
          dataType: 'JSON',
          success: function(res){
             if(res.success == true){
                location.reload();
             }
          }
        })
    }
 }
    