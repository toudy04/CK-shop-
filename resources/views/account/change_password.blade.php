@extends('account.main')
@section('content')
<form class="password-form"
      action="{{ route('account.password.update') }}"
      method="POST">
    @csrf

    <div class="form-group">
        <label>Mật khẩu hiện tại <span class="required">*</span></label>
        <div class="password-input-wrapper">
            <input type="password"
                   name="current_password"
                   class="form-control"
                   required>
        </div>
    </div>

    <div class="form-group">
        <label>Mật khẩu mới <span class="required">*</span></label>
        <div class="password-input-wrapper">
            <input type="password"
                   name="new-password"
                   class="form-control"
                   required>
        </div>
        <p class="password-hint">Mật khẩu phải có ít nhất 6 ký tự</p>
    </div>

    <div class="form-group">
        <label>Xác nhận mật khẩu mới <span class="required">*</span></label>
        <div class="password-input-wrapper">
            <input type="password"
                   name="new-password_confirmation"
                   class="form-control"
                   required>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Đổi mật khẩu
        </button>
        <a href="{{ route('account.info') }}" class="btn btn-secondary">
            <i class="fas fa-times"></i> Hủy bỏ
        </a>
    </div>
</form>

@endsection

