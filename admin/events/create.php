<?php
require_once '../../../includes/config.php';
check_auth('admin');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $location = $_POST['location'];
    $max_participants = $_POST['max_participants'] ?: null;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO events (title, description, date, location, max_participants, created_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $title, 
            $description, 
            $date, 
            $location, 
            $max_participants, 
            $_SESSION['user_id']
        ]);
        
        header("Location: /admin/events/manage.php?id=".$pdo->lastInsertId());
        exit();
    } catch(PDOException $e) {
        $error = "Error creating event: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Event</title>
    <link rel="stylesheet" href="../../../assets/css/style.css">
    <link rel="stylesheet" href="../../../assets/css/animate.css">
</head>
<body>
    <div class="admin-container">
        <?php include '../../includes/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="content-header">
                <h1>Create New Event</h1>
                <a href="/admin/events/" class="btn btn-secondary">Back to Events</a>
            </div>
            
            <?php if(isset($error)): ?>
            <div class="error-message animated shake"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" class="event-form animated fadeIn">
                <div class="form-group">
                    <label for="title">Event Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Date & Time</label>
                        <input type="datetime-local" id="date" name="date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="max_participants">Max Participants (leave blank for unlimited)</label>
                    <input type="number" id="max_participants" name="max_participants" min="1">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Event</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </main>
    </div>
    
    <script src="../../../assets/js/main.js"></script>
</body>
</html>