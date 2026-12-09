<?php

declare(strict_types=1);

/*
 * AJGL CSV RFC Component
 *
 * Copyright (C) Antonio J. García Lagar <aj@garcialagar.es>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Ajgl\Csv\Rfc\Spl;

/**
 * @author Antonio J. García Lagar <aj@garcialagar.es>
 */
class SplFileObject extends \SplFileObject
{
    use SplFileObjectTrait;

    /**
     * @param ?resource $context
     */
    public function __construct(string $filename, string $open_mode = 'r', bool $use_include_path = false, $context = null)
    {
        parent::__construct($filename, $open_mode, $use_include_path, $context);
        $this->fixCsvControl();
    }
}
