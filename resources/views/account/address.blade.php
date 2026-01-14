@extends('account.main')
@section('content')
    <!-- Template: Sổ địa chỉ -->
<div class="content-header flex">
    <h1>SỔ ĐỊA CHỈ</h1>
    <a href="{{route('address.create')}}" class="btn-add">
        <i class="fas fa-plus"></i> Thêm địa chỉ mới
    </a>
</div>

<div class="addresses-grid">
    <!-- Địa chỉ mặc định -->
    @foreach ($addresses as $address)
        
    <div class="address-card }}">
       
        <div class="address-info">
            <div class="address-name">{{$address-> name}}</div>
            <div class="address-detail">
                {{ $address->address }},
                {{ $address->ward }},
                {{ $address->district }},
                {{ $address->province }}
            </div>
        </div>
        <div class="address-actions">
            <a href="{{route('address.edit', $address->id)}}" class="btn-action">
                <i class="fas fa-edit"></i> Sửa
            </a>
             <form method="POST" action="{{ route('address.delete', $address->id) }}">
                @csrf
                @method('DELETE')
                <button class="btn-action btn-delete"
                        onclick="return confirm('Xóa địa chỉ này?')">
                    Xóa
                </button>
            </form>
        </div>
    </div>
     @endforeach
</div>

@endsection