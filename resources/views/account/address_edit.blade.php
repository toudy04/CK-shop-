@extends('account.main')

@section('content')
<h1>SỬA ĐỊA CHỈ</h1>

<form method="POST" action="{{ route('address.update', $address->id) }}">
@csrf
@method('PUT')

<input name="name" value="{{ $address->name }}">
<input name="phone" value="{{ $address->phone }}">
<input name="province" value="{{ $address->province }}">
<input name="district" value="{{ $address->district }}">
<input name="ward" value="{{ $address->ward }}">
<input name="address" value="{{ $address->address }}">

<button type="submit">Cập nhật</button>
</form>
@endsection
