<?php
/**
 * Главный файл сайта
 */

// Подключаем конфигурацию и функции
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Выводим шапку сайта
// get_header();
require_once 'templates/header.php';

// Подключаем секции сайта
include 'templates/hero.php';
include 'templates/services.php';
include 'templates/technologies.php';
include 'templates/portfolio.php';
include 'templates/testimonials.php';
include 'templates/contact.php';

require_once 'templates/footer.php';
// Выводим подвал сайта
// get_footer();
