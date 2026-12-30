<?php

/*
 * This file is part of the "DemoBundle" for Kimai.
 * All rights reserved by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\DemoBundle\Tests\Controller;

use App\Entity\User;
use App\Tests\Plugin\PluginControllerBaseTestCase;
use KimaiPlugin\DemoBundle\Controller\DemoController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

#[CoversClass(DemoController::class)]
#[Group('integration')]
class DemoControllerTest extends PluginControllerBaseTestCase
{
    protected function tearDown(): void
    {
        // written by the DemoRepository
        $dataDirectory = self::getContainer()->getParameter('kimai.data_dir');
        self::assertIsString($dataDirectory);
        if (file_exists($dataDirectory . '/demo.json')) {
            unlink($dataDirectory . '/demo.json');
        }

        parent::tearDown();
    }

    /**
     * @return iterable<array{0: string}>
     */
    public static function getUrls(): iterable
    {
        yield ['/admin/demo'];
        yield ['/admin/demo/report'];
    }

    #[DataProvider('getUrls')]
    public function testIsSecure(string $url): void
    {
        $this->assertUrlIsSecured($url);
    }

    #[DataProvider('getUrls')]
    public function testIsSecureForRole(string $url): void
    {
        $this->assertUrlIsSecuredForRole(User::ROLE_ADMIN, $url);
    }

    public function testIndexAction(): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_SUPER_ADMIN);

        // the counter increases with every visit
        foreach ([1, 2] as $counter) {
            $this->assertAccessIsGranted($client, '/admin/demo');
            self::assertStringContainsString('You visited this page ' . $counter . ' times', (string) $client->getResponse()->getContent());
        }
    }

    public function testReportAction(): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_SUPER_ADMIN);
        $this->assertAccessIsGranted($client, '/admin/demo/report');
        self::assertStringContainsString('demo_box_id', (string) $client->getResponse()->getContent());
    }
}
