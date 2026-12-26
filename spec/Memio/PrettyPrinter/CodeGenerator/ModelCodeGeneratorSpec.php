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

use Memio\Model\Argument;
use Memio\PrettyPrinter\CodeGenerator\CodeGenerator;
use Memio\PrettyPrinter\TemplateEngine;
use PhpSpec\ObjectBehavior;

class ModelCodeGeneratorSpec extends ObjectBehavior
{
    function let(TemplateEngine $templateEngine): void
    {
        $this->beConstructedWith($templateEngine);
    }

    function it_is_a_pretty_printer_strategy(): void
    {
        $this->shouldImplement(CodeGenerator::class);
    }

    function it_supports_models(): void
    {
        $argument = new Argument('bool', 'isObject');

        $this->supports($argument, [])->shouldBe(true);
    }

    function it_generates_code_using_root_templates(TemplateEngine $templateEngine): void
    {
        $argument = new Argument('string', 'filename');

        $templateEngine->render('argument', ['argument' => $argument])->shouldBeCalled();

        $this->generateCode($argument);
    }
}
