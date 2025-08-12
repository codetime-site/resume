<!-- Секция проектов/портфолио -->
<section id="portfolio" class="portfolio">
    <div class="container">
        <div class="section-header">
            <h2>Наши работы</h2>
            <p>Мы гордимся тем, что создаём. Ознакомьтесь с нашими недавними проектами и убедитесь в качестве нашей работы.</p>
        </div>
        <div class="portfolio-grid">
            <?php foreach ($projects as $project): ?>
            <div class="portfolio-item">
                <div class="portfolio-img">
                    <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
                </div>
                <div class="portfolio-info">
                    <h3><a href="<?php echo $project['link'] ?: "/"; ?>"><?php echo $project['title']; ?></a></h3>
                    <div class="portfolio-details">
                        <div class="detail">
                            <h4>Задача:</h4>
                            <p><?php echo $project['task']; ?></p>
                        </div>
                        <div class="detail">
                            <h4>Решение:</h4>
                            <p><?php echo $project['solution']; ?></p>
                        </div>
                        <div class="detail">
                            <h4>Результат:</h4>
                            <p><?php echo $project['result']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
