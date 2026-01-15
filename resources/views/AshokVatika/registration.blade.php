<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Development Training Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #f8f9fa;
    }

    .form-container {
        background-color: #e9f5ff;
        border: 1px solid #007bff;
        border-radius: 5px;
        padding: 0;
        max-width: 900px;
        margin: 20px auto;
        box-shadow: 0 0 10px rgba(0, 0, 255, 0.1);
    }

    .form-header {
        background-color: rgb(0, 0, 0);
        color: white;
        padding: 15px 20px;
        border-radius: 5px 5px 0 0;
    }

    .form-header h2 {
        margin: 0;
        font-weight: bold;
    }

    .form-body {
        padding: 20px;
    }

    .form-footer {
        background-color: #f1f9ff;
        padding: 15px 20px;
        border-radius: 0 0 5px 5px;
        text-align: right;
    }

    .form-label {
        font-weight: bold;
        color: #007bff;
    }

    .form-control-sm {
        border-radius: 3px;
        border: 1px solid #ced4da;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .qr-section {
        text-align: center;
        margin: 20px 0;
        display: none;
    }

    .qr-section img {
        max-width: 200px;
        margin-bottom: 10px;
    }

    .text-danger {
        color: #dc3545 !important;
        font-weight: bold;
    }

    .step-indicator {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .step {
        padding: 8px 15px;
        background-color: #dee2e6;
        border-radius: 2px;
        font-weight: bold;
        flex: 1;
        text-align: center;
        max-width: 150px;
        margin: 0 15px;
    }

    .step.active {
        background-color: #007bff;
        color: white;
    }

    .step.completed {
        background-color: #28a745;
        color: white;
    }

    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
    }

    .file-upload-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875em;
    }
    </style>
</head>

