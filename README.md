# 1. SQL

### Вариант 1: Относительно return_date (фактическая дата возврата)

```sql
SELECT u.id
FROM users u
JOIN user_books ub ON u.id = ub.user_id
JOIN books b ON ub.book_id = b.id
WHERE 
    u.birthday <= DATE_SUB(CURDATE(), INTERVAL 7 YEAR)
    AND u.birthday > DATE_SUB(CURDATE(), INTERVAL 18 YEAR)
    AND ub.return_date IS NOT NULL
    AND ub.return_date <= DATE_ADD(ub.get_date, INTERVAL 2 WEEK)
GROUP BY u.id
HAVING 
    COUNT(ub.id) = 2 
    AND COUNT(DISTINCT b.author) = 1;

```

### Вариант 2: Относительно текущей даты CURDATE() (книги сейчас на руках)
```sql
SELECT u.id
FROM users u
JOIN user_books ub ON u.id = ub.user_id
JOIN books b ON ub.book_id = b.id
WHERE 
    u.birthday <= DATE_SUB(CURDATE(), INTERVAL 7 YEAR)
    AND u.birthday > DATE_SUB(CURDATE(), INTERVAL 18 YEAR)
    AND ub.get_date >= DATE_SUB(CURDATE(), INTERVAL 2 WEEK)
GROUP BY u.id
HAVING 
    COUNT(ub.id) = 2 
    AND COUNT(DISTINCT b.author) = 1;
```


# 2. Сервис конвертации валют

REST API сервис на базе Yii2 (PHP 8.5) для получения актуальных курсов криптовалют и их конвертации относительно USD с учетом комиссии 2%.

## Требования

* Docker и Docker Compose (рекомендуемый способ запуска)
* Либо локально PHP 8.5+ с установленным Composer

## Установка и запуск (Docker)

1. **Клонируйте репозиторий:**
   ```bash
   git clone https://github.com/Alex2k/perfect-panel-test
   cd perfect-panel-test
   ```

2. **Соберите и запустите контейнеры:**
   ```bash
   docker compose up -d --build
   ```

3. **Установите зависимости Composer:**
   ```bash
   docker compose exec php composer install
   ```

После запуска API доступно по адресу: `http://localhost:8080`

---

## Авторизация

Все запросы к `/api/v1` требуют передачи заголовка `Authorization` с фиксированным Bearer-токеном (конфигурация задаётся в `config/params.php`):

```http
Authorization: Bearer <ВАШ_64_СИМВОЛЬНЫЙ_ТОКЕН>
```

---

## Тестирование через Postman

В корне репозитория находится готовая коллекция **`API.postman_collection.json`**.  
Импортируйте её в Postman и укажите тестовый Bearer-токен в настройках авторизации коллекции.

---

## Примеры использования API

### 1. Получение курсов валют (`rates`)

**Получить все доступные курсы (отсортированы по возрастанию):**
```bash
curl -X GET "http://localhost:8080/api/v1?method=rates" \
  -H "Authorization: Bearer <ВАШ_64_СИМВОЛЬНЫЙ_ТОКЕН>"
```

**Получить курсы конкретных валют:**
```bash
curl -X GET "http://localhost:8080/api/v1?method=rates&currency=BTC,ETH,USDT" \
  -H "Authorization: Bearer <ВАШ_64_СИМВОЛЬНЫЙ_ТОКЕН>"
```

**Пример ответа (`200 OK`):**
```json
{
    "status": "success",
    "code": 200,
    "data": {
        "USDT": 1.02,
        "ETH": 3120.45,
        "BTC": 60557.87
    }
}
```

---

### 2. Конвертация валют (`convert`)

Обмен поддерживается в обе стороны относительно `USD` (минимальная сумма — `0.01`).

**Обмен USD -> BTC:**
```bash
curl -X POST "http://localhost:8080/api/v1?method=convert" \
  -H "Authorization: Bearer <ВАШ_64_СИМВОЛЬНЫЙ_ТОКЕН>" \
  -H "Content-Type: application/json" \
  -d '{
    "currency_from": "USD",
    "currency_to": "BTC",
    "value": 1.00
  }'
```

**Пример ответа (`200 OK`):**
```json
{
    "status": "success",
    "code": 200,
    "data": {
        "currency_from": "USD",
        "currency_to": "BTC",
        "value": 1,
        "converted_value": 0.0000165131,
        "rate": 60557.87
    }
}
```
