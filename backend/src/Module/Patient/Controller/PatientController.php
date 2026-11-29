<?php

declare(strict_types=1);

namespace App\Module\Patient\Controller;

use App\Module\Patient\Service\PatientService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use App\Module\Patient\DTO\PatientInput;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;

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
        #[Route('', name: 'patient_create', methods: ['POST'])]
    public function create(#[MapRequestPayload] PatientInput $input): JsonResponse
    {
        return $this->json($this->patientService->create($input), Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'patient_update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(int $id, #[MapRequestPayload] PatientInput $input): JsonResponse
    {
        return $this->json($this->patientService->update($id, $input));
    }

    #[Route('/{id}', name: 'patient_delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id): Response
    {
        $this->patientService->delete($id);

        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}