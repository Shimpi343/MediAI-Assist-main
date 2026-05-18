/**
 * MediAI-Assist Development Server (Node.js + Express)
 * Serves the healthcare consultation system with mock backend APIs
 */

const express = require('express');
const cors = require('cors');
const bodyParser = require('body-parser');
const path = require('path');
const fs = require('fs');

const app = express();
const PORT = 5000;

// Middleware
app.use(cors());
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));
app.use(express.static(path.join(__dirname)));

// In-memory database (for development)
const db = {
  users: [],
  consultations: [],
  doctors: [
    { id: 1, name: 'Dr. Sarah Johnson', specialization: 'General Medicine', email: 'sarah@hospital.com', phone: '555-0001', experience: 8, rating: 4.8 },
    { id: 2, name: 'Dr. Raj Patel', specialization: 'Cardiology', email: 'raj@hospital.com', phone: '555-0002', experience: 12, rating: 4.9 },
    { id: 3, name: 'Dr. Emily Davis', specialization: 'Neurology', email: 'emily@hospital.com', phone: '555-0003', experience: 6, rating: 4.7 },
    { id: 4, name: 'Dr. Michael Chen', specialization: 'Pulmonology', email: 'chen@hospital.com', phone: '555-0004', experience: 10, rating: 4.85 },
  ],
  appointments: [],
  sessions: {}
};

// Utility functions
function hashPassword(password) {
  const crypto = require('crypto');
  return crypto.createHash('sha256').update(password).digest('hex');
}

function generateSessionId() {
  const crypto = require('crypto');
  return crypto.randomBytes(16).toString('hex');
}

// Routes

// Serve index.html on root
app.get('/', (req, res) => {
  const filePath = path.join(__dirname, 'index_new.html');
  if (fs.existsSync(filePath)) {
    res.sendFile(filePath);
  } else {
    res.send(`
      <html>
        <head>
          <title>MediAI-Assist</title>
          <style>
            body { font-family: Arial, sans-serif; margin: 50px; text-align: center; }
            h1 { color: #2563eb; }
            .container { max-width: 800px; margin: 0 auto; }
            .button { padding: 10px 20px; margin: 10px; background-color: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; }
            .button:hover { background-color: #1d4ed8; }
          </style>
        </head>
        <body>
          <div class="container">
            <h1>🏥 Welcome to MediAI-Assist</h1>
            <p>Development Server is Running Successfully!</p>
            <p>Server is listening on <strong>http://localhost:5000</strong></p>
            <br>
            <button class="button" onclick="window.location.href='/register.html'">Register</button>
            <button class="button" onclick="window.location.href='/login.html'">Login</button>
          </div>
        </body>
      </html>
    `);
  }
});

// API Routes

