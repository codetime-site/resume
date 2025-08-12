<!-- Секция отзывов -->
<section id="testimonials" class="testimonials">
    <div class="container">
        <div class="section-header">
            <h2>Что говорят наши клиенты</h2>
        </div>
        
        <div class="testimonials-slider">
            <div class="testimonials-track">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="testimonial<?php echo $index === 0 ? ' active' : ''; ?>" data-index="<?php echo $index; ?>">
                    <div class="testimonial-content">
                        <p>"<?php echo $testimonial['content']; ?>"</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-img">
                            <img src="<?php echo $testimonial['image']; ?>" alt="<?php echo $testimonial['name']; ?>">
                        </div>
                        <div class="author-info">
                            <h4><?php echo $testimonial['name']; ?></h4>
                            <p><?php echo $testimonial['position']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="testimonials-nav">
                <button class="slider-nav prev"><i class="fas fa-chevron-left"></i></button>
                <div class="testimonials-dots">
                    <?php for ($i = 0; $i < count($testimonials); $i++): ?>
                    <button class="dot<?php echo $i === 0 ? ' active' : ''; ?>" data-index="<?php echo $i; ?>"></button>
                    <?php endfor; ?>
                </div>
                <button class="slider-nav next"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>
