# Laravel Models for Arabic Learning App

## 1. Vocabulary Model

File: `app/Models/Vocabulary.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    use HasFactory;

    protected $fillable = [
        'word',
        'translation',
        'category',
        'image',
        'voice_ar',
        'voice_en',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
```

## 2. Alphabet Letter Model

File: `app/Models/AlphabetLetter.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlphabetLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter',
        'name_en',
        'voice_ar',
        'voice_en',
        'image',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
```

## 3. Quiz Model

File: `app/Models/Quiz.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'question_en',
        'question_ar',
        'choices',
        'correct_answer',
        'category',
    ];

    protected $casts = [
        'choices' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
```

## 4. Arrange Sentence Model

File: `app/Models/ArrangeSentence.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArrangeSentence extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'category',
        'correct',
        'shuffled',
    ];

    protected $casts = [
        'shuffled' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
```

## API Controllers

### 1. Vocabulary Controller

File: `app/Http/Controllers/API/VocabularyController.php`

```php
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use Illuminate\Http\Request;

class VocabularyController extends Controller
{
    public function index()
    {
        $vocabularies = Vocabulary::all();
        return response()->json($vocabularies);
    }

    public function byCategory($category)
    {
        $vocabularies = Vocabulary::where('category', $category)->get();
        return response()->json($vocabularies);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'word' => 'required|string',
            'translation' => 'required|string',
            'category' => 'required|string',
            'image' => 'nullable|string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
        ]);

        $vocabulary = Vocabulary::create($validated);
        return response()->json($vocabulary, 201);
    }

    public function update(Request $request, $id)
    {
        $vocabulary = Vocabulary::findOrFail($id);
        
        $validated = $request->validate([
            'word' => 'string',
            'translation' => 'string',
            'category' => 'string',
            'image' => 'nullable|string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
        ]);

        $vocabulary->update($validated);
        return response()->json($vocabulary);
    }

    public function destroy($id)
    {
        $vocabulary = Vocabulary::findOrFail($id);
        $vocabulary->delete();
        return response()->json(null, 204);
    }
}
```

### 2. Alphabet Controller

File: `app/Http/Controllers/API/AlphabetController.php`

```php
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AlphabetLetter;
use Illuminate\Http\Request;

class AlphabetController extends Controller
{
    public function index()
    {
        $letters = AlphabetLetter::all();
        return response()->json($letters);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter' => 'required|string',
            'name_en' => 'required|string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $letter = AlphabetLetter::create($validated);
        return response()->json($letter, 201);
    }

    public function update(Request $request, $id)
    {
        $letter = AlphabetLetter::findOrFail($id);
        
        $validated = $request->validate([
            'letter' => 'string',
            'name_en' => 'string',
            'voice_ar' => 'nullable|string',
            'voice_en' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $letter->update($validated);
        return response()->json($letter);
    }

    public function destroy($id)
    {
        $letter = AlphabetLetter::findOrFail($id);
        $letter->delete();
        return response()->json(null, 204);
    }
}
```

### 3. Quiz Controller

File: `app/Http/Controllers/API/QuizController.php`

```php
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::all();
        return response()->json($quizzes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'question_en' => 'required|string',
            'question_ar' => 'required|string',
            'choices' => 'required|array',
            'correct_answer' => 'required|string',
            'category' => 'required|string',
        ]);

        $quiz = Quiz::create($validated);
        return response()->json($quiz, 201);
    }

    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'string',
            'question_en' => 'string',
            'question_ar' => 'string',
            'choices' => 'array',
            'correct_answer' => 'string',
            'category' => 'string',
        ]);

        $quiz->update($validated);
        return response()->json($quiz);
    }

    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();
        return response()->json(null, 204);
    }
}
```

### 4. Arrange Sentence Controller

File: `app/Http/Controllers/API/ArrangeSentenceController.php`

```php
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ArrangeSentence;
use Illuminate\Http\Request;

class ArrangeSentenceController extends Controller
{
    public function index()
    {
        $sentences = ArrangeSentence::all();
        return response()->json($sentences);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'category' => 'required|string',
            'correct' => 'required|string',
            'shuffled' => 'required|array',
        ]);

        $sentence = ArrangeSentence::create($validated);
        return response()->json($sentence, 201);
    }

    public function update(Request $request, $id)
    {
        $sentence = ArrangeSentence::findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'string',
            'category' => 'string',
            'correct' => 'string',
            'shuffled' => 'array',
        ]);

        $sentence->update($validated);
        return response()->json($sentence);
    }

    public function destroy($id)
    {
        $sentence = ArrangeSentence::findOrFail($id);
        $sentence->delete();
        return response()->json(null, 204);
    }
}
```

## API Routes

File: `routes/api.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\VocabularyController;
use App\Http\Controllers\API\AlphabetController;
use App\Http\Controllers\API\QuizController;
use App\Http\Controllers\API\ArrangeSentenceController;

Route::middleware('api')->group(function () {
    // Public endpoints
    Route::get('/vocabulary', [VocabularyController::class, 'index']);
    Route::get('/vocabulary/{category}', [VocabularyController::class, 'byCategory']);
    Route::get('/alphabet', [AlphabetController::class, 'index']);
    Route::get('/quizzes', [QuizController::class, 'index']);
    Route::get('/arrange-sentences', [ArrangeSentenceController::class, 'index']);
    
    // Admin endpoints (protected by auth:sanctum middleware)
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('vocabulary', VocabularyController::class)->except(['index', 'show']);
        Route::apiResource('alphabet', AlphabetController::class)->except(['index', 'show']);
        Route::apiResource('quizzes', QuizController::class)->except(['index', 'show']);
        Route::apiResource('arrange-sentences', ArrangeSentenceController::class)->except(['index', 'show']);
    });
});
```

## Admin Dashboard Controllers

### Dashboard Controller

File: `app/Http/Controllers/Admin/DashboardController.php`

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use App\Models\Quiz;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vocabulary' => Vocabulary::count(),
            'total_quizzes' => Quiz::count(),
            'categories' => Vocabulary::select('category')->distinct()->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
```

## File Upload Handling

### Media Controller

File: `app/Http/Controllers/API/MediaController.php`

```php
<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $request->file('image')->store('images', 'public');
        
        return response()->json([
            'path' => $path,
            'url' => Storage::url($path)
        ]);
    }

    public function uploadAudio(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav,ogg|max:5120',
        ]);

        $path = $request->file('audio')->store('audio', 'public');
        
        return response()->json([
            'path' => $path,
            'url' => Storage::url($path)
        ]);
    }
}
```

## Authentication Setup

For authentication, we'll use Laravel Sanctum for API token authentication and Laravel Breeze for the admin dashboard authentication.

### Auth Routes

File: `routes/auth.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Controllers\CsrfCookieController;

Route::get('/csrf-cookie', [CsrfCookieController::class, 'show']);

// Admin auth routes
Route::middleware('web')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});
```

## Database Seeding

### Vocabulary Seeder

File: `database/seeders/VocabularySeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vocabulary;

class VocabularySeeder extends Seeder
{
    public function run()
    {
        // This would be populated with the existing data from the React app
        // For now, we'll just show the structure
        $vocabularies = [
            // Existing vocabulary data would go here
        ];

        foreach ($vocabularies as $vocabulary) {
            Vocabulary::create($vocabulary);
        }
    }
}
```

## Configuration Files

### Filesystem Configuration

File: `config/filesystems.php`

```php
<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],
    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],
];
```

## Environment Configuration

### .env Configuration

```
APP_NAME="Arabic Learning App"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arabic_learning
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESESSION_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"