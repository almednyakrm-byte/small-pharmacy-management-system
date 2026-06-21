<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\الموردينController;
use App\Repository\الموردينRepository;
use App\Entity\الموردين;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالموردين extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(الموردينRepository::class);
        $this->controller = new الموردينController($this->repository);
    }

    public function testGetAll()
    {
        $expectedData = [
            new الموردين(),
            new الموردين(),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedData);

        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, json_decode($response->getContent(), true));
    }

    public function testGetOne()
    {
        $expectedData = new الموردين();

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $response = $this->controller->getOne(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, json_decode($response->getContent(), true));
    }

    public function testGetOneNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getOne(1);
    }

    public function testCreate()
    {
        $data = [
            'name' => 'Test Supplier',
            'address' => 'Test Address',
        ];

        $expectedData = new الموردين();
        $expectedData->setName($data['name']);
        $expectedData->setAddress($data['address']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO الموردين (name, address) VALUES (:name, :address)')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name'], 'address' => $data['address']]);

        $response = $this->controller->create($data);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedData, json_decode($response->getContent(), true));
    }

    public function testUpdate()
    {
        $data = [
            'name' => 'Updated Supplier',
            'address' => 'Updated Address',
        ];

        $expectedData = new الموردين();
        $expectedData->setName($data['name']);
        $expectedData->setAddress($data['address']);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE الموردين SET name = :name, address = :address WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $data['name'], 'address' => $data['address'], 'id' => 1]);

        $response = $this->controller->update(1, $data);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedData, json_decode($response->getContent(), true));
    }

    public function testDelete()
    {
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new الموردين());

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM الموردين WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}