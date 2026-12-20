## Тестовое задание для компании DMED

Это улучшенный пример сервиса для загрузки изображений. Регистрация, авторизация, базовая валидация для загрузки
изображений и закрытая отдача файлов, без раскрытия физического пути на сервере.

Контроль защиты от дубликатов с возвращением ошибки о наличии дубликата файла (по содержимому + названию), в случае
повторной загрузки тем-же пользователем. 
Сжатие изображений в WEBP с помощью Intervention\Image\ImageManager через Bus Jobs

Требования: PHP 8.4, PostgreSQL 17, Nginx. Запуск через готовую Docker конфигурацию из корня проекта:

    docker compose up -d --build

Базовый адрес: http://localhost:8080. Заголовок Accept: application/json.

POST /api/register — JSON: name, email, password (минимум 8 символов).

POST /api/login — JSON: email, password. Оба метода возвращают token; новый вход заменяет прежний токен.

Для остальных запросов передавайте заголовок Authorization: Bearer TOKEN.

POST /api/files — multipart/form-data, поле file: PNG или JPEG, до 5 Мб. Ответ 201 содержит вывод /api/files/{id}.

GET /api/files — список своих файлов. GET /api/files/{id} — получить свой файл. DELETE /api/files/{id} — удалить его.

POST /api/logout — отозвать токен.

Чужой или отсутствующий файл возвращает 404. Файлы хранятся в storage/app/private/users, метаданные — в таблице
user_files.
