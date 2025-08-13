<?php
/**
 * Страница ошибки 403 (Доступ запрещен)
 */

// Устанавливаем правильный HTTP-статус
http_response_code(403);

// Подключаем конфигурацию и функции
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Выводим шапку сайта
get_header();
?>

<!-- Секция ошибки 403 -->
<section class="error-page">
    <div class="container">
        <div class="error-content">
            <div class="error-code">403</div>
            <h1>Доступ запрещен</h1>
            <p>У вас нет прав доступа к запрашиваемой странице или ресурсу.</p>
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
