## Task Manager API

Приложение на Laravel предоставляет REST API для управления задачами с токеновой аутентификацией, загрузкой вложений (Spatie Media Library) и оповещением по email при создании задач.

---

## 1. Подготовка окружения

1. Склонировать репозиторий и установить зависимости:
   ```bash
   git clone <repo-url>
   cd <repo-folder>
   composer install
   ```
2. Скопировать `.env.example` в `.env`:
   ```bash
   cp .env.example .env
   ```
3. Сгенерировать ключ приложения:
   ```bash
   php artisan key:generate
   ```

---

## 2. Настройка `.env`

### Подключение БД
Заполните параметры подключения:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_pr
DB_USERNAME=root
DB_PASSWORD=secret
```

### Настройка почты
Укажите SMTP-данные отправителя:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=sender@example.com
MAIL_PASSWORD=app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=sender@example.com
MAIL_FROM_NAME="Task Manager"
```

После правок очистите кэш конфигурации:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 3. Миграции и сидеры

1. Применить миграции:
   ```bash
   php artisan migrate
   ```
2. Создать символическую ссылку на публичное хранилище (для вложений):
   ```bash
   php artisan storage:link
   ```
3. Заполнить БД тестовыми данными:
   ```bash
   php artisan db:seed
   ```

Сидеры создают пользователя `demo@example.com` / `password123` и несколько задач.

---

## 4. Аутентификация

### Получение токена
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "demo@example.com",
  "password": "password123"
}
```
Ответ содержит поле `token`. Все защищённые запросы выполняются с заголовком:
```
Authorization: Bearer <token>
```

### Выход
```
POST /api/auth/logout
Authorization: Bearer <token>
```

---

## 5. Работа с задачами

Все маршруты `/api/tasks` требуют авторизации.

### Получить список с фильтрами
```
GET /api/tasks?status=planned&user_id=1&completion_date=2025-12-01
```

### Создать задачу
JSON без вложения:
```
POST /api/tasks
Content-Type: application/json

{
  "title": "Ревью требований",
  "description": "Собрать обратную связь по требованиям от команды.",
  "status": "planned",
  "completion_date": "2025-12-01",
  "user_id": 1
}
```
Для передачи файла используйте `multipart/form-data` с полем `attachment`.

### Просмотр задачи
```
GET /api/tasks/{id}
```

### Обновление задачи
```
PUT /api/tasks/{id}
Content-Type: application/json

{
  "status": "in_progress",
  "completion_date": "2025-12-15",
  "description": "Обновлённое описание."
}
```

### Удаление задачи
```
DELETE /api/tasks/{id}
```

---

## 6. Почтовые уведомления

При создании задачи отправляется письмо исполнителю (`user.email`). Если исполнитель не указан, уведомление отправляется на адрес из `MAIL_FROM_ADDRESS`. Для реальной отправки убедитесь, что SMTP-настройки корректны, либо используйте Mailtrap/Mailhog для тестов.

---

