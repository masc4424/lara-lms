<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Zoom Meeting</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Zoom SDK -->
    <script src="https://source.zoom.us/3.11.2/lib/vendor/react.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/react-dom.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/redux.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/redux-thunk.min.js"></script>
    <script src="https://source.zoom.us/3.11.2/lib/vendor/lodash.min.js"></script>
    <script src="https://source.zoom.us/zoom-meeting-3.11.2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsrsasign/10.5.0/jsrsasign-all-min.js"></script>
</head>
<body>
    <div id="zmmtg-root"></div>

    <script>
        // Define meeting details in a separate script block
        window.meetingDetailsData = <?php echo $meetingDetailsJson ?? 'null'; ?>;
    </script>

    <script>
        $(document).ready(function () {
            // Get meeting details from window object
            var meetingDetails = window.meetingDetailsData;

            // Validate that we have the required meeting details
            if (!meetingDetails || !meetingDetails.sdkKey || !meetingDetails.meetingId) {
                console.error('Missing required meeting details');
                alert('Missing meeting configuration. Please try again.');
                window.close();
                return;
            }

            const sdkKey = meetingDetails.sdkKey;
            const sdkSecret = meetingDetails.sdkSecret;
            const meetingNumber = meetingDetails.meetingId;
            const userName = meetingDetails.userName || 'Guest User';
            const role = meetingDetails.role || 0;
            const passWord = meetingDetails.passWord || '';

            console.log('Meeting Number:', meetingNumber);
            console.log('User Name:', userName);
            console.log('Role:', role);

            // Initialize Zoom SDK
            ZoomMtg.setZoomJSLib("https://source.zoom.us/3.11.2/lib", "/av");
            ZoomMtg.preLoadWasm(); // Load WebAssembly

            function generateSignature(sdkKey, sdkSecret, meetingNumber, role) {
                const iat = Math.round(new Date().getTime() / 1000) - 30;
                const exp = iat + 60 * 60 * 2; // 2 hours expiration

                const oHeader = { alg: "HS256", typ: "JWT" };
                const oPayload = {
                    appKey: sdkKey,
                    mn: meetingNumber,
                    role: role,
                    iat: iat,
                    exp: exp,
                    tokenExp: exp
                };

                const sHeader = JSON.stringify(oHeader);
                const sPayload = JSON.stringify(oPayload);
                return KJUR.jws.JWS.sign("HS256", sHeader, sPayload, sdkSecret);
            }

            function startMeeting() {
                try {
                    const signature = generateSignature(sdkKey, sdkSecret, meetingNumber, role);

                    ZoomMtg.init({
                        leaveUrl: "/dashboard",
                        isSupportAV: true,
                        success: function () {
                            console.log("Zoom Initialized Successfully");
                            ZoomMtg.join({
                                sdkKey: sdkKey,
                                signature: signature,
                                meetingNumber: meetingNumber,
                                passWord: passWord,
                                userName: userName,
                                success: function(res) {
                                    console.log("Join success", res);
                                },
                                error: function(err) {
                                    console.error("Join error", err);
                                    alert('Failed to join meeting: ' + (err.message || 'Unknown error'));
                                }
                            });
                        },
                        error: function(err) {
                            console.error("Init error", err);
                            alert('Failed to initialize Zoom: ' + (err.message || 'Unknown error'));
                        }
                    });
                } catch (error) {
                    console.error("Error starting meeting:", error);
                    alert('Error starting meeting: ' + error.message);
                }
            }

            // Show loading message
            $('#zmmtg-root').html('<div style="text-align: center; margin-top: 50px;"><h3>Loading Zoom Meeting...</h3><p>Please wait while we prepare your meeting.</p></div>');

            // Automatically start Zoom meeting with error handling
            setTimeout(function() {
                try {
                    startMeeting();
                } catch (error) {
                    console.error("Failed to start meeting:", error);
                    alert('Failed to start meeting. Please try again.');
                }
            }, 2000);
        });
    </script>
</body>
</html>