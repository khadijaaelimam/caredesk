<?php

declare(strict_types=1);

namespace App\Module\Patient\Service;

use App\Module\Patient\DTO\PatientResponse;
use App\Module\Patient\Repository\PatientRepository;
use App\Shared\Exception\NotFoundException;

final class PatientService
{
    public function __construct(
        private readonly PatientRepository $repository,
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
        $patient = $this->repository->find($id);

        if ($patient === null) {
            throw new NotFoundException(sprintf('Patient %d not found.', $id));
        }

        return PatientResponse::fromEntity($patient);
    }
}