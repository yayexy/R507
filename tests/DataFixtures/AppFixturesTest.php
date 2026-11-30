<?php

namespace App\Tests\DataFixtures;

use App\DataFixtures\AppFixtures;
use App\Entity\User;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixturesTest extends TestCase
{
    public function testLoadCreatesAnAdminUser(): void
    {
        $hasher = $this->createMock(UserPasswordHasherInterface::class);
        $hasher->method('hashPassword')->willReturn('hashed');

        $persisted = null;
        $manager = $this->createMock(ObjectManager::class);
        $manager->expects($this->once())
            ->method('persist')
            ->willReturnCallback(function (object $object) use (&$persisted): void {
                $persisted = $object;
            });
        $manager->expects($this->once())->method('flush');

        (new AppFixtures($hasher))->load($manager);

        $this->assertInstanceOf(User::class, $persisted);
        $this->assertSame('Admin', $persisted->getUsername());
        $this->assertContains('ROLE_ADMIN', $persisted->getRoles());
        $this->assertSame('hashed', $persisted->getPassword());
        $this->assertNull($persisted->getPlainPassword());
    }
}
