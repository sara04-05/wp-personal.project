<?php
/**
 * Patient Portal Login/Register Template Part
 */

// Get login/register forms
$login_form = medical_clinic_get_login_form();
$register_form = medical_clinic_get_register_form();
?>

<div class="patient-portal-login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="portal-card">
                    <div class="portal-tabs">
                        <button class="tab-button active" data-tab="login">Login</button>
                        <button class="tab-button" data-tab="register">Register</button>
                    </div>

                    <div id="login-tab" class="tab-content active">
                        <h3>Patient Login</h3>
                        <?php echo $login_form; ?>
                        <div class="form-footer">
                            <a href="<?php echo wp_lostpassword_url(); ?>" class="forgot-password">Forgot Password?</a>
                        </div>
                    </div>

                    <div id="register-tab" class="tab-content">
                        <h3>New Patient Registration</h3>
                        <?php echo $register_form; ?>
                        <div class="form-footer">
                            <p>Already have an account? <a href="#" class="switch-to-login">Login here</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>