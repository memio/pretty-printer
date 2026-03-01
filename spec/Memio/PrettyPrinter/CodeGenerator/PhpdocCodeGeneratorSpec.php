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

use Memio\Model\Phpdoc\LicensePhpdoc;
use Memio\PrettyPrinter\CodeGenerator\CodeGenerator;
use Memio\PrettyPrinter\TemplateEngine;
use PhpSpec\ObjectBehavior;

class PhpdocCodeGeneratorSpec extends ObjectBehavior
{
    function let(TemplateEngine $templateEngine): void
    {
        $this->beConstructedWith($templateEngine);
    }

    function it_is_a_pretty_printer_strategy(): void
    {
        $this->shouldImplement(CodeGenerator::class);
    }

    function it_supports_phpdocs(): void
    {
        $licensePhpdoc = new LicensePhpdoc(
            'Memio',
            'author',
            'author@example.com',
        );

        $this->supports($licensePhpdoc, [])->shouldBe(true);
    }

    function it_generates_code_using_phpdoc_templates(
        TemplateEngine $templateEngine,
    ): void {
        $licensePhpdoc = new LicensePhpdoc(
            'Memio',
            'author',
            'author@example.com',
        );

        $templateEngine->render('phpdoc/license_phpdoc', [
            'license_phpdoc' => $licensePhpdoc,
        ])->shouldBeCalled();

        $this->generateCode($licensePhpdoc);
    }
}
