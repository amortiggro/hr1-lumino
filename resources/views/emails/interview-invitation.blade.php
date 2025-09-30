<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interview Invitation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }

        .content {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 0 0 5px 5px;
        }

        .interview-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }

        .button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Interview Invitation</h1>
    </div>

    <div class="content">
        <p>Dear <strong>{{ $candidate->first_name }} {{ $candidate->last_name }}</strong>,</p>

        <p>Thank you for your interest in joining our team. We are pleased to invite you for an interview.</p>

        <div class="interview-details">
            <h3>Interview Details:</h3>
            <p><strong>Date:</strong>
                {{ \Carbon\Carbon::parse($interview_details['interview_date'])->format('l, F j, Y') }}</p>
            <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($interview_details['interview_time'])->format('g:i A') }}
            </p>
            <p><strong>Type:</strong> {{ ucfirst($interview_details['interview_type']) }}</p>
            @if(isset($interview_details['interview_location']))
                <p><strong>Location:</strong> {{ $interview_details['interview_location'] }}</p>
            @endif
            @if(isset($interview_details['interview_notes']))
                <p><strong>Additional Information:</strong> {{ $interview_details['interview_notes'] }}</p>
            @endif
        </div>

        <p><strong>Your HR Contact:</strong> {{ $interview_details['hr_staff_name'] }}</p>
        @if(isset($interview_details['hr_staff_phone']))
            <p><strong>Contact Phone:</strong> {{ $interview_details['hr_staff_phone'] }}</p>
        @endif

        <p>Please confirm your attendance by replying to this email or contacting us at your earliest convenience.</p>

        <p>If you need to reschedule, please let us know at least 24 hours in advance.</p>

        <p>We look forward to meeting you!</p>

        <p>Best regards,<br>
            <strong>{{ $interview_details['hr_staff_name'] }}</strong><br>
            HR Team<br>
            {{ config('app.name') }}
        </p>
    </div>

    <div class="footer">
        <p>This is an automated message. Please do not reply directly to this email.</p>
    </div>
</body>

</html>