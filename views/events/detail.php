<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details - UEMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #ec4899;
        }

        body {
            background-color: #f5f5f5;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .event-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 50px 0;
            margin-bottom: 30px;
        }

        .event-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .event-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 25px;
        }

        .event-section-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f5f5f5;
        }

        .event-info-item {
            margin-bottom: 20px;
        }

        .event-info-label {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 0.95rem;
        }

        .event-info-value {
            color: #333;
            margin-top: 5px;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            color: white;
            padding: 12px 40px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
        }

        .btn-register:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .attendee-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .attendee-item {
            padding: 12px;
            border-bottom: 1px solid #f5f5f5;
            display: flex;
            align-items: center;
        }

        .attendee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 12px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/my-php-app/"><i class="bi bi-calendar-event"></i> UEMS</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/my-php-app/events">Events</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link" href="/my-php-app/dashboard">Dashboard</a>
                    <a class="nav-link" href="/my-php-app/logout">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="/my-php-app/login">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Event Header -->
    <div class="event-header">
        <div class="container">
            <div class="event-badge"><?php echo $event['category_name'] ?? 'General'; ?></div>
            <h1><?php echo htmlspecialchars($event['title']); ?></h1>
            <p class="mb-0 opacity-75">Organized by <?php echo $event['organizer_name']; ?></p>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Alerts -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['errors'])): ?>
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Description -->
                <div class="event-card">
                    <h4 class="event-section-title"><i class="bi bi-file-text"></i> About This Event</h4>
                    <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                </div>

                <!-- Event Details -->
                <div class="event-card">
                    <h4 class="event-section-title"><i class="bi bi-info-circle"></i> Event Details</h4>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="event-info-item">
                                <div class="event-info-label"><i class="bi bi-calendar3"></i> Start Date & Time</div>
                                <div class="event-info-value">
                                    <?php echo date('M d, Y H:i', strtotime($event['start_date'])); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="event-info-item">
                                <div class="event-info-label"><i class="bi bi-calendar3"></i> End Date & Time</div>
                                <div class="event-info-value">
                                    <?php echo date('M d, Y H:i', strtotime($event['end_date'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="event-info-item">
                                <div class="event-info-label"><i class="bi bi-geo-alt"></i> Venue</div>
                                <div class="event-info-value">
                                    <?php echo $event['venue_name'] ?? 'TBA'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="event-info-item">
                                <div class="event-info-label"><i class="bi bi-people"></i> Capacity</div>
                                <div class="event-info-value">
                                    <?php echo $event['capacity']; ?> Participants
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="event-info-item">
                        <div class="event-info-label"><i class="bi bi-check-circle"></i> Status</div>
                        <div class="event-info-value">
                            <span class="badge bg-success"><?php echo ucfirst(str_replace('_', ' ', $event['status'])); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Attendees -->
                <div class="event-card">
                    <h4 class="event-section-title">
                        <i class="bi bi-people"></i> Registered Participants (<?php echo $registrationCount; ?>)
                    </h4>

                    <?php if (empty($registrations)): ?>
                        <p class="text-muted">No registrations yet</p>
                    <?php else: ?>
                        <div class="attendee-list">
                            <?php foreach ($registrations as $registration): ?>
                                <div class="attendee-item">
                                    <div class="attendee-avatar">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($registration['user_name']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo $registration['email']; ?></small>
                                    </div>
                                    <span class="badge bg-info ms-auto">
                                        <?php echo ucfirst($registration['status']); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Registration Box -->
                <div class="event-card">
                    <h5 class="mb-3"><i class="bi bi-ticket"></i> Registration</h5>

                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <p class="text-muted mb-3">Please login to register for this event</p>
                        <a href="/my-php-app/login" class="btn btn-register mb-2">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a href="/my-php-app/register" class="btn btn-outline-primary w-100">
                            <i class="bi bi-person-plus"></i> Register Account
                        </a>
                    <?php elseif ($isRegistered): ?>
                        <div class="alert alert-success mb-3">
                            <i class="bi bi-check-circle"></i> You are registered for this event
                        </div>
                        <form method="POST" action="/my-php-app/events/cancel">
                            <input type="hidden" name="registration_id" value="<?php echo $registrations[0]['id'] ?? ''; ?>">
                            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Cancel registration?')">
                                <i class="bi bi-x-circle"></i> Cancel Registration
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="POST" action="/my-php-app/events/register">
                            <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                            <button type="submit" class="btn btn-register">
                                <i class="bi bi-check-circle"></i> Register Now
                            </button>
                        </form>
                    <?php endif; ?>

                    <div class="mt-3">
                        <div class="event-info-item">
                            <div class="event-info-label">Available Seats</div>
                            <div class="event-info-value">
                                <?php echo max(0, $event['capacity'] - $registrationCount); ?> / <?php echo $event['capacity']; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Share Box -->
                <div class="event-card">
                    <h5 class="mb-3"><i class="bi bi-share"></i> Share Event</h5>
                    <button class="btn btn-outline-primary w-100 mb-2" onclick="copyToClipboard()">
                        <i class="bi bi-link-45deg"></i> Copy Link
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyToClipboard() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                alert('Event link copied to clipboard!');
            });
        }
    </script>
</body>
</html>
