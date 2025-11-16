# AI Architecture Documentation

## Overview

The Medical AI system provides intelligent analysis capabilities for medical images and patient data. Built with a **Strategy Pattern** architecture, it supports **LOCAL-ONLY** AI providers (Ollama, Python scripts) to ensure **100% GDPR compliance** and patient data confidentiality.

> ⚠️ **IMPORTANT**: Cloud providers (OpenAI, Anthropic, Google) are intentionally NOT supported to ensure patient medical data NEVER leaves your infrastructure.

## Architecture Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    MedicalAIAgent                           │
│                  (Main Service Facade)                      │
└─────────────────┬───────────────────────────────────────────┘
                  │
                  ▼
┌─────────────────────────────────────────────────────────────┐
│                   AIProviderFactory                         │
│              (Factory Pattern - Creates Providers)          │
└─────────────────┬───────────────────────────────────────────┘
                  │
         ┌────────┴────────┐
         ▼                 ▼
┌─────────────────┐ ┌─────────────────┐
│  OllamaProvider │ │  PythonProvider │
│    (Local LLM)  │ │  (Custom ML)    │
└─────────────────┘ └─────────────────┘
         │                  │
         └────────┬─────────┘
                  ▼
┌─────────────────────────────────────────────────────────────┐
│              ImageAnalyzerContract                          │
│           (Interface - Strategy Pattern)                    │
└─────────────────────────────────────────────────────────────┘
```

## Key Components

### 1. Contracts (Interfaces)

Located in `app/Services/AI/Contracts/`

- **ImageAnalyzerContract**: Interface for medical image analysis
  - `analyze(string $imagePath, string $imageType, array $context = []): array`
  - `isAvailable(): bool`
  - `getName(): string`

- **TextAnalyzerContract**: Interface for text-based medical analysis
  - `analyzePatient(array $patientData): array`
  - `detectInteractions(array $medications, array $patientHistory = []): array`
  - `suggestDiagnosis(array $symptoms, array $patientData = []): array`

### 2. DTOs (Data Transfer Objects)

Located in `app/Services/AI/DTOs/`

- **ImageAnalysisResult**: Standardized result structure
  ```php
  new ImageAnalysisResult(
      success: true,
      urgencyLevel: 'routine',
      confidenceScore: 85.5,
      findings: ['Normal lung fields'],
      diagnosisSuggestions: [...],
      treatmentRecommendations: [...],
      rawAnalysis: null,
      limitations: 'AI analysis disclaimer',
      error: null
  );
  ```

### 3. Providers (Local Only)

Located in `app/Services/AI/Providers/`

#### OllamaImageAnalyzer (Recommended)
- **Purpose**: Local LLM-based image analysis (100% GDPR compliant)
- **Model**: LLaVA 13B or Llama 3.2 Vision
- **Pros**:
  - ✅ Data stays 100% local
  - ✅ No API costs
  - ✅ Privacy-compliant (RGPD/HIPAA)
  - ✅ Easy to set up
- **Cons**: Requires local GPU for optimal performance

#### PythonScriptImageAnalyzer
- **Purpose**: Custom ML model integration (TensorFlow, PyTorch, etc.)
- **Use Case**: Train your own specialized models on YOUR patient data
- **Pros**:
  - ✅ Full control over model
  - ✅ Specialized training possible
  - ✅ Same confidentiality as Ollama
- **Cons**: Requires ML expertise

> **Note**: Cloud providers (OpenAI, Anthropic) are NOT available for confidentiality reasons.

### 4. Factory

`app/Services/AI/AIProviderFactory.php`

```php
// Create specific provider
$analyzer = AIProviderFactory::createImageAnalyzer('ollama');

// Get best available (with fallback)
$analyzer = AIProviderFactory::getBestAvailableImageAnalyzer();

// Check availability
$isAvailable = AIProviderFactory::isProviderAvailable('python');
```

## Configuration

### Environment Variables

```bash
# Default provider
AI_PROVIDER=ollama
AI_IMAGE_PROVIDER=ollama

# Ollama settings
OLLAMA_URL=http://localhost:11434
OLLAMA_TEXT_MODEL=llama3:70b
OLLAMA_VISION_MODEL=llava:13b
OLLAMA_TIMEOUT=120

# Python provider
PYTHON_BINARY=python3
AI_PYTHON_SCRIPT=/path/to/scripts/ai/analyze_image.py
AI_PYTHON_TIMEOUT=300
```

### Config File

`config/ai.php`

```php
return [
    'provider' => env('AI_PROVIDER', 'ollama'),

    'image_analyzer' => [
        'provider' => env('AI_IMAGE_PROVIDER', 'ollama'),
        'fallback_order' => ['ollama', 'python'],
    ],

    'ollama' => [
        'base_url' => env('OLLAMA_URL', 'http://localhost:11434'),
        'vision_model' => env('OLLAMA_VISION_MODEL', 'llava:13b'),
        'timeout' => env('OLLAMA_TIMEOUT', 120),
    ],

    'python' => [
        'binary' => env('PYTHON_BINARY', 'python3'),
        'script_path' => base_path('scripts/ai/analyze_image.py'),
        'timeout' => env('AI_PYTHON_TIMEOUT', 300),
    ],
];
```

## Adding a New Provider

### Step 1: Create Provider Class

```php
<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\ImageAnalyzerContract;

