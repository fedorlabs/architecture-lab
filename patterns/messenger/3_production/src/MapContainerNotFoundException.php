<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

use Psr\Container\NotFoundExceptionInterface;

final class MapContainerNotFoundException extends \InvalidArgumentException implements NotFoundExceptionInterface
{
}
