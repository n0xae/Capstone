<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; text-align: center; padding: 40px; }
        .border { border: 10px solid #4f46e5; padding: 40px; }
        h1 { color: #312e81; font-size: 36px; margin-bottom: 10px; }
        h2 { font-size: 32px; margin: 20px 0; }
        h3 { color: #4f46e5; font-size: 24px; margin: 15px 0; }
        .info { margin-top: 40px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="border">
        <h1>Certificate of Completion</h1>
        <p style="color: #666;">Pathwise E-Learning Platform</p>
        
        <p style="margin-top: 30px;">This is to certify that</p>
        <h2>{{ $certificate->user->name }}</h2>
        <p>has successfully completed</p>
        <h3>{{ $certificate->course->title }}</h3>
        
        <div class="info">
            <p>Certificate Number: {{ $certificate->certificate_number }}</p>
            <p>Issued on: {{ $certificate->issued_at->format('F d, Y') }}</p>
        </div>
    </div>
</body>
</html>