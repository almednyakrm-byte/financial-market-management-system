<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\منظمات_ماليةController;
use App\Repository\منظمات_ماليةRepository;
use App\Entity\منظمات_مالية;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\NonUniqueResultException;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testمنظمات_مالية extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(منظمات_ماليةRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->controller = new منظمات_ماليةController($this->entityManager);
        $this->request = $this->createMock(Request::class);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->method('findAll')->willReturn([]);
        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById()
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->method('find')->with($id)->willReturn(null);
        $response = $this->controller->getById($this->request, $id);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPost()
    {
        $data = ['name' => 'منظمة مالية'];
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->method('save')->with($data)->willReturn(null);
        $response = $this->controller->post($this->request, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPut()
    {
        $id = 1;
        $data = ['name' => 'منظمة مالية'];
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->method('find')->with($id)->willReturn(null);
        $response = $this->controller->put($this->request, $id, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->method('find')->with($id)->willReturn(null);
        $response = $this->controller->delete($this->request, $id);
        $this->assertEquals($expectedResponse, $response);
    }
}


Note: This code assumes that the `منظمات_ماليةController` class has methods `getAll`, `getById`, `post`, `put`, and `delete` which handle the respective CRUD operations. The `منظمات_ماليةRepository` class has methods `findAll`, `find`, `save` which are used to interact with the database. The `EntityManagerInterface` is used to get the repository instance. The `Request` class is used to simulate HTTP requests.