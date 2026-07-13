<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: Arial, sans-serif; color:#1D2733; margin:0; padding:0; background:#F2F5F8;">
  <div style="max-width:560px;margin:0 auto;padding:30px 24px;">
    <div style="background:#0F2A44;padding:22px 26px;border-radius:10px 10px 0 0;">
      <span style="color:#E7A93B;font-weight:700;font-size:18px;">Descodes Uganda Holdings</span>
    </div>
    <div style="background:#ffffff;padding:26px;border-radius:0 0 10px 10px;border:1px solid #e3e9ee;border-top:none;">
      <h2 style="margin:0 0 16px;font-size:18px;color:#0F2A44;">New Website Enquiry</h2>
      <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <tr><td style="padding:6px 0;color:#66788a;width:90px;">Name</td><td style="padding:6px 0;"><strong>{{ $name }}</strong></td></tr>
        <tr><td style="padding:6px 0;color:#66788a;">Email</td><td style="padding:6px 0;"><a href="mailto:{{ $email }}">{{ $email }}</a></td></tr>
        <tr><td style="padding:6px 0;color:#66788a;">Subject</td><td style="padding:6px 0;">{{ $subject ?: '—' }}</td></tr>
      </table>
      <div style="margin-top:16px;padding:14px 16px;background:#F2F5F8;border-radius:8px;font-size:14px;line-height:1.6;">
        {{ $message }}
      </div>
      <p style="margin-top:22px;font-size:12.5px;color:#8fa3b3;">Sent automatically from the Descodes Uganda website contact form.</p>
    </div>
  </div>
</body>
</html>
