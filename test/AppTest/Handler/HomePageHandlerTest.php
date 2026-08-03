<?php

declare(strict_types=1);

namespace AppTest\Handler;

use App\Handler\HomePageHandler;
use Laminas\Diactoros\Response\JsonResponse;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Sirix\InertiaPsr15\Middleware\InertiaMiddleware;
use Sirix\InertiaPsr15\Service\InertiaInterface;

final class HomePageHandlerTest extends TestCase
{
    public function testRendersTheWelcomeInertiaPage(): void
    {
        $response = new JsonResponse([]);
        $inertia  = $this->createMock(InertiaInterface::class);
        $inertia
            ->expects($this->once())
            ->method('render')
            ->with('Welcome', ['greeting' => 'Inertia PSR-15'])
            ->willReturn($response);
        $request = $this->createMock(ServerRequestInterface::class);
        $request
            ->method('getAttribute')
            ->with(InertiaMiddleware::INERTIA_ATTRIBUTE)
            ->willReturn($inertia);

        self::assertSame($response, (new HomePageHandler())->handle($request));
    }
}
