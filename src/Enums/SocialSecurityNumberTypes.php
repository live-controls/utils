<?php

namespace LiveControls\Utils\Enums;

/**
 * @deprecated v2.1.2 - Use \LiveControls\Utils\Enums\SocialSecurityNumberType instead
 */
enum SocialSecurityNumberTypes: int
{
    case INVALID = 0;
    case CPF = 1;
    case CNPJ = 2;
}
