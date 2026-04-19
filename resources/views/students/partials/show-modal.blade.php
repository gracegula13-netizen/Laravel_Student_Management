<div class="modal fade" id="showStudentModal{{ $student->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

          
            <div class="modal-header text-white rounded-top-4"
                 style="background: linear-gradient(90deg, #1b5e20, #2e7d32);">
                <h5 class="modal-title fw-bold">
                    🍀 Student Details
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

           
            <div class="modal-body p-4">

                <div class="clover-badge mb-3">Student Profile</div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light">
                            <small class="text-success fw-semibold">Student ID</small>
                            <div class="fw-bold">{{ $student->student_id }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light">
                            <small class="text-success fw-semibold">Full Name</small>
                            <div class="fw-bold">{{ $student->full_name }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light">
                            <small class="text-success fw-semibold">Course</small>
                            <div class="fw-bold">{{ $student->course }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light">
                            <small class="text-success fw-semibold">Year Level</small>
                            <div class="fw-bold">{{ $student->year_level }}</div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="p-3 rounded-3 border bg-light">
                            <small class="text-success fw-semibold">Email Address</small>
                            <div class="fw-bold">{{ $student->email }}</div>
                        </div>
                    </div>

                </div>
            </div>

          
            <div class="modal-footer border-0 px-4 pb-4">
                <button class="btn btn-outline-clover" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>