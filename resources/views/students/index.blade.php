@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="clover-badge">Student Records</div>
        <h2 class="page-title mb-0">Manage Students</h2>
    </div>

    <a href="{{ route('students.create') }}" class="btn btn-clover">
        + Add Student
    </a>
</div>

@if($students->count())

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Course</th>
                <th>Year Level</th>
                <th>Email</th>
                <th width="260">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->student_id }}</td>
                <td>{{ $student->full_name }}</td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->year_level }}</td>
                <td>{{ $student->email }}</td>
<td>
    <button type="button"
        class="btn btn-info btn-sm text-white"
        data-bs-toggle="modal"
        data-bs-target="#showStudentModal{{ $student->id }}">
        <i class="bi bi-eye-fill me-1"></i> View
    </button>

    <button type="button"
        class="btn btn-warning btn-sm text-white"
        data-bs-toggle="modal"
        data-bs-target="#editStudentModal{{ $student->id }}">
        <i class="bi bi-pencil-square me-1"></i> Edit
    </button>

    <form action="{{ route('students.destroy', $student) }}"
          method="POST"
          class="d-inline">
        @csrf
        @method('DELETE')

        <button type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Are you sure you want to delete this student?')">
            <i class="bi bi-trash-fill me-1"></i> Delete
        </button>
    </form>
</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Put modals OUTSIDE the table --}}
@foreach($students as $student)
    @include('students.partials.show-modal')
    @include('students.partials.edit-modal')
@endforeach

@else
<div class="alert alert-info text-center">
    No student records found.
</div>
@endif

@endsection