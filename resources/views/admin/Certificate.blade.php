@extends('admin.layouts.administrator')
@section('title', 'Approved Skill Applications')
@section('content')

<div class="container mt-4">
    <!-- Bootstrap 5 CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <h4>Approved Skill Applications</h4>

    @if($skills->count())
        <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Skill Type</th>
                    <th>Start Course</th>
                    <th>End Course</th>
                    <th>Applied At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($skills as $index => $skill)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $skill->reg_no }}</td>
                        <td>{{ $skill->name }}</td>
                        <td>{{ $skill->father_name }}</td>
                        <td>{{ $skill->mobile }}</td>
                        <td>{{ $skill->email }}</td>
                        <td>{{ $skill->address }}</td>
                        <td>{{ $skill->skill_type }}</td>
                        <td>{{ $skill->start_course }}</td>
                        <td>{{ $skill->end_course }}</td>
                        <td>{{ \Carbon\Carbon::parse($skill->created_at)->format('d-m-Y h:i A') }}</td>
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-sm btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#editSkillModal"
                                onclick='editSkill(@json($skill))'>
                                Edit
                            </button>

                            <!-- Download Button -->
                            <a href="{{ $skill->start_course && $skill->end_course ? route('download', $skill->id) : 'javascript:void(0)' }}"
                               class="btn btn-sm btn-success mt-1"
                               onclick="{{ !($skill->start_course && $skill->end_course) ? 'return alertMissingDates()' : '' }}">
                                Download Certificate
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">No approved applications found.</div>
    @endif
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editSkillModal" tabindex="-1" aria-labelledby="editSkillModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('skills.update') }}">
        @csrf
        <input type="hidden" name="id" id="edit-id">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSkillModalLabel">Edit Skill Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="edit-name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" id="edit-name" required>
                </div>
                <div class="mb-2">
                    <label for="edit-mobile" class="form-label">Mobile</label>
                    <input type="text" class="form-control" name="mobile" id="edit-mobile" required>
                </div>
                <div class="mb-2">
                    <label for="edit-skill" class="form-label">Skill Type</label>
                    <input type="text" class="form-control" name="skill_type" id="edit-skill" required>
                </div>
                <div class="mb-2">
                    <label for="edit-start" class="form-label">Start Course</label>
                    <input type="date" class="form-control" name="start_course" id="edit-start">
                </div>
                <div class="mb-2">
                    <label for="edit-end" class="form-label">End Course</label>
                    <input type="date" class="form-control" name="end_course" id="edit-end">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Update</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
function editSkill(skill) {
    document.getElementById('edit-id').value = skill.id;
    document.getElementById('edit-name').value = skill.name;
    document.getElementById('edit-mobile').value = skill.mobile;
    document.getElementById('edit-skill').value = skill.skill_type;
    document.getElementById('edit-start').value = skill.start_course ?? '';
    document.getElementById('edit-end').value = skill.end_course ?? '';
}

function alertMissingDates() {
    alert('Please fill Start and End Course date first.');
    return false;
}
</script>

@endsection