// User Registration
app.post('/api/register', (req, res) => {
  try {
    const { email, password, name } = req.body;
    
    if (!email || !password) {
      return res.status(400).json({ success: false, message: 'Email and password required' });
    }
    
    if (db.users.find(u => u.email === email)) {
      return res.status(400).json({ success: false, message: 'Email already registered' });
    }
    
    const user = {
      id: db.users.length + 1,
      email,
      password: hashPassword(password),
      name: name || email,
      created_at: new Date()
    };
    
    db.users.push(user);
    
    const sessionId = generateSessionId();
    db.sessions[sessionId] = { user_id: user.id, email };
    
    res.json({ success: true, message: 'Registration successful', user_id: user.id, sessionId, name: user.name });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// User Login
app.post('/api/login', (req, res) => {
  try {
    const { email, password } = req.body;
    
    const user = db.users.find(u => u.email === email && u.password === hashPassword(password));
    
    if (!user) {
      return res.status(401).json({ success: false, message: 'Invalid credentials' });
    }
    
    const sessionId = generateSessionId();
    db.sessions[sessionId] = { user_id: user.id, email };
    
    res.json({ success: true, message: 'Login successful', user_id: user.id, sessionId, name: user.name });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Disease Prediction
app.post('/api/predict_disease', (req, res) => {
  try {
    const { symptoms, sessionId } = req.body;

    // Require authenticated session for consultations
    if (!sessionId || !db.sessions[sessionId]) {
      return res.status(401).json({ success: false, message: 'Please login first' });
    }

    // Mock prediction logic
    const severity = symptoms.length > 3 ? 'High' : symptoms.length > 1 ? 'Medium' : 'Low';
    const confidence = Math.min(0.65 + (symptoms.length * 0.05), 0.99);

    const predictions = [
      'Common Cold',
      'Flu',
      'Allergies',
      'Migraine',
      'Gastroenteritis'
    ];

    const disease = predictions[Math.floor(Math.random() * predictions.length)];

    res.json({
      success: true,
      disease,
      confidence,
      severity,
      precautions: [
        'Stay hydrated',
        'Get adequate rest',
        'Take prescribed medications',
        'Avoid close contact with others'
      ]
    });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Chatbot
app.post('/api/chatbot', (req, res) => {
  try {
    const { message } = req.body;
    const messageLower = message.toLowerCase();
    
    const responses = {
      'fever': 'Fever can indicate various infections. Please consult a doctor if it persists.',
      'symptom': 'Please tell me your specific symptoms and I\'ll help you.',
      'appointment': 'You can book an appointment with our doctors from the dashboard.',
      'doctor': 'We have experienced doctors in various specializations. Would you like to book an appointment?',
      'help': 'I\'m here to help! You can ask me about symptoms, diseases, or book appointments.',
      'hello': 'Hello! Welcome to MediAI. How can I assist you today?',
      'hi': 'Hi there! What symptoms would you like to discuss?',
    };
    
    let response = 'Thank you for your message. Please provide more details about your symptoms.';
    for (const [key, val] of Object.entries(responses)) {
      if (messageLower.includes(key)) {
        response = val;
        break;
      }
    }
    
    res.json({ success: true, response });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Get Doctors
app.get('/api/doctors', (req, res) => {
  try {
    res.json({ success: true, doctors: db.doctors });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Create Appointment
app.post('/api/appointments', (req, res) => {
  try {
    const { doctor_id, date, time, notes, sessionId } = req.body;
    
    if (!db.sessions[sessionId]) {
      return res.status(401).json({ success: false, message: 'Please login first' });
    }
    
    const appointment = {
      id: db.appointments.length + 1,
      user_id: db.sessions[sessionId].user_id,
      doctor_id,
      appointment_date: date,
      appointment_time: time,
      notes,
      status: 'confirmed',
      created_at: new Date()
    };
    
    db.appointments.push(appointment);
    
    res.json({ success: true, message: 'Appointment created', appointment_id: appointment.id });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Get Appointments
app.get('/api/appointments/:sessionId', (req, res) => {
  try {
    const { sessionId } = req.params;
    
    if (!db.sessions[sessionId]) {
      return res.status(401).json({ success: false, message: 'Please login first' });
    }
    
    const userId = db.sessions[sessionId].user_id;
    const appointments = db.appointments.filter(a => a.user_id === userId);
    
    const enriched = appointments.map(appt => {
      const doctor = db.doctors.find(d => d.id === appt.doctor_id);
      return {
        id: appt.id,
        doctor: doctor?.name || 'Unknown',
        specialization: doctor?.specialization || '',
        date: appt.appointment_date,
        time: appt.appointment_time,
        status: appt.status,
        notes: appt.notes
      };
    });
    
    res.json({ success: true, appointments: enriched });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Dashboard
app.get('/api/dashboard/:sessionId', (req, res) => {
  try {
    const { sessionId } = req.params;
    
    if (!db.sessions[sessionId]) {
      return res.status(401).json({ success: false, message: 'Please login first' });
    }
    
    const userId = db.sessions[sessionId].user_id;
    const consultationCount = db.consultations.filter(c => c.user_id === userId).length;
    const appointmentCount = db.appointments.filter(a => a.user_id === userId).length;
    
    res.json({
      success: true,
      total_consultations: consultationCount,
      total_appointments: appointmentCount,
      recent_consultations: []
    });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Get User
app.get('/api/user/:sessionId', (req, res) => {
  try {
    const { sessionId } = req.params;
    const session = db.sessions[sessionId];
    
    if (!session) {
      return res.status(401).json({ success: false, message: 'Not logged in' });
    }
    
    res.json({ success: true, user_id: session.user_id, email: session.email });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Logout
app.post('/api/logout', (req, res) => {
  try {
    const { sessionId } = req.body;
    delete db.sessions[sessionId];
    res.json({ success: true, message: 'Logged out successfully' });
  } catch (error) {
    res.status(500).json({ success: false, message: error.message });
  }
});

// Start Server
app.listen(PORT, () => {
  console.log('\n' + '='.repeat(60));
  console.log('🏥 MediAI-Assist Development Server');
  console.log('='.repeat(60));
  console.log(`\n✅ Server started on http://localhost:${PORT}`);
  console.log('\n📝 Available endpoints:');
  console.log('   - POST   /api/register       - User registration');
  console.log('   - POST   /api/login          - User login');
  console.log('   - POST   /api/predict_disease - Disease prediction');
  console.log('   - POST   /api/chatbot        - Chatbot responses');
  console.log('   - GET    /api/doctors        - List of doctors');
  console.log('   - POST   /api/appointments   - Create appointment');
  console.log('   - GET    /api/appointments/:sessionId - Get user appointments');
  console.log('   - GET    /api/dashboard/:sessionId - Dashboard stats');
  console.log('   - GET    /api/user/:sessionId - Current user info');
  console.log('   - POST   /api/logout         - User logout');
  console.log('\n🌐 Open your browser and go to: http://localhost:' + PORT);
  console.log('='.repeat(60) + '\n');
});

process.on('SIGINT', () => {
  console.log('\n\n👋 Server shutting down...');
  process.exit(0);
});