class MyCustomProvider implements ImageAnalyzerContract
{
    public function analyze(string $imagePath, string $imageType, array $context = []): array
    {
        // Your implementation
        return [
            'success' => true,
            'urgency_level' => 'routine',
            'confidence_score' => 90,
            'findings' => [...],
            'diagnosis_suggestions' => [...],
            'treatment_recommendations' => [...],
            'limitations' => 'AI disclaimer',
        ];
    }

    public function isAvailable(): bool
    {
        // Check if provider is ready
        return true;
    }

    public function getName(): string
    {
        return 'my_custom';
    }
}
```

### Step 2: Register in Factory

```php
// In AIProviderFactory.php

public static function createImageAnalyzer(?string $provider = null): ImageAnalyzerContract
{
    // ...
    $analyzer = match ($provider) {
        'ollama' => new OllamaImageAnalyzer(),
        'python' => new PythonScriptImageAnalyzer(),
        'my_custom' => new MyCustomProvider(), // Add here
        default => throw new InvalidArgumentException("Unknown provider: {$provider}"),
    };
}
```

### Step 3: Update Configuration

```php
// config/ai.php
'my_custom' => [
    'setting1' => env('MY_CUSTOM_SETTING1'),
    // ...
],
```

## Python Script Provider Interface

Your Python script should accept these arguments:

```bash
python3 analyze_image.py \
  --image /path/to/image.jpg \
  --type xray \
  --context '{"symptoms": "chest pain", "patient_age": 45}'
```

And output JSON to stdout:

```json
{
  "success": true,
  "urgency_level": "routine",
  "confidence_score": 85.5,
  "findings": ["Normal lung fields", "No cardiomegaly"],
  "diagnosis_suggestions": [
    {"diagnosis": "Normal", "probability": 95}
  ],
  "treatment_recommendations": ["Continue monitoring"],
  "limitations": "This is an AI analysis"
}
```

## Database Schema

The `medical_image_analyses` table stores all analyses:

```sql
CREATE TABLE medical_image_analyses (
    id BIGINT PRIMARY KEY,
    patient_id BIGINT NULLABLE,
    user_id BIGINT NOT NULL,
    consultation_id BIGINT NULLABLE,
    image_path VARCHAR(255),
    image_type VARCHAR(50), -- xray, ct, mri, ultrasound, ecg
    symptoms TEXT,
    clinical_question VARCHAR(500),
    analysis_result JSON,
    urgency_level VARCHAR(20), -- routine, urgent, emergent
    confidence_score DECIMAL(5,2),
    success BOOLEAN DEFAULT TRUE,
    error_message TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP
);
```

## API Endpoints

### Admin Routes

```
GET    /admin/medical-ai/image-analysis           # Upload form
POST   /admin/medical-ai/analyze-image            # Analyze image
GET    /admin/medical-ai/analyses                 # List all analyses
GET    /admin/medical-ai/analyses/{id}            # View single analysis
DELETE /admin/medical-ai/analyses/{id}            # Delete analysis
```

## Testing

Run the test suite:

```bash
# Unit tests
php artisan test tests/Unit/Services/AI/

# Feature tests
php artisan test tests/Feature/Admin/MedicalImageAnalysisControllerTest.php

# All AI tests
php artisan test --filter=AI
```

## Security Considerations

1. **GDPR Compliance**: Ollama provider keeps all data local
2. **Prompt Injection Protection**: PromptSecurityGuard sanitizes inputs
3. **Rate Limiting**: Configurable limits per user/day
4. **Audit Trail**: All analyses are logged with user ID and timestamp
5. **Soft Deletes**: Analysis records are never permanently deleted

## Best Practices

1. **Always validate AI results** - They are decision support, not diagnosis
2. **Monitor confidence scores** - Low scores indicate uncertainty
3. **Check provider availability** - Use fallback logic for reliability
4. **Cache factory instances** - Factory caches providers for performance
5. **Test with mock providers** - Use dependency injection for testing

## Roadmap

- [ ] Implement async analysis queue (background processing)
- [ ] Add ML model versioning and tracking
- [ ] Create analysis comparison tools (before/after)
- [ ] Build training data export for custom model training
- [ ] Add support for DICOM image format parsing
- [ ] Implement model performance benchmarking
- [ ] Add medical ontology integration (SNOMED, ICD-11)

## Why No Cloud Providers?

For a medical practice management system, patient data confidentiality is **non-negotiable**:

1. **RGPD Article 9** - Medical data is "special category" requiring extra protection
2. **Patient Trust** - Data should never leave the clinic's infrastructure
3. **Legal Liability** - You control the entire data flow
4. **No Third-Party Risk** - No data breaches from external providers
5. **Full Audit Control** - Complete traceability of all AI operations
