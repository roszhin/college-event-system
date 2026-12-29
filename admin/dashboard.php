<?php
require_once '../../includes/config.php';
check_auth('admin');

// Get stats
$events_count = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$students_count = $pdo->query("SELECT COUNT(*) FROM Users WHERE role = 'student'")->fetchColumn();
$participations_count = $pdo->query("SELECT COUNT(*) FROM event_participants")->fetchColumn();

// Recent events
$recent_events = $pdo->query("SELECT * FROM events ORDER BY date DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/animate.css">
</head>
<body>
    <div class="admin-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="content-header">
                <h1>Dashboard Overview</h1>
                <div class="user-info">
                    <span>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
                    <img src="../../assets/images/user-avatar.png" alt="User">
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card animated fadeIn delay-1">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $events_count ?></h3>
                        <p>Total Events</p>
                    </div>
                </div>
                
                <div class="stat-card animated fadeIn delay-2">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $students_count ?></h3>
                        <p>Registered Students</p>
                    </div>
                </div>
                
                <div class="stat-card animated fadeIn delay-3">
                    <div class="stat-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $participations_count ?></h3>
                        <p>Total Participations</p>
                    </div>
                </div>
            </div>
            
            <div class="recent-events animated fadeInUp">
                <h2>Recent Events</h2>
                <div class="events-list">
                    <?php foreach($recent_events as $event): ?>
                    <div class="event-card">
                        <div class="event-date">
                            <span class="day"><?= date('d', strtotime($event['date'])) ?></span>
                            <span class="month"><?= date('M', strtotime($event['date'])) ?></span>
                        </div>
                        <div class="event-details">
                            <h3><?= htmlspecialchars($event['title']) ?></h3>
                            <p><?= htmlspecialchars($event['location']) ?></p>
                            <div class="event-actions">
                                <a href="/admin/events/view.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-primary">View</a>
                                <a href="/admin/events/manage.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-secondary">Manage</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-right">
                    <a href="/admin/events/create.php" class="btn btn-primary">Create New Event</a>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../../assets/js/main.js"></script>
</body>
</html>