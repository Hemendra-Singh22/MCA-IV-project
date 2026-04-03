# =====================================================
# KRISHI MITRA AI - V28.4 (WEATHER-AWARE AGRONOMIC ENGINE)
# Accurate Rajasthan weather routing + weather-aware fertilizer and advisory logic
# =====================================================

import json
import re
import time
import joblib
import ollama
import sqlite3
import requests
import mysql.connector
import pandas as pd
import base64
from datetime import datetime, timedelta
from flask import Flask, request, jsonify
from flask_cors import CORS
from PIL import Image
import io

# ── 1. HARDWARE & MODEL CONFIGURATION ────────────────
VISION_MODEL = "qwen2.5vl:7b"
TEXT_MODEL = "llama3.2"
# ─────────────────────────────────────────────────────

print("⏳ Initializing Krishi Mitra AI V28.4 (Weather-Aware Agronomy)")
print(f"   ► Vision Node: {VISION_MODEL} (GPU - num_gpu: 1)")
print(f"   ► Logic Node:  {TEXT_MODEL} (CPU Locked)")

app = Flask(__name__)
CORS(app)

try:
    ml_model = joblib.load("crop_brain.pkl")
    print("✅ ML Crop Model Loaded.")
except Exception:
    ml_model = None
    print("⚠️ ML Crop Model Missing. Using dynamic fallbacks.")

chat_memory = {}

# =====================================================
# 2. DATABASES & WEATHER
# =====================================================

WEATHER_CACHE_TTL = timedelta(minutes=20)

def init_db():
    conn = sqlite3.connect("farm_data.db")
    c = conn.cursor()
    c.execute(
        """CREATE TABLE IF NOT EXISTS weather_cache
           (district TEXT PRIMARY KEY, temp REAL, humidity REAL,
            rainfall REAL, last_updated DATETIME)"""
    )
    conn.commit()
    conn.close()

# Canonical Rajasthan district coordinates.
RAJASTHAN_COORDS = {
    "Ajmer": {"lat": 26.449896, "lon": 74.639915},
    "Alwar": {"lat": 27.560932, "lon": 76.625015},
    "Balotra": {"lat": 25.830870, "lon": 72.240120},
    "Banswara": {"lat": 23.546757, "lon": 74.433830},
    "Baran": {"lat": 25.101145, "lon": 76.513161},
    "Barmer": {"lat": 25.753155, "lon": 71.418060},
    "Beawar": {"lat": 26.100735, "lon": 74.319077},
    "Bharatpur": {"lat": 27.216982, "lon": 77.489517},
    "Bhilwara": {"lat": 25.346251, "lon": 74.636383},
    "Bikaner": {"lat": 28.027138, "lon": 73.302155},
    "Bundi": {"lat": 25.430513, "lon": 75.649902},
    "Chittorgarh": {"lat": 24.879999, "lon": 74.629997},
    "Churu": {"lat": 28.292290, "lon": 74.966583},
    "Dausa": {"lat": 26.894478, "lon": 76.334824},
    "Deeg": {"lat": 27.472399, "lon": 77.324974},
    "Deedwana-Kuchaman": {"lat": 27.404118, "lon": 74.577072},
    "Dholpur": {"lat": 26.702518, "lon": 77.893394},
    "Dungarpur": {"lat": 23.848301, "lon": 73.721497},
    "Gangapur City": {"lat": 26.472044, "lon": 76.717628},
    "Hanumangarh": {"lat": 29.625996, "lon": 74.287491},
    "Jaipur": {"lat": 26.915000, "lon": 75.820000},
    "Jaipur-Rural": {"lat": 26.915000, "lon": 75.820000},
    "Jaisalmer": {"lat": 26.911661, "lon": 70.922928},
    "Jalore": {"lat": 25.344481, "lon": 72.625374},
    "Jhalawar": {"lat": 24.597349, "lon": 76.160980},
    "Jhunjhunu": {"lat": 28.128876, "lon": 75.399506},
    "Jodhpur": {"lat": 26.263863, "lon": 73.008957},
    "Jodhpur-Rural": {"lat": 26.263863, "lon": 73.008957},
    "Karauli": {"lat": 26.491680, "lon": 77.017670},
    "Khairthal-Tijara": {"lat": 27.933743, "lon": 76.853127},
    "Kota": {"lat": 25.180000, "lon": 75.830000},
    "Kotputli-Behror": {"lat": 27.790831, "lon": 76.240597},
    "Nagaur": {"lat": 27.207006, "lon": 73.742294},
    "Neem Ka Thana": {"lat": 27.738001, "lon": 75.782997},
    "Pali": {"lat": 25.771315, "lon": 73.323685},
    "Phalodi": {"lat": 27.131235, "lon": 72.358925},
    "Pratapgarh": {"lat": 24.033779, "lon": 74.780469},
    "Rajsamand": {"lat": 25.066700, "lon": 73.883301},
    "Salumber": {"lat": 24.138653, "lon": 74.038826},
    "Sawai Madhopur": {"lat": 25.983334, "lon": 76.366669},
    "Sikar": {"lat": 27.615406, "lon": 75.125885},
    "Sirohi": {"lat": 24.882618, "lon": 72.858894},
    "Sri Ganganagar": {"lat": 29.903839, "lon": 73.877190},
    "Tonk": {"lat": 26.165730, "lon": 75.795769},
    "Udaipur": {"lat": 24.571270, "lon": 73.691544},
}

