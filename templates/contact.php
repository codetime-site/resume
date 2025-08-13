<!-- Контактная секция -->
<section id="contact" class="contact">
    <div class="container">
        <div class="section-header">
            <h2>Готовы к новому проекту?</h2>
            <p>Свяжитесь с нами, чтобы обсудить ваши идеи и получить бесплатную консультацию.</p>
        </div>
        
        <?php
        // Обработка формы
        $form_result = process_contact_form();  
        if ($form_result) {
            $class = $form_result['success'] ? 'success' : 'error';
            echo '<div class="form-message ' . $class . '">' . $form_result['message'] . '</div>';
        }
        ?>
        
        <div class="contact-wrapper">
            <div class="contact-form">
                <form method="post">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Ваше имя" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Ваш email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Ваш телефон">
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Ваше сообщение" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="contact_submit" class="btn btn-primary">Отправить сообщение</button>
                </form>
            </div>
            <div class="contact-info">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h3>Адрес</h3>
                        <a href="https://yandex.com/maps/-/CHhprDkS" target="_blank"><?php echo $site_info['address']; ?></a>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h3>Email</h3>
                            <a href="mailto:<?php echo $site_info['email']; ?>" target="_blank">
                                <?php echo $site_info['email']; ?>
                            </a>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="info-content">
                        <h3>Телефон</h3>
                            <a href="tel:<?php echo $site_info['phone']; ?>">
                                <?php echo $site_info['phone']; ?>
                            </a>
                    </div>
                </div>
                <div class="social-links">
                    <?php foreach ($social_links as $link): ?>
                    <a href="<?php echo $link['url']; ?>"><i class="<?php echo $link['icon']; ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
