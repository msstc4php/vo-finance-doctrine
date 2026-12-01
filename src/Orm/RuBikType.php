<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\Financial\Doctrine\Orm;

use MSSTC4PHP\ValueObject\Doctrine\Orm\AbstractStringVoType;
use MSSTC4PHP\ValueObject\Financial\Banking\Ru\Bik;
use Override;

final class RuBikType extends AbstractStringVoType
{
    public const string NAME = 'fin_ru_bik';

    #[Override]
    protected function valueObjectClass(): string
    {
        return Bik::class;
    }

    #[Override]
    protected function columnLength(): int
    {
        return Bik::MAX_LENGTH;
    }
}