# Normalization aliases for UI / user-input variants
DISTRICT_ALIASES = {
    "gangapur": "Gangapur City",
    "gangapur city": "Gangapur City",
    "sawai madhopur": "Sawai Madhopur",
    "sri ganganagar": "Sri Ganganagar",
    "ganganagar": "Sri Ganganagar",
    "neem ka thana": "Neem Ka Thana",
    "deedwana kuchaman": "Deedwana-Kuchaman",
    "jodhpur rural": "Jodhpur-Rural",
    "jaipur rural": "Jaipur-Rural",
    "khairthal tijara": "Khairthal-Tijara",
    "kotputli behror": "Kotputli-Behror",
}

def _district_key(name):
    if not name:
        return ""
    return re.sub(r"[\s_\-]+", " ", str(name)).strip().lower()

def canonical_district_name(district):
    key = _district_key(district)
    if key in DISTRICT_ALIASES:
        return DISTRICT_ALIASES[key]
    return district.strip() if district else "Jaipur"

def _first_present(mapping, *keys):
    if not isinstance(mapping, dict):
        return None
    for key in keys:
        if mapping.get(key) is not None:
            return mapping.get(key)
    return None

def _parse_iso_datetime(dt_str):
    if not dt_str:
        return None
    try:
        return datetime.fromisoformat(dt_str.replace("Z", "+00:00"))
    except Exception:
        return None

def _nearest_hourly_value(times, values, target_time):
    if not times or not values or target_time is None:
        return None

    parsed_times = []
    for t in times:
        parsed = _parse_iso_datetime(t)
        parsed_times.append(parsed)

    valid = [(i, t) for i, t in enumerate(parsed_times) if t is not None]
    if not valid:
        return None

    idx = min(valid, key=lambda item: abs(item[1] - target_time))[0]
    try:
        return values[idx]
    except Exception:
        return None

def _fetch_open_meteo_weather(district):
    canonical = canonical_district_name(district)
    coords = RAJASTHAN_COORDS.get(canonical)

    if not coords:
        canonical = "Jaipur"
        coords = RAJASTHAN_COORDS[canonical]

    params = {
        "latitude": coords["lat"],
        "longitude": coords["lon"],
        "current": "temperature_2m,relative_humidity_2m,precipitation",
        "hourly": "temperature_2m,relative_humidity_2m,precipitation",
        "timezone": "Asia/Kolkata",
        "forecast_days": 1,
    }

    last_error = None
    for attempt in range(3):
        try:
            res = requests.get(
                "https://api.open-meteo.com/v1/forecast",
                params=params,
                timeout=10,
            )
            res.raise_for_status()
            data = res.json()

            current = data.get("current") or data.get("current_weather") or {}
            hourly = data.get("hourly") or {}
            current_time = _parse_iso_datetime(current.get("time"))

            temp = _first_present(current, "temperature_2m", "temperature")
            humidity = _first_present(current, "relative_humidity_2m", "relative_humidity")
            rainfall = _first_present(current, "precipitation", "rain")

            if temp is None:
                temp = _nearest_hourly_value(
                    hourly.get("time", []),
                    hourly.get("temperature_2m", []),
                    current_time,
                )

            if humidity is None:
                humidity = _nearest_hourly_value(
                    hourly.get("time", []),
                    hourly.get("relative_humidity_2m", []),
                    current_time,
                )

            if rainfall is None:
                rainfall = _nearest_hourly_value(
                    hourly.get("time", []),
                    hourly.get("precipitation", []),
                    current_time,
                )

            if temp is None:
                temp = 30.0
            if humidity is None:
                humidity = 50.0
            if rainfall is None:
                rainfall = 0.0

            return {
                "district": canonical,
                "temp": float(temp),
                "humidity": float(humidity),
                "rainfall": float(rainfall),
                "last_updated": datetime.now(),
            }

        except Exception as e:
            last_error = e
            time.sleep(0.6 * (attempt + 1))

    raise last_error

