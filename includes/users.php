<?php
session_start();
$page_title = "Users";
include('navbar.php');
include('header.php');
include(__DIR__ . '/dbcon.php');

// Attempt to fetch recent users
$rows = [];
$error = '';
if ($con instanceof mysqli) {
    $sql = "SELECT id, username, email, phone, COALESCE(email_verified_at, '') AS email_verified_at, created_at FROM user_table ORDER BY id DESC LIMIT 20";
    if ($res = $con->query($sql)) {
        while ($r = $res->fetch_assoc()) { $rows[] = $r; }
        $res->free();
    } else {
        $error = 'Query failed: ' . htmlspecialchars($con->error);
    }
} else {
    $error = 'DB connection not available.';
}
?>

<div class="py-5">
  <div class="container">
    <h5>Recent Users</h5>
    <?php if ($error): ?>
      <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Verified At</th>
            <th>Created</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="text-center">No users found.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $u): ?>
              <tr>
                <td><?php echo (int)$u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><?php echo htmlspecialchars($u['phone']); ?></td>
                <td><?php echo htmlspecialchars($u['email_verified_at']); ?></td>
                <td><?php echo htmlspecialchars($u['created_at'] ?? ''); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
  </div>

<?php include('footer.php');
