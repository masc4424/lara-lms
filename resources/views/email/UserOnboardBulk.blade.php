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
                            <p style="margin: 0; word-break: break-word;">{{ __('email.welcome_header') }}</p>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-2" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;" width="100%">
                    <tbody>
                      <tr>
                        <td class="pad" style="padding-bottom:10px;padding-left:10px;padding-right:10px;">
                          <div style="color:#454562;font-family:'Roboto',Tahoma,Verdana,Segoe,sans-serif;font-size:34px;line-height:120%;text-align:center;mso-line-height-alt:40.8px;">
                            <p style="margin: 0; word-break: break-word;">Dear {{$user['fname']}},</p>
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
                <td class="column column-1" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; background-color: #6C63FF; padding-bottom: 21px; padding-left: 30px; padding-right: 30px; padding-top: 5px; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="50%">
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-1" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;" width="100%">
                    <tr>
                      <td class="pad" style="padding-bottom:10px;padding-left:10px;padding-right:10px;">
                        <div style="color:#FFFFFF;font-family:'Roboto',Tahoma,Verdana,Segoe,sans-serif;font-size:34px;line-height:120%;text-align:left;mso-line-height-alt:40.8px;">
                          <p style="margin: 0; word-break: break-word;">
                            <?php 
                              if($user['user_type']=='s') echo __('email.student_welcome_text');
                              elseif($user['user_type']=='t') echo __('email.teacher_welcome_text');
                              else echo __('email.staff_welcome_text');
                            ?>
                          </p>
                        </div>
                      </td>
                    </tr>
                  </table>
                  <table border="0" cellpadding="0" cellspacing="0" class="paragraph_block block-2" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; word-break: break-word;" width="100%">
                    <tr>
                      <td class="pad" style="padding-bottom:10px;padding-left:10px;padding-right:10px;">
                        <div style="color:#FFFFFF;font-family:Arial, 'Helvetica Neue', Helvetica, sans-serif;font-size:14px;line-height:150%;text-align:left;mso-line-height-alt:21px;">
                          <p style="margin: 0; word-break: break-word;"></p>
                          <p style="margin: 0; word-break: break-word;">{{ __('email.invitation_text',['client_name'=>$user['client_name']]) }}</p>
                          <p style="margin: 0; word-break: break-word;">____________________________</p>
                          <p style="margin: 0; word-break: break-word;">{{ __('email.get_started_text') }}</p>
                        </div>
                      </td>
                    </tr>
                  </table>
                  <table border="0" cellpadding="10" cellspacing="0" class="button_block block-3" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
                    <tr>
                      <td class="pad">
                        <div align="left" class="alignment">
                          <!--[if mso]>
                          <v:roundrect
                            xmlns:v="urn:schemas-microsoft-com:vml"
                            xmlns:w="urn:schemas-microsoft-com:office:word" href="#" style="height:42px;width:234px;v-text-anchor:middle;" arcsize="120%" stroke="false" fillcolor="#C362FF">
                            <w:anchorlock/>
                            <v:textbox inset="0px,0px,0px,0px">
                              <center dir="false" style="color:#ffffff;font-family:Tahoma, Verdana, sans-serif;font-size:16px">
                                <![endif]-->
                              <a href="{{ route('new_password.email') }}" style="background-color:#C362FF;border-bottom:0px solid transparent;border-left:0px solid transparent;border-radius:50px;border-right:0px solid transparent;border-top:0px solid transparent;color:#ffffff;display:inline-block;font-family:'Roboto', Tahoma, Verdana, Segoe, sans-serif;font-size:16px;font-weight:undefined;mso-border-alt:none;padding-bottom:5px;padding-top:5px;text-align:center;text-decoration:none;width:auto;word-break:keep-all;" target="_blank">
                                <span style="word-break: break-word; padding-left: 50px; padding-right: 50px; font-size: 16px; display: inline-block; letter-spacing: normal;">
                                  <span style="word-break: break-word; line-height: 32px;">
                                    <strong>{{ __('email.get_started_btn') }}</strong>
                                  </span>
                                </span>
                              </a>
                          <!--[if mso]>
                              </center>
                            </v:textbox>
                          </v:roundrect>
                          <![endif]-->
                        </div>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="column column-2" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-weight: 400; text-align: left; background-color: #6C63FF; vertical-align: top; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;" width="50%">
                  <table border="0" cellpadding="0" cellspacing="0" class="image_block block-1" role="presentation" style="mso-table-lspace: 0pt; mso-table-rspace: 0pt;" width="100%">
                    <tr>
                      <td class="pad" style="padding-bottom:5px;padding-left:10px;padding-right:15px;padding-top:5px;width:100%;">
                        <div align="center" class="alignment" style="line-height:10px">
                          <div style="max-width: 300px;">
                            <img alt="Image" height="auto" src="{{ url('/images/mail/webinar_bg_'.strtolower($user['user_type']).'.jpg') }}" style="display: block; height: auto; border: 0; width: 100%;" title="Image" width="300" />
                          </div>
                        </div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td colspan="2" class="pad" style="padding-bottom:10px;padding-left:40px;padding-right:45px;">
                  <div style="color:#FFFFFF;font-family:Arial, 'Helvetica Neue', Helvetica, sans-serif;font-size:14px;line-height:150%;text-align:left;mso-line-height-alt:21px;">
                    <p style="margin: 0; word-break: break-word;">If the {{ __('email.get_started_btn') }} button does not work, please copy and paste the following link into a new tab of your browser:</p>
                    <p style="margin: 0; word-break: break-word;"><a href="{{ route('new_password.email') }}" style="color:#FFFFFF;">{{ route('new_password.email') }}</a></p>
                  </div>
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