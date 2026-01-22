<section class="services" role="region" aria-label="Clinic Services">
    <div class="container">
        <h2>Our Services</h2>
        <div class="services-list">
            <?php
            $services = array(
                array('icon' => '🩺', 'title' => 'General Checkup'),
                array('icon' => '👨‍⚕️', 'title' => 'Specialist Consultation'),
                array('icon' => '💉', 'title' => 'Vaccinations'),
                array('icon' => '🦷', 'title' => 'Dental Care'),
            );
            foreach($services as $service) : ?>
                <div class="service-card">
                    <span class="service-icon"><?php echo $service['icon']; ?></span>
                    <h3><?php echo $service['title']; ?></h3>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
