<?php
declare(strict_types=1);

/**
 * Reglas de validación de credenciales y datos de acceso.
 */
final class AuthValidation
{
    public static function validateEmail(string $email): ?string
    {
        $email = trim($email);
        if ($email === '' || strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Ingrese un correo electrónico válido.';
        }
        return null;
    }

    public static function validatePassword(string $password): ?string
    {
        if (strlen($password) < 12) {
            return 'La contraseña debe tener al menos 12 caracteres.';
        }
        if (strlen($password) > 72) {
            return 'La contraseña supera el máximo admitido (72 caracteres).';
        }
        if (!preg_match('/[a-z]/', $password) || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return 'La contraseña debe incluir al menos una minúscula, una mayúscula y un número.';
        }
        return null;
    }

    public static function validatePasswordForLogin(string $password): ?string
    {
        if ($password === '' || strlen($password) > 72) {
            return 'Ingrese una contraseña válida.';
        }
        return null;
    }

    public static function validatePersonName(string $value, string $field): ?string
    {
        if (trim($value) === '') {
            return 'Complete el campo ' . $field . '.';
        }
        if (mb_strlen($value) > 100) {
            return 'El campo ' . $field . ' no debe superar los 100 caracteres.';
        }
        return null;
    }
}
