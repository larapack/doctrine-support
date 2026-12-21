<?php

namespace Larapack\DoctrineSupport;

use Doctrine\DBAL\Schema\Column as DoctrineColumn;

/**
 * Kept for backwards compatibility. The schema manager now returns
 * Doctrine's own Column and stores enum values in the `allowed` option.
 */
class Column extends DoctrineColumn
{
    /**
     * Set allowed enum options.
     *
     * @param array $options
     *
     * @return $this
     */
    public function setAllowed(array $options)
    {
        $this->setPlatformOption('allowed', $options);

        return $this;
    }
}