<body>
    <div class="container">
   @if (session('success'))
    <div class="alert alert-success"><b>{{ session('success') }}</b></div>

    <script>
        setTimeout(function() {
            window.location.href = "https://gsbsevasamiti.com";
        }, 2000); // 2000 milliseconds = 2 seconds
    </script>
   @endif
        <div class="form-container">
            <!-- Form Header -->
            <div class="form-header">
                <h2>Skill Development Training Form</h2>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator mt-3">
                <div class="step active" id="step1-indicator">1. Personal Info</div>
                <div class="step" id="step2-indicator">2. Documents</div>
                <div class="step" id="step3-indicator">3. Payment</div>
            </div>

            <!-- Form Start -->
            <form id="trainingForm" action="{{ route('skill_form_submit') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <!-- Step 1: Personal Information -->
                <div class="form-step active" id="step1">
                    <div class="form-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control form-control-sm" name="name" required />
                            <div class="invalid-feedback">Please provide your full name</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email ID</label>
                            <input type="email" class="form-control form-control-sm" name="email" required />
                            <div class="invalid-feedback">Please provide a valid email</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" class="form-control form-control-sm" name="mobile" required />
                            <div class="invalid-feedback">Please provide your mobile number</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Father's/Husband's Name</label>
                            <input type="text" class="form-control form-control-sm" name="father_name" required />
                            <div class="invalid-feedback">This field is required</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mother's Name</label>
                            <input type="text" class="form-control form-control-sm" name="mother_name" required />
                            <div class="invalid-feedback">This field is required</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control form-control-sm" name="address" required />
                            <div class="invalid-feedback">Please provide your address</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Skill Type</label>
                            <select class="form-select form-control-sm" name="skill_type" required>
                                <option value="">Select Skill</option>
                                @foreach($skills as $skill)
                                <option value="{{ $skill['skill'] }}">{{ $skill['skill'] }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please select a skill type</div>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="button" class="btn btn-primary btn-sm" onclick="nextStep(1)">Next</button>
                    </div>
                </div>

                <!-- Step 2: Document Uploads -->
                <div class="form-step" id="step2">
                    <div class="form-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Signature</label>
                            <input type="file" class="form-control form-control-sm" name="signature" required />
                            <div class="invalid-feedback">Please upload your signature</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Photo</label>
                            <input type="file" class="form-control form-control-sm" name="photo" required />
                            <div class="invalid-feedback">Please upload your photo</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Aadhaar Card</label>
                            <input type="file" class="form-control form-control-sm" name="aadhaar_card" required />
                            <div class="invalid-feedback">Please upload Aadhaar card</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Caste Certificate</label>
                            <input type="file" class="form-control form-control-sm" name="caste_certificate" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Domicile Certificate</label>
                            <input type="file" class="form-control form-control-sm" name="domicile_certificate" />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Passbook</label>
                            <input type="file" class="form-control form-control-sm" name="passbook" />
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="prevStep(2)">Previous</button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="nextStep(2)">Next</button>
                    </div>
                </div>

                <!-- Step 3: Payment -->
                <div class="form-step" id="step3">
                    <div class="form-body">
                        <div class="qr-section" id="qr-section">
                            <img src="{{ asset('adminQR/admin.jpg') }}" alt="QR Code" class="img-fluid">
                            <p class="text-danger">Scan & Pay via QR Code</p> <p class="text-danger">Fee ₹ 50 </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Screenshot</label>
                            <input type="file" class="form-control form-control-sm" name="payment_screenshot"
                                 />
                            <div class="invalid-feedback">Please upload payment screenshot</div>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="prevStep(3)">Previous</button>
                        <button type="submit" class="btn btn-success btn-sm">Submit</button>
                    </div>
                </div>
            </form>

            <!-- Success Message (hidden by default) -->
            <div id="success-message" class="text-center p-4" style="display: none;">
                <h3 class="text-success">Form Submitted Successfully!</h3>
                <div class="qr-section">
                    <img src="{{ asset('adminQR/admin.jpg') }}" alt="QR Code" class="img-fluid">
                    <p class="text-danger">Please complete your payment and upload the screenshot</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    let currentStep = 1;
    const totalSteps = 3;

    function nextStep(step) {
        if (validateStep(step)) {
            document.getElementById(`step${step}`).classList.remove('active');
            document.getElementById(`step${step+1}`).classList.add('active');
            document.getElementById(`step${step}-indicator`).classList.remove('active');
            document.getElementById(`step${step}-indicator`).classList.add('completed');
            document.getElementById(`step${step+1}-indicator`).classList.add('active');
            currentStep = step + 1;

            // Show QR code when reaching step 3
            if (step + 1 === 3) {
                document.getElementById('qr-section').style.display = 'block';
            }
        }
    }

    function prevStep(step) {
        document.getElementById(`step${step}`).classList.remove('active');
        document.getElementById(`step${step-1}`).classList.add('active');
        document.getElementById(`step${step}-indicator`).classList.remove('active');
        document.getElementById(`step${step-1}-indicator`).classList.add('active');
        document.getElementById(`step${step-1}-indicator`).classList.remove('completed');
        currentStep = step - 1;
    }

    function validateStep(step) {
        let isValid = true;
        const inputs = document.querySelectorAll(`#step${step} [required]`);

        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('is-invalid');
                input.nextElementSibling.style.display = 'block';
                isValid = false;

                // For file inputs, we need to check files instead of value
                if (input.type === 'file') {
                    if (input.files.length === 0) {
                        input.classList.add('is-invalid');
                        input.nextElementSibling.style.display = 'block';
                        isValid = false;
                    } else {
                        input.classList.remove('is-invalid');
                        input.nextElementSibling.style.display = 'none';
                    }
                }
            } else {
                input.classList.remove('is-invalid');
                input.nextElementSibling.style.display = 'none';
            }
        });

        return isValid;
    }

    // Handle form submission
    document.getElementById('trainingForm').addEventListener('submit', function(e) {
        // Validate all steps before submission
        let allValid = true;
        for (let step = 1; step <= totalSteps; step++) {
            if (!validateStep(step)) {
                allValid = false;
                // Show the step with errors
                document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
                document.getElementById(`step${step}`).classList.add('active');
                // Update step indicators
                document.querySelectorAll('.step').forEach(el => {
                    el.classList.remove('active', 'completed');
                });
                for (let i = 1; i < step; i++) {
                    document.getElementById(`step${i}-indicator`).classList.add('completed');
                }
                document.getElementById(`step${step}-indicator`).classList.add('active');
                currentStep = step;
                break;
            }
        }

        if (!allValid) {
            e.preventDefault();
            return;
        }

        // If you want to show success message without page reload, use AJAX:
        /*
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch(this.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })
        .then(response => {
          if (!response.ok) throw new Error('Network response was not ok');
          return response.json();
        })
        .then(data => {
          if (data.success) {
            document.getElementById('trainingForm').style.display = 'none';
            document.getElementById('success-message').style.display = 'block';
          } else {
            alert('Error: ' + (data.message || 'Form submission failed'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error submitting form. Please try again.');
        });
        */
    });

    // Initialize - hide all invalid feedback messages initially
    document.querySelectorAll('.invalid-feedback').forEach(el => {
        el.style.display = 'none';
    });
    </script>
</body>

</html>