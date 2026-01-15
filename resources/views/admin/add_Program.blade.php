@extends('admin.layouts.administrator')

@section('title', 'Add Slider')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Program</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('program.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}">
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="about" class="form-label">About Program <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('about') is-invalid @enderror" id="about" name="about" rows="8">{{ old('about') }}</textarea>
                    @error('about')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success">Add Program</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
