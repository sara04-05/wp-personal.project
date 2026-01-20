<?php
/**
 * Patient Portal Dashboard Template Part
 */

$current_user = wp_get_current_user();
$user_id = get_current_user_id();

// Get patient data
$patient_data = medical_clinic_get_patient_data($user_id);
$upcoming_appointments = medical_clinic_get_patient_appointments($user_id, 'upcoming');
$past_appointments = medical_clinic_get_patient_appointments($user_id, 'past');
$medical_records = medical_clinic_get_patient_records($user_id);
?>

<div class="patient-dashboard">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>Welcome back, <?php echo esc_html($current_user->first_name ?: $current_user->display_name); ?>!</h1>
                    <p class="text-muted">Manage your appointments, view medical records, and update your information.</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="<?php echo wp_logout_url(home_url()); ?>" class="btn btn-outline-primary">Logout</a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="row">
                <div class="col-md-3">
                    <div class="action-card">
                        <i class="fas fa-calendar-plus"></i>
                        <h4>Book Appointment</h4>
                        <p>Schedule a new appointment with our doctors</p>
                        <a href="#book-appointment" class="btn btn-primary btn-sm">Book Now</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="action-card">
                        <i class="fas fa-file-medical"></i>
                        <h4>Medical Records</h4>
                        <p>View your medical history and test results</p>
                        <a href="#medical-records" class="btn btn-primary btn-sm">View Records</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="action-card">
                        <i class="fas fa-user-edit"></i>
                        <h4>Update Profile</h4>
                        <p>Keep your personal information current</p>
                        <a href="#profile" class="btn btn-primary btn-sm">Update Info</a>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="action-card">
                        <i class="fas fa-video"></i>
                        <h4>Online Consultation</h4>
                        <p>Connect with your doctor virtually</p>
                        <a href="#consultation" class="btn btn-primary btn-sm">Start Call</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Upcoming Appointments -->
                    <div class="dashboard-section" id="upcoming-appointments">
                        <div class="section-header">
                            <h3><i class="fas fa-calendar-check"></i> Upcoming Appointments</h3>
                            <a href="#book-appointment" class="btn btn-outline-primary btn-sm">Book New</a>
                        </div>
                        <div class="section-content">
                            <?php if (!empty($upcoming_appointments)): ?>
                                <div class="appointments-list">
                                    <?php foreach ($upcoming_appointments as $appointment): ?>
                                        <div class="appointment-item">
                                            <div class="appointment-info">
                                                <h5><?php echo esc_html(get_the_title($appointment->ID)); ?></h5>
                                                <p class="appointment-date">
                                                    <i class="fas fa-calendar"></i>
                                                    <?php echo esc_html(get_post_meta($appointment->ID, '_appointment_date', true)); ?>
                                                    at <?php echo esc_html(get_post_meta($appointment->ID, '_appointment_time', true)); ?>
                                                </p>
                                                <p class="appointment-doctor">
                                                    <i class="fas fa-user-md"></i>
                                                    Dr. <?php echo esc_html(get_post_meta($appointment->ID, '_doctor_name', true)); ?>
                                                </p>
                                            </div>
                                            <div class="appointment-actions">
                                                <button class="btn btn-sm btn-outline-primary" onclick="rescheduleAppointment(<?php echo $appointment->ID; ?>)">Reschedule</button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="cancelAppointment(<?php echo $appointment->ID; ?>)">Cancel</button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="no-appointments">
                                    <i class="fas fa-calendar-times"></i>
                                    <h4>No upcoming appointments</h4>
                                    <p>You don't have any scheduled appointments.</p>
                                    <a href="#book-appointment" class="btn btn-primary">Book Your First Appointment</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Medical Records -->
                    <div class="dashboard-section" id="medical-records">
                        <div class="section-header">
                            <h3><i class="fas fa-file-medical"></i> Medical Records</h3>
                            <button class="btn btn-outline-primary btn-sm" onclick="requestRecords()">Request Records</button>
                        </div>
                        <div class="section-content">
                            <?php if (!empty($medical_records)): ?>
                                <div class="records-list">
                                    <?php foreach ($medical_records as $record): ?>
                                        <div class="record-item">
                                            <div class="record-info">
                                                <h5><?php echo esc_html($record['title']); ?></h5>
                                                <p class="record-date">
                                                    <i class="fas fa-calendar"></i>
                                                    <?php echo esc_html($record['date']); ?>
                                                </p>
                                                <p class="record-type"><?php echo esc_html($record['type']); ?></p>
                                            </div>
                                            <div class="record-actions">
                                                <button class="btn btn-sm btn-outline-primary" onclick="viewRecord(<?php echo $record['id']; ?>)">View</button>
                                                <button class="btn btn-sm btn-outline-secondary" onclick="downloadRecord(<?php echo $record['id']; ?>)">Download</button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="no-records">
                                    <i class="fas fa-file-medical-alt"></i>
                                    <h4>No medical records yet</h4>
                                    <p>Your medical records will appear here once you have appointments or tests.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Patient Profile -->
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h4><i class="fas fa-user"></i> Profile Information</h4>
                        </div>
                        <div class="section-content">
                            <div class="profile-info">
                                <div class="profile-avatar">
                                    <?php echo get_avatar($user_id, 80); ?>
                                </div>
                                <div class="profile-details">
                                    <h5><?php echo esc_html($current_user->first_name . ' ' . $current_user->last_name); ?></h5>
                                    <p><?php echo esc_html($current_user->user_email); ?></p>
                                    <p><strong>Phone:</strong> <?php echo esc_html(get_user_meta($user_id, 'phone', true)); ?></p>
                                    <p><strong>Date of Birth:</strong> <?php echo esc_html(get_user_meta($user_id, 'date_of_birth', true)); ?></p>
                                    <p><strong>Emergency Contact:</strong> <?php echo esc_html(get_user_meta($user_id, 'emergency_contact', true)); ?></p>
                                </div>
                                <a href="#profile" class="btn btn-outline-primary btn-sm w-100">Edit Profile</a>
                            </div>
                        </div>
                    </div>

                    <!-- Health Summary -->
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h4><i class="fas fa-heartbeat"></i> Health Summary</h4>
                        </div>
                        <div class="section-content">
                            <div class="health-stats">
                                <div class="stat-item">
                                    <span class="stat-label">Blood Type:</span>
                                    <span class="stat-value"><?php echo esc_html(get_user_meta($user_id, 'blood_type', true) ?: 'Not specified'); ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Allergies:</span>
                                    <span class="stat-value"><?php echo esc_html(get_user_meta($user_id, 'allergies', true) ?: 'None specified'); ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Current Medications:</span>
                                    <span class="stat-value"><?php echo esc_html(get_user_meta($user_id, 'medications', true) ?: 'None'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h4><i class="fas fa-link"></i> Quick Links</h4>
                        </div>
                        <div class="section-content">
                            <ul class="quick-links">
                                <li><a href="#symptom-checker"><i class="fas fa-stethoscope"></i> Symptom Checker</a></li>
                                <li><a href="#bmi-calculator"><i class="fas fa-calculator"></i> BMI Calculator</a></li>
                                <li><a href="#faq"><i class="fas fa-question-circle"></i> FAQ</a></li>
                                <li><a href="#contact"><i class="fas fa-phone"></i> Contact Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>