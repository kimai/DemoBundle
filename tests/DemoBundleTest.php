<?php

/*
 * This file is part of the "DemoBundle" for Kimai.
 * All rights reserved by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\DemoBundle\Tests;

use App\Plugin\PluginInterface;
use KimaiPlugin\DemoBundle\DemoBundle;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DemoBundle::class)]
class DemoBundleTest extends TestCase
{
    public function testImplementsPluginInterface(): void
    {
        $bundle = new DemoBundle();

        self::assertInstanceOf(PluginInterface::class, $bundle);
    }
}
