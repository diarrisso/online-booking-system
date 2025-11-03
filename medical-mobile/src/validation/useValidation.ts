import { z } from 'zod';
import { useState } from 'react';

/**
 * Custom hook for form validation using Zod
 */
export function useValidation<T extends z.ZodTypeAny>(schema: T) {
  const [errors, setErrors] = useState<Record<string, string>>({});

  /**
   * Validate data against schema
   */
  const validate = (data: unknown): data is z.infer<T> => {
    try {
      schema.parse(data);
      setErrors({});
      return true;
    } catch (error) {
      if (error instanceof z.ZodError) {
        const formattedErrors: Record<string, string> = {};
        error.errors.forEach((err) => {
          const path = err.path.join('.');
          formattedErrors[path] = err.message;
        });
        setErrors(formattedErrors);
      }
      return false;
    }
  };

  /**
   * Validate a single field
   */
  const validateField = (fieldName: string, value: unknown): boolean => {
    try {
      // Get the field schema
      if ('shape' in schema && schema.shape) {
        const fieldSchema = (schema.shape as any)[fieldName];
        if (fieldSchema) {
          fieldSchema.parse(value);
          // Clear error for this field
          setErrors((prev) => {
            const newErrors = { ...prev };
            delete newErrors[fieldName];
            return newErrors;
          });
          return true;
        }
      }
      return false;
    } catch (error) {
      if (error instanceof z.ZodError) {
        setErrors((prev) => ({
          ...prev,
          [fieldName]: error.errors[0]?.message || 'Validation échouée',
        }));
      }
      return false;
    }
  };

  /**
   * Clear all errors
   */
  const clearErrors = () => {
    setErrors({});
  };

  /**
   * Clear error for a specific field
   */
  const clearFieldError = (fieldName: string) => {
    setErrors((prev) => {
      const newErrors = { ...prev };
      delete newErrors[fieldName];
      return newErrors;
    });
  };

  /**
   * Get error message for a field
   */
  const getError = (fieldName: string): string | undefined => {
    return errors[fieldName];
  };

  /**
   * Check if a field has error
   */
  const hasError = (fieldName: string): boolean => {
    return !!errors[fieldName];
  };

  return {
    validate,
    validateField,
    errors,
    clearErrors,
    clearFieldError,
    getError,
    hasError,
  };
}
