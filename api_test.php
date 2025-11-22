<?php
/**
 * ТЕСТОВИЙ СКРИПТ ДЛЯ ПЕРЕВІРКИ API
 * Цей файл виводить сирі дані для налагодження
 */

// Підключаємо наші функції
require_once 'includes/api_functions.php';

// Встановлюємо заголовок для текстового виводу
header('Content-Type: text/plain; charset=utf-8');

echo "=== ТЕСТ REST API ===\n\n";

$api_url = "http://lab.vntu.org/api-server/lab8.php?user=student&pass=p%40ssw0rd";

// ТЕСТ 1: Отримання даних з API
echo "1. Тест отримання даних з API...\n";
$data = fetchApiData($api_url);

if ($data === FALSE) {
    echo "❌ Не вдалося отримати дані\n";
    echo "Використовуються тестові дані\n";
    $test_data = getTestData();
    print_r($test_data);
} else {
    echo "✅ Дані отримано успішно\n";
    echo "Розмір даних: " . strlen($data) . " байт\n\n";
    
    // ТЕСТ 2: Декодування JSON
    echo "2. Тест декодування JSON...\n";
    $decoded = json_decode($data, true);
    
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ JSON успішно декодовано\n";
        echo "Кількість кореневих елементів: " . count($decoded) . "\n";
        
        // ТЕСТ 3: Пошук людей
        $people = findAllPeople($decoded);
        echo "Знайдено записів про людей: " . count($people) . "\n";
        
        if (count($people) > 0) {
            echo "\nПерші 3 записи:\n";
            print_r(array_slice($people, 0, 3));
        }
    } else {
        echo "❌ Помилка декодування JSON: " . json_last_error_msg() . "\n";
    }
}