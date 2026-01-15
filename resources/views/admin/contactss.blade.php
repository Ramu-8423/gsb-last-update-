@extends('admin.layouts.administrator')

@section('title', 'Contact List')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4>Contacts</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Feedback</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->name }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->mobile }}</td>
                    <td style="min-width:300px;">
                        <!-- Eye button -->
                        <button class="btn btn-sm btn-outline-primary toggle-feedback" type="button" title="Show Feedback">
                            👁️
                        </button>

                        <!-- Hidden textarea -->
                        <textarea class="form-control mt-2 feedback-textarea" rows="8" readonly style="display:none;">{{ $contact->feedback }}</textarea>
                    </td>
                    <td>{{ $contact->created_at }}</td>
                    <td>
                        <form action="{{ route('admin.contacts.delete', $contact->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this contact?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No contacts found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.toggle-feedback');

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            const td = button.closest('td');
            const textarea = td.querySelector('.feedback-textarea');

            if(textarea.style.display === 'none' || textarea.style.display === '') {
                textarea.style.display = 'block';
                button.title = 'Hide Feedback';
            } else {
                textarea.style.display = 'none';
                button.title = 'Show Feedback';
            }
        });
    });
});
</script>
@endsection


