<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background: #f7f5f0; padding: 30px;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 30px; border: 1px solid #eee;">
        <h2 style="color: #832729;">Your Custom Design Quote is Ready!</h2>
        <p>Hi {{ $customRequest->user->name }},</p>
        <p>Great news — our jewellers have reviewed your custom design request "<strong>{{ $customRequest->title }}</strong>" and prepared a personalized quote for you.</p>

        <div style="background: #faf8f4; border-radius: 8px; padding: 16px; margin: 20px 0;">
            <p style="margin: 4px 0;"><strong>Total Price:</strong> ₹{{ number_format($customRequest->grand_total, 2) }}</p>
        </div>

        <a href="{{ route('custom-design-requests.show', $customRequest) }}" style="display: inline-block; background: #C9A227; color: #fff; padding: 12px 28px; border-radius: 30px; text-decoration: none; font-weight: bold;">
            View Your Design & Price
        </a>

        <p style="margin-top: 24px; color: #888; font-size: 13px;">If you have any questions, feel free to reply to this email.</p>
    </div>
</body>
</html>