def get_live_weather(district):
    """
    Returns temp, humidity, rainfall for the requested district.
    Uses a short-lived SQLite cache and Open-Meteo current fields.
    """
    canonical = canonical_district_name(district)

    conn = sqlite3.connect("farm_data.db")
    c = conn.cursor()
    c.execute(
        "SELECT temp, humidity, rainfall, last_updated FROM weather_cache WHERE district=?",
        (canonical,),
    )
    row = c.fetchone()

    now = datetime.now()

    if row and row[3]:
        try:
            cached_time = datetime.strptime(row[3], "%Y-%m-%d %H:%M:%S")
            if (now - cached_time) < WEATHER_CACHE_TTL:
                conn.close()
                return row[0], row[1], row[2]
        except Exception:
            pass

    try:
        weather = _fetch_open_meteo_weather(canonical)

        c.execute(
            """INSERT INTO weather_cache VALUES(?,?,?,?,?)
               ON CONFLICT(district) DO UPDATE SET
               temp=excluded.temp,
               humidity=excluded.humidity,
               rainfall=excluded.rainfall,
               last_updated=excluded.last_updated""",
            (
                weather["district"],
                weather["temp"],
                weather["humidity"],
                weather["rainfall"],
                weather["last_updated"].strftime("%Y-%m-%d %H:%M:%S"),
            ),
        )
        conn.commit()
        conn.close()
        return weather["temp"], weather["humidity"], weather["rainfall"]

    except Exception as e:
        print(f"⚠️ Weather fetch failed for {canonical}: {e}")

        if row:
            conn.close()
            return row[0], row[1], row[2]

        conn.close()
        return 30.0, 50.0, 0.0

def save_to_mysql(user_id, district, data, crop, message):
    try:
        conn = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="soil_health",
        )
        cursor = conn.cursor()

        query = """
            INSERT INTO soil_reports
            (user_id, district, n_level, p_level, k_level, ph_level, predicted_crop, ai_advice)
            VALUES (%s, %s, %s, %s, %s, %s, %s, %s)
        """

        values = (
            int(user_id),
            canonical_district_name(district),
            data["N"],
            data["P"],
            data["K"],
            data["ph"],
            crop,
            message,
        )

        cursor.execute(query, values)
        conn.commit()
        cursor.close()
        conn.close()

    except Exception as e:
        print(f"   ⚠️ Database Warning: Ensure XAMPP/MariaDB is running. Error: {e}")


# =====================================================
# 3. AGRONOMIC VALIDATION & CLASSIFICATION ENGINE
# =====================================================

def detect_report_type(raw_dict):
    return "STANDARD_PPM"


VALID_UNITS = [
    "ppm", "lb/a", "lbs/acre", "lb/acre",
    "kg/ha", "mg/kg", "mg/dm3",
    "lb/100 lb", "%", "dimensionless", "h2o"
]


def _clean_text(txt):
    if not txt:
        return ""
    txt = txt.lower()
    txt = re.sub(r"\b(vh|h|m|l|vl|g)\b", "", txt)
    return txt.strip()


def validate_extraction(nut_key, block, report_type):
    """
    Balanced deterministic validator.
    Accept valid VLM values.
    Block obvious wrong-column drift.
    """

    if not block or block.get("raw_value") is None:
        return False, "Null value extracted by VLM."

    header = _clean_text(str(block.get("section_title", "")))
    unit = _clean_text(str(block.get("unit", "")))

    if any(word in header for word in [
        "recommend", "apply", "rate", "application", "target", "fertilizer"
    ]):
        return False, "Detected recommendation section."

    if re.search(r"\b(p2o5|k2o)\b", header):
        return False, "Oxide fertilizer form detected."

    if nut_key in ["N", "P", "K"]:
        if any(x in header for x in ["magnesium", " mg", "calcium", " ca"]):
            return False, "Header belongs to different nutrient column."

    allowed_containers = [
        "soil nutrient levels",
        "additional results",
        "plant nutrients",
        "test results",
    ]

    if header in allowed_containers:
        pass

    if nut_key == "ph":
        return True, "Valid pH."

    if unit == "" or unit == "none":
        return True, "No unit provided."

    if any(u in unit for u in VALID_UNITS):
        return True, "Unit accepted."

    return False, f"Invalid unit '{unit}'."


