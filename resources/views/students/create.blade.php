@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">Add New Student</div>
        <div class="card-body p-4">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Student ID</label>
                        <input type="text" name="student_id" class="form-control" value="{{ old('student_id') }}">
                        @error('student_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
                        @error('full_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                   <div class="col-md-6 mb-3">
    <label class="form-label">Course</label>
    <select name="course" class="form-control">
        <option value="">-- Select Course --</option>
        <option value="BSA" {{ old('course') == 'BSA' ? 'selected' : '' }}>BSA</option>
        <option value="BSFi" {{ old('course') == 'BSFi' ? 'selected' : '' }}>BSFi</option>
        <option value="BSMB" {{ old('course') == 'BSMB' ? 'selected' : '' }}>BSMB</option>
        <option value="BSIT" {{ old('course') == 'BSIT' ? 'selected' : '' }}>BSIT</option>
    </select>
    @error('course') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">Year Level</label>
    <select name="year_level" class="form-control">
        <option value="">-- Select Year Level --</option>
        <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
        <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
        <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
        <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
    </select>
    @error('year_level') <small class="text-danger">{{ $message }}</small> @enderror
</div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-clover">Save Student</button>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection