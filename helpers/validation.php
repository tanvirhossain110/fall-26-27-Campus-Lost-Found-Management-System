<?php
/** Shared server-side validation rules used by the models. */
function validationRequired(array $data, array $fields): string
{
    foreach ($fields as $field => $label) {
        if (trim((string)($data[$field] ?? "")) === "") {
            return $label . " is required.";
        }
    }
    return "";
}
function validationEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}
function validationBangladeshPhone(string $phone): bool
{
    return preg_match('/^01[0-9]{9}$/', trim($phone)) === 1;
}
function validationChoice(string $value, array $choices): bool
{
    return in_array($value, $choices, true);
}
function validationTextLength(string $value, int $min, int $max): bool
{
    $length = function_exists("mb_strlen") ? mb_strlen(trim($value)) : strlen(trim($value));
    return $length >= $min && $length <= $max;
}
function validationPassCode(string $value): bool
{
    return preg_match('/^[A-Z0-9-]{5,30}$/', strtoupper(preg_replace('/\s+/', '', trim($value)))) === 1;
}
function validationDate(string $value): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}
function validationTime(string $value): bool
{
    return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $value) === 1;
}
