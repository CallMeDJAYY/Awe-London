<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['sender_name'] ?? '');
    $email = trim($_POST['sender_email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $error = 'Please complete all fields with a valid email address.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (user_id, sender_name, sender_email, subject, message)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([(int)$_SESSION['user_id'], $name, $email, $subject, $message]);
        $sent = true;
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section>
    <div class="section-header">
      <span class="eyebrow">Concierge &amp; Bridal Enquiries</span>
      <h2>Contact Awe London</h2>
      <p>Have a question about bespoke bridal nail sets, group bookings, or allergen-free HEMA-free gels? Send a message directly to our studio managers.</p>
    </div>

    <div class="booking-wrapper">
      <div>
        <h3 style="font-size: 1.9rem; margin-bottom: 0.75rem;">Direct Studio Details</h3>
        <p class="muted-text" style="margin-bottom: 1.25rem;">Our reception desk replies within 2 business hours across all three London locations.</p>
        <div class="branch-list">
          <div class="branch-item">
            <strong>Telephone &amp; WhatsApp</strong>
            <span>+44 (0) 20 7946 0821</span>
          </div>
          <div class="branch-item">
            <strong>Studio Concierge Email</strong>
            <span>hello@awelondon.co.uk</span>
          </div>
          <div class="branch-item">
            <strong>Press &amp; Editorial Collaborations</strong>
            <span>press@awelondon.co.uk</span>
          </div>
        </div>
      </div>

      <form method="POST" class="booking-form">
        <?php if ($sent): ?>
          <div class="alert-success">Thank you. Your message has been stored and sent to the Awe London studio team.</div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="form-row">
          <div class="form-group">
            <label for="senderName">Your Name</label>
            <input type="text" id="senderName" name="sender_name" value="<?= e($_SESSION['user_name'] ?? '') ?>" required />
          </div>
          <div class="form-group">
            <label for="senderEmail">Email Address</label>
            <input type="email" id="senderEmail" name="sender_email" placeholder="you@example.co.uk" required />
          </div>
        </div>

        <div class="form-group">
          <label for="subject">Subject</label>
          <select id="subject" name="subject">
            <option value="Bespoke Nail Art Quote">Bespoke Nail Art Quote</option>
            <option value="Bridal & Group Party Booking">Bridal &amp; Group Party Booking</option>
            <option value="Allergy & Product Inquiry">Allergy &amp; Product Inquiry</option>
            <option value="General Feedback">General Feedback</option>
          </select>
        </div>

        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required placeholder="Tell us about your desired nail shape, date, or questions..."></textarea>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%;">Send Message</button>
      </form>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
