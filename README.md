# Recommend Your Food Daily

An AI-powered personalized food and lifestyle recommendation system.

## About the Project

Recommend Your Food Daily is a web-based application designed to help users make better daily decisions through personalized food and lifestyle recommendations.

The system considers users' preferences, dietary requirements, interests, and daily budgets to provide suitable recommendations.

## Objectives

- Collect users' personal preferences and interests.
- Recommend suitable food and lifestyle activities.
- Consider users' daily budgets and dietary requirements.
- Use AI to improve personalized recommendations.
- Allow users to provide feedback and save recommendations.

## Main Features

- User Registration and Login
- User Profile Management
- Food and Lifestyle Preferences
- Food Category Management
- Food Management
- Personalized Recommendations
- AI Integration with Gemini
- Feedback and Saved Recommendations
- Activity History
- Admin Management

## Technologies Used

| Component | Technology |
|---|---|
| Frontend | Vue.js |
| Backend | PHP, Laravel |
| Database | PostgreSQL |
| AI Integration | Google Gemini API |
| API Testing | Postman |
| Version Control | Git and GitHub |

## System Architecture

Vue.js Frontend → Laravel REST API → PostgreSQL Database

Laravel Backend → Google Gemini API

## Project Structure

```text
Recommend-Your-Food-Daily/
├── backend/
│   ├── app/
│   ├── database/
│   ├── routes/
│   ├── config/
│   └── ...
├── frontend/
└── README.md
```

*Note: Update the folder structure as the frontend is developed.*

## Backend Setup

### 1. Clone the repository

```bash
git clone https://github.com/rak-smey-dev/Recommend-Your-Food-Daily.git
```

### 2. Navigate to backend

```bash
cd Recommend-Your-Food-Daily/backend
```

### 3. Install dependencies

```bash
composer install
```

### 4. Configure environment

```bash
cp .env.example .env
```

Configure your PostgreSQL database credentials in `.env`.

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Run migrations

```bash
php artisan migrate
```

### 7. Start Laravel server

```bash
php artisan serve
```

Backend URL: `http://127.0.0.1:8000`

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/auth/register` | Register |
| POST | `/api/auth/login` | Login |
| GET | `/api/auth/user` | Get authenticated user |
| POST | `/api/auth/logout` | Logout |

### Profile

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/profile` | Get profile |
| PUT | `/api/profile` | Update profile |

### Preferences

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/preferences` | Get preferences |
| PUT | `/api/preferences` | Update preferences |

### Food Categories

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/food-categories` | List categories |
| GET | `/api/food-categories/{id}` | View category |
| POST | `/api/food-categories` | Create category |
| PUT | `/api/food-categories/{id}` | Update category |
| DELETE | `/api/food-categories/{id}` | Delete category |

*Admin authorization is still under development.*

## Project Status

Currently under development.

## Repository

https://github.com/rak-smey-dev/Recommend-Your-Food-Daily

## License

Academic project developed for educational purposes.