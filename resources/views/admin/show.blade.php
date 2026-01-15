@extends('admin.layouts.administrator')
@section('title', 'Skill Applications')
@section('content')

<style>
/* Fullscreen Image Preview */
#imagePreview {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
#imagePreview img {
    max-width: 90%;
    max-height: 90%;
    border: 4px solid white;
    border-radius: 10px;
}
#imagePreview .close-btn {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 30px;
    font-weight: bold;
    cursor: pointer;
}
</style>

<div class="container">
    <h3>Skill Applications Table</h3>

 

    <div class="table-responsive">
        <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Reg No</th>
                    <th>Name</th>
                    <th>Father's Name</th>
                    <th>Address</th>
                    <th>Skill Type</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Photo</th>
                    <th>Signature</th>
                    <th>Caste Certificate</th>
                    <th>Domicile</th>
                    <th>Aadhaar</th>
                    <th>Passbook</th>
                    <th>Payment Screenshot</th>
                    <th>Actions</th>
                    <th>Applied At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $index => $app)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $app->reg_no }}</td>
                        <td>{{ $app->name }}</td>
                        <td>{{ $app->father_name }}</td>
                        <td>{{ $app->address }}</td>
                        <td>{{ $app->skill_type }}</td>
                        <td>{{ $app->mobile }}</td>
                        <td>{{ $app->email }}</td>

                        @foreach (['photo', 'signature', 'caste_certificate', 'domicile_certificate', 'aadhaar_card', 'passbook', 'payment_screenshot'] as $imgField)
                            <td>
                                @if ($app->$imgField)
                                    <img src="{{ asset('skill_form/' . $app->$imgField) }}" width="100" height="100" style="cursor:pointer; margin-top:10px; border:2px solid black;" onclick="showImage(this)">
                                @endif
                            </td>
                        @endforeach

                        <td>
                            {{-- Verify/Unverify Toggle --}}
   <form action="{{ route('applications.toggle', $app->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('PUT')
    <button type="submit" class="btn btn-sm {{ $app->status == 0 ? 'btn-secondary' : 'btn-success' }}">
        {{ $app->status == 0 ? 'Pending' : 'Approved' }}
    </button>
</form>


                            {{-- Delete --}}
                            <form action="{{ route('applications.delete', $app->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this application?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mt-1">Delete</button>
                            </form>
                        </td>

                        <td>{{ \Carbon\Carbon::parse($app->created_at)->format('d-m-Y h:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- 🔍 Image Preview Section (non-modal) -->
<div id="imagePreview" onclick="hideImage()">
    <span class="close-btn" onclick="hideImage()">×</span>
    <img id="previewImg" src="" alt="Preview">
</div>

<script>
    function showImage(el) {
        const imgSrc = el.getAttribute('src');
        document.getElementById('previewImg').src = imgSrc;
        document.getElementById('imagePreview').style.display = 'flex';
    }

    function hideImage() {
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('previewImg').src = '';
    }
</script>

@endsection
