import { ref } from 'vue';

export interface ValidationRule {
    validate: (value: any, formData?: Record<string, any>) => boolean;
    message: string;
}

export interface ValidationSchema {
    [key: string]: ValidationRule[];
}

export interface ValidationErrors {
    [key: string]: string;
}

/**
 * Pre-defined validation rules for common use cases
 */
export const validationRules = {
    /**
     * Field is required
     */
    required: (message = 'This field is required'): ValidationRule => ({
        validate: (value) => {
            if (Array.isArray(value)) return value.length > 0;
            if (typeof value === 'string') return value.trim().length > 0;
            return value !== null && value !== undefined && value !== '';
        },
        message,
    }),

    /**
     * Valid email format
     */
    email: (message = 'Please enter a valid email address'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true; // Let required rule handle empty
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(value);
        },
        message,
    }),

    /**
     * Valid phone number (German format)
     */
    phone: (message = 'Please enter a valid phone number'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            // German phone format
            const phoneRegex = /^(?:(?:\+49|0049|0)[\s.-]?)?(?:\(0\)[\s.-]?)?(?:[\s.-]?[0-9]){6,13}$/;
            return phoneRegex.test(value);
        },
        message,
    }),

    /**
     * Minimum length
     */
    minLength: (min: number, message?: string): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            return String(value).length >= min;
        },
        message: message || `Must be at least ${min} characters`,
    }),

    /**
     * Maximum length
     */
    maxLength: (max: number, message?: string): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            return String(value).length <= max;
        },
        message: message || `Must be at most ${max} characters`,
    }),

    /**
     * Date must be in the past
     */
    pastDate: (message = 'Date must be in the past'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            const date = new Date(value);
            return date < new Date();
        },
        message,
    }),

    /**
     * Date must be in the future
     */
    futureDate: (message = 'Date must be in the future'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            const date = new Date(value);
            return date > new Date();
        },
        message,
    }),

    /**
     * Minimum numeric value
     */
    min: (min: number, message?: string): ValidationRule => ({
        validate: (value) => {
            if (value === null || value === undefined || value === '') return true;
            return Number(value) >= min;
        },
        message: message || `Must be at least ${min}`,
    }),

    /**
     * Maximum numeric value
     */
    max: (max: number, message?: string): ValidationRule => ({
        validate: (value) => {
            if (value === null || value === undefined || value === '') return true;
            return Number(value) <= max;
        },
        message: message || `Must be at most ${max}`,
    }),

    /**
     * Valid URL format
     */
    url: (message = 'Please enter a valid URL'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            try {
                new URL(value);
                return true;
            } catch {
                return false;
            }
        },
        message,
    }),

    /**
     * Custom regex pattern
     */
    pattern: (regex: RegExp, message = 'Invalid format'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            return regex.test(String(value));
        },
        message,
    }),

    /**
     * Custom validation function
     */
    custom: (fn: (value: any, formData?: Record<string, any>) => boolean, message: string): ValidationRule => ({
        validate: fn,
        message,
    }),

    /**
     * Password strength (at least 8 chars, 1 uppercase, 1 lowercase, 1 number)
     */
    password: (message = 'Password must be at least 8 characters with 1 uppercase, 1 lowercase, and 1 number'): ValidationRule => ({
        validate: (value) => {
            if (!value) return true;
            const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
            return regex.test(value);
        },
        message,
    }),

    /**
     * Confirm password matches
     */
    confirmPassword: (passwordField = 'password', message = 'Passwords do not match'): ValidationRule => ({
        validate: (value, formData) => {
            if (!value || !formData) return true;
            return value === formData[passwordField];
        },
        message,
    }),
};

/**
 * Form validation composable with schema-based validation
 *
 * @param schema Validation schema defining rules for each field
 * @returns Validation utilities
 *
 * @example
 * ```ts
 * const { validate, errors, validateField } = useValidation({
 *   email: [
 *     validationRules.required('Email is required'),
 *     validationRules.email()
 *   ],
 *   password: [
 *     validationRules.required('Password is required'),
 *     validationRules.minLength(8)
 *   ]
 * });
 *
 * if (validate(formData)) {
 *   // Form is valid, submit
 * }
 * ```
 */
export function useValidation(schema: ValidationSchema) {
    const errors = ref<ValidationErrors>({});
    const isValidating = ref(false);

    /**
     * Validate a single field
     */
    function validateField(
        field: string,
        value: any,
        formData?: Record<string, any>
    ): boolean {
        const rules = schema[field];
        if (!rules || rules.length === 0) {
            delete errors.value[field];
            return true;
        }

        for (const rule of rules) {
            if (!rule.validate(value, formData)) {
                errors.value[field] = rule.message;
                return false;
            }
        }

        delete errors.value[field];
        return true;
    }

    /**
     * Validate entire form
     */
    function validate(formData: Record<string, any>): boolean {
        isValidating.value = true;
        errors.value = {};

        let isValid = true;

        for (const field in schema) {
            if (!validateField(field, formData[field], formData)) {
                isValid = false;
            }
        }

        isValidating.value = false;
        return isValid;
    }

    /**
     * Clear all validation errors
     */
    function clearErrors() {
        errors.value = {};
    }

    /**
     * Clear error for specific field
     */
    function clearFieldError(field: string) {
        delete errors.value[field];
    }

    /**
     * Set custom error manually
     */
    function setError(field: string, message: string) {
        errors.value[field] = message;
    }

    /**
     * Set multiple errors (e.g., from backend)
     */
    function setErrors(newErrors: ValidationErrors) {
        errors.value = { ...errors.value, ...newErrors };
    }

    return {
        errors,
        isValidating,
        validate,
        validateField,
        clearErrors,
        clearFieldError,
        setError,
        setErrors,
    };
}
