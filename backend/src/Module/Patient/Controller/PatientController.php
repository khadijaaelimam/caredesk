<?php

declare(strict_types=1);

namespace App\Module\Patient\Controller;

use App\Module\Patient\Service\PatientService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/patients')]
final class PatientController extends AbstractController
{
    public function __construct(
        private readonly PatientService $patientService,
    ) {
    }

    #[Route('', name: 'patient_list', methods: ['GET'])]
    public function list(#[MapQueryParameter] ?string $search = null): JsonResponse
    {
        return $this->json($this->patientService->list($search));
    }

    #[Route('/{id}', name: 'patient_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        return $this->json($this->patientService->get($id));
    }
}