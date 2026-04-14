

Добро пожаловать в репозиторий моего проекта! Этот документ содержит инструкции по установке, настройке и запуску приложения.

Оглавление

- Требования
- Установка
- Настройка
- Запуск
- Структура проекта

Требования

Перед установкой убедитесь, что у вас установлены следующие компоненты:

- PHP >= 8.1
- Composer
- Node.js и npm (или yarn)
- MySQL (или другая совместимая СУБД, поддерживаемая Laravel)
- PHP Mailer (или другой сервис для отправки писем)

Установка

1. Клонируйте репозиторий:


git clone <URL_вашего_репозитория>
cd <название_директории_проекта>


2. Установите зависимости PHP:


composer install


3. Установите зависимости Node.js:


npm install
# или
yarn install


Настройка

1. Настройте переменные окружения:
Скопируйте файл .env.example в .env:


cp .env.example .env

Откройте файл .env в вашем текстовом редакторе и настройте следующие параметры:

- Подключение к базе данных:


DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

Замените your_database_name, your_db_username и your_db_password на актуальные данные вашей базы данных.

- Параметры отправки почты:


MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com  # Ваш полный адрес Gmail
MAIL_PASSWORD=awox hltf jvbx ztqb # Ваш 16-значный пароль приложения (без пробелов, если хотите, но Laravel их обработает)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com # Ваш полный адрес Gmail
MAIL_FROM_NAME="${APP_NAME}" # Или любое другое имя отправителя

Настройте параметры в соответствии с вашим почтовым сервисом.

2. Сгенерируйте ключ приложения:


php artisan key:generate


3. Создайте базы данных и выполните миграции:
Убедитесь, что ваша база данных создана. Затем выполните миграции для создания таблиц:


php artisan migrate


4. Запустите сидеры для наполнения базы данных:


php artisan db:seed

Это выполнит DatabaseSeeder, который, в свою очередь, запустит CalculatorSeeder и AdminUserSeeder. AdminUserSeeder создаст пользователя с ролью администратора.

Запуск

1. Скомпилируйте фронтенд-ресурсы:
[13.04.2026 15:02] Typespace Bot | ChatGPT-5 Free: 
npm run dev
# или
yarn dev


2. Запустите встроенный сервер разработки Laravel:


php artisan serve

Приложение будет доступно по адресу http://127.0.0.1:8000.

Структура проекта

Основные файлы и директории проекта:

- README.md: Этот файл.
- .env.example: Пример файла переменных окружения.
- routes/web.php: Определяет веб-маршруты.
- routes/api.php: Определяет API-маршруты.
- app/Models/Calculator.php: Модель для калькуляторов.
- app/Models/Calculation.php: Модель для истории расчетов.
- database/migrations/: Файлы миграций для создания таблиц базы данных.
- 2026_01_01_000001_create_calculators_table.php: Миграция для таблицы calculators.
- 2026_01_01_000002_create_calculations_table.php: Миграция для таблицы calculations.
- 2026_01_01_000003_add_role_to_users_table.php: Миграция для добавления роли к таблице users.

- database/seeders/: Файлы сидеров для наполнения базы данных.
- CalculatorSeeder.php: Сидер для наполнения таблицы calculators.
- AdminUserSeeder.php: Сидер для создания пользователя-администратора.
- DatabaseSeeder.php: Главный сидер, запускающий все остальные.

- app/Services/LoanCalculatorService.php: Сервис для выполнения логики расчета кредита.
- app/Mail/CalculationResultMail.php: Класс для отправки результатов расчета по электронной почте.
- app/Http/Controllers/Frontend/CalculatorController.php: Контроллер для пользовательского интерфейса калькулятора.
- app/Http/Controllers/Admin/CalculatorAdminController.php: Контроллер для административной панели управления калькуляторами.
- app/Http/Middleware/EnsureAdmin.php: Middleware для проверки наличия роли администратора.
- resources/views/layouts/app.blade.php: Основной шаблон макета приложения.
- resources/views/calculator/index.blade.php: Вид для основного интерфейса калькулятора.
- resources/views/emails/calculation_result.blade.php: Шаблон письма с результатами расчета.
- resources/views/admin/calculators/index.blade.php: Вид для списка калькуляторов в админ-панели.
- resources/views/admin/calculations/index.blade.php: Вид для списка расчетов в админ-панели.
## Доступ для Администратора

Для входа в панель администратора используйте следующие учетные данные:

*   **Email**: `admin@local`
*   **Пароль**: `secret123`
