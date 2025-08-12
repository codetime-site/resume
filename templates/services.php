<!-- Секция услуг -->
<section id="services" class="services">
    <div class="container">
        <div class="section-header">
            <h2>Наши услуги</h2>
            <p>Мы предлагаем полный спектр IT-услуг, чтобы помочь вашему бизнесу расти и достигать новых высот.</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-icon">
                    <i class="<?php echo $service['icon']; ?>"></i>
                </div>
                <h3><?php echo $service['title']; ?></h3>
                <p><?php echo $service['description']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
