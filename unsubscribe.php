<?php
/**
 * Unsubscribe from Newsletter
 * Digitally Vocal
 */

// Set page variables first
$pageTitle = "Unsubscribe from Newsletter - Digitally Vocal";
$pageDescription = "Unsubscribe from our newsletter mailing list. We're sorry to see you go.";
$pageKeywords = "unsubscribe, newsletter, email preferences";
$canonicalURL = "https://digitallyvocal.com/unsubscribe.php";
$ogType = "website";
$ogImage = "https://digitallyvocal.com/assets/img/og-image.jpg";

define('DIGITALLY_VOCAL_APP', true);
require_once 'includes/db.php';
require_once 'config/api-config.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $message = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id, is_active FROM newsletter_subscribers WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                $sub_id = 0;
                $is_active = 0;
                $stmt->bind_result($sub_id, $is_active);
                $stmt->fetch();
                $stmt->close();
                
                if ($is_active) {
                    // Unsubscribe
                    $updateStmt = $conn->prepare("UPDATE newsletter_subscribers SET is_active = 0, unsubscribed_at = NOW() WHERE email = ?");
                    if ($updateStmt) {
                        $updateStmt->bind_param('s', $email);
                        if ($updateStmt->execute()) {
                            // ✅ Remove from Brevo mailing list
                            $brevoResult = removeFromBrevo($email);
                            
                            if (!$brevoResult['success']) {
                                error_log("Brevo removal failed for {$email}: " . $brevoResult['message']);
                                // Continue anyway - we still unsubscribed from database
                            }
                            
                            $message = 'You have been successfully unsubscribed from our newsletter.';
                            $success = true;
                        } else {
                            $message = 'An error occurred. Please try again later.';
                            error_log("Unsubscribe error: " . $updateStmt->error);
                        }
                        $updateStmt->close();
                    } else {
                        $message = 'An error occurred. Please try again later.';
                        error_log("Prepare statement error: " . $conn->error);
                    }
                } else {
                    $message = 'This email is already unsubscribed.';
                    $success = true;
                }
            } else {
                $message = 'This email address is not in our subscriber list.';
            }
        } else {
            $message = 'An error occurred. Please try again later.';
            error_log("Prepare statement error: " . $conn->error);
        }
    }
}

require_once 'includes/head.php';
require_once 'includes/header.php';
?>

<!-- Page Header Start -->
<!--<div class="container-fluid page-header py-5">-->
<!--    <div class="container text-center py-5">-->
<!--        <h1 class="display-2 text-white mb-4 animated slideInDown">Unsubscribe</h1>-->
<!--    </div>-->
<!--</div>-->
<!-- Page Header End -->

<!-- Unsubscribe Section Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <?php if ($success): ?>
                            <div class="text-center">
                                <i class="fas fa-check-circle text-success" style="font-size: 60px;"></i>
                                <h3 class="mt-4">Unsubscribed Successfully</h3>
                                <p class="text-muted"><?php echo $message; ?></p>
                                <p>We're sorry to see you go. You will no longer receive newsletters from us.</p>
                                <a href="/" class="btn btn-primary mt-3">Back to Homepage</a>
                            </div>
                        <?php else: ?>
                            <h3 class="text-center mb-4">Unsubscribe from Newsletter</h3>
                            <p class="text-center text-muted mb-4">
                                We're sorry to see you go! Enter your email address below to unsubscribe from our newsletter.
                            </p>

                            <?php if (!empty($message)): ?>
                                <div class="alert alert-danger">
                                    <?php echo $message; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="email" class="form-control" 
                                        placeholder="Enter your email" required>
                                </div>

                                <button type="submit" class="btn btn-danger btn-block">
                                    Unsubscribe
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="text-muted">
                                    Changed your mind? <a href="/">Stay subscribed</a>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Unsubscribe Section End -->

<?php
require_once 'includes/footer.php';
$conn->close();
?>
