<?php
// ПІДКЛЮЧЕННЯ ФУНКЦІЙ API
// require_once - підключає файл тільки один раз
require_once 'includes/api_functions.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота 8 - REST API</title>
    <!-- ПІДКЛЮЧЕННЯ CSS СТИЛІВ -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- ШАПКА САЙТУ -->
        <div class="header">
            <h1>🌐 Лабораторна робота 8</h1>
            <p>REST API та структуровані формати даних</p>
        </div>
        
        <!-- ОСНОВНИЙ ВМІСТ -->
        <div class="content">
            <!-- ІНФОРМАЦІЙНИЙ БЛОК -->
            <div class="info-box">
                <h3>📋 Інформація про завдання</h3>
                <p><strong>Мета:</strong> Ознайомлення з REST API, отримання та обробка JSON даних</p>
                <p><strong>API URL:</strong> http://lab.vntu.org/api-server/lab8.php?user=student&pass=p%40ssw0rd</p>
                <p><strong>Методи:</strong> file_get_contents() та cURL для отримання даних, json_decode() для обробки</p>
            </div>

            <?php
            // === ОСНОВНА ЛОГІКА PHP ===
            
            // 1. ВСТАНОВЛЕННЯ URL API
            $api_url = "http://lab.vntu.org/api-server/lab8.php?user=student&pass=p%40ssw0rd";
            
            // 2. СПРОБА ОТРИМАННЯ ДАНИХ З API
            echo "<div class='loading'>⏳ Отримання даних з REST API...</div>";
            
            $json_data = fetchApiData($api_url); // Виклик нашої функції
            $using_test_data = false; // Прапорець: чи використовуємо тестові дані
            
            // 3. ПЕРЕВІРКА РЕЗУЛЬТАТУ
            if ($json_data === FALSE || empty($json_data)) {
                // ВИВОД ПОМИЛКИ
                echo "<div class='error'>❌ Помилка: Не вдалося отримати дані з API</div>";
                echo "<div class='api-info'>";
                echo "<strong>Можливі причини:</strong><br>";
                echo "• Сервер API недоступний<br>";
                echo "• Проблеми з інтернет-з'єднанням<br>";
                echo "• Неправильні параметри запиту<br>";
                echo "• Блокування запиту сервером";
                echo "</div>";
                
                // ВИКОРИСТАННЯ ТЕСТОВИХ ДАНИХ
                echo "<div class='success'>💡 Використовуються тестові дані для демонстрації</div>";
                $data = getTestData();
                $using_test_data = true;
            } else {
                // 4. ДЕКОДУВАННЯ JSON ДАНИХ
                $data = json_decode($json_data, true); // true - повертає масив, а не об'єкт
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    // ПОМИЛКА ДЕКОДУВАННЯ JSON
                    echo "<div class='error'>❌ Помилка декодування JSON: " . json_last_error_msg() . "</div>";
                    $data = getTestData();
                    $using_test_data = true;
                } else {
                    // УСПІШНЕ ОТРИМАННЯ ДАНИХ
                    echo "<div class='success'>✅ Дані успішно отримано та оброблено!</div>";
                }
            }
            
            // 5. ПОШУК ВСІХ ЛЮДЕЙ У ДАНИХ
            $all_people = findAllPeople($data);
            
            // 6. ВИВЕДЕННЯ СТАТИСТИКИ
            echo "<div class='stats'>";
            echo "<div class='stat-card'>";
            echo "<div class='stat-number'>" . count($all_people) . "</div>";
            echo "<div>Знайдено записів</div>";
            echo "</div>";
            
            if (count($all_people) > 0) {
                // СТАТИСТИКА ПО EMAIL
                $unique_emails = getUniqueColumnValues($all_people, 'email');
                echo "<div class='stat-card'>";
                echo "<div class='stat-number'>" . count($unique_emails) . "</div>";
                echo "<div>Унікальних email</div>";
                echo "</div>";
                
                // СТАТИСТИКА ПО ВІДДІЛАХ
                $unique_departments = getUniqueColumnValues($all_people, 'department');
                if (count($unique_departments) > 0) {
                    echo "<div class='stat-card'>";
                    echo "<div class='stat-number'>" . count($unique_departments) . "</div>";
                    echo "<div>Кафедр/відділів</div>";
                    echo "</div>";
                }
            }
            echo "</div>";
            
            // 7. ВИВЕДЕННЯ ТАБЛИЦІ З ДАНИМИ
            if (count($all_people) > 0) {
                echo "<h3>👥 Знайдені записи:</h3>";
                
                if ($using_test_data) {
                    echo "<p style='color: #666; margin-bottom: 15px;'><em>※ Відображаються тестові дані</em></p>";
                }
                
                echo "<div class='table-container'>";
                echo "<table>";
                echo "<thead>";
                echo "<tr>";
                
                // ЗАГОЛОВКИ ТАБЛИЦІ (беремо ключі з першого запису)
                $headers = array_keys($all_people[0]);
                foreach ($headers as $header) {
                    echo "<th>" . ucfirst(htmlspecialchars($header)) . "</th>";
                }
                
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";
                
                // ДАНІ ТАБЛИЦІ
                foreach ($all_people as $person) {
                    echo "<tr class='fade-in'>";
                    foreach ($headers as $header) {
                        $value = isset($person[$header]) ? $person[$header] : '—'; // Якщо значення немає - ставимо тире
                        echo "<td>" . htmlspecialchars($value) . "</td>"; // htmlspecialchars - для безпеки від XSS
                    }
                    echo "</tr>";
                }
                
                echo "</tbody>";
                echo "</table>";
                echo "</div>";
            } else {
                echo "<div class='error'>❌ Не знайдено жодного запису про людей у отриманих даних</div>";
            }
            
            // 8. ДОДАТКОВА ІНФОРМАЦІЯ ПРО ЗАПИТ
            echo "<div class='api-info'>";
            echo "<strong>📊 Інформація про запит:</strong><br>";
            echo "• URL: " . htmlspecialchars($api_url) . "<br>";
            echo "• Метод: GET<br>";
            echo "• Кількість записів: " . count($all_people) . "<br>";
            echo "• Джерело даних: " . ($using_test_data ? "Тестові дані" : "REST API") . "<br>";
            echo "• Час виконання: " . date('H:i:s') . "<br>";
            echo "• Обробка JSON: " . (function_exists('json_decode') ? "Доступна" : "Недоступна");
            echo "</div>";
            
            // 9. КНОПКА ОНОВЛЕННЯ
            echo "<div style='text-align: center; margin-top: 30px;'>";
            echo "<a href='".$_SERVER['PHP_SELF']."' class='btn btn-refresh'>🔄 Оновити дані</a>";
            echo "</div>";
            ?>
        </div>
    </div>
</body>
</html>