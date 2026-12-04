<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Chat;

/**
 * The visitor closed the connection while the answer was streamed: stops reading the bluebot stream.
 */
final class ClientAbortedException extends \RuntimeException
{
}
