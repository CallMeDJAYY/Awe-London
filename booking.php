<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$userId = (int)$_SESSION['user_id'];
$feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $studio = trim($_POST['studio'] ?? 'Soho Flagship');
        $artistTier = trim($_POST['artist_tier'] ?? 'Senior Nail Artist');
        $treatments = trim($_POST['treatments'] ?? 'Awe Signature Gel Manicure');
        $totalPrice = (float)($_POST['total_price'] ?? 42);
        $bookingDate = $_POST['booking_date'] ?? date('Y-m-d');
        $bookingTime = trim($_POST['booking_time'] ?? '10:00');

        if ($treatments === '') {
            $treatments = 'Awe Signature Gel Manicure';
        }
        if ($totalPrice <= 0) {
            $totalPrice = 42.00;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO bookings (user_id, studio, artist_tier, treatments, total_price, booking_date, booking_time)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $studio, $artistTier, $treatments, $totalPrice, $bookingDate, $bookingTime]);
        $feedback = 'Your studio appointment has been booked and saved to your account.';
    } elseif ($action === 'update') {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $newDate = $_POST['booking_date'] ?? '';
        $newTime = trim($_POST['booking_time'] ?? '');
        $stmt = $pdo->prepare('UPDATE bookings SET booking_date = ?, booking_time = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$newDate, $newTime, $bookingId, $userId]);
        $feedback = 'Appointment date and time updated.';
    } elseif ($action === 'delete') {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
        $stmt->execute([$bookingId, $userId]);
        $feedback = 'Appointment cancelled and removed.';
    }
}

$stmt = $pdo->prepare('SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date ASC, booking_time ASC');
$stmt->execute([$userId]);
$myBookings = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section id="booking">
    <?php if ($feedback): ?>
      <div class="alert-success" style="margin-bottom: 1.5rem;"><?= e($feedback) ?></div>
    <?php endif; ?>

    <div class="booking-wrapper">
      <div>
        <span class="eyebrow">Visit Us</span>
        <h2 style="font-size: 2.5rem; margin-bottom: 0.75rem;">Book Your Chair</h2>
        <p class="muted-text">Select your preferred London studio, date, and time. Any treatments in your estimator sync automatically.</p>

        <div class="branch-list">
          <div class="branch-item">
            <strong>Soho Flagship &mdash; Carnaby Quarter</strong>
            <span>18 Berwick Street, Soho, London W1F 0PU &bull; Mon&ndash;Sun 9am&ndash;8pm</span>
          </div>
          <div class="branch-item">
            <strong>Chelsea Studio &mdash; King's Road</strong>
            <span>142 King's Road, Chelsea, London SW3 4UU &bull; Tue&ndash;Sun 9:30am&ndash;7:30pm</span>
          </div>
          <div class="branch-item">
            <strong>Shoreditch Loft &mdash; Redchurch St</strong>
            <span>47 Redchurch Street, London E2 7DP &bull; Wed&ndash;Sun 10am&ndash;8pm</span>
          </div>
        </div>
      </div>

      <form class="booking-form" method="POST" id="phpBookingForm">
        <input type="hidden" name="action" value="create" />
        <input type="hidden" name="treatments" id="hiddenTreatments" value="" />
        <input type="hidden" name="total_price" id="hiddenTotalPrice" value="0" />

        <div class="booking-summary-box">
          <div>
            <strong id="formServiceSummary">Awe Signature Gel Manicure (Default)</strong>
            <div class="muted-text" style="font-size: 0.8rem;" id="formDurationSummary">Add more treatments from the menu anytime</div>
          </div>
          <strong style="font-size: 1.15rem; color: var(--accent-rose-dark);" id="formTotalPrice">&pound;42</strong>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="studioSelect">London Location</label>
            <select id="studioSelect" name="studio" required>
              <option value="Soho Flagship">Soho Flagship</option>
              <option value="Chelsea Studio">Chelsea Studio</option>
              <option value="Shoreditch Loft">Shoreditch Loft</option>
            </select>
          </div>
          <div class="form-group">
            <label for="artistSelect">Nail Artist Tier</label>
            <select id="artistSelect" name="artist_tier">
              <option value="Senior Nail Artist">Senior Nail Artist (Included)</option>
              <option value="Master Creative Director">Master Creative Director (+&pound;10)</option>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="dateInput">Preferred Date</label>
            <input type="date" id="dateInput" name="booking_date" required />
          </div>
          <div class="form-group">
            <label for="timeSelect">Preferred Time</label>
            <select id="timeSelect" name="booking_time" required>
              <option value="10:00">10:00 AM</option>
              <option value="11:30">11:30 AM</option>
              <option value="13:30">1:30 PM</option>
              <option value="15:00">3:00 PM</option>
              <option value="17:00">5:00 PM</option>
              <option value="18:30">6:30 PM</option>
            </select>
          </div>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; padding: 0.9rem;">Save Appointment to Account</button>
      </form>
    </div>

    <div style="margin-top: 3.5rem;">
      <h3 style="font-size: 2rem; margin-bottom: 1rem;">Your Scheduled Appointments</h3>
      <?php if (empty($myBookings)): ?>
        <p class="muted-text">You have no active bookings yet.</p>
      <?php else: ?>
        <div class="menu-grid">
          <?php foreach ($myBookings as $b): ?>
            <article class="service-card">
              <div>
                <div class="service-top">
                  <h4 class="service-title"><?= e($b['studio']) ?></h4>
                  <span class="service-price">&pound;<?= number_format((float)$b['total_price'], 2) ?></span>
                </div>
                <div class="service-meta"><?= e($b['booking_date']) ?> at <?= e($b['booking_time']) ?> &bull; <?= e($b['status']) ?></div>
                <p class="service-desc"><?= e($b['treatments']) ?> (<?= e($b['artist_tier']) ?>)</p>
              </div>
              <div style="display: grid; gap: 0.6rem; border-top: 1px solid var(--bg-blush); padding-top: 0.9rem;">
                <form method="POST" style="display: flex; gap: 0.4rem; flex-wrap: wrap;">
                  <input type="hidden" name="action" value="update" />
                  <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>" />
                  <input type="date" name="booking_date" value="<?= e($b['booking_date']) ?>" required style="padding: 0.35rem; border: 1px solid var(--border-soft); border-radius: 6px;" />
                  <input type="text" name="booking_time" value="<?= e($b['booking_time']) ?>" required style="width: 75px; padding: 0.35rem; border: 1px solid var(--border-soft); border-radius: 6px;" />
                  <button type="submit" class="btn-add">Reschedule</button>
                </form>
                <form method="POST" onsubmit="return confirm('Cancel this appointment?');">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>" />
                  <button type="submit" class="remove-btn">Cancel Appointment</button>
                </form>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
