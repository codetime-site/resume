<?php
/**
 * Страница ошибки 404 (Страница не найдена)
 */

// Устанавливаем правильный HTTP-статус
http_response_code(404);

// Подключаем конфигурацию и функции
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Выводим шапку сайта
get_header();
?>

<!-- Секция ошибки 404 -->
<section class="error-page">
    <div class="container">
        <div class="error-content">
            <div class="error-code">404</div>
            <h1>Страница не найдена</h1>
            <p>К сожалению, запрашиваемая вами страница не существует или была перемещена.</p>
            <div class="error-actions">
                <a href="/" class="btn btn-primary">Вернуться на главную</a>
                <a href="#contact" class="btn btn-secondary">Связаться с нами</a>
            </div>
        </div>
    </div>
</section>

<?php
// Выводим подвал сайта
get_footer();
?>
