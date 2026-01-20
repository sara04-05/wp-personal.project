<?php
/**
 * Template Name: Book Appointment
 * Description: Appointment booking page template
 */

get_header();
?>

<div class="appointment-booking">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Page Header -->
                <div class="page-header text-center">
                    <h1>Book an Appointment</h1>
                    <p class="lead">Schedule your visit with one of our experienced healthcare professionals</p>
                </div>

                <!-- Booking Form -->
                <div class="booking-form-container">
                    <?php echo do_shortcode('[medical_clinic_appointment_form]'); ?>
                </div>

                <!-- Additional Information -->
                <div class="booking-info">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-card">
                                <i class="fas fa-clock"></i>
                                <h4>Flexible Scheduling</h4>
                                <p>Book appointments that fit your schedule, including evenings and weekends.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card">
                                <i class="fas fa-user-md"></i>
                                <h4>Expert Care</h4>
                                <p>Choose from our team of experienced doctors and specialists.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card">
                                <i class="fas fa-shield-alt"></i>
                                <h4>Secure & Private</h4>
                                <p>Your health information is protected with the highest security standards.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Section -->
                <div class="booking-faq">
                    <h3>Frequently Asked Questions</h3>
                    <div class="accordion" id="bookingAccordion">
                        <div class="accordion-item">
                            <h4 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How far in advance can I book an appointment?
                                </button>
                            </h4>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#bookingAccordion">
                                <div class="accordion-body">
                                    You can book appointments up to 3 months in advance. Same-day appointments may be available depending on availability.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h4 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    What should I bring to my appointment?
                                </button>
                            </h4>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#bookingAccordion">
                                <div class="accordion-body">
                                    Please bring your ID, insurance card, and any relevant medical records or test results. If this is your first visit, arrive 15 minutes early to complete paperwork.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h4 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Can I reschedule or cancel my appointment?
                                </button>
                            </h4>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#bookingAccordion">
                                <div class="accordion-body">
                                    Yes, you can reschedule or cancel appointments through your patient portal or by calling us. Please provide at least 24 hours notice for cancellations.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>