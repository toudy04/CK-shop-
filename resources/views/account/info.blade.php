@extends('account.main')
@section('content')
<!-- Template: Thông tin tài khoản -->
<div class="content-header">
    <h1>THÔNG TIN TÀI KHOẢN</h1>
</div>

<div class="account-info">
    <div class="info-row">
        <div class="info-label">Họ tên:</div>
        <div class="info-value">{{$user->name}}</div>
    </div>

    <div class="info-row">
        <div class="info-label">Email:</div>
        <div class="info-value">{{$user->email}}</div>
    </div>
    <div class="info-row">
        <div class="info-label">Địa chỉ:</div>
        <div class="info-value">{{$user->address}}</div>
    </div>
      <div class="info-row">
        <div class="info-label">SDT:</div>
        <div class="info-value">{{$user->phone}}</div>
    </div>
</div>

<a href="/account/edit" class="btn-edit">Chỉnh sửa thông tin</a>
@endsection