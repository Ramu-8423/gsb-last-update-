@extends('admin.layouts.administrator')

@section('title', 'Edit Programs')

@section('content')

<h1 class="mb-4">Edit Programs</h1>
<div class="text-right">
    <a href="{{ route('add_program') }}" class="btn mb-5 btn-success"><strong>Add Program</strong></a></a>
</div>

<div class="row gy-4">
    @foreach ($programs as $program)
    <div class="col-md-6 col-lg-6 mt-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <!-- Program Title -->
                <div class="text-right">
                    <a href="{{ route('programs.destroy', $program['program_id']) }}"
                        onclick="return confirm('If you delete this program, all related images will also be deleted from the website. Are you sure you want to continue?');"
                        class="btn btn-sm btn-danger mb-2">
                        <strong>Delete Program</strong>
                    </a>
                </div>

                <h5 class="card-title mb-3">{{ $program['program_id'] }} : {{ old('title', $program['title']) }}</h5>
                <!-- Update Program Form -->
                <form action="{{ route('programs.update', $program['program_id']) }}" method="POST" class="mb-3">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title_{{ $program['program_id'] }}" class="form-label">Title:</label>
                        <input type="text" name="title" id="title_{{ $program['program_id'] }}" class="form-control"
                            value="{{ old('title', $program['title']) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="explanation_{{ $program['program_id'] }}" class="form-label">Explanation:</label>
                        <textarea name="explanation" id="explanation_{{ $program['program_id'] }}" class="form-control"
                            rows="5" required>{{ old('explanation', $program['explanation']) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Update Program</button>
                </form>

                <!-- Images -->
                <h6>Images</h6>
                @if(count($program['images']) > 0)
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($program['images'] as $image)
                    <div class="position-relative" style="width: 120px;">
                        <img src="{{ $image['image_path'] }}" alt="Image {{ $image['image_id'] }}" class="img-thumbnail"
                            style="width: 100%; height: auto;">

                        <!-- Delete Button -->
                        <form action="{{ route('program_images.destroy', $image['image_id']) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this image?');"
                            style="position: absolute; top: 5px; right: 5px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Image">&times;</button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted">No images added yet.</p>
                @endif

                <!-- Add Images Form -->
                <form action="{{ route('program_images.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="program_id" value="{{ $program['program_id'] }}">

                    <div class="mb-2">
                        <label for="new_images_{{ $program['program_id'] }}" class="form-label">Add Images:</label>
                        <input type="file" name="new_images[]" id="new_images_{{ $program['program_id'] }}"
                            class="form-control" multiple required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Add Images</button>
                </form>

            </div>
        </div>
    </div>
    @endforeach

</div>

@endsection