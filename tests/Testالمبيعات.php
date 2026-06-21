<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المبيعاتController;
use App\Repository\المبيعاتRepository;
use App\Entity\المبيعات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالمبيعات extends TestCase
{
    private $controller;
    private $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(المبيعاتRepository::class);
        $this->controller = new المبيعاتController($this->repository);
    }

    public function testGetAll(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetById(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testCreate(): void
    {
        $data = ['name' => 'Test المبيعات'];
        $expectedResponse = ['data' => $data];
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($item) use ($data) {
                return $item->getName() === $data['name'];
            }));

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testUpdate(): void
    {
        $data = ['name' => 'Test المبيعات'];
        $expectedResponse = ['data' => $data];
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new المبيعات());

        $request = new Request([], [], [], [], [], json_encode($data));
        $response = $this->controller->update(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testDelete(): void
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new المبيعات());

        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->delete(1);
    }
}