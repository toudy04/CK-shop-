@extends('account.main')
@section('content')
    
                <div class="content-header">
                    <h1>CHỈNH SỬA THÔNG TIN</h1>
                </div>

                <form class="edit-form" action="{{route('account.update')}}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="fullname">
                            Họ và tên <span class="required">*</span>
                        </label>
                        <input type="text"  name="name"  class="form-control" value="{{ old('name', $user->name) }}" >
                    </div>

                    <div class="form-group">
                        <label for="email"> Email <span class="required"></span> </label>
                        <input  type="email"  name="email"  class="form-control" value="{{ old('email', $user->email) }}">
                    </div>
                     <div class="form-group"> 
                        <label for="address"> Địa chỉ </label>
                        <input type="text" name="address"  class="form-control" value="{{$user->address}}">
                    </div>
                       <div class="form-group">
                        <label for="phone"> SDT </label>
                        <input  type="text"  name="phone"  class="form-control" value="{{ old('phone', $user->phone) }}" >
                       </div> 
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lưu thay đổi
                        </button>
                        <a href="/account/info" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Hủy bỏ
                        </a>
                    </div>
                </form>
           
@endsection

            
