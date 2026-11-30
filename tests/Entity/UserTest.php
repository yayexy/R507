<?php

namespace App\Tests\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserTest extends TestCase
{
    public function testNewUserHasNoId(): void
    {
        $this->assertNull((new User())->getId());
    }

    public function testUsernameIsTheUserIdentifier(): void
    {
        $user = (new User())->setUsername('admin');

        $this->assertSame('admin', $user->getUsername());
        $this->assertSame('admin', $user->getUserIdentifier());
    }

    public function testEveryUserHasRoleUser(): void
    {
        $this->assertSame(['ROLE_USER'], (new User())->getRoles());
    }

    public function testRolesAreMergedWithoutDuplicates(): void
    {
        $user = (new User())->setRoles(['ROLE_ADMIN', 'ROLE_USER']);

        $this->assertEqualsCanonicalizing(['ROLE_ADMIN', 'ROLE_USER'], $user->getRoles());
    }

    public function testPasswordAccessors(): void
    {
        $user = (new User())
            ->setPassword('hash')
            ->setPlainPassword('secret');

        $this->assertSame('hash', $user->getPassword());
        $this->assertSame('secret', $user->getPlainPassword());
    }

    public function testEraseCredentialsRemovesPlainPassword(): void
    {
        $user = (new User())->setPlainPassword('secret');
        $user->eraseCredentials();

        $this->assertNull($user->getPlainPassword());
    }

    public function testInitPasswordHashesPlainPassword(): void
    {
        $user = (new User())->setPlainPassword('secret');

        $hasher = $this->createMock(UserPasswordHasherInterface::class);
        $hasher->expects($this->once())
            ->method('hashPassword')
            ->with($user, 'secret')
            ->willReturn('hashed-secret');

        $user->initPassword($hasher);

        $this->assertSame('hashed-secret', $user->getPassword());
    }

    public function testInitPasswordDoesNothingWithoutPlainPassword(): void
    {
        $user = new User();

        $hasher = $this->createMock(UserPasswordHasherInterface::class);
        $hasher->expects($this->never())->method('hashPassword');

        $user->initPassword($hasher);

        $this->assertNull($user->getPassword());
    }
}
