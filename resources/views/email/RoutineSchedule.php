@component('mail::message')

  {{-- Header Message --}}
  <table align="center" border="0" cellpadding="0" cellspacing="0" class="row row-2" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
    <tbody>
      <tr>
        <td>
          <table align="center" border="0" cellpadding="0" cellspacing="0" class="row-content stack" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; color: #000000; width: 650px; margin: 0 auto;" width="650">
            <tbody>
              <tr>
                <td class="column column-1" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; padding-bottom: 25px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="100%">
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-1" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;" width="100%">
                    <tbody>
                      <tr>
                        <td class="pad" style="padding-bottom:5px;padding-left:10px;padding-right:10px;padding-top:10px;">
                          <div style="color:#B1AED1;font-family:Arial, 'Helvetica Neue', Helvetica, sans-serif;font-size:20px;line-height:120%;text-align:center;mso-line-height-alt:24px;">
                            <p style="margin: 0; word-break: break-word;">{{ __('email.reset_password_header') }}</p>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>

  {{-- Top Background --}}
  <table align="center" border="0" cellpadding="0" cellspacing="0" class="row row-3" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
    <tbody>
      <tr>
        <td>
          <table align="center" border="0" cellpadding="0" cellspacing="0" class="row-content stack" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; color: #000000; width: 650px; margin: 0 auto;" width="650">
            <tbody>
              <tr>
                <td class="column column-1" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="100%">
                  <table border="0" cellpadding="0" cellspacing="0" class="image_block block-1" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
                    <tr>
                      <td class="pad" style="width:100%;">
                        <div align="center" class="alignment" style="line-height:10px">
                          <div style="max-width: 650px;">
                            <img alt="Image" height="auto" src="{{ url('/images/mail/Top_blu.png') }}" style="display: block; height: auto; border: 0; width: 100%;" title="Image" width="650" />
                          </div>
                        </div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>

  {{-- Body --}}
  <table align="center" border="0" cellpadding="0" cellspacing="0" class="row row-4" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-image: url('images/Background_icons_animated.gif'); background-position: top center; background-repeat: no-repeat;" width="100%">
    <tbody>
      <tr>
        <td>
          <table align="center" border="0" cellpadding="0" cellspacing="0" class="row-content stack" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #6C63FF; color: #333; width: 650px; margin: 0 auto;" width="650">
            <tbody>
              <tr>
                <td class="column column-1" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; background-color: #6C63FF; padding-bottom: 6px; padding-left: 30px; padding-right: 30px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="100%">
                  
                  {{-- Class Schedule Content --}}
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-2" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;">
                    <tr>
                      <td class="pad" style="padding: 10px;">
                        <div style="color:#FFFFFF;font-family:'Roboto', Tahoma, Verdana, Segoe, sans-serif;font-size:28px;line-height:120%;text-align:left;">
                          <p style="margin: 0;">📅 Class Schedule Notification</p>
                        </div>
                      </td>
                    </tr>
                  </table>

                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-3" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                    <tr>
                      <td class="pad" style="padding: 10px;">
                        <div style="color:#FFFFFF;font-family:Arial, 'Helvetica Neue', Helvetica, sans-serif;font-size:14px;line-height:150%;">
                          <p style="margin: 0;"><strong>Student Name:</strong> {{ $user['student_name'] }}</p>
                          <p style="margin: 0;"><strong>Student ID:</strong> {{ $user['student_id'] }}</p>
                          <p style="margin: 0;"><strong>Program:</strong> {{ $user['program'] }}</p>
                          <p style="margin: 0;"><strong>Term:</strong> {{ $user['term'] }}</p>
                        </div>
                      </td>
                    </tr>
                  </table>

                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-3" width="100%" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;">
                    <tr>
                      <td class="pad" style="padding: 10px;">
                        <div style="color:#FFFFFF;font-family:Arial, 'Helvetica Neue', Helvetica, sans-serif;font-size:14px;line-height:150%;">
                          <p style="margin: 0;"><strong>Faculty Name:</strong> {{ $user['faculty_name'] }}</p>
                          <p style="margin: 0;"><strong>Course Name:</strong> {{ $user['course_name'] }}</p>
                          <p style="margin: 0;"><strong>Room No:</strong> {{ $user['room'] }}</p>
                          <p style="margin: 0;"><strong>Time:</strong> {{ $user['time'] }}</p>
                        </div>
                      </td>
                    </tr>
                  </table>

                  <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse; margin: 10px auto; font-family: Arial, sans-serif; font-size: 13px; color: #333; background-color: #ffffff;">
                    <thead style="background-color: #6C63FF; color: #ffffff;">
                      <tr>
                        <th>Date</th>
                        <th>Day</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($user['schedule'] as $class)
                      <tr>
                        <td>{{ $class['date'] }}</td>
                        <td>{{ $class['day'] }}</td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>

                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-4" width="100%">
                    <tr>
                      <td class="pad" style="padding: 10px;">
                        <div style="color:#FFFFFF;font-family:Arial, 'Helvetica Neue', Helvetica, sans-serif;font-size:14px;line-height:150%;">
                          <p style="margin: 0;">📌 Please be present 10 minutes early with all necessary materials.</p>
                          <p style="margin: 0;">If there are any changes in schedule, you’ll be informed by email/SMS.</p>
                        </div>
                      </td>
                    </tr>
                  </table>

                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>

  {{-- Bottom Background --}}
  <table align="center" border="0" cellpadding="0" cellspacing="0" class="row row-5" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
    <tbody>
      <tr>
        <td>
          <table align="center" border="0" cellpadding="0" cellspacing="0" class="row-content stack" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; color: #000000; width: 650px; margin: 0 auto;" width="650">
            <tbody>
              <tr>
                <td class="column column-1" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="100%">
                  <table border="0" cellpadding="0" cellspacing="0" class="image_block block-1" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
                    <tr>
                      <td class="pad" style="width:100%;">
                        <div align="center" class="alignment" style="line-height:10px">
                          <div style="max-width: 650px;">
                            <img alt="Image" height="auto" src="{{ url('/images/mail/Btm_blu.png') }}" style="display: block; height: auto; border: 0; width: 100%;" title="Image" width="650" />
                          </div>
                        </div>
                      </td>
                    </tr>
                  </table>
                  <div class="spacer_block block-2" style="height:35px;line-height:35px;font-size:1px;"></div>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>

@endcomponent