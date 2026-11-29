<?php

declare(strict_types=1);

namespace App\Module\Patient\Service;

use App\Module\Patient\DTO\PatientInput;
use App\Module\Patient\DTO\PatientResponse;
use App\Module\Patient\Entity\Patient;
use App\Module\Patient\Repository\PatientRepository;
use App\Shared\Exception\NotFoundException;
use Doctrine\ORM\EntityManagerInterface;
use App\Shared\Exception\ConflictException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;

final class PatientService
{
    public function __construct(
        private readonly PatientRepository $repository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @return PatientResponse[]
     */
    public function list(?string $search): array
    {
        return array_map(
            PatientResponse::fromEntity(...),
            $this->repository->search($search),
        );
    }

    public function get(int $id): PatientResponse
    {
        return PatientResponse::fromEntity($this->findOrFail($id));
    }

    public function create(PatientInput $input): PatientResponse
    {
        $patient = new Patient(
            firstName: trim($input->firstName),
            lastName: trim($input->lastName),
            dateOfBirth: $input->dateOfBirth,
            email: self::nullIfEmpty($input->email),
            phone: self::nullIfEmpty($input->phone),
        );

        $this->entityManager->persist($patient); // new object: Doctrine must start tracking it
        $this->flushOrConflict();

        return PatientResponse::fromEntity($patient);
    }

    public function update(int $id, PatientInput $input): PatientResponse
    {
        $patient = $this->findOrFail($id);

        $patient->update(
            firstName: trim($input->firstName),
            lastName: trim($input->lastName),
            dateOfBirth: $input->dateOfBirth,
            email: self::nullIfEmpty($input->email),
            phone: self::nullIfEmpty($input->phone),
        );

        $this->flushOrConflict();
        return PatientResponse::fromEntity($patient);
    }

    public function delete(int $id): void
    {
        $patient = $this->findOrFail($id);

        $this->entityManager->remove($patient);
        $this->entityManager->flush(); // executes the DELETE
    }

    private function findOrFail(int $id): Patient
    {
        $patient = $this->repository->find($id);

        if ($patient === null) {
            throw new NotFoundException(sprintf('Patient %d not found.', $id));
        }

        return $patient;
    }
    private function flushOrConflict(): void
    {
        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            throw new ConflictException('A patient with this email already exists.');
        }
    }
    /**
     * HTML forms send "" for empty optional fields: store NULL instead.
     */
    private static function nullIfEmpty(?string $value): ?string
    {
        $value = $value !== null ? trim($value) : null;

        return ($value === null || $value === '') ? null : $value;
    }
}