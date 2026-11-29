<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

use Psr\Container\ContainerInterface;

/**
 * Минимальный PSR-11 контейнер поверх массива.
 * В Symfony-приложении вместо него был бы сервис-локатор DI-контейнера;
 * здесь он нужен только чтобы скормить SendersLocator алиас "async".
 */
final class MapContainer implements ContainerInterface
{
    /**
     * @param array<string, object> $entries
     */
    public function __construct(private readonly array $entries)
    {
    }

    public function get(string $id)
    {
        if (!isset($this->entries[$id])) {
            throw new MapContainerNotFoundException(sprintf('Unknown entry "%s".', $id));
        }

        return $this->entries[$id];
    }

    public function has(string $id): bool
    {
        return isset($this->entries[$id]);
    }
}
