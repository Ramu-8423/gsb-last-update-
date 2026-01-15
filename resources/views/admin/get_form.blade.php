@extends('admin.layouts.administrator')

@section('title', 'Add Slider')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Media</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Title (optional)</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Slider Image <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="image" name="image" required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success">Add Media</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
