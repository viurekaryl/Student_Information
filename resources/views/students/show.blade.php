@extends('students.layouts')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span>Student Details</span>
                <a href="{{ route('students.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
            </div>
            <div class="card-body">
                <div class="mb-3 row">
                    <label class="col-md-4 col-form-label text-md-end text-start"><strong>Student ID:</strong></label>
                    <div class="col-md-6">
                        <p class="form-control-plaintext">{{ $student->student_id }}</p>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-md-4 col-form-label text-md-end text-start"><strong>Full Name:</strong></label>
                    <div class="col-md-6">
                        <p class="form-control-plaintext">{{ $student->full_name }}</p>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-md-4 col-form-label text-md-end text-start"><strong>Course:</strong></label>
                    <div class="col-md-6">
                        <p class="form-control-plaintext">{{ $student->course }}</p>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-md-4 col-form-label text-md-end text-start"><strong>Year Level:</strong></label>
                    <div class="col-md-6">
                        <p class="form-control-plaintext">{{ $student->year_level }}</p>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-md-4 col-form-label text-md-end text-start"><strong>Email Address:</strong></label>
                    <div class="col-md-6">
                        <p class="form-control-plaintext">{{ $student->email_address }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 offset-md-4">
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square"></i> Edit Student
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
