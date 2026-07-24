<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\بورصاتController;
use App\Repository\بورصاتRepository;
use App\Entity\بورصات;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testبورصات extends TestCase
{
    private $controller;
    private $repository;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(BورصاتRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->controller = new بورصاتController($this->repository, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new Response(json_encode([new بورصات()]));

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new بورصات()]);

        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $id = 1;
        $expectedResponse = new Response(json_encode(new بورصات()));

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new بورصات());

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);

        $response = $this->controller->getOne($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $data = ['name' => 'Test بورصة'];
        $expectedResponse = new Response(json_encode(new بورصات()));

        $this->repository->expects($this->once())
            ->method('create')
            ->with(new بورصات($data))
            ->willReturn(new بورصات());

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn($data);

        $response = $this->controller->create($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'Test بورصة'];
        $expectedResponse = new Response(json_encode(new بورصات()));

        $this->repository->expects($this->once())
            ->method('update')
            ->with(new بورصات($data), $id)
            ->willReturn(new بورصات());

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);
        $this->request->expects($this->once())
            ->method('request')
            ->willReturn($data);

        $response = $this->controller->update($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $id = 1;
        $expectedResponse = new Response('', Response::HTTP_NO_CONTENT);

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);

        $response = $this->controller->delete($this->request);
        $this->assertEquals($expectedResponse, $response);
    }
}



// بورصاتController.php

namespace App\Controller;

use App\Repository\بورصاتRepository;
use App\Entity\بورصات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class بورصاتController
{
    private $repository;
    private $router;

    public function __construct(BورصاتRepository $repository, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public function getAll(Request $request)
    {
        return new Response(json_encode($this->repository->findAll()));
    }

    public function getOne(Request $request)
    {
        $id = $request->attributes->get('id');
        return new Response(json_encode($this->repository->find($id)));
    }

    public function create(Request $request)
    {
        $data = $request->request->all();
        return new Response(json_encode($this->repository->create(new بورصات($data))));
    }

    public function update(Request $request)
    {
        $id = $request->attributes->get('id');
        $data = $request->request->all();
        return new Response(json_encode($this->repository->update(new بورصات($data), $id)));
    }

    public function delete(Request $request)
    {
        $id = $request->attributes->get('id');
        $this->repository->delete($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}