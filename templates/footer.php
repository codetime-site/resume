    <!-- Подвал сайта -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo logo ">
                    <a href="/">
                        <img src="<?php echo $site_info['logo'];?>" alt="">
                        <?php //echo substr($site_info['name'], 0, 4); ?><span><?php // echo substr($site_info['name'], 4); ?></span>
                    </a>
                    <p>Создаём будущее в коде.</p>
                </div>
                <div class="footer-links">
                    <div class="footer-links-column">
                        <h3>Навигация</h3>
                        <ul>
                            <?php foreach ($menu_items as $item): ?>
                            <li><a href="<?php echo $item['url']; ?>"><?php echo $item['name']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="footer-links-column">
                        <h3>Услуги</h3>
                        <ul>
                            <?php foreach ($services as $service): ?>
                            <li><a href="#services"><?php echo $service['title']; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Все права защищены. <a href="privacy.php">Политика конфиденциальности</a></p>
            </div>
        </div>
    </footer>

    <script src="<?php echo $config['js_path']; ?>script.js"></script>
</body>
</html>
