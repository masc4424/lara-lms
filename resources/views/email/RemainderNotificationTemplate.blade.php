<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reminder Notification</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f4f4; padding:20px 0;">
    <tr>
      <td align="center">
        <!-- Outer Container -->
        <table width="650" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
          
          <!-- Header -->
          <tr>
            <td align="left" style="background-color:#6b5bff; padding:20px;">
              <img src="{{ url('images/logo/'.$logo_url) }}" alt="Logo" height="35" style="display:block;">
            </td>
          </tr>

          <!-- Reminder Section -->
          <tr>
            <td align="center" style="background-color:#000000; color:#ffffff; padding:40px 20px;">
              <h3 style="margin:0; color:#b4aaff; font-weight:400;">Reminder</h3>
              <h1 style="margin:10px 0; font-size:28px; font-weight:600;">Dear Student</h1>
              <p style="color:#cccccc; font-size:14px; margin:0;">Keep momentum: check your LMS today</p>
            </td>
          </tr>

          <!-- Body Content -->
          <tr>
            <td style="padding:30px 40px; color:#333333; line-height:1.6; font-size:14px;">
              <p style="margin-top:0;">
                Before the new week begins, take a moment to open 
                <strong>{{ $institution_name ?? '' }}</strong> LMS 
                and review your courses: <strong>{{ $course_names ?? '' }}</strong>.
              </p>

              <ul style="margin:15px 0 25px 25px; color:#444444; padding:0;">
                <li>Check announcements and new materials</li>
                <li>Submit upcoming deadlines</li>
                <li>Set a small goal for the week</li>
              </ul>

              <a href="{{ route('login') }}" style="background-color:#6b5bff; color:#ffffff; text-decoration:none; padding:10px 20px; border-radius:6px; display:inline-block; font-weight:500;">
                Login Now
              </a>
            </td>
          </tr>

          <!-- App Section -->
          <tr>
            <td align="center" style="background-color:#eef0ff; padding:40px 20px;">
              <img src="{{ asset('images/default/notification.png') }}" alt="Notification" width="220" style="width: 475px;display:block;">
              <div class="" style="display: flex; position: relative;">
                <span style="position: relative; bottom: 46px; left: 430px;">
                  <a href="https://apps.apple.com/in/app/arivoo-lms/id6478858129"> 
                    <img src="{{ asset('images/default/app-store.png') }}" alt="App Store" width="220" style="width: 86px;display:block;">
                  </a>
                </span>
                <span style="position: relative; left: 450px; bottom: 46px;">
                  <a href="https://play.google.com/store/apps/details?id=com.app.arivoolms&hl=en_IN"> 
                    <img src="{{ asset('images/default/google-play.png') }}" alt="Play Store" width="220" style="width: 85px;display:block;">
                  </a>
                </span>
              </div>
            </td>
          </tr>

          <!-- Support Section -->
          <tr>
            <td align="left" style="background-color:#eef0ff; padding:20px 40px; color:#333333; font-size:14px;">
              <p style="margin:0 0 5px;">
                Need help? Write to 
                <a href="mailto:{{ $help_email ?? '' }}" style="color:#6b5bff; text-decoration:none;">{{ $help_email ?? '' }}</a>.
              </p>
              <p style="margin:5px 0 0;">Have a focused week ahead!</p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td align="left" style="background-color:#000000; color:#ffffff; padding:25px 40px;">
              <img src="{{ asset('images/logo/logo_arivoo_back.png') }}" alt="Arivoo" height="30" style="margin-bottom:10px; display:block;">
              <p style="font-size:12px; margin:0;">Adimed Tech Consultancy. All rights reserved.</p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>