<div class="mb-3 row">
    <label for="student_id" class="col-md-4 col-form-label text-md-end text-start">Student ID</label>
    <div class="col-md-6">
        <input type="text" class="form-control @error('student_id') is-invalid @enderror" id="student_id" name="student_id" value="{{ old('student_id', $student->student_id ?? '') }}">
        @error('student_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="mb-3 row">
    <label for="full_name" class="col-md-4 col-form-label text-md-end text-start">Full Name</label>
    <div class="col-md-6">
        <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', $student->full_name ?? '') }}">
        @error('full_name')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="mb-3 row">
    <label for="course" class="col-md-4 col-form-label text-md-end text-start">Course</label>
    <div class="col-md-6">
        <input type="text" class="form-control @error('course') is-invalid @enderror" id="course" name="course" value="{{ old('course', $student->course ?? '') }}">
        @error('course')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="mb-3 row">
    <label for="year_level" class="col-md-4 col-form-label text-md-end text-start">Year Level</label>
    <div class="col-md-6">
        <select class="form-select @error('year_level') is-invalid @enderror" id="year_level" name="year_level">
            <option value="">Select year level</option>
            @for ($year = 1; $year <= 6; $year++)
                <option value="{{ $year }}" @selected((string) old('year_level', $student->year_level ?? '') === (string) $year)>
                    {{ $year }}
                </option>
            @endfor
        </select>
        @error('year_level')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="mb-3 row">
    <label for="email_address" class="col-md-4 col-form-label text-md-end text-start">Email Address</label>
    <div class="col-md-6">
        <input type="email" class="form-control @error('email_address') is-invalid @enderror" id="email_address" name="email_address" value="{{ old('email_address', $student->email_address ?? '') }}">
        @error('email_address')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
