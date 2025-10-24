<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('emails.document.uploaded.title') }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .document-icon {
            text-align: center;
            font-size: 48px;
            margin: 20px 0;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box h3 {
            margin-top: 0;
            color: #667eea;
            font-size: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #666;
        }
        .info-value {
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .notice {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .footer p {
            margin: 5px 0;
        }
        @media only screen and (max-width: 600px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .content {
                padding: 20px;
            }
            .info-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📄 {{ __('emails.document.uploaded.title') }}</h1>
        </div>

        <div class="content">
            <div class="document-icon">
                @switch($document->file_type)
                    @case('prescription')
                        💊
                        @break
                    @case('lab_result')
                        🔬
                        @break
                    @case('scan')
                        📊
                        @break
                    @case('radiology')
                        🩻
                        @break
                    @case('report')
                        📋
                        @break
                    @default
                        📄
                @endswitch
            </div>

            <p>{{ __('emails.greeting', ['name' => $patient->user->name]) }}</p>

            <p>{{ __('emails.document.uploaded.intro') }}</p>

            <div class="info-box">
                <h3>📌 {{ __('emails.appointment.confirmation.details') }}</h3>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.certificate.title') }} :</span>
                    <span class="info-value">{{ $document->title }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.appointment.confirmation.type') }} :</span>
                    <span class="info-value">{{ $document->file_type_label }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.appointment.confirmation.date') }} :</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($document->document_date)->locale(app()->getLocale())->format('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">{{ __('emails.document.uploaded.uploaded_by') }} :</span>
                    <span class="info-value">{{ $uploadedBy->name ?? config('app.name') }}</span>
                </div>
                @if($document->description)
                <div class="info-row">
                    <span class="info-label">{{ __('pdfs.invoice.description') }} :</span>
                    <span class="info-value">{{ $document->description }}</span>
                </div>
                @endif
            </div>

            <div style="text-align: center;">
                <a href="{{ url('/auth/patients/documents') }}" class="btn">
                    {{ __('emails.action.view_document') }}
                </a>
            </div>

            <div class="notice">
                <strong>ℹ️ {{ __('ui.information') }} :</strong> {{ __('emails.document.uploaded.secure_access') }}
            </div>

            <p>{{ __('emails.footer') }}</p>

            <p>{{ __('emails.regards') }}<br>
            <strong>{{ __('emails.signature', ['app' => config('app.name')]) }}</strong></p>
        </div>

        <div class="footer">
            <p><strong>{{ config('app.name') }}</strong></p>
            <p>{{ __('ui.automated_email') }}</p>
            <p>{{ __('emails.footer') }}</p>
            <p style="margin-top: 15px; color: #999;">
                {{ __('emails.copyright', ['year' => date('Y'), 'app' => config('app.name')]) }}
            </p>
        </div>
    </div>
</body>
</html>
