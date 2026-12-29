<?php
require_once '../../includes/config.php';
check_auth('student');

// Get student's upcoming events
$upcoming_events = $pdo->prepare("
    SELECT e.* FROM events e
    JOIN event_participants ep ON e.id = ep.event_id
    WHERE ep.user_id = ? AND e.date >= NOW()
    ORDER BY e.date ASC
    LIMIT 5
")->execute([$_SESSION['user_id']])->fetchAll();

// Get all events count
$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animate.css">
</head>
<body>
    <div class="student-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="student-content">
            <div class="content-header">
                <h1>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h1>
                <div class="user-info">
                    <span><?= htmlspecialchars($_SESSION['email']) ?></span>
                    <img src="../../assets/images/user-avatar.png" alt="User">
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card animated fadeIn delay-1">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= count($upcoming_events) ?></h3>
                        <p>Your Upcoming Events</p>
                    </div>
                </div>
                
                <div class="stat-card animated fadeIn delay-2">
                    <div class="stat-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $total_events ?></h3>
                        <p>Total Available Events</p>
                    </div>
                </div>
            </div>
            
            <?php if(!empty($upcoming_events)): ?>
            <div class="upcoming-events animated fadeInUp">
                <h2>Your Upcoming Events</h2>
                <div class="events-list">
                    <?php foreach($upcoming_events as $event): ?>
                    <div class="event-card">
                        <div class="event-date">
                            <span class="day"><?= date('d', strtotime($event['date'])) ?></span>
                            <span class="month"><?= date('M', strtotime($event['date'])) ?></span>
                        </div>
                        <div class="event-details">
                            <h3><?= htmlspecialchars($event['title']) ?></h3>
                            <p><?= htmlspecialchars($event['location']) ?></p>
                            <p class="event-time"><?= date('h:i A', strtotime($event['date'])) ?></p>
                            <div class="event-actions">
                                <a href="/student/events.php" class="btn btn-sm btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="no-events animated fadeIn">
                <p>You don't have any upcoming events. <a href="/student/events.php">Browse events</a> to participate.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script src="../../assets/js/main.js"></script>
</body>
</html>