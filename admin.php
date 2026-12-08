<?php
require_once __DIR__ . '/includes/auth.php';
requireAdmin();
require_once __DIR__ . '/includes/db.php';

$feedback = '';
$allowedStatuses = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
$allowedRoles = ['client', 'admin'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_booking_status') {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $status = $_POST['status'] ?? 'Pending';
        if (in_array($status, $allowedStatuses, true)) {
            $stmt = $pdo->prepare('UPDATE bookings SET status = ? WHERE id = ?');
            $stmt->execute([$status, $bookingId]);
            $feedback = 'Booking status updated.';
        }
    } elseif ($action === 'delete_booking') {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
        $stmt->execute([$bookingId]);
        $feedback = 'Booking deleted.';
    } elseif ($action === 'delete_message') {
        $messageId = (int)($_POST['message_id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = ?');
        $stmt->execute([$messageId]);
        $feedback = 'Contact message deleted.';
    } elseif ($action === 'update_user_role') {
        $targetUserId = (int)($_POST['user_id'] ?? 0);
        $newRole = $_POST['role'] ?? 'client';
        if ($targetUserId !== (int)$_SESSION['user_id'] && in_array($newRole, $allowedRoles, true)) {
            $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
            $stmt->execute([$newRole, $targetUserId]);
            $feedback = 'User role updated.';
        }
    }
}

$bookings = $pdo->query(
    'SELECT b.*, u.full_name, u.email
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     ORDER BY b.booking_date ASC, b.booking_time ASC'
)->fetchAll();

$messages = $pdo->query(
    'SELECT * FROM contact_messages ORDER BY created_at DESC'
)->fetchAll();

$users = $pdo->query(
    'SELECT id, full_name, email, role, created_at FROM users ORDER BY id ASC'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section>
    <div class="section-header">
      <span class="eyebrow">Studio Management</span>
      <h2>Awe London Admin Dashboard</h2>
      <p>Manage all client appointments, respond to studio messages, and control user roles.</p>
    </div>

    <?php if ($feedback): ?>
      <div class="alert-success"><?= e($feedback) ?></div>
    <?php endif; ?>

    <!-- All Client Bookings -->
    <h3 style="font-size: 1.9rem; margin-bottom: 1rem;">All Studio Bookings (<?= count($bookings) ?>)</h3>
    <?php if (empty($bookings)): ?>
      <p class="muted-text" style="margin-bottom: 2.5rem;">No bookings have been placed yet.</p>
    <?php else: ?>
      <div class="menu-grid" style="margin-bottom: 3rem;">
        <?php foreach ($bookings as $b): ?>
          <article class="service-card">
            <div>
              <div class="service-top">
                <h4 class="service-title"><?= e($b['full_name']) ?></h4>
                <span class="service-price">&pound;<?= number_format((float)$b['total_price'], 2) ?></span>
              </div>
              <div class="service-meta"><?= e($b['studio']) ?> &bull; <?= e($b['booking_date']) ?> at <?= e($b['booking_time']) ?></div>
              <p class="service-desc"><?= e($b['treatments']) ?> (<?= e($b['artist_tier']) ?>)</p>
              <p class="muted-text" style="font-size: 0.8rem; margin-top: 0.4rem;">Client: <?= e($b['email']) ?></p>
            </div>
            <div style="display: grid; gap: 0.6rem; border-top: 1px solid var(--bg-blush); padding-top: 0.9rem;">
              <form method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                <input type="hidden" name="action" value="update_booking_status" />
                <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>" />
                <select name="status" style="padding: 0.4rem; border: 1px solid var(--border-soft); border-radius: 6px; flex: 1;">
                  <?php foreach ($allowedStatuses as $st): ?>
                    <option value="<?= $st ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-add">Update Status</button>
              </form>
              <form method="POST" onsubmit="return confirm('Delete this booking permanently?');">
                <input type="hidden" name="action" value="delete_booking" />
                <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>" />
                <button type="submit" class="remove-btn">Delete Booking</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Contact Messages -->
    <h3 style="font-size: 1.9rem; margin-bottom: 1rem;">Client Inquiries (<?= count($messages) ?>)</h3>
    <?php if (empty($messages)): ?>
      <p class="muted-text" style="margin-bottom: 2.5rem;">No contact messages received yet.</p>
    <?php else: ?>
      <div class="menu-grid" style="margin-bottom: 3rem;">
        <?php foreach ($messages as $m): ?>
          <article class="service-card">
            <div>
              <div class="service-top">
                <h4 class="service-title"><?= e($m['subject']) ?></h4>
              </div>
              <div class="service-meta">From <?= e($m['sender_name']) ?> (<?= e($m['sender_email']) ?>)</div>
              <p class="service-desc"><?= nl2br(e($m['message'])) ?></p>
            </div>
            <div class="service-actions">
              <span class="muted-text" style="font-size: 0.78rem;"><?= e($m['created_at']) ?></span>
              <form method="POST" onsubmit="return confirm('Delete this message?');">
                <input type="hidden" name="action" value="delete_message" />
                <input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>" />
                <button type="submit" class="remove-btn">Delete</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Registered Users -->
    <h3 style="font-size: 1.9rem; margin-bottom: 1rem;">Registered Users (<?= count($users) ?>)</h3>
    <div class="menu-grid">
      <?php foreach ($users as $u): ?>
        <article class="service-card">
          <div>
            <div class="service-top">
              <h4 class="service-title"><?= e($u['full_name']) ?></h4>
              <span class="service-meta"><?= e($u['role']) ?></span>
            </div>
            <p class="service-desc"><?= e($u['email']) ?></p>
          </div>
          <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
            <form method="POST" style="display: flex; gap: 0.5rem; border-top: 1px solid var(--bg-blush); padding-top: 0.9rem;">
              <input type="hidden" name="action" value="update_user_role" />
              <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>" />
              <select name="role" style="padding: 0.4rem; border: 1px solid var(--border-soft); border-radius: 6px; flex: 1;">
                <option value="client" <?= $u['role'] === 'client' ? 'selected' : '' ?>>client</option>
                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
              </select>
              <button type="submit" class="btn-add">Save Role</button>
            </form>
          <?php else: ?>
            <span class="muted-text" style="font-size: 0.8rem;">Current active admin session</span>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>