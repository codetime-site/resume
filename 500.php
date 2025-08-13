<?php
/**
 * Страница ошибки 500 (Внутренняя ошибка сервера)
 */

// Устанавливаем правильный HTTP-статус
http_response_code(500);

// Подключаем конфигурацию и функции
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Выводим шапку сайта
get_header();
?>

<!-- Секция ошибки 500 -->
<section class="error-page">
    <div class="container">
        <div class="error-content">
            <div class="error-code">500</div>
            <h1>Внутренняя ошибка сервера</h1>
            <p>Произошла непредвиденная ошибка при обработке вашего запроса. Пожалуйста, попробуйте позже или свяжитесь с нами, если проблема сохраняется.</p>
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
