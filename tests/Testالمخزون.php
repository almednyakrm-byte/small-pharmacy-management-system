<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\StockController;
use App\Repository\StockRepository;
use App\Service\StockService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالمخزون extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(StockRepository::class);
        $this->service = $this->createMock(StockService::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new StockController($this->repository, $this->service, $this->router);
    }

    public function testGetAllStocks()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Stock 1'],
                ['id' => 2, 'name' => 'Stock 2'],
            ]);

        $request = new Request();
        $response = $this->controller->getAllStocks($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateStock()
    {
        $this->service->expects($this->once())
            ->method('createStock')
            ->with(['name' => 'Stock 1'])
            ->willReturn(['id' => 1, 'name' => 'Stock 1']);

        $request = new Request([], [], ['name' => 'Stock 1']);
        $response = $this->controller->createStock($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateStock()
    {
        $this->service->expects($this->once())
            ->method('updateStock')
            ->with(1, ['name' => 'Stock 1'])
            ->willReturn(['id' => 1, 'name' => 'Stock 1']);

        $request = new Request([], [], ['name' => 'Stock 1']);
        $response = $this->controller->updateStock(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteStock()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $request = new Request();
        $response = $this->controller->deleteStock(1, $request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// StockController.php
namespace App\Controller;

use App\Repository\StockRepository;
use App\Service\StockService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class StockController
{
    private $repository;
    private $service;
    private $router;

    public function __construct(StockRepository $repository, StockService $service, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->service = $service;
        $this->router = $router;
    }

    public function getAllStocks(Request $request)
    {
        $stocks = $this->repository->findAll();
        return new Response(json_encode($stocks), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function createStock(Request $request)
    {
        $stock = $this->service->createStock($request->request->all());
        return new Response(json_encode($stock), Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
    }

    public function updateStock($id, Request $request)
    {
        $stock = $this->service->updateStock($id, $request->request->all());
        return new Response(json_encode($stock), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function deleteStock($id, Request $request)
    {
        $this->repository->delete($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}



// StockService.php
namespace App\Service;

class StockService
{
    public function createStock($data)
    {
        // Implement logic to create a new stock
        return ['id' => 1, 'name' => $data['name']];
    }

    public function updateStock($id, $data)
    {
        // Implement logic to update a stock
        return ['id' => $id, 'name' => $data['name']];
    }
}



// StockRepository.php
namespace App\Repository;

class StockRepository
{
    public function findAll()
    {
        // Implement logic to retrieve all stocks
        return [
            ['id' => 1, 'name' => 'Stock 1'],
            ['id' => 2, 'name' => 'Stock 2'],
        ];
    }

    public function delete($id)
    {
        // Implement logic to delete a stock
    }
}