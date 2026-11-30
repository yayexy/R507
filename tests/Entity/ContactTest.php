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

    public function testToStringReturnsFullName(): void
    {
        $contact = (new Contact())
            ->setFirstName('Jean')
            ->setName('Dupont');

        $this->assertSame('Jean Dupont', (string) $contact);
    }
}
