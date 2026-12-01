<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Financial\Doctrine\Odm;

use MSSTC4PHP\ValueObject\Doctrine\Odm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Financial\Banking\Ru\AccountNumber;
use Override;

final class RuAccountNumberType extends AbstractStringVoType
{
    public const string NAME = 'fin_ru_account_number';

    #[Override]
    protected function valueObjectClass(): string
    {
        return AccountNumber::class;
    }
}
