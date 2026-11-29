<?php

declare(strict_types=1);

namespace App\Module\Patient\DTO;

use App\Module\Patient\Entity\Patient;

/**
 * What the API exposes about a patient (output contract).
 */
final readonly class PatientResponse
{
    public function __construct(
        public int $id,
        public string $firstName,
        public string $lastName,
        public ?string $email,
        public ?string $phone,
        public string $dateOfBirth, // "YYYY-MM-DD"
        public string $createdAt,   // ISO 8601
    ) {
    }

    public static function fromEntity(Patient $patient): self
    {
        return new self(
            id: $patient->getId(),
            firstName: $patient->getFirstName(),
            lastName: $patient->getLastName(),
            email: $patient->getEmail(),
            phone: $patient->getPhone(),
            dateOfBirth: $patient->getDateOfBirth()->format('Y-m-d'),
            createdAt: $patient->getCreatedAt()->format(\DateTimeInterface::ATOM),
        );
    }
}