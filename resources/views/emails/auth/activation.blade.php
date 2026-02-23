<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Wellspring Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <style>
        @media only screen and (max-width: 600px) {
            .inner-body {
                width: 100% !important;
            }
            .footer {
                width: 100% !important;
            }
        }
        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }
    </style>
</head>
<body style="background-color: #ffffff; color: #718096; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td class="header" style="padding: 25px 0; text-align: center;">
                            <a href="{{ url('/') }}" style="font-size: 19px; font-weight: bold; color: #3d4852; text-decoration: none;">
                                Wellspring Portal
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td class="body" width="100%" cellpadding="0" cellspacing="0">
                            <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation" style="background-color: #ffffff; border: 1px solid #e8e5ef; border-radius: 2px; box-shadow: 0 2px 0 rgba(0, 0, 150, 0.025), 2px 4px 0 rgba(0, 0, 150, 0.015); margin: 0 auto;">
                   
                                <tr>
                                    <td class="content-cell" style="padding: 32px;">
                                        <h1 style="color: #3d4852; font-size: 18px; font-weight: bold;">Hello!</h1>
                                        <p style="font-size: 16px; line-height: 1.5em;">You are receiving this email because you created an account on Wellspring Portal. Please click the button below to activate your account.</p>
                                        
                                        <table class="action" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 30px auto; text-align: center;">
                                            <tr>
                                                <td align="center">
                                                    <a href="{{$url.'/activate-account?token=' . $token}}" class="button button-primary" target="_blank" rel="noopener" style="border-radius: 4px; color: #fff; background-color: #2d3748; text-decoration: none; padding: 8px 18px; display: inline-block;">
                                                        Activate Account
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>


                                        <p style="font-size: 16px; line-height: 1.5em;">Regards,<br>
                                        Wellspring Portal</p>

                                        <table class="subcopy" width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-top: 1px solid #e8e5ef; margin-top: 25px; padding-top: 25px;">
                                            <tr>
                                                <td>
                                                    <p style="font-size: 14px; line-height: 1.5em;">If you're having trouble clicking the "Activate Account" button, copy and paste the URL below into your web browser: 
                                                         <a href="{{$url.'/activate-account?token=' . $token}}" style="color: #3869d4;">{{$url.'/activate-account?token=' . $token}}</a>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <table class="footer" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation" style="text-align: center; margin: 0 auto;">
                                <tr>
                                    <td class="content-cell" align="center" style="padding: 32px;">
                                        <p style="font-size: 12px; color: #b0adc5;">© 2025 Wellspring Portal. All rights reserved.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

<!-- 
<h1>Welcome</h1>
<p>Your account on the school search and application portal has been created</p>
<p>Please click button/link below to activate your accont</p>
<h1><a href="hola">Activate My Account</a></h1>


<p>Have a nice day,</p>
<hr>
<p><small>If you’re having trouble clicking the "Activate My Account" button, copy and paste the URL below into your web browser</small></p>
<p><small>test</small></p> -->