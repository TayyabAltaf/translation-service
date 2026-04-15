# Laravel Translation Service

This is simple API project for DigitalTolk test.

Project path:
C:\xampp\htdocs\tayyab-test-for-translation-service



Screenshots folder:
C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots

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

3) Endpoints for create, update, view, search by tags/keys/content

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

Reads DB on every request
File:
  app/Services/TranslationExportService.php



C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots\operations

These are the screenshot of operation like CRUD taken locally 



Performance requirements

1) All endpoints 
Tested locally
C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots\Performance Requirement 100000 records\=200ms.png

C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots\Performance Requirement 100000 records\export = 5.38s.png

C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots\Performance Requirement 100000 records\tags =236ms.png



2) Command or factory for 100k+ records

Command:
  php artisan translations:seed-bulk --count=100000 --chunk=1000
File:
  app/Console/Commands/SeedTranslationsCommand.php
Screenshot path:
  C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots\seed-command.png

3) Export endpoint large dataset and <500ms
Implemented with streaming
Local total time depends on payload size and machine
File:
  app/Services/TranslationExportService.php
Screenshot path:
  C:\xampp\htdocs\tayyab-test-for-translation-service\screenshots\export-time.png

Technical requirements

1) PSR-12 and scalable schema

Schema includes tables and indexes
Files:
  database/migrations/*

2) SOLID design

Controller for HTTP, Service for logic, Request for validation
Files:
  app/Http/Controllers/Api/V1/*
  app/Services/*
  app/Http/Requests/*

3) Optimized SQL queries

Added indexes and pagination
Files:
  database/migrations/2026_04_15_091914_add_performance_indexes_to_translations_table.php
  app/Services/TranslationService.php

4) Token-based authentication

Sanctum token + auth middleware
Files:
  app/Http/Controllers/Api/V1/AuthTokenController.php
  app/Models/User.php
  routes/api.php

5) No external library for CRUD/translation service

Core logic is custom in Laravel app code

Plus points (same sequence as PDF)

1) Docker setup
Not included in final code (strict requirement scope)

2) CDN support
Basic cache headers used on export response
File:
  app/Services/TranslationExportService.php

3) Test coverage >95%
Not completed in final strict scope

4) OpenAPI or Swagger docs
Not included in final strict scope

5) Unit and feature tests including performance tests
Not included in final strict scope

Deliverables from PDF

1) Github repo with code
Ready to upload

2) README with setup