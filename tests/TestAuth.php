<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\Session;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $session;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->session = $this->createMock(Session::class);
        $this->authService = new AuthService($this->authRepository, $this->session);
    }

    public function testLoginSuccess()
    {
        // Mock database connection to return user data
        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with('username')
            ->willReturn(['id' => 1, 'username' => 'username', 'password' => 'password']);

        // Mock session to set user data
        $this->session->expects($this->once())
            ->method('set')
            ->with('user', ['id' => 1, 'username' => 'username']);

        // Call login method
        $this->authService->login('username', 'password');

        // Assert session is set
        $this->assertTrue($this->session->has('user'));
    }

    public function testLoginFailure()
    {
        // Mock database connection to return null
        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with('username')
            ->willReturn(null);

        // Call login method
        $this->authService->login('username', 'password');

        // Assert session is not set
        $this->assertFalse($this->session->has('user'));
    }

    public function testRegisterSuccess()
    {
        // Mock database connection to save user data
        $this->authRepository->expects($this->once())
            ->method('saveUser')
            ->with(['username' => 'username', 'password' => 'password'])
            ->willReturn(true);

        // Mock session to set user data
        $this->session->expects($this->once())
            ->method('set')
            ->with('user', ['id' => 1, 'username' => 'username']);

        // Call register method
        $this->authService->register('username', 'password');

        // Assert session is set
        $this->assertTrue($this->session->has('user'));
    }

    public function testRegisterFailure()
    {
        // Mock database connection to fail saving user data
        $this->authRepository->expects($this->once())
            ->method('saveUser')
            ->with(['username' => 'username', 'password' => 'password'])
            ->willReturn(false);

        // Call register method
        $this->authService->register('username', 'password');

        // Assert session is not set
        $this->assertFalse($this->session->has('user'));
    }
}