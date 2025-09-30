<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interview Scheduled - {{ $job_title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .email-container {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }

        .content {
            padding: 30px 20px;
        }

        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .interview-details {
            background-color: #f8f9fa;
            padding: 25px;
            margin: 25px 0;
            border-radius: 8px;
            border-left: 5px solid #007bff;
        }

        .interview-details h3 {
            margin-top: 0;
            color: #007bff;
            font-size: 20px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 12px;
            align-items: center;
        }

        .detail-label {
            font-weight: 600;
            color: #495057;
            min-width: 120px;
            margin-right: 15px;
        }

        .detail-value {
            color: #212529;
            flex: 1;
        }

        .highlight-box {
            background-color: #e3f2fd;
            border: 1px solid #bbdefb;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .highlight-box h4 {
            margin-top: 0;
            color: #1976d2;
        }

        .button {
            display: inline-block;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
        }

        .contact-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .contact-info h4 {
            margin-top: 0;
            color: #856404;
        }

        .ai-badge {
            display: inline-block;
            background-color: #6f42c1;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h1>🎯 Interview Scheduled</h1>
            <p>Your interview has been automatically scheduled</p>
        </div>

        <div class="content">
            <div class="greeting">
                Dear <strong>{{ $applicant_name }}</strong>,
            </div>

            <p>Great news! We have successfully scheduled your interview for the <strong>{{ $job_title }}</strong>
                position. Our AI scheduling system has found the perfect time slot for you.</p>

            <div class="interview-details">
                <h3>📅 Interview Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value">{{ $interview_date }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Time:</span>
                    <span class="detail-value">{{ $interview_time }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Duration:</span>
                    <span class="detail-value">{{ $duration }} minutes</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Type:</span>
                    <span class="detail-value">{{ $interview_type }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Location:</span>
                    <span class="detail-value">{{ $location }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Interviewer:</span>
                    <span class="detail-value">{{ $interviewer_name }}</span>
                </div>
            </div>

            <div class="highlight-box">
                <h4>🤖 AI-Powered Scheduling</h4>
                <p>This interview was scheduled using our intelligent AI system that ensures optimal timing and avoids
                    conflicts. The system automatically selected the best available time slot while respecting your
                    schedule and our team's availability.</p>
            </div>

            <div class="contact-info">
                <h4>📞 Need to Reschedule?</h4>
                <p>If you need to reschedule this interview, please contact us at least 24 hours in advance. You can
                    reach your interviewer, <strong>{{ $interviewer_name }}</strong>, or our HR team for assistance.</p>
            </div>

            <p><strong>What to expect:</strong></p>
            <ul>
                <li>Please arrive 10 minutes early for in-person interviews</li>
                <li>For video interviews, ensure you have a stable internet connection</li>
                <li>Bring a copy of your resume and any relevant documents</li>
                <li>Prepare questions about the role and our company</li>
            </ul>

            <p>We're excited to learn more about you and discuss how you can contribute to our team!</p>

            <p>Best regards,<br>
                <strong>{{ $interviewer_name }}</strong><br>
                HR Team<br>
                {{ $company_name }}
            </p>
        </div>

        <div class="footer">
            <p><strong>Interview ID:</strong> #{{ $interview_id }}</p>
            <p>This is an automated message from our AI scheduling system. Please do not reply directly to this email.
            </p>
            <p>If you have any questions, please contact our HR team.</p>
        </div>
    </div>
</body>

</html>


