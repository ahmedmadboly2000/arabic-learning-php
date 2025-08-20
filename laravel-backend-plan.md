# Laravel Backend and Dashboard Plan for Arabic Learning App

## Project Structure

```
arabic-learning/
├── frontend/                 # Existing React app
├── backend/                  # New Laravel backend
│   ├── app/
│   ├── config/
│   ├── database/
│   │   ├── migrations/
│   │   │   ├── 2025_08_19_000001_create_vocabularies_table.php
│   │   │   ├── 2025_08_19_000002_create_alphabet_letters_table.php
│   │   │   ├── 2025_08_19_000003_create_quizzes_table.php
│   │   │   └── 2025_08_19_000004_create_arrange_sentences_table.php
│   ├── public/
│   ├── resources/
│   ├── routes/
│   └── ...
└── README.md
```

## Database Schema

### 1. Vocabulary Table
```php
Schema::create('vocabularies', function (Blueprint $table) {
    $table->id();
    $table->string('word');
    $table->string('translation');
    $table->string('category');
    $table->string('image')->nullable();
    $table->string('voice_ar')->nullable();
    $table->string('voice_en')->nullable();
    $table->timestamps();
});
```

### 2. Alphabet Table
```php
Schema::create('alphabet_letters', function (Blueprint $table) {
    $table->id();
    $table->string('letter');
    $table->string('name_en');
    $table->string('voice_ar')->nullable();
    $table->string('voice_en')->nullable();
    $table->string('image')->nullable();
    $table->timestamps();
});
```

### 3. Quizzes Table
```php
Schema::create('quizzes', function (Blueprint $table) {
    $table->id();
    $table->string('type'); // multiple_choice, etc.
    $table->string('question_en');
    $table->string('question_ar');
    $table->json('choices');
    $table->string('correct_answer');
    $table->string('category');
    $table->timestamps();
});
```

### 4. Arrange Sentences Table
```php
Schema::create('arrange_sentences', function (Blueprint $table) {
    $table->id();
    $table->string('type');
    $table->string('category');
    $table->string('correct');
    $table->json('shuffled');
    $table->timestamps();
});
```

## API Endpoints

### Public Endpoints (No Authentication Required)
- `GET /api/vocabulary` - Get all vocabulary items
- `GET /api/vocabulary/{category}` - Get vocabulary by category
- `GET /api/alphabet` - Get all alphabet letters
- `GET /api/quizzes` - Get all quizzes
- `GET /api/arrange-sentences` - Get all arrange sentences

### Admin Endpoints (Authentication Required)
- `POST /api/vocabulary` - Create new vocabulary item
- `PUT /api/vocabulary/{id}` - Update vocabulary item
- `DELETE /api/vocabulary/{id}` - Delete vocabulary item
- `POST /api/alphabet` - Create new alphabet letter
- `PUT /api/alphabet/{id}` - Update alphabet letter
- `DELETE /api/alphabet/{id}` - Delete alphabet letter
- `POST /api/quizzes` - Create new quiz
- `PUT /api/quizzes/{id}` - Update quiz
- `DELETE /api/quizzes/{id}` - Delete quiz
- `POST /api/arrange-sentences` - Create new arrange sentence
- `PUT /api/arrange-sentences/{id}` - Update arrange sentence
- `DELETE /api/arrange-sentences/{id}` - Delete arrange sentence

## Dashboard Features

### 1. Authentication
- Login/Logout functionality
- User management (for multiple admin users)

### 2. Content Management
- Vocabulary management (CRUD operations)
- Alphabet letters management
- Quizzes management
- Arrange sentences management

### 3. Media Management
- Upload images for vocabulary items
- Upload audio files for pronunciation

### 4. Statistics and Analytics
- Total vocabulary count by category
- Quiz completion statistics
- User engagement metrics

### 5. Data Import/Export
- Import data from JSON files
- Export data to JSON/CSV formats

## Laravel Implementation Plan

### Phase 1: Setup and Database
1. Create new Laravel project
2. Set up database connections
3. Create migration files
4. Run migrations

### Phase 2: API Development
1. Create models for each entity
2. Create controllers with CRUD operations
3. Define API routes
4. Implement file upload functionality
5. Add validation and error handling

### Phase 3: Admin Dashboard
1. Set up authentication (Laravel Breeze)
2. Create dashboard layout
3. Implement content management pages
4. Add statistics and analytics
5. Implement search and filtering

### Phase 4: Testing and Deployment
1. Test all API endpoints
2. Test dashboard functionality
3. Optimize performance
4. Create documentation

## Security Considerations

1. API rate limiting
2. Input validation and sanitization
3. File upload restrictions
4. Authentication and authorization
5. HTTPS enforcement
6. SQL injection prevention

## File Storage

- Images: `/storage/app/public/images/`
- Audio: `/storage/app/public/audio/`
- Use Laravel's storage linking feature

## Deployment Considerations

1. Environment configuration
2. Database migration on deployment
3. Storage linking
4. Caching strategy
5. Queue workers for file processing

## Laravel Migration Files

### 1. Vocabularies Migration
File: `database/migrations/2025_08_19_000001_create_vocabularies_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();
            $table->string('word');
            $table->string('translation');
            $table->string('category');
            $table->string('image')->nullable();
            $table->string('voice_ar')->nullable();
            $table->string('voice_en')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vocabularies');
    }
};
```

### 2. Alphabet Letters Migration
File: `database/migrations/2025_08_19_000002_create_alphabet_letters_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alphabet_letters', function (Blueprint $table) {
            $table->id();
            $table->string('letter');
            $table->string('name_en');
            $table->string('voice_ar')->nullable();
            $table->string('voice_en')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('alphabet_letters');
    }
};
```

### 3. Quizzes Migration
File: `database/migrations/2025_08_19_000003_create_quizzes_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('question_en');
            $table->string('question_ar');
            $table->json('choices');
            $table->string('correct_answer');
            $table->string('category');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quizzes');
    }
};
```

### 4. Arrange Sentences Migration
File: `database/migrations/2025_08_19_000004_create_arrange_sentences_table.php`
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('arrange_sentences', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('category');
            $table->string('correct');
            $table->json('shuffled');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('arrange_sentences');
    }
};