@extends('admin.main')
@section('content')

<form action="" method="post" enctype="multipart/form-data">
    <div class="admin-content__form">

    <!-- Part 1: Thông tin sản phẩm -->
    <div class="admin-content__form-group">
        <div class="admin-content__form-row admin-content__form-row--3">
            <input class="admin-content__input" value="{{$product -> tag}}" name="tag" type="text" placeholder="Thương hiệu">
            <input class="admin-content__input" value="{{$product -> name}}" name="name" type="text" placeholder="Tên sản phẩm">
            <input class="admin-content__input" value="{{$product -> sku}}" name="sku" type="text" placeholder="Sku:">
        </div>

        <div class="admin-content__form-row admin-content__form-row--3">
            <input class="admin-content__input" value="{{$product -> price_sale}}" name="price_sale" type="text" placeholder="Giá hiện tại">
            <input class="admin-content__input" value="{{$product -> price_normal}}" name="price_normal" type="text" placeholder="Giá gốc">
            <input class="admin-content__input" value="{{$product -> note}}" name="note" type="text" placeholder="Lưu ý:...">
        </div>
        
     <textarea  class="admin-content__editor"  name="description" placeholder="Mô tả sản phẩm">{{ old('description', $product->description) }}</textarea>
     <textarea  class="admin-content__editor" value=" {{old('content')}}" name="content" placeholder="Chi tiết sản phẩm">{{$product->content}}</textarea>

        <button type="submit" class="admin-content__submit"> Cập nhật sản phẩm</button>
    </div>

    <!-- Part 2: Upload ảnh -->
    <div class="admin-content__form-image">

    <!-- Ảnh đại diện -->
    <div class="admin-content__image-group">
        <label class="admin-content__form-image-label" for="file">Ảnh đại diện</label>
        <input class="admin-content__form-image-input" id="file" type="file" >
        <input type="hidden" name="image" value="{{$product -> image}}" id="input-file-img-hiden">
        <div id="input-file-img" class="admin-content__form-image-preview admin-content__form-image-preview--avatar" >
            <img src="{{asset($product -> image)}}" alt="" style="max-width:90px; padding: 12px 0">
        </div>
          </div>

     <!-- Upload nhiều ảnh -->
    <div class="admin-content__image-group">
       <label class="admin-content__form-image-label" for="files">Ảnh sản phẩm</label>
       <input class="admin-content__form-image-input" id="files" name="files[]" type="file" multiple>
       <input type="hidden" name="images" id="images-hidden">
       <div id="preview-images" class="admin-content__form-image-preview admin-content__form-image-preview--list">
       @foreach ($images as $img)
             <img src="{{ asset($img) }}" alt="" style="max-width:90px;  padding: 12px 0">
             <input type="hidden" name="images[]" value="{{ asset($img)}}" id="input-file-img-hiden">
        @endforeach
       </div>
    </div>    
   </div>      
</div>
  @csrf
</form>
<script src="{{asset('backend/asset/js/product_ajax.js')}}"></script>          
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.admin-content__editor').forEach((editor, index) => {
        ClassicEditor
            .create(editor, {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                        'outdent', 'indent', '|',
                        'blockQuote', 'insertTable', 'mediaEmbed', '|',
                        'undo', 'redo'
                    ]
                },
                language: 'vi'
            })
            .then(editorInstance => {
                console.log(`Editor ${index + 1} đã được khởi tạo thành công`);
            })
            .catch(error => {
                console.error(`Lỗi khởi tạo editor ${index + 1}:`, error);
            });
    });
});

// Fix CSS cho Safari compatibility
const style = document.createElement('style');
style.textContent = `
    .ck-editor__editable {
        -webkit-user-select: text;
        -moz-user-select: text;
        -ms-user-select: text;
        user-select: text;
    }
`;
document.head.appendChild(style);
</script>


@endsection


