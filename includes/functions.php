<?php
/**
 * Файл с функциями сайта
 */

/**
 * Обработка формы обратной связи
 */
function process_contact_form() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
        $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
        
        // Проверка обязательных полей
        if (empty($name) || empty($email) || empty($message)) {
            return [
                'success' => false,
                'message' => 'Пожалуйста, заполните все обязательные поля.'
            ];
        }
        
        // Проверка email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Пожалуйста, введите корректный email адрес.'
            ];
        }
        
        // В реальном проекте здесь был бы код для отправки email
        // Например, с использованием mail() или PHPMailer
        
        // Для демонстрации просто возвращаем успешный результат
        return [
            'success' => true,
            'message' => 'Спасибо! Ваше сообщение успешно отправлено.'
        ];
    }
    
    return null;
}

/**
 * Получение активного класса для пункта меню
 */
function get_active_class($url) {
    // Для простоты, в этой демо-версии всегда активна главная страница
    if ($url === '#home') {
        return 'active';
    }
    return '';
}

/**
 * Безопасный вывод данных
 */
function safe_echo($string) {
    echo htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Генерация meta-тегов
 */
function generate_meta_tags($title, $description) {
    echo '<meta charset="UTF-8">' . PHP_EOL;
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">' . PHP_EOL;
    echo '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>' . PHP_EOL;
    echo '<meta name="description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '">' . PHP_EOL;
}
