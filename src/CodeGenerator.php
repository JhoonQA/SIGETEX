<?php
declare(strict_types=1);

/**
 * Genera los códigos internos que identifican a los registros del sistema.
 */
final class CodeGenerator
{
    public static function supply(int $number): string
    {
        return 'INS-' . str_pad((string)$number, 3, '0', STR_PAD_LEFT);
    }

    public static function order(int $number): string
    {
        return 'P-' . str_pad((string)$number, 4, '0', STR_PAD_LEFT);
    }

    public static function workOrder(int $number): string
    {
        return 'OP-' . str_pad((string)$number, 4, '0', STR_PAD_LEFT);
    }

    public static function backup(): string
    {
        return 'sigetex_' . date('Y-m-d_His') . '.sql';
    }
}
