#!/usr/bin/env python3
"""
MediAI-Assist Flask Development Server
Serves the healthcare consultation system with mock backend APIs
"""

from flask import Flask, render_template, request, jsonify, session, send_from_directory
from flask_cors import CORS
import sqlite3
import os
import json
from datetime import datetime, timedelta
import hashlib

app = Flask(__name__, static_folder='.', static_url_path='')
CORS(app)
app.secret_key = 'mediassist_dev_secret_key_2024'

# Database setup
DB_FILE = 'mediassist.db'

def init_db():
    """Initialize SQLite database with tables"""
    conn = sqlite3.connect(DB_FILE)
    cursor = conn.cursor()
    
    # Users table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY,
            email TEXT UNIQUE,
            password TEXT,
            name TEXT,
            phone TEXT,
            created_at TIMESTAMP
        )
    ''')
    
    # Consultations table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS consultations (
            id INTEGER PRIMARY KEY,
            user_id INTEGER,
            symptoms TEXT,
            prediction TEXT,
            confidence REAL,
            severity TEXT,
            created_at TIMESTAMP,
            FOREIGN KEY(user_id) REFERENCES users(id)
        )
    ''')
    
    # Doctors table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS doctors (
            id INTEGER PRIMARY KEY,
            name TEXT,
            specialization TEXT,
            email TEXT,
            phone TEXT,
            experience INTEGER,
            rating REAL
        )
    ''')
    
    # Appointments table
    cursor.execute('''
        CREATE TABLE IF NOT EXISTS appointments (
            id INTEGER PRIMARY KEY,
            user_id INTEGER,
            doctor_id INTEGER,
            appointment_date TEXT,
            appointment_time TEXT,
            notes TEXT,
            status TEXT,
            created_at TIMESTAMP,
            FOREIGN KEY(user_id) REFERENCES users(id),
            FOREIGN KEY(doctor_id) REFERENCES doctors(id)
        )
    ''')
    
    # Seed sample doctors
    cursor.execute('SELECT COUNT(*) FROM doctors')
    if cursor.fetchone()[0] == 0:
        doctors = [
            ('Dr. Sarah Johnson', 'General Medicine', 'sarah@hospital.com', '555-0001', 8, 4.8),
            ('Dr. Raj Patel', 'Cardiology', 'raj@hospital.com', '555-0002', 12, 4.9),
            ('Dr. Emily Davis', 'Neurology', 'emily@hospital.com', '555-0003', 6, 4.7),
            ('Dr. Michael Chen', 'Pulmonology', 'chen@hospital.com', '555-0004', 10, 4.85),
        ]
        cursor.executemany(
            'INSERT INTO doctors (name, specialization, email, phone, experience, rating) VALUES (?,?,?,?,?,?)',
            doctors
        )
    
    conn.commit()
    conn.close()

def hash_password(password):
    """Hash password for security"""
    return hashlib.sha256(password.encode()).hexdigest()

# Initialize database on startup
init_db()

# Mock disease predictions database
DISEASE_PREDICTIONS = {
    'fever,cough,tiredness': {'disease': 'Common Cold', 'confidence': 0.87, 'severity': 'Low'},
    'fever,body_ache,fatigue': {'disease': 'Flu', 'confidence': 0.84, 'severity': 'Medium'},
    'chest_pain,shortness_of_breath': {'disease': 'Heart Condition', 'confidence': 0.76, 'severity': 'Critical'},
    'headache,dizziness,nausea': {'disease': 'Migraine', 'confidence': 0.82, 'severity': 'Medium'},
    'rash,itching,fever': {'disease': 'Allergic Reaction', 'confidence': 0.79, 'severity': 'Medium'},
}

# Routes

@app.route('/')
def index():
    """Serve the main landing page"""
    if os.path.exists('index_new.html'):
        with open('index_new.html', 'r') as f:
            return f.read()
    elif os.path.exists('index.php'):
        with open('index.php', 'r') as f:
            return f.read()
    return "Welcome to MediAI-Assist Development Server"

@app.route('/<path:filename>')
def serve_file(filename):
    """Serve static files (HTML, CSS, JS)"""
    try:
        return send_from_directory('.', filename)
    except Exception as e:
        return jsonify({'error': 'File not found'}), 404

# API Endpoints

@app.route('/api/register', methods=['POST'])
def register():
    """User registration"""
    try:
        data = request.json
        email = data.get('email', '')
        password = data.get('password', '')
        name = data.get('name', '')
        
        conn = sqlite3.connect(DB_FILE)
        cursor = conn.cursor()
        
        cursor.execute('SELECT id FROM users WHERE email = ?', (email,))
        if cursor.fetchone():
            return jsonify({'success': False, 'message': 'Email already registered'}), 400
        
        hashed_pw = hash_password(password)
        cursor.execute(
            'INSERT INTO users (email, password, name, created_at) VALUES (?,?,?,?)',
            (email, hashed_pw, name, datetime.now())
        )
        conn.commit()
        user_id = cursor.lastrowid
        conn.close()
        
        session['user_id'] = user_id
        session['email'] = email
        
        return jsonify({'success': True, 'message': 'Registration successful', 'user_id': user_id})
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/login', methods=['POST'])
def login():
    """User login"""
    try:
        data = request.json
        email = data.get('email', '')
        password = data.get('password', '')
        
        conn = sqlite3.connect(DB_FILE)
        cursor = conn.cursor()
        
        hashed_pw = hash_password(password)
        cursor.execute('SELECT id, name FROM users WHERE email = ? AND password = ?', (email, hashed_pw))
        user = cursor.fetchone()
        conn.close()
        
        if user:
            session['user_id'] = user[0]
            session['email'] = email
            return jsonify({'success': True, 'message': 'Login successful', 'user_id': user[0]})
        else:
            return jsonify({'success': False, 'message': 'Invalid credentials'}), 401
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/predict_disease', methods=['POST'])
def predict_disease():
    """ML Disease prediction API"""
    try:
        data = request.json
        symptoms = data.get('symptoms', [])
        
        # Simple mock prediction based on symptoms
        symptoms_str = ','.join(sorted(symptoms)).lower()
        
        # Try to find a match in our mock database
        prediction = None
        for key, value in DISEASE_PREDICTIONS.items():
            if all(s in symptoms_str for s in key.split(',')):
                prediction = value
                break
        
        if not prediction:
            # Default prediction if no match
            prediction = {
                'disease': 'General Viral Infection',
                'confidence': 0.65 + (len(symptoms) * 0.05),
                'severity': 'Medium' if len(symptoms) > 3 else 'Low'
            }
        
        # Store consultation if user is logged in
        if 'user_id' in session:
            conn = sqlite3.connect(DB_FILE)
            cursor = conn.cursor()
            cursor.execute(
                'INSERT INTO consultations (user_id, symptoms, prediction, confidence, severity, created_at) VALUES (?,?,?,?,?,?)',
                (session['user_id'], json.dumps(symptoms), prediction['disease'], prediction['confidence'], prediction['severity'], datetime.now())
            )
            conn.commit()
            conn.close()
        
        return jsonify({
            'success': True,
            'disease': prediction['disease'],
            'confidence': min(prediction['confidence'], 0.99),
            'severity': prediction['severity'],
            'precautions': [
                'Stay hydrated',
                'Get adequate rest',
                'Take prescribed medications',
                'Avoid close contact with others'
            ]
        })
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/chatbot', methods=['POST'])
def chatbot():
    """AI Chatbot response API"""
    try:
        data = request.json
        message = data.get('message', '').lower()
        
        # Simple chatbot responses
        responses = {
            'fever': "Fever can indicate various infections. Please consult a doctor if it persists.",
            'symptom': "Please tell me your specific symptoms and I'll help you.",
            'appointment': "You can book an appointment with our doctors from the dashboard.",
            'doctor': "We have experienced doctors in various specializations. Would you like to book an appointment?",
            'help': "I'm here to help! You can ask me about symptoms, diseases, or book appointments.",
            'hello': "Hello! Welcome to MediAI. How can I assist you today?",
            'hi': "Hi there! What symptoms would you like to discuss?",
        }
        
        response = "Thank you for your message. Please provide more details about your symptoms."
        for key, val in responses.items():
            if key in message:
                response = val
                break
        
        return jsonify({'success': True, 'response': response})
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/doctors', methods=['GET'])
def get_doctors():
    """Get list of available doctors"""
    try:
        conn = sqlite3.connect(DB_FILE)
        cursor = conn.cursor()
        cursor.execute('SELECT id, name, specialization, email, phone, experience, rating FROM doctors')
        doctors = cursor.fetchall()
        conn.close()
        
        doctor_list = []
        for doc in doctors:
            doctor_list.append({
                'id': doc[0],
                'name': doc[1],
                'specialization': doc[2],
                'email': doc[3],
                'phone': doc[4],
                'experience': doc[5],
                'rating': doc[6]
            })
        
        return jsonify({'success': True, 'doctors': doctor_list})
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/appointments', methods=['POST'])
def create_appointment():
    """Create a new appointment"""
    try:
        if 'user_id' not in session:
            return jsonify({'success': False, 'message': 'Please login first'}), 401
        
        data = request.json
        doctor_id = data.get('doctor_id')
        appointment_date = data.get('date')
        appointment_time = data.get('time')
        notes = data.get('notes', '')
        
        conn = sqlite3.connect(DB_FILE)
        cursor = conn.cursor()
        cursor.execute(
            'INSERT INTO appointments (user_id, doctor_id, appointment_date, appointment_time, notes, status, created_at) VALUES (?,?,?,?,?,?,?)',
            (session['user_id'], doctor_id, appointment_date, appointment_time, notes, 'confirmed', datetime.now())
        )
        conn.commit()
        appointment_id = cursor.lastrowid
        conn.close()
        
        return jsonify({'success': True, 'message': 'Appointment created', 'appointment_id': appointment_id})
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/appointments', methods=['GET'])
def get_appointments():
    """Get user's appointments"""
    try:
        if 'user_id' not in session:
            return jsonify({'success': False, 'message': 'Please login first'}), 401
        
        conn = sqlite3.connect(DB_FILE)
        cursor = conn.cursor()
        cursor.execute('''
            SELECT a.id, d.name, d.specialization, a.appointment_date, a.appointment_time, a.status, a.notes
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.user_id = ?
            ORDER BY a.appointment_date DESC
        ''', (session['user_id'],))
        
        appointments = cursor.fetchall()
        conn.close()
        
        appt_list = []
        for appt in appointments:
            appt_list.append({
                'id': appt[0],
                'doctor': appt[1],
                'specialization': appt[2],
                'date': appt[3],
                'time': appt[4],
                'status': appt[5],
                'notes': appt[6]
            })
        
        return jsonify({'success': True, 'appointments': appt_list})
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/dashboard', methods=['GET'])
def dashboard():
    """Get dashboard statistics"""
    try:
        if 'user_id' not in session:
            return jsonify({'success': False, 'message': 'Please login first'}), 401
        
        conn = sqlite3.connect(DB_FILE)
        cursor = conn.cursor()
        
        # Get consultation count
        cursor.execute('SELECT COUNT(*) FROM consultations WHERE user_id = ?', (session['user_id'],))
        consultation_count = cursor.fetchone()[0]
        
        # Get appointment count
        cursor.execute('SELECT COUNT(*) FROM appointments WHERE user_id = ?', (session['user_id'],))
        appointment_count = cursor.fetchone()[0]
        
        # Get recent consultations
        cursor.execute('''
            SELECT symptoms, prediction, confidence, created_at FROM consultations 
            WHERE user_id = ? ORDER BY created_at DESC LIMIT 5
        ''', (session['user_id'],))
        consultations = cursor.fetchall()
        
        conn.close()
        
        return jsonify({
            'success': True,
            'total_consultations': consultation_count,
            'total_appointments': appointment_count,
            'recent_consultations': [
                {
                    'symptoms': c[0],
                    'prediction': c[1],
                    'confidence': c[2],
                    'date': c[3]
                } for c in consultations
            ]
        })
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/user', methods=['GET'])
def get_user():
    """Get current user info"""
    try:
        if 'user_id' not in session:
            return jsonify({'success': False, 'message': 'Not logged in'}), 401
        
        return jsonify({
            'success': True,
            'user_id': session.get('user_id'),
            'email': session.get('email')
        })
    except Exception as e:
        return jsonify({'success': False, 'message': str(e)}), 500

@app.route('/api/logout', methods=['POST'])
def logout():
    """User logout"""
    session.clear()
    return jsonify({'success': True, 'message': 'Logged out successfully'})

if __name__ == '__main__':
    print("=" * 60)
    print("🏥 MediAI-Assist Development Server")
    print("=" * 60)
    print("\n✅ Server starting on http://localhost:5000")
    print("\n📝 Available endpoints:")
    print("   - POST   /api/register       - User registration")
    print("   - POST   /api/login          - User login")
    print("   - POST   /api/predict_disease - Disease prediction")
    print("   - POST   /api/chatbot        - Chatbot responses")
    print("   - GET    /api/doctors        - List of doctors")
    print("   - POST   /api/appointments   - Create appointment")
    print("   - GET    /api/appointments   - Get user appointments")
    print("   - GET    /api/dashboard      - Dashboard stats")
    print("   - GET    /api/user           - Current user info")
    print("   - POST   /api/logout         - User logout")
    print("\n📂 Database: mediassist.db (SQLite)")
    print("\n🌐 Open your browser and go to: http://localhost:5000")
    print("=" * 60 + "\n")
    
    app.run(debug=True, port=5000, host='127.0.0.1')
