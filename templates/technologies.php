<!-- Секция технологий -->
<section id="technologies" class="technologies">
    <div class="container">
        <div class="section-header">
            <h2>Технологии, которые мы используем</h2>
        </div>
        <div class="tech-icons">
            <?php foreach ($technologies as $tech): ?>
            <div class="tech-icon">
                <i class="<?php echo $tech['icon']; ?>"></i>
                <span><?php echo $tech['name']; ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
