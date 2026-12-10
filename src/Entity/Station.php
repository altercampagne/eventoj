<?php

declare(strict_types=1);

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;

final class Station
{
    public const string TYPE_TRAIN = 'train';

    public const string TYPE_BUS = 'bus';

    public function __construct(
        #[Assert\NotNull]
        #[Assert\Choice(choices: [self::TYPE_TRAIN, self::TYPE_BUS])]
        public string $type,

        #[Assert\NotNull]
        public string $name,

        #[Assert\NotNull]
        #[Assert\GreaterThanOrEqual(value: 1)]
        public int $distance,
    ) {
    }
}
