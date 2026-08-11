<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background: #f7f5f0; padding: 30px;">
    <div style="max-width: 480px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 30px; border: 1px solid #eee; text-align: center;">
        <h2 style="color: #832729; margin-bottom: 8px;">Verification Code</h2>
        <p style="color: #555;">Use the code below to reset your password.</p>

        <div style="background: #faf8f4; border-radius: 8px; padding: 20px; margin: 24px 0;">
            <span style="font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #832729;">{{ $otp }}</span>
        </div>

        <p style="color: #888; font-size: 13px;">This code expires in {{ $expiryMinutes }} minutes. Do not share this code with anyone.</p>
        <p style="color: #aaa; font-size: 12px; margin-top: 20px;">If you didn't request this, you can safely ignore this email.</p>
    </div>
</body>
</html>