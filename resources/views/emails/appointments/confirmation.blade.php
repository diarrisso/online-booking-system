<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>{{ __('emails.appointment.confirmation.subject', ['date' => $appointment->date, 'time' => $timeSlot->start_time]) }}</title>
    <style>
        @media only screen and (max-width: 620px) {
            table.body h1 {
                font-size: 28px !important;
                margin-bottom: 10px !important;
            }

            .wrapper {
                padding: 20px !important;
            }

            .content {
                padding: 0 !important;
            }

            .container {
                padding: 0 !important;
                width: 100% !important;
            }

            .main {
                border-left-width: 0 !important;
                border-radius: 0 !important;
                border-right-width: 0 !important;
            }
        }

        @media all {
            .ExternalClass {
                width: 100%;
            }

            .ExternalClass,
            .ExternalClass p,
            .ExternalClass span,
            .ExternalClass font,
            .ExternalClass td,
            .ExternalClass div {
                line-height: 100%;
            }
        }
    </style>
</head>
<body
    style="background-color: #f6f6f6; font-family: sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;">
<table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body"
       style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background-color: #f6f6f6; width: 100%;"
       width="100%" bgcolor="#f6f6f6">
    <tr>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">&nbsp;</td>
        <td class="container"
            style="font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; max-width: 580px; padding: 10px; width: 580px; margin: 0 auto;"
            width="580" valign="top">
            <div class="content"
                 style="box-sizing: border-box; display: block; margin: 0 auto; max-width: 580px; padding: 10px;">
                <!-- LOGO -->
                <div style="text-align: center; margin-bottom: 20px;">
                    <img src="https://via.placeholder.com/150x50" alt="{{ config('app.name') }}"
                         style="max-width: 150px; height: auto;">
                </div>

                <!-- MAIN CONTENT -->
                <table role="presentation" class="main"
                       style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #ffffff; border-radius: 3px; width: 100%;"
                       width="100%">
                    <tr>
                        <td class="wrapper"
                            style="font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 20px;"
                            valign="top">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                   style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                                   width="100%">
                                <tr>
                                    <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;"
                                        valign="top">
                                        <h1 style="color: #3498db; font-family: sans-serif; font-weight: 300; line-height: 1.4; margin: 0; margin-bottom: 20px; font-size: 32px; text-align: center;">
                                            {{ __('emails.appointment.confirmation.title') }}</h1>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                            {{ __('emails.greeting', ['name' => $patient_name]) }}</p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                            {{ __('emails.appointment.confirmation.intro') }}
                                            <strong>{{ $appointment->date }}</strong> {{ __('pdfs.certificate.examination_date') }}
                                            <strong>{{ $timeSlot->start_time }}</strong>.</p>

                                        <div
                                            style="background-color: #f8f9fa; border-left: 4px solid #3498db; padding: 15px; margin-bottom: 20px;">
                                            <h2 style="color: #444444; font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; margin-bottom: 10px; font-size: 18px;">
                                                {{ __('emails.appointment.confirmation.details') }}</h2>
                                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
                                                <tr>
                                                    <td style="padding: 5px 0; color: #777777;">{{ __('pdfs.appointment.confirmation.reference') }}:</td>
                                                    <td style="padding: 5px 0;">
                                                        <strong>{{ $appointment->reference }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px 0; color: #777777;">{{ __('emails.appointment.confirmation.type') }}:</td>
                                                    <td style="padding: 5px 0;">
                                                        <strong>{{ $appointmentType->name }}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px 0; color: #777777;">{{ __('pdfs.invoice.insurance_provider') }}:</td>
                                                    <td style="padding: 5px 0;"><strong>{{ $insurance->name }}</strong>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>

                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: #e74c3c;">
                                            {{ __('emails.appointment.confirmation.reminder') }}
                                            <strong>{{ \Carbon\Carbon::now()->addDay()->locale(app()->getLocale())->format('F j, Y \a\t g A') }}</strong>.
                                        </p>

                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 25px; text-align: center;">
                                            {{ __('emails.action.confirm_appointment') }}:</p>

                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                               class="btn btn-primary"
                                               style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; box-sizing: border-box; width: 100%;"
                                               width="100%">
                                            <tbody>
                                            <tr>
                                                <td align="center"
                                                    style="font-family: sans-serif; font-size: 14px; vertical-align: top; padding-bottom: 15px;"
                                                    valign="top">
                                                    <table role="presentation" border="0" cellpadding="0"
                                                           cellspacing="0"
                                                           style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: auto;">
                                                        <tbody>
                                                        <tr>
                                                            <td style="font-family: sans-serif; font-size: 14px; vertical-align: top; border-radius: 5px; text-align: center; background-color: #3498db;"
                                                                valign="top" align="center" bgcolor="#3498db">
                                                                <a href="{{ $url }}" target="_blank"
                                                                   style="border: solid 1px #3498db; border-radius: 5px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 25px; text-decoration: none; text-transform: capitalize; background-color: #3498db; border-color: #3498db; color: #ffffff;">{{ __('emails.action.confirm_appointment') }}</a>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>

                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                            {{ __('emails.footer') }}</p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                            {{ __('emails.regards') }}</p>
                                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                            {{ __('emails.signature', ['app' => config('app.name')]) }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- FOOTER -->
                <div class="footer" style="clear: both; margin-top: 10px; text-align: center; width: 100%;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                           style="border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;"
                           width="100%">
                        <tr>
                            <td class="content-block"
                                style="font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #999999; font-size: 12px; text-align: center;"
                                valign="top" align="center">
                                <span class="apple-link" style="color: #999999; font-size: 12px; text-align: center;">{{ config('app.name') }}, {{ __('pdfs.footer.address') }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </td>
        <td style="font-family: sans-serif; font-size: 14px; vertical-align: top;" valign="top">&nbsp;</td>
    </tr>
</table>
</body>
</html>
