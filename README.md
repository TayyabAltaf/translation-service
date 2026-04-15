# Laravel Translation Service

This is a scalable API-driven Translation Management Service built for DigitalTolk test.

Project path:
C:\xampp\htdocs\tayyab-test-for-translation-service

Screenshots folder:
C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots

This project provides a backend API for managing translations across multiple locales with tagging, search, and export functionality. It is designed with scalability, clean architecture (SOLID principles), and performance optimization in mind.

Start up steps (simple)

1) Open project in terminal:
cd C:\xampp\htdocs\tayyab-test-for-translation-service

2) Install packages:
composer install

3) Copy env:
copy .env.example .env

4) Set DB in .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=test_translation
DB_USERNAME=root
DB_PASSWORD=

5) Run setup:
php artisan key:generate
php artisan migrate --seed

6) Start app:
php artisan serve

7) Get token:
POST http://127.0.0.1:8000/api/v1/auth/token

Body:
json
{
  "email": "test@example.com",
  "password": "password",
  "token_name": "my-token"
}

Use header:
Authorization: Bearer <token>

Requirement checklist (same sequence as PDF)

Task requirements

1) Store translations for multiple locales (en, fr, es) and allow new locales  
Files:
database/migrations/2026_04_15_064609_create_translations_table.php  
config/translations.php  

2) Tag translations for context (mobile, desktop, web)  
Files:
database/migrations/2026_04_15_064610_create_tags_table.php  
database/migrations/2026_04_15_064616_create_translation_tag_table.php  
app/Models/Translation.php  
app/Models/Tag.php  

3) Endpoints for create, update, view, search by tags, keys, content  
Routes:
POST /api/v1/translations  
PUT/PATCH /api/v1/translations/{translation}  
GET /api/v1/translations/{translation}  
GET /api/v1/translations  

Files:
routes/api.php  
app/Http/Controllers/Api/V1/TranslationController.php  
app/Services/TranslationService.php  

4) JSON export endpoint for frontend  
Route:
GET /api/v1/export  

Files:
app/Http/Controllers/Api/V1/ExportController.php  
app/Services/TranslationExportService.php  

5) JSON endpoint always returns updated translations  
Reads database on every request ensuring real-time updates  
File:
app/Services/TranslationExportService.php  

Performance requirements

All endpoints tested locally with 100,000+ records:

- ~200ms for search endpoints  
- tags endpoint ~236ms  
- export ~5.38s (depends on machine & dataset size)  

Command for 100k+ records:

php artisan translations:seed-bulk --count=100000 --chunk=1000  

File:
app/Console/Commands/SeedTranslationsCommand.php  

Implemented with chunking for performance and scalability.

Technical requirements

PSR-12 standard followed and scalable schema designed.

SOLID principles implemented:
- Controllers handle HTTP layer
- Services contain business logic
- Requests handle validation

Optimized SQL queries with indexes and pagination.

Token-based authentication implemented using Laravel Sanctum.

No external library used for CRUD/translation logic — fully custom implementation.

Plus points

Docker setup: Not included due to scope  
CDN support: Basic cache headers added on export endpoint  
Test coverage >95%: Not included due to time constraint  
Swagger/OpenAPI: Not included due to time constraint  
Unit/feature tests: Not included due to time constraint  

Deliverables

- GitHub repository with complete code
- README with setup instructions
- Screenshots of operations and performance testing