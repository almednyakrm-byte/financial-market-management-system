<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\أصول_ماليةController;
use App\Repository\أصول_ماليةRepository;
use App\Entity\أصول_مالية;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testأصول_مالية extends TestCase
{
    private $controller;
    private $repository;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(Aصول_ماليةRepository::class);
        $this->controller = new أصول_ماليةController($this->repository);
        $this->request = new Request();
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['data' => new أصول_مالية()]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new أصول_مالية());

        $this->request->query->set('id', $id);
        $response = $this->controller->getOne($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $data = ['name' => 'Test'];
        $expectedResponse = new JsonResponse(['data' => new أصول_مالية()]);
        $this->repository->expects($this->once())
            ->method('create')
            ->with(new أصول_مالية($data))
            ->willReturn(new أصول_مالية());

        $this->request->request->replace($data);
        $response = $this->controller->create($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'Test'];
        $expectedResponse = new JsonResponse(['data' => new أصول_مالية()]);
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, new أصول_مالية($data))
            ->willReturn(new أصول_مالية());

        $this->request->query->set('id', $id);
        $this->request->request->replace($data);
        $response = $this->controller->update($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['message' => 'Deleted successfully']);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);

        $this->request->query->set('id', $id);
        $response = $this->controller->delete($this->request);
        $this->assertEquals($expectedResponse, $response);
    }
}


Note: This test file assumes that the `أصول_ماليةController` class has methods for each CRUD operation, and that the `أصول_ماليةRepository` class has methods for creating, updating, and deleting `أصول_مالية` entities. The `أصول_مالية` entity is also assumed to have a constructor that takes an array of data.