def clean_and_convert(val, unit, nut_key, report_type, is_index):
    try:
        val = float(val)
    except Exception:
        return None

    if nut_key == "ph":
        return round(val, 2)

    u = _clean_text(unit)

    if "ppm" in u or "mg/kg" in u or "mg/dm3" in u or u == "":
        return round(val, 2)

    if "lb" in u and ("acre" in u or "a" in u):
        return round(val * 1.12, 2)

    if "kg/ha" in u:
        return round(val / 2.24, 2)

    return None


_BOUNDS = {
    "N": (0, 500),
    "P": (0, 1000),
    "K": (0, 2000),
    "ph": (3.5, 9.5),
}


def apply_limits(nut, val):
    if val is None:
        return None

    if nut == "ph" and 35 <= val <= 90:
        val = val / 10.0

    lo, hi = _BOUNDS[nut]
    if lo <= val <= hi:
        return val

    return None


# =====================================================
# 4. QWEN 7B VISION EXTRACTION (ANCHORED PROMPT)
# =====================================================

V28_PROMPT = """You are an expert agronomist extracting data from a soil test report.
Locate the exact soil baseline measurements for Sample 1.

CRITICAL RULES:
1. Identify the lab type. Look for "NCDA", "Mehlich-3 Extraction", "P-I", or "K-I" and place it in report_metadata.
2. Extract values for Nitrogen (N), Phosphorus (P), Potassium (K), Soil pH, AND Calcium (Ca) and Magnesium (Mg). (Extracting Ca and Mg prevents column drift).
3. For "section_title", extract the exact column/row label directly attached to the number. Do not use generic page titles.
4. REJECT FERTILIZER: Do not extract P2O5 or K2O headers. We only want elemental P and K. Do not extract application rates (lb/acre recommendations).
5. DO NOT extract "Organic Matter" as Phosphorus.
6. Ignore single/double letter rating codes (L, M, H, VH, VL, G) next to numbers.

Output ONLY valid JSON matching this exact schema:
{
  "report_metadata": "<Extract lab name, or words like Mehlich-3, NCDA if visible>",
  "N": { "raw_value": <number/null>, "unit": "<string/null>", "section_title": "<exact_header>", "is_index": <bool> },
  "P": { "raw_value": <number/null>, "unit": "<string/null>", "section_title": "<exact_header>", "is_index": <bool> },
  "K": { "raw_value": <number/null>, "unit": "<string/null>", "section_title": "<exact_header>", "is_index": <bool> },
  "ph": { "raw_value": <number/null>, "unit": "<string/null>", "section_title": "<exact_header>", "is_index": <bool> },
  "Ca": { "raw_value": <number/null>, "unit": "<string/null>", "section_title": "<exact_header>", "is_index": <bool> },
  "Mg": { "raw_value": <number/null>, "unit": "<string/null>", "section_title": "<exact_header>", "is_index": <bool> }
}"""


