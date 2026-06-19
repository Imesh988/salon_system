<?php
// ============================================
// FILE: admin/manage-messages.php
// ============================================
// Manage Messages
// ============================================

require_once '../config/db.php';

// if (!isAdminLoggedIn()) {
//     redirect('login.php');
// }

$page_title = 'Manage Messages';

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Message deleted.';
    redirect('manage-messages.php');
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold">All Messages</h5>
        <span class="badge bg-primary"><?php echo count($messages); ?> total</span>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success rounded-3"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>From</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $idx => $msg): ?>
                <tr>
                    <td><?php echo $idx + 1; ?></td>
                    <td><strong><?php echo $msg['name']; ?></strong></td>
                    <td><?php echo $msg['email']; ?></td>
                    <td><?php echo $msg['subject']; ?></td>
                    <td><?php echo substr($msg['comment'], 0, 50); ?>...</td>
                    <td><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" 
                                onclick="viewMessage(<?php echo $msg['id']; ?>, '<?php echo addslashes($msg['name']); ?>', '<?php echo addslashes($msg['email']); ?>', '<?php echo addslashes($msg['subject']); ?>', '<?php echo addslashes($msg['comment']); ?>')">
                            <i class="fas fa-eye"></i>
                        </button>
                        <a href="manage-messages.php?delete=<?php echo $msg['id']; ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this message?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Message View Modal -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Message Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>From:</strong> <span id="msgName"></span></p>
                <p><strong>Email:</strong> <span id="msgEmail"></span></p>
                <p><strong>Subject:</strong> <span id="msgSubject"></span></p>
                <hr>
                <p><strong>Message:</strong></p>
                <p id="msgComment" class="bg-light p-3 rounded-3"></p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(id, name, email, subject, comment) {
    document.getElementById('msgName').textContent = name;
    document.getElementById('msgEmail').textContent = email;
    document.getElementById('msgSubject').textContent = subject;
    document.getElementById('msgComment').textContent = comment;
    $('#messageModal').modal('show');
}
</script>

<?php include 'includes/admin-footer.php'; ?>