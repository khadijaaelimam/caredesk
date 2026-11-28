<?php

declare(strict_types=1);

namespace App\Module\Patient\Entity;

use App\Module\Patient\Repository\PatientRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PatientRepository::class)]
#[ORM\Table(name: 'patient')]
class Patient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $firstName;

    #[ORM\Column(length: 100)]
    private string $lastName;

    #[ORM\Column(length: 180, unique: true, nullable: true)]
    private ?string $email;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $phone;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeImmutable $dateOfBirth;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        string $firstName,
        string $lastName,
        \DateTimeImmutable $dateOfBirth,
        ?string $email = null,
        ?string $phone = null,
    ) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->dateOfBirth = $dateOfBirth;
        $this->email = $email;
        $this->phone = $phone;
        $this->createdAt = new \DateTimeImmutable(); // set by the server, never by the client
    }

    public function update(
        string $firstName,
        string $lastName,
        \DateTimeImmutable $dateOfBirth,
        ?string $email,
        ?string $phone,
    ): void {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->dateOfBirth = $dateOfBirth;
        $this->email = $email;
        $this->phone = $phone;
        // id and createdAt are intentionally NOT updatable
    }

    public function getId(): ?int { return $this->id; }
    public function getFirstName(): string { return $this->firstName; }
    public function getLastName(): string { return $this->lastName; }
    public function getEmail(): ?string { return $this->email; }
    public function getPhone(): ?string { return $this->phone; }
    public function getDateOfBirth(): \DateTimeImmutable { return $this->dateOfBirth; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}