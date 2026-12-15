<?php

namespace App\Validator;

final class Slug
{
    public const PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';
    public const MESSAGE = 'Minuscules, chiffres et tirets uniquement (ex. « ere-x »).';
}
