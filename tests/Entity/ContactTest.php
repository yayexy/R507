<?php

namespace App\Tests\Entity;

use App\Entity\Contact;
use PHPUnit\Framework\TestCase;

class ContactTest extends TestCase
{
    public function testGetFullNameReturnsFirstNameAndName(): void
    {
        $contact = (new Contact())
            ->setFirstName('Jean')
            ->setName('Dupont');

        $this->assertSame('Jean Dupont', $contact->getFullName());
    }

    public function testGetFullNameWithMissingFirstName(): void
    {
        $contact = (new Contact())->setName('Dupont');

        $this->assertSame('Dupont', $contact->getFullName());
    }

    public function testGetFullNameIsEmptyForNewContact(): void
    {
        $this->assertSame('', (new Contact())->getFullName());
    }

    public function testNewContactDefaults(): void
    {
        $contact = new Contact();

        $this->assertNull($contact->getId());
        $this->assertSame('new', $contact->getStatus());
    }

    public function testAccessors(): void
    {
        $date = new \DateTimeImmutable('2026-01-01 10:00:00');
        $contact = (new Contact())
            ->setFirstName('Jean')
            ->setName('Dupont')
            ->setMessage('Bonjour')
            ->setCreatedAt($date)
            ->setStatus('treated');

        $this->assertSame('Jean', $contact->getFirstName());
        $this->assertSame('Dupont', $contact->getName());
        $this->assertSame('Bonjour', $contact->getMessage());
        $this->assertSame($date, $contact->getCreatedAt());
        $this->assertSame('treated', $contact->getStatus());
    }

    public function testToStringReturnsFullName(): void
    {
        $contact = (new Contact())
            ->setFirstName('Jean')
            ->setName('Dupont');

        $this->assertSame('Jean Dupont', (string) $contact);
    }
}
