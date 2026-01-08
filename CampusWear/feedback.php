<?php
require_once 'config/config.php';

$pageTitle = 'Feedback & Reports';
include 'includes/header.php';
include 'includes/navbar.php';

$message = "";
$messageType = "";

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message_text = $conn->real_escape_string($_POST['message']);
    $type = $conn->real_escape_string($_POST['type']);
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : NULL;
    
    $sql = "INSERT INTO feedback (user_id, name, email, subject, message, type, status) 
            VALUES (" . ($user_id ? $user_id : 'NULL') . ", '$name', '$email', '$subject', '$message_text', '$type', 'pending')";
    
    if ($conn->query($sql)) {
        $message = "Thank you! Your feedback has been submitted successfully.";
        $messageType = "success";
    } else {
        $message = "Error submitting feedback. Please try again.";
        $messageType = "danger";
    }
}

// Create feedback table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('feedback', 'report', 'suggestion', 'complaint') DEFAULT 'feedback',
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_type (type)
)");
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-white rounded-top-4 py-4" style="background: var(--primary-color);">
                    <h2 class="mb-0 fw-bold"><i class="fas fa-comments me-2"></i>Feedback & Reports</h2>
                    <p class="mb-0 mt-2 opacity-75">We value your input! Share your thoughts, report issues, or suggest improvements.</p>
                </div>
                <div class="card-body p-5">
                    <?php if($message): ?>
                        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" 
                                       value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : ''; ?>" 
                                       required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="feedback">General Feedback</option>
                                <option value="report">Report an Issue</option>
                                <option value="suggestion">Suggestion</option>
                                <option value="complaint">Complaint</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                            <input type="text" name="subject" class="form-control" placeholder="Brief description of your feedback" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="6" 
                                      placeholder="Please provide detailed information..." required></textarea>
                        </div>

                        <button type="submit" name="submit_feedback" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold">
                            <i class="fas fa-paper-plane me-2"></i>Submit Feedback
                        </button>
                    </form>
                </div>
            </div>

            <div class="card mt-4 shadow border-0 rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2" style="color: var(--primary-color);"></i>What happens next?</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Your feedback will be reviewed by our team</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>We'll respond via email if follow-up is needed</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Reports are prioritized and addressed promptly</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i>Your suggestions help us improve CampusWear</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<script>
(function() {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
