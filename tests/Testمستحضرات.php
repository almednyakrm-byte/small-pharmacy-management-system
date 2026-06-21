<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\Driver\PDOConnection;
use Doctrine\DBAL\DriverManager;
use App\Controller\MustahdaratController;

class TestMustahdarat extends TestCase
{
    private $controller;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDOConnection::class);
        $this->controller = new MustahdaratController($this->pdo);
    }

    public function testGetMustahdarat()
    {
        $expectedResponse = new JsonResponse(['mustahdarat' => ['id' => 1, 'name' => 'Mustahdarat 1']]);
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM mustahdarat WHERE id = 1')
            ->willReturn($expectedResponse);
        $response = $this->controller->getMustahdarat(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetMustahdaratNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM mustahdarat WHERE id = 1')
            ->willReturn(null);
        $this->controller->getMustahdarat(1);
    }

    public function testPostMustahdarat()
    {
        $data = ['name' => 'Mustahdarat 2'];
        $expectedResponse = new JsonResponse(['mustahdarat' => ['id' => 2, 'name' => 'Mustahdarat 2']]);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO mustahdarat (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(2);
        $response = $this->controller->postMustahdarat($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPutMustahdarat()
    {
        $data = ['name' => 'Mustahdarat 1'];
        $expectedResponse = new JsonResponse(['mustahdarat' => ['id' => 1, 'name' => 'Mustahdarat 1']]);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE mustahdarat SET name = :name WHERE id = 1')
            ->willReturn($this->createMock(\PDOStatement::class));
        $response = $this->controller->putMustahdarat(1, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteMustahdarat()
    {
        $expectedResponse = new JsonResponse(['message' => 'Mustahdarat deleted successfully']);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM mustahdarat WHERE id = 1')
            ->willReturn($this->createMock(\PDOStatement::class));
        $response = $this->controller->deleteMustahdarat(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// MustahdaratController.php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\DBAL\Driver\PDOConnection;

class MustahdaratController
{
    private $pdo;

    public function __construct(PDOConnection $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getMustahdarat(int $id): JsonResponse
    {
        $stmt = $this->pdo->query('SELECT * FROM mustahdarat WHERE id = ' . $id);
        $mustahdarat = $stmt->fetch();
        if (!$mustahdarat) {
            throw new \Exception('Mustahdarat not found');
        }
        return new JsonResponse(['mustahdarat' => $mustahdarat]);
    }

    public function postMustahdarat(array $data): JsonResponse
    {
        $stmt = $this->pdo->prepare('INSERT INTO mustahdarat (name) VALUES (:name)');
        $stmt->execute($data);
        $id = $this->pdo->lastInsertId();
        return new JsonResponse(['mustahdarat' => ['id' => $id, 'name' => $data['name']]]);
    }

    public function putMustahdarat(int $id, array $data): JsonResponse
    {
        $stmt = $this->pdo->prepare('UPDATE mustahdarat SET name = :name WHERE id = ' . $id);
        $stmt->execute($data);
        $mustahdarat = $this->pdo->query('SELECT * FROM mustahdarat WHERE id = ' . $id)->fetch();
        return new JsonResponse(['mustahdarat' => $mustahdarat]);
    }

    public function deleteMustahdarat(int $id): JsonResponse
    {
        $stmt = $this->pdo->prepare('DELETE FROM mustahdarat WHERE id = ' . $id);
        $stmt->execute();
        return new JsonResponse(['message' => 'Mustahdarat deleted successfully']);
    }
}