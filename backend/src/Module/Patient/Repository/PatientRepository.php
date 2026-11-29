<?php

declare(strict_types=1);

namespace App\Module\Patient\Repository;

use App\Module\Patient\Entity\Patient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Patient>
 */
class PatientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Patient::class);
    }

        /**
     * @return Patient[]
     */
    public function search(?string $term): array
    {
        $qb = $this->createQueryBuilder('p')
            ->orderBy('p.lastName', 'ASC')
            ->addOrderBy('p.firstName', 'ASC');

        $term = $term !== null ? trim($term) : '';

        if ($term !== '') {
            $qb->andWhere('LOWER(p.firstName) LIKE :term OR LOWER(p.lastName) LIKE :term OR LOWER(p.email) LIKE :term')
               ->setParameter('term', '%' . mb_strtolower($term) . '%');
        }

        return $qb->getQuery()->getResult();
    }
}
