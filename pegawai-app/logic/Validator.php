<?php

class ValidatorClass
{
    private $errors = [];

    public function validate($data, $rules)
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleList) {
            $rulesArray = explode('|', $ruleList);

            foreach ($rulesArray as $rule) {
                $this->validateRule(
                    $field,
                    $data[$field] ?? '',
                    $rule
                );
            }
        }

        return empty($this->errors);
    }

    private function validateRule($field, $value, $rule)
    {
        $fieldName = str_replace('_', ' ', $field);
        $value = trim($value);

        // Required
        if ($rule === 'required' && empty($value)) {
            $this->errors[$field] =
                ucfirst($fieldName) . ' wajib diisi.';

            return;
        }

        // Email
        if (
            $rule === 'email' &&
            !empty($value) &&
            !filter_var($value, FILTER_VALIDATE_EMAIL)
        ) {
            $this->errors[$field] =
                'Format ' . $fieldName . ' tidak valid.';

            return;
        }

        // Minimum character
        if (strpos($rule, 'min:') === 0) {
            $min = (int) substr($rule, 4);

            if (!empty($value) && strlen($value) < $min) {
                $this->errors[$field] =
                    ucfirst($fieldName) .
                    ' minimal ' .
                    $min .
                    ' karakter.';
            }

            return;
        }

        // Maximum character
        if (strpos($rule, 'max:') === 0) {
            $max = (int) substr($rule, 4);

            if (!empty($value) && strlen($value) > $max) {
                $this->errors[$field] =
                    ucfirst($fieldName) .
                    ' maksimal ' .
                    $max .
                    ' karakter.';
            }

            return;
        }

        // Numeric
        if (
            $rule === 'numeric' &&
            !empty($value) &&
            !is_numeric($value)
        ) {
            $this->errors[$field] =
                ucfirst($fieldName) . ' harus berupa angka.';

            return;
        }

        // Date
        if ($rule === 'date' && !empty($value)) {
            $date = date_parse($value);

            if (
                $date['error_count'] > 0 ||
                $date['warning_count'] > 0
            ) {
                $this->errors[$field] =
                    'Format ' .
                    $fieldName .
                    ' tidak valid (YYYY-MM-DD).';
            }

            return;
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getFirstError()
    {
        return reset($this->errors);
    }
}

?>
