@extends('admin.layouts.administrator')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
     
    <div class="row">
       
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-currency-dollar fs-1 me-3"></i>
                    <div>
                        <h5 class="card-title">Member Donations</h5>
                        <p class="card-text fs-4">₹{{ number_format($member_total_donation, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
      
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-wallet2 fs-1 me-3"></i>
                    <div>
                        <h5 class="card-title">Total Donations</h5>
                        <p class="card-text fs-4">₹{{ number_format($total_donation, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
      
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-chat-dots fs-1 me-3"></i>
                    <div>
                        <h5 class="card-title">Total Messages</h5>
                        <p class="card-text fs-4">{{ $total_messages }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
