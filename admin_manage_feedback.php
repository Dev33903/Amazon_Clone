<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("location: login.html");
    exit;
}
include 'php/database.php';

// Fetch all feedback
$feedback_result = $conn->query("
    SELECT f.id, u.username, p.name as product_name, f.feedback_text, f.reply_text
    FROM feedback f
    JOIN users u ON f.user_id = u.id
    JOIN products p ON f.product_id = p.id
    ORDER BY f.feedback_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Manage Feedback</h1>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Product</th>
                    <th>Feedback</th>
                    <th>Reply</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $feedback_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['feedback_text']; ?></td>
                    <td><?php echo $row['reply_text']; ?></td>
                    <td>
                        <?php if(empty($row['reply_text'])): ?>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#replyModal" data-feedback-id="<?php echo $row['id']; ?>">Reply</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </div>

    <!-- Reply Modal -->
    <div class="modal fade" id="replyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reply to Feedback</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="php/feedback_reply.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="feedback_id" id="feedback_id">
                        <div class="mb-3">
                            <label for="reply_text" class="form-label">Your Reply</label>
                            <textarea class="form-control" id="reply_text" name="reply_text" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var replyModal = document.getElementById('replyModal');
        replyModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var feedbackId = button.getAttribute('data-feedback-id');
            var modalInput = replyModal.querySelector('#feedback_id');
            modalInput.value = feedbackId;
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>