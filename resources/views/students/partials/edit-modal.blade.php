<div class="modal fade" id="editStudentModal{{ $student->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            
            <div class="modal-header text-white rounded-top-4"
                 style="background: linear-gradient(90deg, #2e7d32, #43a047);">
                <h5 class="modal-title fw-bold">
                    🍀 Edit Student
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

         
            <div class="modal-body p-4">

                <div class="clover-badge mb-3">Update Information</div>

                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-success">
                                Student ID
                            </label>
                            <input type="text" name="student_id"
                                class="form-control"
                                value="{{ $student->student_id }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-success">
                                Full Name
                            </label>
                            <input type="text" name="full_name"
                                class="form-control"
                                value="{{ $student->full_name }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-success">
                                Course
                            </label>
                            <select name="course" class="form-select">
                                <option value="">-- Select Course --</option>
                                <option value="BSA" {{ $student->course == 'BSA' ? 'selected' : '' }}>BSA</option>
                                <option value="BSFi" {{ $student->course == 'BSFi' ? 'selected' : '' }}>BSFi</option>
                                <option value="BSMB" {{ $student->course == 'BSMB' ? 'selected' : '' }}>BSMB</option>
                                <option value="BSIT" {{ $student->course == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                            </select>
                        </div>

                      
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-success">
                                Year Level
                            </label>
                            <select name="year_level" class="form-select">
                                <option value="">-- Select Year Level --</option>
                                <option value="1st Year" {{ $student->year_level == '1st Year' ? 'selected' : '' }}>1st Year</option>
                                <option value="2nd Year" {{ $student->year_level == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                                <option value="3rd Year" {{ $student->year_level == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                                <option value="4th Year" {{ $student->year_level == '4th Year' ? 'selected' : '' }}>4th Year</option>
                            </select>
                        </div>

                     
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold text-success">
                                Email Address
                            </label>
                            <input type="email" name="email"
                                class="form-control"
                                value="{{ $student->email }}">
                        </div>

                    </div>

                  
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button"
                            class="btn btn-outline-clover"
                            data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
                            class="btn btn-clover">
                            🍀 Update Student
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>