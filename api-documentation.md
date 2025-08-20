# Arabic Learning App API Documentation

## Overview

This document describes the API endpoints for the Arabic Learning application backend. The API provides access to vocabulary, alphabet, quizzes, and arrange sentences data for the frontend React application.

## Authentication

Most endpoints require authentication using Laravel Sanctum. To authenticate, include the `Authorization: Bearer {token}` header in your requests.

To obtain a token, first log in to the admin dashboard, then make a request to get the CSRF cookie:

```
GET /sanctum/csrf-cookie
```

Then log in with your credentials:

```
POST /login
```

## Base URL

All endpoints are prefixed with `/api/`

## Public Endpoints

### 1. Get All Vocabulary

```
GET /api/vocabulary
```

**Response:**
```json
[
  {
    "id": 1,
    "word": "أَسَد",
    "translation": "Lion",
    "category": "Animals",
    "image": "images/lion.jpg",
    "voice_ar": "audio/lion_ar.mp3",
    "voice_en": "audio/lion_en.mp3",
    "created_at": "2025-08-19T10:00:00.000000Z",
    "updated_at": "2025-08-19T10:00:00.000000Z"
  }
]
```

### 2. Get Vocabulary by Category

```
GET /api/vocabulary/{category}
```

**Parameters:**
- `category` (string): The category name (e.g., "Animals", "Colors")

**Response:**
```json
[
  {
    "id": 1,
    "word": "أَسَد",
    "translation": "Lion",
    "category": "Animals",
    "image": "images/lion.jpg",
    "voice_ar": "audio/lion_ar.mp3",
    "voice_en": "audio/lion_en.mp3",
    "created_at": "2025-08-19T10:00:00.000000Z",
    "updated_at": "2025-08-19T10:00:00.000000Z"
  }
]
```

### 3. Get All Alphabet Letters

```
GET /api/alphabet
```

**Response:**
```json
[
  {
    "id": 1001,
    "letter": "أ",
    "name_en": "Alif",
    "voice_ar": "audio/alif_ar.mp3",
    "voice_en": "audio/alif_en.mp3",
    "image": "images/alif.png",
    "created_at": "2025-08-19T10:00:00.000000Z",
    "updated_at": "2025-08-19T10:00:00.000000Z"
  }
]
```

### 4. Get All Quizzes

```
GET /api/quizzes
```

**Response:**
```json
[
  {
    "id": 1,
    "type": "multiple_choice",
    "question_en": "What is the Arabic word for 'Potato'?",
    "question_ar": "ما الكلمة العربية لـ 'Potato'؟",
    "choices": [
      "بَطَاطَا",
      "جُنْدِي",
      "أَخْضَر",
      "مِمْحَاة"
    ],
    "correct_answer": "بَطَاطَا",
    "category": "Fruits and Vegetables",
    "created_at": "2025-08-19T10:00:00.000000Z",
    "updated_at": "2025-08-19T10:00:00.000000Z"
  }
]
```

### 5. Get All Arrange Sentences

```
GET /api/arrange-sentences
```

**Response:**
```json
[
  {
    "id": 1,
    "type": "arrange",
    "category": "daily",
    "correct": "أنا أحب القهوة",
    "shuffled": [
      "أحب",
      "أنا",
      "القهوة"
    ],
    "created_at": "2025-08-19T10:00:00.000000Z",
    "updated_at": "2025-08-19T10:00:00.000000Z"
  }
]
```

## Admin Endpoints (Authenticated)

### 1. Create Vocabulary

```
POST /api/vocabulary
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Parameters:**
- `word` (string, required): The Arabic word
- `translation` (string, required): English translation
- `category` (string, required): Category of the word
- `image` (file, optional): Image file for the word
- `voice_ar` (file, optional): Arabic pronunciation audio
- `voice_en` (file, optional): English pronunciation audio

**Response:**
```json
{
  "id": 1,
  "word": "أَسَد",
  "translation": "Lion",
  "category": "Animals",
  "image": "images/lion.jpg",
  "voice_ar": "audio/lion_ar.mp3",
  "voice_en": "audio/lion_en.mp3",
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T10:00:00.000000Z"
}
```

### 2. Update Vocabulary

```
PUT /api/vocabulary/{id}
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Parameters:**
- `word` (string, optional): The Arabic word
- `translation` (string, optional): English translation
- `category` (string, optional): Category of the word
- `image` (file, optional): Image file for the word
- `voice_ar` (file, optional): Arabic pronunciation audio
- `voice_en` (file, optional): English pronunciation audio

**Response:**
```json
{
  "id": 1,
  "word": "أَسَد",
  "translation": "Lion",
  "category": "Animals",
  "image": "images/lion.jpg",
  "voice_ar": "audio/lion_ar.mp3",
  "voice_en": "audio/lion_en.mp3",
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T11:00:00.000000Z"
}
```

### 3. Delete Vocabulary

```
DELETE /api/vocabulary/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```
204 No Content
```

### 4. Create Alphabet Letter

```
POST /api/alphabet
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Parameters:**
- `letter` (string, required): The Arabic letter
- `name_en` (string, required): English name of the letter
- `image` (file, optional): Image file for the letter
- `voice_ar` (file, optional): Arabic pronunciation audio
- `voice_en` (file, optional): English pronunciation audio

**Response:**
```json
{
  "id": 1001,
  "letter": "أ",
  "name_en": "Alif",
  "voice_ar": "audio/alif_ar.mp3",
  "voice_en": "audio/alif_en.mp3",
  "image": "images/alif.png",
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T10:00:00.000000Z"
}
```

