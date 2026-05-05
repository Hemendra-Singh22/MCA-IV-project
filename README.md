# CropSaathi AI

CropSaathi AI is a web-based soil-health and crop recommendation system built with a PHP frontend and a Python Flask backend. It helps users enter soil information, view district-wise soil testing labs, analyze soil health, and receive crop and fertilizer guidance based on soil values and live weather conditions.

## Overview

The project combines:
- User registration and login
- Rajasthan district selection
- Soil testing lab discovery through an embedded interactive map
- Crop prediction using a trained Random Forest model
- Soil-health scoring
- Fertilizer planning with weather-aware guidance
- Report history storage
- Follow-up chat-based advisory support

> Note: The Flask backend in `app.py` is labeled as **Krishi Mitra AI V28.4** in the source code. This repository is the CropSaathi AI project implementation.

## Features

- User registration and login using PHP and MySQL
- District-wise soil lab lookup
- Interactive map view for lab locations
- Crop prediction from soil parameters: N, P, K, pH, temperature, humidity, and rainfall
- Soil-health score calculation
- Fertilizer recommendations with weather-aware timing notes
- Support for soil-report image upload and extraction workflow
- History page for past analyses
- Chat endpoint for follow-up advisory queries
- SQLite weather cache for reduced repeated API calls

## Tech Stack

- **Frontend:** PHP, HTML, CSS, JavaScript
- **Backend:** Python, Flask, Flask-CORS
- **Machine Learning:** scikit-learn, Joblib
- **Data Processing:** Pandas
- **Database:** MySQL, SQLite
- **APIs / Services:** Live weather API integration, Ollama-based local model inference
- **Image Handling:** Pillow

## Main Files

- `index.php` – landing page
- `Login2.php`, `Login.php` – authentication screens
- `insert.php`, `insert1.php` – registration and login handlers
- `labs.php`, `district.php` – lab search and district-wise lab display
- `Map.html` – interactive map content
- `history.php` – previous analysis history
- `insights.php` – analysis/advisory interface
- `about.php` – project/about page
- `app.py` – Flask analysis and chat backend
- `train_model.py` – model training script
- `Crop_recommendation.csv` – training dataset
- `crop_brain.pkl` – trained crop model
- `farm_data.db` – SQLite cache database

## How It Works

1. The user creates an account or logs in.
2. The user selects a district in Rajasthan.
3. The system fetches live weather data for that district.
4. Soil values are either entered directly or extracted from an uploaded report image.
5. The trained model predicts the most suitable crop.
6. The system calculates a soil-health score.
7. A fertilizer plan is generated using soil values and weather conditions.
8. The advisory output is stored for history and can be followed up through chat.

## Setup Instructions

### PHP part
1. Place the project inside your Apache server directory, such as `htdocs`.
2. Create the required MySQL database for the PHP pages.
3. Import or create the tables used by the application.
4. Update database credentials in `db_connect.php` if needed.
5. Start Apache and MySQL, then open `index.php` in the browser.

### Flask part
1. Install Python dependencies:
   ```bash
   pip install flask flask-cors pandas joblib pillow requests mysql-connector-python ollama scikit-learn
   ```
2. Make sure `crop_brain.pkl` and `farm_data.db` are present in the project folder.
3. Run the training script only if you want to retrain the model:
   ```bash
   python train_model.py
   ```
4. Start the Flask app:
   ```bash
   python app.py
   ```
5. The backend runs on `http://localhost:5000`.

## Database Notes

The Flask backend writes advisory history into a MySQL database named `soil_health` and expects a `soil_reports` table for saving analysis results. The PHP part also uses MySQL for user accounts.

## External Requirements

The backend code uses local Ollama inference models:
- `qwen2.5vl:7b`
- `llama3.2`

If those models are not available locally, the code falls back to deterministic behavior for crop/advisory generation.

## Project Summary

This project is designed to combine database handling, weather integration, crop recommendation, and farmer guidance in a single application.

## Author

Hemendra Singh Charan