def extract_vision_data(image_bytes, filename):
    print(f"\n[DEBUG] --- STAGE 1: QWEN 7B VISION EXTRACTION ---")
    print(f"   📄 File: {filename}")

    img = Image.open(io.BytesIO(image_bytes)).convert("RGB")
    img.thumbnail((1024, 1024), Image.Resampling.LANCZOS)
    buf = io.BytesIO()
    img.save(buf, format="JPEG", quality=85)
    b64_img = base64.b64encode(buf.getvalue()).decode("utf-8")

    try:
        resp = ollama.chat(
            model=VISION_MODEL,
            messages=[{"role": "user", "content": V28_PROMPT, "images": [b64_img]}],
            format="json",
            options={"temperature": 0.0, "seed": 42, "num_gpu": 1, "num_ctx": 4096},
        )

        raw = re.sub(r"```(?:json)?|```", "", resp["message"]["content"]).strip()
        data = json.loads(raw)
        print(f"   🤖 Qwen-VL Raw Dict:\n   {json.dumps(data, indent=2)}")

        report_type = detect_report_type(data)
        print(f"\n[DEBUG] --- STAGE 1.5: REPORT CLASSIFICATION ---")
        print(f"   🏷️ Detected Format: {report_type}")

        final_data = {"N": None, "P": None, "K": None, "ph": None}

        print("\n[DEBUG] --- STAGE 2: DETERMINISTIC LOGIC ---")
        for nut in ["N", "P", "K", "ph"]:
            block = data.get(nut, {})
            raw_val = block.get("raw_value")
            raw_unit = block.get("unit")
            sec_title = block.get("section_title")
            is_idx = block.get("is_index", False)

            print(f"   ⚙️ Processing {nut}: {raw_val} {raw_unit} (Sec: {sec_title})")

            is_valid, reason = validate_extraction(nut, block, report_type)

            if is_valid:
                converted = clean_and_convert(raw_val, raw_unit, nut, report_type, is_idx)
                final_val = apply_limits(nut, converted)

                if final_val is not None:
                    print(f"      ✅ Accepted: {final_val}")
                    final_data[nut] = final_val
                else:
                    final_data[nut] = None
            else:
                print(f"      ↳ Rejected: {reason}")
                final_data[nut] = None

        confidence = (sum(1 for v in final_data.values() if v is not None) / 4) * 100
        print(f"\n   🎯 Final Validated: {final_data} | Conf: {confidence}%")
        return final_data, confidence

    except Exception as e:
        print(f"   ❌ Vision Extraction Failed: {e}")
        return {"N": None, "P": None, "K": None, "ph": None}, 0


# =====================================================
# 5. CROP ML & FERTILIZER ENGINE
# =====================================================

def calculate_soil_health(n, p, k, ph):
    ns = min(n / 280, 1) * 100
    ps = min(p / 50, 1) * 100
    ks = min(k / 200, 1) * 100
    return round(min(max((ns + ps + ks) / 3 * 0.7 + max(0, 100 - abs(6.5 - ph) * 20) * 0.3, 0), 100), 2)


CROP_TARGETS = {
    "rice": {"N": 120, "P": 60, "K": 60},
    "wheat": {"N": 120, "P": 60, "K": 40},
    "maize": {"N": 150, "P": 75, "K": 75},
    "cotton": {"N": 180, "P": 90, "K": 60},
    "sugarcane": {"N": 250, "P": 100, "K": 120},
    "soybean": {"N": 30, "P": 80, "K": 40},
    "groundnut": {"N": 25, "P": 50, "K": 75},
    "chickpea": {"N": 20, "P": 60, "K": 30},
    "mustard": {"N": 120, "P": 60, "K": 40},
    "bajra": {"N": 90, "P": 40, "K": 40},
    "jowar": {"N": 80, "P": 40, "K": 40},
    "default": {"N": 120, "P": 60, "K": 60},
}

FERT = {
    "N": [{"name": "Urea", "frac": 0.46}],
    "P": [{"name": "DAP", "frac": 0.20}],
    "K": [{"name": "MOP (KCl)", "frac": 0.50}],
}

def weather_agronomy_notes(temp, humidity, rainfall):
    notes = []

    if rainfall >= 20:
        notes.append("Rainfall is high; avoid top-dressing nitrogen immediately before or during rain.")
    elif rainfall >= 5:
        notes.append("Light to moderate rainfall is present; schedule fertilizer after the rainfall window for better uptake.")

    if temp >= 35 and humidity <= 35:
        notes.append("Hot and dry weather can increase volatilization losses; apply nitrogen in split doses and prefer cooler hours.")
    elif temp >= 35:
        notes.append("High temperature is present; fertilizer should be applied during cooler parts of the day.")

    if humidity >= 80:
        notes.append("High humidity can delay drying after spraying/application; keep field conditions in mind before top-dressing.")
    elif humidity <= 30:
        notes.append("Low humidity can increase moisture stress; irrigation support may improve fertilizer efficiency.")

    if not notes:
        notes.append("Weather conditions are moderate; standard fertilizer timing is acceptable.")

    return notes

