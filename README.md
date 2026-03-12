# AI Reflect

AI Reflect is a reflection journaling web application with AI-powered mood detection and analytics.

## Features

- User authentication (Laravel Sanctum)
- Write reflections
- Edit & delete reflections
- AI mood detection
- Reflection history
- Mood statistics dashboard
- Chart.js visualization

## Tech Stack

Backend:
- Laravel API
- Sanctum Authentication
- MySQL

Frontend:
- HTML
- JavaScript (Fetch API)
- Chart.js

## API Endpoints

POST /api/register  
POST /api/login  
GET /api/reflections  
POST /api/reflections  
PUT /api/reflections/{id}  
DELETE /api/reflections/{id}

## Screenshots
![Login](screenshots/login.png)
![Write Reflections](screenshots/write.png)
![Reflections History](screenshots/history.png)
![Dashboard](screenshots/dashboard.png)

## Future Improvements

- AI reflection insights
- Weekly reflection reports
- Mobile app version