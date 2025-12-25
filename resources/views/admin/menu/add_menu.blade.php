@extends('admin.main')
@section('content')

    <form action="/admin/add_menu" method="post" enctype="multipart/form-data">
    <div class="admin-content__form">

    <!-- Part 1: Thông tin sản phẩm -->
    <div class="admin-content__form-group">
        <div class="admin-content__form-row admin-content__form-row--3">
            <input class="admin-content__input" value="{{old('tag')}}" name="tag" type="text" placeholder="Thêm Menu">
        </div>

        <button type="submit" class="admin-content__submit"> Thêm sản phẩm</button>
    </div>

    <!-- Part 2: Upload ảnh -->
    <div class="admin-content__form-image">


     <!-- Upload nhiều ảnh -->
    <div class="admin-content__image-group">
       <label class="admin-content__form-image-label" for="files">Ảnh slider</label>
       <input class="admin-content__form-image-input" id="files" name="files[]" type="file" multiple>
       <input type="hidden" name="images" id="images-hidden">
       <div id="preview-images" class="admin-content__form-image-preview admin-content__form-image-preview--list">
        
       </div>
    </div>    
   </div>      
</div>
  @csrf
</form>
<script src="{{asset('backend/asset/js/product_ajax.js')}}"></script>          

<script>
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