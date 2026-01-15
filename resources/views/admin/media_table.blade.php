@extends('admin.layouts.administrator')

@section('title', 'Slider List')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Media</h4>
        <a href="{{ route('get_media') }}" class="btn btn-success">Add New Media</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Title</th>
                    <th style="width: 100px;">Image</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sliders as $key => $slider)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $slider->title ?? '-' }}</td>
                    <td>
                        <img src="{{ $slider->image }}" alt="{{ $slider->title }}" 
                             style="height: 100px; width:180px; border-radius: 5px; object-fit: cover;">
                    </td>
                    <td>
                        <a href="{{ route('media.edit', $slider->id) }}" class="btn btn-sm btn-primary me-1">Edit</a>
                        <a href="{{ route('media.delete', $slider->id) }}"
                           onclick="return confirm('Are you sure you want to delete this slider?')"
                           class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No media found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
