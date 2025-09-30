<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pre-Boarding Instructions - Welcome to the Team!</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .email-container {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .content {
            padding: 40px 30px;
        }

        .welcome {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #17a2b8;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .checklist {
            background-color: #f8f9fa;
            border-left: 4px solid #17a2b8;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .checklist h3 {
            margin-top: 0;
            color: #17a2b8;
        }

        .checklist ul {
            margin: 0;
            padding-left: 20px;
        }

        .checklist li {
            margin-bottom: 8px;
        }

        .urgent {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .urgent h3 {
            color: #721c24;
            margin-top: 0;
        }

        .timeline {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .timeline h3 {
            color: #0c5460;
            margin-top: 0;
        }

        .cta-button {
            display: inline-block;
            background-color: #17a2b8;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin: 20px 0;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }

        .contact-info {
            background-color: #e2e3e5;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h1>📋 Pre-Boarding Instructions</h1>
        </div>

        <div class="content">
            <div class="welcome">
                <h2>Welcome to {{ $company_name }}!</h2>
                <p>Dear <strong>{{ $applicant_name }}</strong>,</p>
            </div>

            <p>Congratulations on your new position as <strong>{{ $position }}</strong>! We're excited to have you join
                our team. To ensure a smooth transition, please complete the following pre-boarding requirements.</p>

            <div class="urgent">
                <h3>⚠️ Action Required</h3>
                <p>Please complete the following items <strong>within 3 business days</strong> to avoid delays in your
                    onboarding process:</p>
            </div>

            <div class="checklist">
                <h3>📝 Required Documents</h3>
                <ul>
                    <li><strong>Government-issued ID</strong> (Driver's License, Passport, or State ID)</li>
                    <li><strong>Social Security Card</strong> or equivalent documentation</li>
                    <li><strong>Bank Account Information</strong> for direct deposit setup</li>
                    <li><strong>Emergency Contact Information</strong></li>
                    <li><strong>Tax Forms</strong> (W-4 or equivalent)</li>
                    <li><strong>Background Check Authorization</strong> (if not completed)</li>
                </ul>
            </div>

            <div class="checklist">
                <h3>💻 System Access</h3>
                <ul>
                    <li>Complete IT security training (link will be provided)</li>
                    <li>Set up company email account</li>
                    <li>Download required software and applications</li>
                    <li>Review company policies and procedures</li>
                </ul>
            </div>

            <div class="timeline">
                <h3>📅 Important Dates</h3>
                <p><strong>Document Submission Deadline:</strong>
                    {{ $document_deadline ?? '3 business days from today' }}</p>
                <p><strong>First Day:</strong> {{ $start_date ?? 'To be confirmed' }}</p>
                <p><strong>Orientation Session:</strong> {{ $orientation_date ?? 'First day of employment' }}</p>
            </div>

            <div class="contact-info">
                <h3>📞 Need Help?</h3>
                <p>If you have any questions or need assistance with the pre-boarding process, please contact:</p>
                <p><strong>HR Department:</strong> hr@company.com | (555) 123-4567</p>
                <p><strong>IT Support:</strong> it-support@company.com | (555) 123-4568</p>
            </div>

            <p>We're looking forward to welcoming you to the team! Please don't hesitate to reach out if you need any
                clarification or support during this process.</p>

            <p>Best regards,<br>
                <strong>{{ $company_name }} HR Team</strong>
            </p>
        </div>

        <div class="footer">
            <p>This is an automated message. Please do not reply directly to this email.</p>
            <p>For questions, contact: hr@company.com | Phone: (555) 123-4567</p>
        </div>
    </div>
</body>

</html>
