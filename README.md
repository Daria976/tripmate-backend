
# TripMate — Серверная часть сервиса совместных путешествий

Курсовая работа по дисциплине **«Разработка серверных частей интернет-ресурсов»** (РТУ МИРЭА, направление 09.03.04 «Программная инженерия»).

**TripMate** — веб-сервис для организации совместных путешествий, поиска попутчиков, разделения транспортных расходов, обмена PDF-планами маршрутов и управления поездками через веб-интерфейс и REST API.

---

## Технологический стек и архитектура

- **Архитектурный паттерн:** MVC (Model–View–Controller)
- **Backend:** PHP 8.2, Apache 2.4 (`mod_php`)
- **Reverse Proxy и статика:** NGINX (порт `8080`)
- **СУБД:** MySQL 8.4 (`InnoDB`, кодировка `utf8mb4`)
- **Инфраструктура:** Docker, Docker Compose
- **Frontend:** HTML5, CSS3 (адаптивный интерфейс, 3 темы оформления, локализация `ru` / `en`)

### Структура проекта

```text
coursework/
├── Dockerfile                  # Образ PHP 8.2 + Apache + расширение mysqli
├── docker-compose.yml          # Оркестрация сервисов nginx, web, db
├── init.sql                    # Схема БД travelDB и начальные данные
├── index.php                   # Единая точка входа веб-приложения
├── core/
│   └── Database.php            # Singleton подключения к MySQL и обработчик БД-сессий
├── models/
│   └── TripModel.php           # Слой Model (CRUD, Prepared Statements, транзакции)
├── controllers/
│   └── TripController.php      # Слой Controller (маршрутизация, загрузка/выдача PDF)
├── views/
│   └── layout.php              # Слой View (межстраничная навигация, темы, локализация)
├── api/
│   └── trips.php               # CRUD REST API (GET, POST, PUT, DELETE)
├── uploads/                    # Каталог для загружаемых PDF-маршрутов
└── nginx/
    ├── nginx.conf              # Конфигурация обратного прокси NGINX
    └── html/
        ├── about.html          # Статическая страница «О сервисе»
        └── rules.html          # Статическая страница «Правила поездок»

```

---

## Ключевые возможности

1. **Управление поездками и поиск:** публикация маршрутов, фильтрация по городам отправления/назначения и названию.
2. **Транзакционное бронирование мест:** атомарное уменьшение счётчика свободных мест (`seats_left`) и запись в таблицу `bookings` в рамках ACID-транзакции MySQL с защитой от овербукинга.
3. **Работа с PDF-маршрутами:** загрузка программы поездки в формате `.pdf` с валидацией типа файла и безопасной выдачей через `basename()`.
4. **Серверные сессии в MySQL и персонализация:** хранение `$_SESSION` в таблице `sessions` через `session_set_save_handler()`; поддержка трёх тем (`light`, `dark`, `colorblind` — высокий контраст) и двух языков (`ru`, `en`).
5. **REST API (`/api/trips.php`):** полный цикл CRUD-операций в формате JSON.
6. **Безопасность:** защита от SQL-инъекций (подготовленные выражения `mysqli`), XSS (`htmlspecialchars`) и Path Traversal (`basename`), сетевая изоляция контейнеров `web` и `db`.

---

## Быстрый запуск

1. Клонируйте репозиторий и перейдите в каталог проекта:
```bash
git clone [https://github.com/Daria976/tripmate-backend.git](https://github.com/Daria976/tripmate-backend.git)
cd tripmate-backend


```


2. Соберите и запустите контейнеры:
```bash
docker compose up -d --build

```


3. Откройте приложение в браузере:
* Веб-интерфейс: `http://localhost:8080/index.php`
* Статические страницы (отдаются NGINX): `http://localhost:8080/about.html`, `http://localhost:8080/rules.html`



---

## Примеры запросов REST API (`/api/trips.php`)

| Метод | URL | Описание |
| --- | --- | --- |
| `GET` | `/api/trips.php` | Получить список всех поездок (опционально `?q=Казань`) |
| `GET` | `/api/trips.php?id=1` | Получить поездку по идентификатору |
| `POST` | `/api/trips.php` | Создать новую поездку (JSON в теле запроса) |
| `PUT` | `/api/trips.php?id=1` | Обновить данные поездки по ID |
| `DELETE` | `/api/trips.php?id=1` | Удалить поездку по ID |

Пример тела `POST`-запроса:

```json
{
  "organizer_id": 1,
  "title": "Поездка в Суздаль",
  "origin": "Москва",
  "destination": "Суздаль",
  "travel_date": "2026-12-20",
  "seats_total": 3,
  "price_share": 1500,
  "description": "Выезд утром, делим расходы на топливо"
}

```

