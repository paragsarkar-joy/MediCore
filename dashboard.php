<?php
require_once __DIR__ . '/config/session.php';

// Not logged in, or not a patient
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'patient') {
    header('Location: login.html'); // login.html sends staff to their own page
    exit();
}
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCore - Patient Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">

        <div class="header">
            <h1>MediCore</h1>
            <p>Patient Dashboard</p>
        </div>

        <div class="form-container">

            <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
            <p class="subtitle">Manage your hospital activities</p>

            <div class="dashboard-menu">

                <div class="dashboard-card">
                    <h3>My Profile</h3>
                    <p>View your personal information.</p>
                    <button onclick="window.location.href='profile.html'">
              View Profile
            </button>
                </div>

                <div class="dashboard-card">
    <h3>Book Appointment</h3>
    <p>Schedule an appointment with a doctor.</p>
    <button onclick="window.location.href='appointment.html'">
        Book Appointment
    </button>
</div>

<div class="dashboard-card">
    <h3>My Appointments</h3>
    <p>View your appointment requests and status.</p>
    <button onclick="window.location.href='my-appointments.html'">
        View Appointments
    </button>
</div>

                <div class="dashboard-card">
                    <h3>Medical Records</h3>
                    <p>View your medical information.</p>
                    <button onclick="showMessage('Medical Records')">
                        View Records
                    </button>
                </div>

                <div class="dashboard-card">
                    <h3>Billing</h3>
                    <p>View your hospital bills.</p>
                    <button onclick="showMessage('Billing')">
                        View Bills
                    </button>
                </div>

               

            </div>

            <p id="dashboardMessage"></p>

            <button class="logout-button" onclick="logout()">
                Logout
            </button>

        </div>

        <footer>
            © 2026 MediCore Hospital Management System
        </footer>

    </div>

    <script src="auth.js" data-role="patient"></script>
    <script src="dashboard.js"></script>
</body>
</html>
