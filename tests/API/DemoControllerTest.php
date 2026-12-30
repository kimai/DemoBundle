<?php

/*
 * This file is part of the "DemoBundle" for Kimai.
 * All rights reserved by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\DemoBundle\Tests\API;

use App\Entity\User;
use App\Tests\Plugin\PluginAPIControllerBaseTestCase;
use KimaiPlugin\DemoBundle\API\DemoController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Component\HttpFoundation\Response;

#[CoversClass(DemoController::class)]
#[Group('integration')]
class DemoControllerTest extends PluginAPIControllerBaseTestCase
{
    private function assertJsonResponse(string $url, string $expected): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_USER);
        $this->request($client, $url);

        $response = $client->getResponse();
        self::assertSame(Response::HTTP_OK, $response->getStatusCode());
        self::assertJsonStringEqualsJsonString($expected, (string) $response->getContent());
    }

    public function testIsSecure(): void
    {
        $this->assertUrlIsSecured('/api/demos');
    }

    public function testGetCollection(): void
    {
        $this->assertJsonResponse('/api/demos', '[{"id": 1, "counter": 0}]');
    }

    public function testGetCollectionWithCounter(): void
    {
        $this->assertJsonResponse('/api/demos?counter=7', '[{"id": 1, "counter": 7}]');
    }

    public function testGetEntity(): void
    {
        $this->assertJsonResponse('/api/demos/3', '{"id": 3, "counter": 0}');
    }

    public function testNotFound(): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_USER);
        $this->request($client, '/api/demos/0');

        self::assertSame(Response::HTTP_NOT_FOUND, $client->getResponse()->getStatusCode());
    }
}
