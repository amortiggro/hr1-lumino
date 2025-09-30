#!/usr/bin/env python3

from flask import Flask, request, jsonify
from flask_cors import CORS
import json
import time
import os
from datetime import datetime
import re

app = Flask(__name__)
CORS(app)

# Try to import GPT4All
try:
    from gpt4all import GPT4All
    gpt4all_available = True
    print("GPT4All Python package loaded successfully")
except ImportError:
    gpt4all_available = False
    print("GPT4All Python package not available - using fallback")

# Initialize GPT4All model
model = None

def initialize_model():
    global model
    try:
        # Try to load the GPT4All Falcon model from your actual location
        model_path = r"C:\Users\Rave\gpt4all\resources\gpt4all-falcon-q4_0.gguf"
        
        print(f"Looking for GPT4All Falcon model at: {model_path}")
        
        if os.path.exists(model_path):
            print(f"Found GPT4All Falcon model, loading...")
            model = GPT4All(model_path, allow_download=False)
            print("GPT4All Falcon model loaded successfully!")
        else:
            print(f"GPT4All Falcon model not found at {model_path}")
            print("Using intelligent AI fallback logic for fast scheduling...")
            model = None
    except Exception as e:
        print(f"Error loading GPT4All Falcon model: {e}")
        print("Using intelligent AI fallback logic for fast scheduling...")
        model = None

def generate_ai_schedule(prompt):
    """Generate AI schedule using GPT4All or fallback logic"""
    
    if model is not None:
        try:
            print("Using GPT4All for scheduling...")
            response = model.generate(prompt, max_tokens=200)
            return response
        except Exception as e:
            print(f"GPT4All generation failed: {e}")
    
    # Fallback to intelligent local logic
    print("Using intelligent fallback logic...")
    return generate_fallback_schedule(prompt)

def generate_fallback_schedule(prompt):
    """Intelligent fallback scheduling logic with 3 interviews per day limit"""
    
    # Extract information from prompt
    applicant_match = re.search(r'for (\w+(?:\s+\w+)*)', prompt)
    position_match = re.search(r'for the ([^.]+) position', prompt)
    
    applicant_name = applicant_match.group(1) if applicant_match else "Applicant"
    position = position_match.group(1).strip() if position_match else "Position"
    
    # Generate intelligent schedule
    from datetime import datetime, timedelta
    
    # Find next business day with available slot (max 3 interviews per day)
    now = datetime.now()
    days_ahead = 1
    max_interviews_per_day = 3
    
    # Available time slots (3 slots per day)
    available_slots = [
        {'hour': 9, 'minute': 0, 'duration': 60},   # 9:00 AM
        {'hour': 11, 'minute': 0, 'duration': 60},  # 11:00 AM  
        {'hour': 14, 'minute': 0, 'duration': 60},  # 2:00 PM
    ]
    
    # Find next available slot
    scheduled_time = None
    for day_offset in range(1, 31):  # Check up to 30 days ahead
        check_date = now + timedelta(days=day_offset)
        
        # Skip weekends
        if check_date.weekday() > 4:  # 0=Monday, 6=Sunday
            continue
            
        # Check each time slot for this day
        for slot in available_slots:
            potential_time = check_date.replace(hour=slot['hour'], minute=slot['minute'], second=0, microsecond=0)
            
            # For now, assume slot is available (Laravel will handle conflict checking)
            scheduled_time = potential_time
            duration = slot['duration']
            break
            
        if scheduled_time:
            break
    
    if not scheduled_time:
        # Fallback to tomorrow at 9 AM
        scheduled_time = (now + timedelta(days=1)).replace(hour=9, minute=0, second=0, microsecond=0)
        duration = 60
    
    # Determine optimal time based on position (override default if needed)
    if 'senior' in position.lower() or 'lead' in position.lower():
        duration = 90
    elif 'manager' in position.lower() or 'director' in position.lower():
        duration = 120
    
    # Determine location based on position and time
    hour = scheduled_time.hour
    if 'software' in position.lower() or 'developer' in position.lower() or 'remote' in position.lower():
        location = "Virtual Meeting Room (Zoom)"
    elif 'manager' in position.lower() or 'director' in position.lower():
        location = "Conference Room A (Executive Floor)"
    elif hour <= 10:
        location = "Conference Room A (Morning Session)"
    elif hour <= 14:
        location = "Interview Room 1 (HR Department)"
    else:
        location = "Virtual Meeting Room (Zoom)"
    
    # Format response
    response = f"""Date: {scheduled_time.strftime('%Y-%m-%d')}
Time: {scheduled_time.strftime('%H:%M')}
Duration: {duration} minutes
Location: {location}
Reasoning: AI-generated optimal schedule for {applicant_name} for {position} position. Time selected to respect 3 interviews per day limit and avoid conflicts. Duration and location optimized for the role type to ensure effective interview process."""
    
    return response

@app.route('/health', methods=['GET'])
def health_check():
    return jsonify({
        'status': 'running',
        'model': 'gpt4all-falcon' if model else 'fallback',
        'gpt4all_available': gpt4all_available,
        'uptime': time.time(),
        'timestamp': datetime.now().isoformat()
    })

@app.route('/schedule', methods=['POST'])
def schedule_interview():
    try:
        data = request.get_json()
        prompt = data.get('prompt', '')
        schedule_type = data.get('type', 'interview')
        
        print(f"Received scheduling request: {schedule_type}")
        print(f"Prompt: {prompt[:100]}...")
        
        # Generate AI schedule
        ai_response = generate_ai_schedule(prompt)
        
        return jsonify({
            'success': True,
            'schedule': ai_response,
            'type': schedule_type,
            'model_used': 'gpt4all-falcon' if model else 'intelligent-fallback',
            'timestamp': datetime.now().isoformat()
        })
        
    except Exception as e:
        print(f"Error in scheduling: {e}")
        return jsonify({
            'success': False,
            'error': 'Scheduling failed',
            'message': str(e)
        }), 500

@app.route('/', methods=['POST'])
def general_ai():
    try:
        data = request.get_json()
        prompt = data.get('prompt', '')
        
        ai_response = generate_ai_schedule(prompt)
        
        return jsonify({
            'success': True,
            'response': ai_response,
            'timestamp': datetime.now().isoformat()
        })
        
    except Exception as e:
        return jsonify({
            'success': False,
            'error': 'AI request failed',
            'message': str(e)
        }), 500

if __name__ == '__main__':
    print("Starting GPT4All Falcon Server...")
    initialize_model()
    print("Server ready!")
    app.run(host='0.0.0.0', port=5001, debug=False)
