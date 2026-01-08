<?php
require_once 'config/config.php';

if (!isset($_SESSION['user'])) {
    header('Location: auth.php');
    exit;
}

$pageTitle = 'ISC Membership Application';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-gradient text-white rounded-top-4 py-4" style="background: var(--gradient-1);">
                    <h2 class="mb-0 fw-bold"><i class="fas fa-id-card me-2"></i>ISC Membership Application</h2>
                    <p class="mb-0 mt-2 opacity-75">Apply for ISC membership to get exclusive discounts on ISC merchandise!</p>
                </div>
                <div class="card-body p-5">
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Benefits of ISC Membership:</strong>
                        <ul class="mb-0 mt-2">
                            <li>10% discount on all ISC merchandise</li>
                            <li>Exclusive access to ISC events</li>
                            <li>Priority support</li>
                        </ul>
                    </div>

                    <form id="iscApplicationForm" class="needs-validation" novalidate>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Student ID</label>
                                <input type="text" name="student_id" class="form-control" placeholder="Optional">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" placeholder="Optional">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Course</label>
                                <input type="text" name="course" class="form-control" placeholder="e.g. BS Computer Science">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Year Level</label>
                                <select name="year_level" class="form-select">
                                    <option value="">Select Year Level</option>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
                                    <option value="Graduate">Graduate</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Why do you want to join ISC? <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="4" 
                                      placeholder="Tell us about your interest in joining ISC..." required></textarea>
                        </div>

                        <div id="applicationStatus" class="alert d-none mb-3"></div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold">
                            <i class="fas fa-paper-plane me-2"></i>Submit Application
                        </button>
                    </form>

                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="fw-bold mb-2"><i class="fas fa-clock me-2"></i>What happens next?</h6>
                        <ol class="mb-0 small">
                            <li>Your application will be reviewed by ISC officers</li>
                            <li>You may be contacted for an interview</li>
                            <li>You'll receive an email notification once your application is processed</li>
                            <li>Upon approval, you'll automatically receive ISC member discounts</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
document.getElementById('iscApplicationForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const statusDiv = document.getElementById('applicationStatus');

    if (!this.checkValidity()) {
        this.classList.add('was-validated');
        statusDiv.className = 'alert alert-danger';
        statusDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Please fill in all required fields.';
        statusDiv.classList.remove('d-none');
        return;
    }

    const requiredNames = ['full_name', 'email', 'reason'];
    for (const name of requiredNames) {
        const field = this.querySelector('[name="' + name + '"]');
        if (!field || !field.value.trim()) {
            statusDiv.className = 'alert alert-danger';
            statusDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Please fill in all required fields.';
            statusDiv.classList.remove('d-none');
            return;
        }
    }

    const formData = new FormData(this);

    fetch('api/isc.php?action=submit_application', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            statusDiv.className = 'alert alert-success';
            statusDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + data.message;
            statusDiv.classList.remove('d-none');
            this.reset();
            this.classList.remove('was-validated');
        } else {
            statusDiv.className = 'alert alert-danger';
            statusDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>' + data.message;
            statusDiv.classList.remove('d-none');
        }
    });
});
</script>
