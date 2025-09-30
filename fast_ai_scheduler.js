const express = require("express");
const app = express();

app.use(express.json());

// Add CORS headers
app.use((req, res, next) => {
  res.header('Access-Control-Allow-Origin', '*');
  res.header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
  res.header('Access-Control-Allow-Headers', 'Origin, X-Requested-With, Content-Type, Accept, Authorization');
  
  if (req.method === 'OPTIONS') {
    res.sendStatus(200);
  } else {
    next();
  }
});

// Fast AI scheduling endpoint (no actual AI, just quick response)
app.post("/schedule", async (req, res) => {
  const { prompt, type = "interview" } = req.body;

  // Simulate quick AI processing
  await new Promise(resolve => setTimeout(resolve, 1000)); // 1 second delay

  // Generate a quick schedule response
  const now = new Date();
  const tomorrow = new Date(now.getTime() + 24 * 60 * 60 * 1000);
  
  const schedule = {
    date: tomorrow.toISOString().split('T')[0],
    time: "14:00",
    duration: "60 minutes",
    type: type,
    location: "Virtual Meeting Room",
    notes: `AI-generated schedule for: ${prompt}`,
    status: "scheduled"
  };

  res.json({ 
    success: true,
    schedule: `Scheduled ${type} for ${schedule.date} at ${schedule.time} (${schedule.duration}) at ${schedule.location}. ${schedule.notes}`,
    type: type,
    timestamp: new Date().toISOString()
  });
});

// Health check endpoint
app.get("/health", (req, res) => {
  res.json({ 
    status: "running", 
    model: "fast-scheduler",
    uptime: process.uptime(),
    timestamp: new Date().toISOString()
  });
});

app.listen(5001, () => {
  console.log("Fast AI Scheduler running on http://localhost:5001");
});


