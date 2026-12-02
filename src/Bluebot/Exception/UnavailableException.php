<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception;

/**
 * HTTP 5xx, timeout or connection error: the provider can not be used right now.
 */
class UnavailableException extends BluebotException
{
}
