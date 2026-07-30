@extends('admin.layouts.administrator')

@section('title', 'Change Password')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Change Password</h3>
                    <a href="/dashboard" class="btn btn-sm btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;">
                            <path d="M19 12H5"></path>
                            <path d="M12 19l-7-7 7-7"></path>
                        </svg>
                        Go Home
                    </a>
                </div>
                <div class="card-body">
                  
                  
        
                    <form action="{{ route('update_password') }}" method="POST">
                        @csrf
                        
                        <!-- Email Field (Readonly) -->
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" value="{{ $data->email ?? '' }}" readonly>
                            <small class="form-text text-muted">Email cannot be changed here</small>
                        </div>

                        <hr>

                        <!-- Current Password - Readonly -->
                        <div class="form-group">
                            <label for="current_password">Current Password <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="current_password" value="{{ $data->password ?? '' }}" name="current_password" placeholder="Enter your current password" readonly required>
                            @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- New Password - Plain Text -->
                        <div class="form-group">
                            <label for="new_password">New Password <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required minlength="6">
                            <small class="form-text text-muted">Password must be at least 6 characters long</small>
                            @error('new_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Confirm New Password - Plain Text -->
                        <div class="form-group">
                            <label for="new_password_confirmation">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="new_password_confirmation" name="new_password_confirmation" placeholder="Confirm your new password" required>
                            @error('new_password_confirmation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 5px;">
                                    <path d="M12.5 2.5a.5.5 0 0 0-1 0v2.5a.5.5 0 0 0 1 0V2.5z"></path>
                                    <path d="M9.5 4.5a.5.5 0 0 0-1 0v1.5a.5.5 0 0 0 1 0V4.5z"></path>
                                    <path d="M15.5 4.5a.5.5 0 0 0-1 0v1.5a.5.5 0 0 0 1 0V4.5z"></path>
                                    <rect x="3" y="8" width="18" height="13" rx="2"></rect>
                                    <path d="M8 8V6a4 4 0 0 1 8 0v2"></path>
                                </svg>
                                Update Password
                            </button>
                            <a href="/dashboard" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection