<?php

declare(strict_types=1);

/*
 * This file is part of the memio/pretty-printer package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace spec\Memio\PrettyPrinter\CodeGenerator;

use Memio\PrettyPrinter\CodeGenerator\CodeGenerator;
use PhpSpec\ObjectBehavior;

class EmptyCollectionCodeGeneratorSpec extends ObjectBehavior
{
    function it_is_a_pretty_printer_strategy(): void
    {
        $this->shouldImplement(CodeGenerator::class);
    }

    function it_supports_empty_arrays(): void
    {
        $this->supports([], [])->shouldBe(true);
    }

    function it_generates_an_empty_string(): void
    {
        $this->generateCode([])->shouldBe('');
    }
}
