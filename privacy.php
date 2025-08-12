<?php
/**
 * Страница политики конфиденциальности
 */

// Подключаем конфигурацию и функции
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'templates/header.php';
// Выводим шапку сайта
// get_header();

// Подключаем шаблон страницы политики
include 'templates/privacy.php';
require_once 'templates/footer.php';
// Выводим подвал сайта
// get_footer();
