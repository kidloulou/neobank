<?php

declare(strict_types=1);

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * Noyau principal de l'application Symfony.
 * Utilise MicroKernelTrait pour la configuration via des fichiers YAML.
 */
final class Kernel extends BaseKernel
{
    use MicroKernelTrait;
}
