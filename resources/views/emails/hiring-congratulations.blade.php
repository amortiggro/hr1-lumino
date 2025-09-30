<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Congratulations on Your New Position!</title>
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
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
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

        .congratulations {
            text-align: center;
            margin-bottom: 30px;
        }

        .congratulations h2 {
            color: #28a745;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .job-details {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .job-details h3 {
            margin-top: 0;
            color: #007bff;
        }

        .next-steps {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .next-steps h3 {
            color: #0056b3;
            margin-top: 0;
        }

        .cta-button {
            display: inline-block;
            background-color: #28a745;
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

        .highlight {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <h1>🎉 Congratulations!</h1>
        </div>

        <div class="content">
            <div class="congratulations">
                <h2>Welcome to the Team!</h2>
                <p>Dear <strong>{{ $applicant_name }}</strong>,</p>
            </div>

            <p>We are thrilled to inform you that your application for the <strong>{{ $position }}</strong> position has
                been approved! After careful consideration, we believe you are the perfect fit for our team.</p>

            <div class="job-details">
                <h3>📋 Position Details</h3>
                <p><strong>Position:</strong> {{ $position }}</p>
                <p><strong>Department:</strong> {{ $department ?? 'To be confirmed' }}</p>
                <p><strong>Start Date:</strong> {{ $start_date ?? 'To be confirmed' }}</p>
            </div>

            <div class="next-steps">
                <h3>🚀 What's Next?</h3>
                <p>You will receive a separate email shortly with detailed pre-boarding instructions and required
                    documentation. Please keep an eye on your inbox for:</p>
                <ul>
                    <li>Pre-boarding checklist and requirements</li>
                    <li>Document submission instructions</li>
                    <li>Onboarding schedule and timeline</li>
                    <li>Contact information for your onboarding coordinator</li>
                </ul>
            </div>

            <div class="highlight">
                <p><strong>Important:</strong> Please respond to this email to confirm your acceptance of the position
                    and your availability for the proposed start date.</p>
            </div>

            <p>We are excited to have you join our team and look forward to your contributions. If you have any
                questions, please don't hesitate to reach out to our HR team.</p>

            <p>Once again, congratulations on this achievement!</p>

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
