<?php

declare(strict_types=1);

namespace App\Module\Patient\DTO;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * What the client may send to create or update a patient (input contract).
 * No id, no createdAt: those are decided by the server.
 */
final readonly class PatientInput
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(max: 100)]
        public string $firstName = '',

        #[Assert\NotBlank]
        #[Assert\Length(max: 100)]
        public string $lastName = '',

        #[Assert\NotNull]
        #[Assert\LessThanOrEqual('today', message: 'Date of birth cannot be in the future.')]
        public ?\DateTimeImmutable $dateOfBirth = null,

        #[Assert\Email]
        #[Assert\Length(max: 180)]
        public ?string $email = null,

        #[Assert\Length(max: 30)]
        public ?string $phone = null,
    ) {
    }
}