def fertilizer_plan(n, p, k, ph, crop, temp, humidity, rainfall):
    tgts = CROP_TARGETS.get(crop.lower(), CROP_TARGETS["default"])

    # Weather-aware timing and operational notes
    weather_notes = weather_agronomy_notes(temp, humidity, rainfall)

    # Base nutrient availability logic preserved, but we add weather-aware timing notes.
    avail = {
        "N": round(n * 1.12 * 20 * 0.1, 1),
        "P": round(p * 1.12 * 20 * 0.1, 1),
        "K": round(k * 1.12 * 20 * 0.1, 1),
    }

    status, recs = {}, {}

    for nut in ["N", "P", "K"]:
        t, a = tgts[nut], avail[nut]
        diff = max(0, t - a)

        status[nut] = {
            "available_kg_ha": a,
            "target_kg_ha": t,
            "deficiency_kg_ha": round(diff, 1),
        }

        rec = {}
        if diff > 0:
            rec["fertilizer"] = FERT[nut][0]["name"]
            rec["dose_kg_ha"] = round(diff / FERT[nut][0]["frac"], 1)

            # Weather-aware timing guidance
            if nut == "N":
                if rainfall >= 20:
                    rec["timing"] = "Delay nitrogen top-dressing until after rainfall passes."
                    rec["application_style"] = "Split dose recommended"
                elif temp >= 35 and humidity <= 35:
                    rec["timing"] = "Apply nitrogen in early morning or late evening."
                    rec["application_style"] = "Split dose strongly recommended"
                else:
                    rec["timing"] = "Apply nitrogen when soil is moist but not waterlogged."
                    rec["application_style"] = "Standard application"

            elif nut == "P":
                if rainfall >= 20:
                    rec["timing"] = "Avoid phosphorus application during heavy rain or waterlogged conditions."
                    rec["application_style"] = "Band placement preferred"
                else:
                    rec["timing"] = "Phosphorus can be applied with normal field preparation."
                    rec["application_style"] = "Band placement preferred"

            elif nut == "K":
                if temp >= 35 and humidity <= 35:
                    rec["timing"] = "Apply potassium during cooler hours and follow with light irrigation if needed."
                    rec["application_style"] = "Normal or split application"
                else:
                    rec["timing"] = "Potassium can be applied with the normal fertilizer schedule."
                    rec["application_style"] = "Standard application"
        else:
            rec["status"] = "Sufficient"

        recs[nut] = rec

    ph_adv = (
        {"note": f"pH {ph} is acidic. Apply lime."}
        if ph < 5.5
        else {"note": f"pH {ph} is alkaline. Apply sulphur."}
        if ph > 8.0
        else {"note": "pH is optimal."}
    )

    weather_risk = {
        "temperature_c": temp,
        "humidity_percent": humidity,
        "rainfall_mm": rainfall,
        "notes": weather_notes,
    }

    return {
        "nutrient_status": status,
        "fertilizer_recs": recs,
        "ph_amendment": ph_adv,
        "weather_risk": weather_risk,
    }


RULE_CROPS = [
    (lambda n, p, k, ph, t, h, r: t > 27 and h > 70 and r >= 1 and n > 60, "rice"),
    (lambda n, p, k, ph, t, h, r: t < 22 and ph < 7.5, "wheat"),
    (lambda n, p, k, ph, t, h, r: t > 25 and k > 100, "maize"),
    (lambda n, p, k, ph, t, h, r: t > 28 and p > 20, "cotton"),
    (lambda n, p, k, ph, t, h, r: t > 20 and ph > 6.5, "mustard"),
    (lambda n, p, k, ph, t, h, r: True, "bajra"),
]

def predict_crop_rule(n, p, k, ph, temp, hum, rainfall):
    for cond, crop in RULE_CROPS:
        try:
            if cond(n, p, k, ph, temp, hum, rainfall):
                return crop, 50.0
        except Exception:
            pass
    return "jowar", 40.0


# =====================================================
# 6. FLASK ROUTES
# =====================================================

DEFAULTS = {"N": 40.0, "P": 20.0, "K": 35.0, "ph": 7.0}