### 5. Update Alphabet Letter

```
PUT /api/alphabet/{id}
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Parameters:**
- `letter` (string, optional): The Arabic letter
- `name_en` (string, optional): English name of the letter
- `image` (file, optional): Image file for the letter
- `voice_ar` (file, optional): Arabic pronunciation audio
- `voice_en` (file, optional): English pronunciation audio

**Response:**
```json
{
  "id": 1001,
  "letter": "أ",
  "name_en": "Alif",
  "voice_ar": "audio/alif_ar.mp3",
  "voice_en": "audio/alif_en.mp3",
  "image": "images/alif.png",
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T11:00:00.000000Z"
}
```

### 6. Delete Alphabet Letter

```
DELETE /api/alphabet/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```
204 No Content
```

### 7. Create Quiz

```
POST /api/quizzes
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Parameters:**
- `type` (string, required): Type of quiz (e.g., "multiple_choice")
- `question_en` (string, required): Question in English
- `question_ar` (string, required): Question in Arabic
- `choices` (array, required): Array of answer choices
- `correct_answer` (string, required): The correct answer
- `category` (string, required): Category of the quiz

**Response:**
```json
{
  "id": 1,
  "type": "multiple_choice",
  "question_en": "What is the Arabic word for 'Potato'?",
  "question_ar": "ما الكلمة العربية لـ 'Potato'؟",
  "choices": [
    "بَطَاطَا",
    "جُنْدِي",
    "أَخْضَر",
    "مِمْحَاة"
  ],
  "correct_answer": "بَطَاطَا",
  "category": "Fruits and Vegetables",
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T10:00:00.000000Z"
}
```

### 8. Update Quiz

```
PUT /api/quizzes/{id}
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Parameters:**
- `type` (string, optional): Type of quiz (e.g., "multiple_choice")
- `question_en` (string, optional): Question in English
- `question_ar` (string, optional): Question in Arabic
- `choices` (array, optional): Array of answer choices
- `correct_answer` (string, optional): The correct answer
- `category` (string, optional): Category of the quiz

**Response:**
```json
{
  "id": 1,
  "type": "multiple_choice",
  "question_en": "What is the Arabic word for 'Potato'?",
  "question_ar": "ما الكلمة العربية لـ 'Potato'؟",
  "choices": [
    "بَطَاطَا",
    "جُنْدِي",
    "أَخْضَر",
    "مِمْحَاة"
  ],
  "correct_answer": "بَطَاطَا",
  "category": "Fruits and Vegetables",
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T11:00:00.000000Z"
}
```

### 9. Delete Quiz

```
DELETE /api/quizzes/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```
204 No Content
```

### 10. Create Arrange Sentence

```
POST /api/arrange-sentences
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Parameters:**
- `type` (string, required): Type of exercise (e.g., "arrange")
- `category` (string, required): Category of the exercise
- `correct` (string, required): The correct sentence
- `shuffled` (array, required): Array of shuffled words

**Response:**
```json
{
  "id": 1,
  "type": "arrange",
  "category": "daily",
  "correct": "أنا أحب القهوة",
  "shuffled": [
    "أحب",
    "أنا",
    "القهوة"
  ],
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T10:00:00.000000Z"
}
```

### 11. Update Arrange Sentence

```
PUT /api/arrange-sentences/{id}
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

**Parameters:**
- `type` (string, optional): Type of exercise (e.g., "arrange")
- `category` (string, optional): Category of the exercise
- `correct` (string, optional): The correct sentence
- `shuffled` (array, optional): Array of shuffled words

**Response:**
```json
{
  "id": 1,
  "type": "arrange",
  "category": "daily",
  "correct": "أنا أحب القهوة",
  "shuffled": [
    "أحب",
    "أنا",
    "القهوة"
  ],
  "created_at": "2025-08-19T10:00:00.000000Z",
  "updated_at": "2025-08-19T11:00:00.000000Z"
}
```

### 12. Delete Arrange Sentence

```
DELETE /api/arrange-sentences/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```
204 No Content
```

## Error Responses

All endpoints may return the following error responses:

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "This action is unauthorized."
}
```

### 404 Not Found
```json
{
  "message": "The requested resource was not found."
}
```

### 422 Unprocessable Entity
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": [
      "Error message for the field"
    ]
  }
}
```

### 500 Internal Server Error
```json
{
  "message": "Server Error"
}
```

## Rate Limiting

The API implements rate limiting to prevent abuse. If you exceed the rate limit, you will receive a 429 Too Many Requests response:

```json
{
  "message": "Too Many Attempts."
}
```

## File Uploads

When uploading files, use multipart/form-data encoding. The following file types are supported:

- Images: JPEG, PNG, JPG, GIF (max 2MB)
- Audio: MP3, WAV, OGG (max 5MB)

## CORS Configuration

The API supports CORS requests from the frontend domain. Make sure to configure the frontend URL in the Laravel CORS settings.

## Example Usage

### Fetching Vocabulary
```javascript
fetch('/api/vocabulary')
  .then(response => response.json())
  .then(data => console.log(data));
```

### Creating Vocabulary (with authentication)
```javascript
const formData = new FormData();
formData.append('word', 'كِتَاب');
formData.append('translation', 'Book');
formData.append('category', 'School Supplies');

fetch('/api/vocabulary', {
  method: 'POST',
  headers: {
    'Authorization': 'Bearer your-token-here'
  },
  body: formData
})
.then(response => response.json())
.then(data => console.log(data));