@extends('account.main')

@section('content')
<h1>THÊM ĐỊA CHỈ</h1>

<form method="POST" action="{{ route('address.store') }}">
@csrf
<input name="name" placeholder="Họ tên">
<input name="phone" placeholder="Số điện thoại">
<input name="province" placeholder="Tỉnh/Thành">
<input name="district" placeholder="Quận/Huyện">
<input name="ward" placeholder="Phường/Xã">
<input name="address" placeholder="Địa chỉ chi tiết">

<button type="submit">Lưu</button>
</form>
@endsection
