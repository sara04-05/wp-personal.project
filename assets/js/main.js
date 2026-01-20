/**
 * Medical Clinic Theme - Main JavaScript
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {

        // Mobile menu toggle
        $('.menu-toggle').on('click', function() {
            $('.primary-menu').slideToggle();
            $(this).toggleClass('active');

            // Update aria-expanded
            var expanded = $(this).attr('aria-expanded') === 'true';
            $(this).attr('aria-expanded', !expanded);
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.main-navigation').length) {
                $('.primary-menu').slideUp();
                $('.menu-toggle').removeClass('active').attr('aria-expanded', 'false');
            }
        });

        // Smooth scrolling for anchor links
        $('a[href*="#"]:not([href="#"])').on('click', function(e) {
            var target = $(this.hash);
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 100
                }, 500);
            }
        });

        // Form validation
        $('.medical-clinic-form').on('submit', function(e) {
            var $form = $(this);
            var isValid = true;

            // Check required fields
            $form.find('[required]').each(function() {
                if (!$(this).val().trim()) {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            // Email validation
            $form.find('input[type="email"]').each(function() {
                var email = $(this).val().trim();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (email && !emailRegex.test(email)) {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            // Phone validation
            $form.find('input[type="tel"]').each(function() {
                var phone = $(this).val().trim();
                var phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;

                if (phone && !phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''))) {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            if (!isValid) {
                e.preventDefault();

                // Show error message
                if (!$form.find('.form-error').length) {
                    $form.prepend('<div class="form-error">Please correct the errors below.</div>');
                }

                // Scroll to first error
                var $firstError = $form.find('.error').first();
                if ($firstError.length) {
                    $('html, body').animate({
                        scrollTop: $firstError.offset().top - 100
                    }, 500);
                }
            } else {
                $form.find('.form-error').remove();
            }
        });

        // Remove error class on input
        $('input, textarea, select').on('input change', function() {
            $(this).removeClass('error');
        });

        // Tab switching for patient portal
        $('.tab-button').on('click', function() {
            var $button = $(this);
            var tabId = $button.data('tab');

            // Remove active class from all buttons and tabs
            $('.tab-button').removeClass('active');
            $('.tab-content').removeClass('active');

            // Add active class to clicked button and corresponding tab
            $button.addClass('active');
            $('#' + tabId + '-tab').addClass('active');
        });

        // Switch to login tab when "Login here" is clicked
        $('.switch-to-login').on('click', function(e) {
            e.preventDefault();
            $('.tab-button[data-tab="login"]').trigger('click');
        });

        // Appointment booking
        $('#appointment-form').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var formData = new FormData(this);

            formData.append('action', 'medical_clinic_book_appointment');
            formData.append('nonce', medical_clinic_ajax.nonce);

            $.ajax({
                url: medical_clinic_ajax.ajax_url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $form.find('button[type="submit"]').prop('disabled', true).text('Booking...');
                },
                success: function(response) {
                    if (response.success) {
                        $form.hide();
                        $('.appointment-success').show().html(response.data.message);
                    } else {
                        $('.appointment-error').show().html(response.data.message);
                    }
                },
                error: function() {
                    $('.appointment-error').show().html('An error occurred. Please try again.');
                },
                complete: function() {
                    $form.find('button[type="submit"]').prop('disabled', false).text('Book Appointment');
                }
            });
        });

        // Symptom checker
        $('#symptom-checker-form').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var symptoms = [];

            $form.find('input[name="symptoms[]"]:checked').each(function() {
                symptoms.push($(this).val());
            });

            if (symptoms.length === 0) {
                alert('Please select at least one symptom.');
                return;
            }

            $.ajax({
                url: medical_clinic_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'medical_clinic_check_symptoms',
                    symptoms: symptoms,
                    nonce: medical_clinic_ajax.nonce
                },
                beforeSend: function() {
                    $('.symptom-results').html('<p>Analyzing symptoms...</p>');
                },
                success: function(response) {
                    if (response.success) {
                        $('.symptom-results').html(response.data.html);
                    } else {
                        $('.symptom-results').html('<p class="error">Error analyzing symptoms. Please try again.</p>');
                    }
                },
                error: function() {
                    $('.symptom-results').html('<p class="error">An error occurred. Please try again.</p>');
                }
            });
        });

        // BMI Calculator
        $('#bmi-calculator-form').on('submit', function(e) {
            e.preventDefault();

            var weight = parseFloat($('#weight').val());
            var height = parseFloat($('#height').val());

            if (isNaN(weight) || isNaN(height) || weight <= 0 || height <= 0) {
                $('.bmi-results').html('<p class="error">Please enter valid weight and height.</p>');
                return;
            }

            var bmi = medical_clinic_calculate_bmi(weight, height);
            var category = medical_clinic_get_bmi_category(bmi);

            $('.bmi-results').html(`
                <div class="bmi-result">
                    <h4>Your BMI: ${bmi}</h4>
                    <p class="bmi-category" style="color: ${category.color}">${category.category}</p>
                    <p>${category.description}</p>
                </div>
            `);
        });

        // Newsletter signup
        $('#newsletter-signup').on('submit', function(e) {
            e.preventDefault();

            var $form = $(this);
            var email = $form.find('input[name="email"]').val();

            $.ajax({
                url: medical_clinic_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'medical_clinic_newsletter_signup',
                    email: email,
                    nonce: medical_clinic_ajax.nonce
                },
                beforeSend: function() {
                    $form.find('button[type="submit"]').prop('disabled', true).text('Subscribing...');
                },
                success: function(response) {
                    if (response.success) {
                        $form.hide();
                        $('.newsletter-success').show().html(response.data.message);
                    } else {
                        $('.newsletter-error').show().html(response.data.message);
                    }
                },
                error: function() {
                    $('.newsletter-error').show().html('An error occurred. Please try again.');
                },
                complete: function() {
                    $form.find('button[type="submit"]').prop('disabled', false).text('Subscribe');
                }
            });
        });

        // FAQ accordion
        $('.faq-question').on('click', function() {
            var $question = $(this);
            var $answer = $question.next('.faq-answer');

            $question.toggleClass('active');
            $answer.slideToggle();

            // Close other FAQs
            $('.faq-question').not($question).removeClass('active');
            $('.faq-answer').not($answer).slideUp();
        });

        // Testimonials slider (basic implementation)
        var testimonialIndex = 0;
        var $testimonials = $('.testimonial-item');

        function showTestimonial(index) {
            $testimonials.hide();
            $testimonials.eq(index).show();
        }

        if ($testimonials.length > 1) {
            // Auto-rotate testimonials
            setInterval(function() {
                testimonialIndex = (testimonialIndex + 1) % $testimonials.length;
                showTestimonial(testimonialIndex);
            }, 5000);

            // Show first testimonial
            showTestimonial(0);
        }

        // Search functionality
        $('.search-toggle').on('click', function() {
            $('.search-form').slideToggle();
            $('.search-form input').focus();
        });

        // Close search on escape
        $(document).on('keydown', function(e) {
            if (e.keyCode === 27) {
                $('.search-form').slideUp();
            }
        });

        // Lazy loading images
        if ('IntersectionObserver' in window) {
            var imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            $('img[data-src]').each(function() {
                imageObserver.observe(this);
            });
        }

        // Accessibility improvements
        // Add focus trap for modals
        $(document).on('keydown', '.modal', function(e) {
            if (e.keyCode === 9) { // Tab key
                var $modal = $(this);
                var $focusable = $modal.find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                var $firstFocusable = $focusable.first();
                var $lastFocusable = $focusable.last();

                if (e.shiftKey) {
                    if (document.activeElement === $firstFocusable[0]) {
                        $lastFocusable.focus();
                        e.preventDefault();
                    }
                } else {
                    if (document.activeElement === $lastFocusable[0]) {
                        $firstFocusable.focus();
                        e.preventDefault();
                    }
                }
            }
        });

        // High contrast mode toggle
        $('.high-contrast-toggle').on('click', function() {
            $('body').toggleClass('high-contrast');
            var hasContrast = $('body').hasClass('high-contrast');
            localStorage.setItem('highContrast', hasContrast);
        });

        // Load high contrast preference
        if (localStorage.getItem('highContrast') === 'true') {
            $('body').addClass('high-contrast');
        }

        // Font size adjustment
        $('.font-size-increase').on('click', function() {
            var currentSize = parseInt($('body').css('font-size'));
            $('body').css('font-size', (currentSize + 2) + 'px');
        });

        $('.font-size-decrease').on('click', function() {
            var currentSize = parseInt($('body').css('font-size'));
            if (currentSize > 12) {
                $('body').css('font-size', (currentSize - 2) + 'px');
            }
        });

        $('.font-size-reset').on('click', function() {
            $('body').css('font-size', '');
        });

    });

    // Utility functions
    function medical_clinic_calculate_bmi(weight, height) {
        height = height / 100; // Convert cm to m
        return (weight / (height * height)).toFixed(1);
    }

    function medical_clinic_get_bmi_category(bmi) {
        if (bmi < 18.5) {
            return {
                category: 'Underweight',
                color: '#3498db',
                description: 'Consider gaining some weight for better health.'
            };
        } else if (bmi < 25) {
            return {
                category: 'Normal weight',
                color: '#27ae60',
                description: 'Great! You are in a healthy weight range.'
            };
        } else if (bmi < 30) {
            return {
                category: 'Overweight',
                color: '#f39c12',
                description: 'Consider losing some weight for better health.'
            };
        } else {
            return {
                category: 'Obese',
                color: '#e74c3c',
                description: 'Consult with a healthcare professional for weight management.'
            };
        }
    }

})(jQuery);