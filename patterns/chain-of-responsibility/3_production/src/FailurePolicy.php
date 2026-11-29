<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

enum FailurePolicy
{
    case CollectAll;
    case StopOnFirst;
}
