/**
 *  Pages Authentication
 */

'use strict';
const formAuthentication = document.querySelector('#formAuthentication');
// Query the submit button
const submitButton = document.querySelector('button[type="submit"]');

document.addEventListener('DOMContentLoaded', function (e) {
  (function () {
    // Form validation for Add new record
    if (formAuthentication) {
      const fv = FormValidation.formValidation(formAuthentication, {
        fields: {
          username: {
            validators: {
              notEmpty: {
                message: 'Please enter username'
              },
              stringLength: {
                min: 6,
                message: 'Username must be more than 6 characters'
              }
            }
          },
          email: {
            validators: {
              notEmpty: {
                message: 'Please enter your email'
              },
              emailAddress: {
                message: 'Please enter valid email address'
              },
              stringLength: {
                max: 64,
                message: 'Your email address should not exceed more than 64 charecters'
              }
            }
          },
          'email-username': {
            validators: {
              notEmpty: {
                message: 'Please enter email / username'
              },
              stringLength: {
                min: 6,
                message: 'Username must be more than 6 characters'
              }
            }
          },
          password: {
            validators: {
              notEmpty: {
                message: 'Please enter your password'
              },
              stringLength: {
                min: 8,
                /*max: 12,*/
                message: 'Password must be atleast 8 '
              }
            }
          },
          'password_confirmation': {
            validators: {
              notEmpty: {
                message: 'Please enter confirm password'
              },
              identical: {
                compare: function () {
                  return formAuthentication.querySelector('[name="password"]').value;
                },
                message: 'The password and its confirm are not the same'
              },
              stringLength: {
                min: 6,
                message: 'Password must be more than 6 characters'
              }
            }
          },
          terms: {
            validators: {
              notEmpty: {
                message: 'Please agree terms & conditions'
              }
            }
          }
        },
        plugins: {
          trigger: new FormValidation.plugins.Trigger(),
          bootstrap5: new FormValidation.plugins.Bootstrap5({
            eleValidClass: '',
            rowSelector: '.mb-3'
          }),
          submitButton: new FormValidation.plugins.SubmitButton(),

          defaultSubmit: new FormValidation.plugins.DefaultSubmit(),
          autoFocus: new FormValidation.plugins.AutoFocus()
        },
        init: instance => {
          instance.on('plugins.message.placed', function (e) {
            if (e.element.parentElement.classList.contains('input-group')) {
              e.element.parentElement.insertAdjacentElement('afterend', e.messageElement);
            }
          });
        }
      }).on('core.form.valid', function() {
        // Disable the submit button
        submitButton.setAttribute('disabled', true);
      });
    }

    //  Two Steps Verification
    const numeralMask = document.querySelectorAll('.numeral-mask');

    // Verification masking
    if (numeralMask.length) {
      numeralMask.forEach(e => {
        new Cleave(e, {
          numeral: true
        });
      });
    }
  })();
});

$('.myslider').slick({
        slidesToScroll: 1,
        arrows: false,
        dots: false,
        vertical: true,
        verticalSwiping: true,
        autoplay:true    
      });

document.addEventListener('DOMContentLoaded', function() {
  // Get button elements
  const continueNextOrgButton = document.querySelector('#continue_next_org');
  const continueNextPasswordButton = document.querySelector('#continue_next_password');
  
  // Get section elements
  const emailSection = document.querySelector('#email').closest('.mb-3');
  const clientOrgSection = document.querySelector('#client_org');
  const logoCard = document.querySelector('#logo_card');
  const passwordSection = document.querySelector('#password').closest('.mb-3');
  const loginBtnSection = document.querySelector('#login_btn_section');
  const newUi = document.querySelector('#new_ui_c1');
  const newUipass = document.querySelector('#new_ui_c1_passwod');

  // Initially hide both elements
  if (newUi) {
    newUi.style.display = 'none';
  }
  if (newUipass) {
    newUipass.style.display = 'none';
  }
  
  // Initially hide sections that should not be visible at start

  if (clientOrgSection) {
    clientOrgSection.style.display = 'none';
  }
  if (passwordSection) {
    passwordSection.style.display = 'none';
  }
  if (loginBtnSection) {
    loginBtnSection.style.display = 'none';
  }
});

document.getElementById("continue_next_password").addEventListener("click", function (event) {
  event.preventDefault();

  let email = document.getElementById("email").value;
  const continueNextPasswordButton = document.querySelector('#continue_next_password');
  const loginBtnSection = document.querySelector('#login_btn_section');
  const errorDiv = document.getElementById("Show_Error");

  // Get elements
  const emailSection = document.querySelector('#email').closest('.mb-3');
  const logoCard = document.querySelector('#logo_card');
  const passwordSection = document.querySelector('#password_section');
  const newUipass = document.querySelector('#new_ui_c1_passwod');

  if (email.trim() === "") {
      // alert("Please enter an email address.");
      return;
  }

  fetch(login_check, {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
    },
    body: JSON.stringify({ email: email })
  })
  .then(response => response.json())
  .then(data => {
    console.log("API Response:", data);
    // window.location.href = data.client_domain;

    if (data.email_exists) {
      // Update UI
      document.getElementById("user_email_id_pass").innerText = data.email;
      document.querySelector('#new_ui_c1_passwod h5 b').innerText = 'Welcome ' + data.name;
      document.getElementById('hidden_domain').innerText = data.client_domain;

      if (data.client_image) {
        let baseUrl = window.location.origin;
        let fullImageUrl = `${baseUrl}/lms_media/client_logo/${data.client_image}`;
        document.getElementById("client_logo").src = fullImageUrl;
      }

      emailSection.style.display = 'none';
      continueNextPasswordButton.style.display = 'none';
      logoCard.style.display = 'none';
      loginBtnSection.style.display = 'block';
      passwordSection.style.display = 'block';
      newUipass.style.display = 'block';
    } else {
      // Show error message when email is not found
      errorDiv.innerText = "Email not found. Please try again.";
      errorDiv.classList.remove("d-none");
      errorDiv.classList.add("alert", "alert-danger", "align-items-center", "text-center");
    }
  })
  .catch(error => {
    console.error("Error:", error);
    errorDiv.innerText = "An error occurred. Please try again later.";
    errorDiv.classList.remove("d-none");
    errorDiv.classList.add("alert", "alert-danger", "align-items-center", "text-center");
  });
});

document.getElementById("login_btn_section_btn").addEventListener("click", function (event) {
  event.preventDefault();

  let email = document.getElementById("email").value;
  let password = document.getElementById("password").value;
  let clientDomain = document.getElementById('hidden_domain').innerText.trim();

  let baseUrl = clientDomain.split("/login")[0]; // Extract domain

  // JSONP function to receive CSRF token
  window.csrfCallback = function(data) {
      let csrfToken = data.csrf_token;
      let form = document.getElementById("formAuthentication");

      // Add CSRF input
      let csrfInput = document.createElement("input");
      csrfInput.type = "hidden";
      csrfInput.name = "_token";
      csrfInput.value = csrfToken;
      form.appendChild(csrfInput);

      // Submit form
      form.action = clientDomain;
      form.method = "POST";
      form.submit();
  };

  // JSONP script injection
  let script = document.createElement("script");
  script.src = `${baseUrl}/get-csrf-token?callback=csrfCallback`;
  document.body.appendChild(script);
});
