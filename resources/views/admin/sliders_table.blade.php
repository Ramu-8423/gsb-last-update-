@extends('admin.layouts.administrator')

@section('title', 'Slider List')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Sliders</h4>
        <a href="{{ route('sliders.create') }}" class="btn btn-success">Add New Slider</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Title</th>
                    <th style="max-width: 300px;">Description</th>
                    <th style="width: 100px;">Image</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sliders as $key => $slider)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $slider->title ?? '-' }}</td>
                    <td style="white-space: normal; word-break: break-word; max-width: 300px;">
                        {{ $slider->description ?? '-' }}
                    </td>
                    <td>
                        <img src="{{ $slider->image }}" alt="{{ $slider->title }}" 
                             style="height: 100px; width:180px; border-radius: 5px; object-fit: cover;">
                    </td>
                    <td>
                        <a href="{{ route('sliders.edit', $slider->id) }}" class="btn btn-sm btn-primary me-1">Edit</a>
                        <a href="{{ route('sliders.delete', $slider->id) }}"
                           onclick="return confirm('Are you sure you want to delete this slider?')"
                           class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No sliders found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
