@extends('admin.layouts.administrator')
@section('title', 'Manage Skills')
@section('content')

<div class="container mt-4">

    {{-- 🔼 Compact Add Skill Inline Form --}}
  <div class="d-flex justify-content-start align-items-center mb-3">
    <form action="{{ route('skill_store') }}" method="POST" class="d-flex">
        @csrf
        <input type="text" style="width:400px;" class="form-control me-2 @error('skill') is-invalid @enderror" name="skill" placeholder="Enter skill" value="{{ old('skill') }}">
        <button type="submit" class="btn btn-success">Add Skill</button>
    </form>
</div>
    @error('skill')
        <div class="text-danger mb-3">{{ $message }}</div>
    @enderror

    {{-- 🔽 Skill List Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Skill List</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Skill</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($skills as $index => $skill)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $skill['skill'] }}</td>
                            <td>
                                <form action="{{ route('skill_delete', $skill['id']) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No skills found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
