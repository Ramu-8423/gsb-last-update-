@extends('admin.layouts.administrator')

@section('title', 'Slider List')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">donation</h4>
        
    </div>
    <div class="card-body">
       <table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th style="width: 50px;">#</th>
            <th>Name</th>
            <th>Seva</th>
            <th>Amount</th>
            <th style="width: 100px;">Image</th>
            <th>Created At</th>
            <th>Status</th>
            <th style="width: 150px;">Actions</th>
        </tr>
    </thead>
   <tbody>
    @forelse ($data as $key => $item)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->seva }}</td>
            <td>₹{{ $item->amount }}</td>
            <td>
                @if($item->screenshot_path)
                    <img src="{{ asset($item->screenshot_path) }}" alt="Screenshot" style="width: 80px; height: auto; border-radius: 5px;">
                @else
                    N/A
                @endif
            </td>
            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') }}</td>
            <td>
                @if($item->status == 1)
                    <span class="badge bg-success">Membership Donation</span>
                @elseif($item->status == 2)
                    <span class="badge bg-primary">Donation</span>
                @else
                    <span class="badge bg-secondary">Unknown</span>
                @endif
            </td>
            <td>
                <form action="{{ route('admin.donation.delete', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center">No donation found.</td>
        </tr>
    @endforelse
</tbody>

</table>

    </div>
</div>
@endsection
