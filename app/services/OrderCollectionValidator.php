<?php

namespace app\services;

class OrderCollectionValidator
{
    public static function validate(array $input): array
    {
        $fields = [
            'search_customer_name' => 'Le nom du client',
            'search_date_from' => 'La date de début',
            'search_date_to' => 'La date de fin',
            'search_total_min' => 'Le montant minimum',
            'search_total_max' => 'Le montant maximum',
        ];
        $values = [];
        $errors = [];

        foreach ($fields as $field => $label) {
            $rawValue = $input[$field] ?? '';
            if (!is_scalar($rawValue)) {
                $values[$field] = '';
                $errors[$field] = $label . ' est invalide.';
                continue;
            }

            $values[$field] = trim((string) $rawValue);
            $errors[$field] = '';
        }

        foreach (['search_date_from', 'search_date_to'] as $field) {
            if ($errors[$field] === '' && $values[$field] !== '' && !self::isValidDate($values[$field])) {
                $errors[$field] = $fields[$field] . ' n’est pas valide.';
                $values[$field] = '';
            }
        }

        foreach (['search_total_min', 'search_total_max'] as $field) {
            if (
                $errors[$field] === ''
                && $values[$field] !== ''
                && (
                    !is_numeric($values[$field])
                    || !is_finite((float) $values[$field])
                    || (float) $values[$field] < 0
                )
            ) {
                $errors[$field] = $fields[$field] . ' doit être un nombre positif ou nul.';
                $values[$field] = '';
            }
        }

        if (
            $values['search_date_from'] !== ''
            && $values['search_date_to'] !== ''
            && $values['search_date_from'] > $values['search_date_to']
        ) {
            $errors['search_date_to'] = 'La date de fin doit être postérieure ou égale à la date de début.';
            $values['search_date_to'] = '';
        }

        if (
            $values['search_total_min'] !== ''
            && $values['search_total_max'] !== ''
            && (float) $values['search_total_min'] > (float) $values['search_total_max']
        ) {
            $errors['search_total_max'] = 'Le montant maximum doit être supérieur ou égal au montant minimum.';
            $values['search_total_max'] = '';
        }

        return ['values' => $values, 'errors' => $errors];
    }

    private static function isValidDate(string $value): bool
    {
        $date = \DateTime::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