@app.route("/analyze", methods=["POST"])
def analyze():
    print("\n" + "=" * 80)
    print("🚀 [API] /analyze REQUEST RECEIVED")
    print("=" * 80)

    session_id = request.form.get("session_id", "default_farmer")
    district = request.form.get("district", "Jaipur")

    try:
        user_id = int(request.form.get("user_id", 1))
    except Exception:
        user_id = 1

    district = canonical_district_name(district)

    temp, humidity, rainfall = get_live_weather(district)
    extracted = {"N": None, "P": None, "K": None, "ph": None}
    confidence = 0

    if "image" in request.files and request.files["image"].filename != "":
        file = request.files["image"]
        extracted, confidence = extract_vision_data(file.read(), file.filename)

    final = {}
    is_default = {}
    for k in ["N", "P", "K", "ph"]:
        if extracted.get(k) is not None:
            final[k] = extracted[k]
            is_default[k] = False
        else:
            final[k] = DEFAULTS[k]
            is_default[k] = True

    is_personalized = not all(is_default.values())

    if ml_model:
        df = pd.DataFrame(
            [[final["N"], final["P"], final["K"], temp, humidity, final["ph"], rainfall]],
            columns=["N", "P", "K", "temperature", "humidity", "ph", "rainfall"],
        )
        crop = ml_model.predict(df)[0]
        try:
            conf = round(float(max(ml_model.predict_proba(df)[0])) * 100, 2)
        except Exception:
            conf = 0.0
    else:
        crop, conf = predict_crop_rule(final["N"], final["P"], final["K"], final["ph"], temp, humidity, rainfall)

    sh = calculate_soil_health(final["N"], final["P"], final["K"], final["ph"])
    fp = fertilizer_plan(final["N"], final["P"], final["K"], final["ph"], crop, temp, humidity, rainfall)

    weather_summary = (
        f"Weather at {district}: {temp}°C, humidity {humidity}%, rainfall {rainfall} mm."
    )

    system_prompt = f"""You are Krishi Mitra AI.

Location: {district}
Weather: temperature={temp}°C, humidity={humidity}%, rainfall={rainfall} mm
Soil: N={final['N']}, P={final['P']}, K={final['K']}, pH={final['ph']}
Crop: {crop}

Your task:
- Write a warm 3-sentence advisory.
- Mention weather impact on irrigation and fertilizer timing.
- Mention whether fertilizer should be split, delayed, or applied normally.
- Keep it practical, concise, and clearly farmer-friendly.
- Do not leave the response empty."""

    chat_memory[session_id] = [{"role": "system", "content": system_prompt}]

    try:
        print("\n[DEBUG] --- STAGE 3: CPU LLM SUMMARY ---")
        ai = ollama.chat(model=TEXT_MODEL, messages=chat_memory[session_id], options={"num_gpu": 0})
        message = (ai.get("message", {}).get("content") or "").strip()
        if not message:
            raise ValueError("Empty LLM response")
        print("   ✅ Summary Generated.")
    except Exception:
        weather_lines = " ".join(fp["weather_risk"]["notes"])
        message = (
            f"Best crop: {crop}. "
            f"Your soil shows N={final['N']}, P={final['P']}, K={final['K']}, pH={final['ph']}. "
            f"{weather_summary} "
            f"{weather_lines} "
            f"Apply the recommended fertilizers with the timing guidance shown in the plan."
        )
        print("   ⚠️ Using fallback advisory.")

    chat_memory[session_id].append({"role": "assistant", "content": message})
    save_to_mysql(user_id, district, final, crop, message)

    return jsonify({
        "soil_data": final,
        "soil_data_is_default": is_default,
        "extraction_confidence": round(confidence, 2),
        "crop": crop.capitalize(),
        "prediction_confidence": conf,
        "soil_health": sh,
        "weather": {"temp": temp, "humidity": humidity, "rainfall": rainfall},
        "fertilizer_plan": fp,
        "message": message,
        "ai_advice": message,
        "is_personalized": is_personalized,
        "weather_summary": weather_summary
    })

@app.route("/chat", methods=["POST"])
def chat():
    data = request.json
    sid = data.get("session_id", "default_farmer")
    if sid not in chat_memory:
        return jsonify({"error": "Session not found."}), 400

    chat_memory[sid].append({"role": "user", "content": data.get("message", "")})
    try:
        r = ollama.chat(model=TEXT_MODEL, messages=chat_memory[sid], options={"num_gpu": 0})
        reply = r["message"]["content"]
        chat_memory[sid].append({"role": "assistant", "content": reply})
    except Exception as e:
        reply = f"Error: {e}"
    return jsonify({"reply": reply})

if __name__ == "__main__":
    init_db()
    print("🚀 Krishi Mitra AI V28.4 running on http://localhost:5000")
    app.run(port=5000, debug=True)