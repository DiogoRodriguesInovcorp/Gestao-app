<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NifPortugues implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nif = preg_replace('/\D/', '', $value);

        if (strlen($nif) !== 9) {
            $fail('O NIF deve ter 9 dígitos.');
            return;
        }

        $soma = 0;

        for ($i = 0; $i < 8; $i++) {
            $soma += intval($nif[$i]) * (9 - $i);
        }

        $resto = $soma % 11;
        $digito = $resto < 2 ? 0 : 11 - $resto;

        if ($digito !== intval($nif[8])) {
            $fail('O NIF introduzido não é válido.');
        }
    }
}
