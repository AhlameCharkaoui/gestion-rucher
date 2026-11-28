<?php

namespace App\Repository;

use App\Entity\Intervention;
use App\Entity\Ruche;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Intervention>
 */
class InterventionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Intervention::class);
    }

    /**
     * Une page d'interventions d'une ruche, de la plus récente à la plus ancienne (sujet 8.3).
     * Le Paginator de Doctrine ne charge que les lignes de la page demandée (LIMIT / OFFSET)
     * et sait compter le nombre total d'interventions avec count().
     *
     * @return Paginator<Intervention>
     */
    public function findPageParRuche(Ruche $ruche, int $page, int $parPage = 10): Paginator
    {
        $query = $this->createQueryBuilder('i')
            ->andWhere('i.ruche = :ruche')
            ->setParameter('ruche', $ruche)
            ->orderBy('i.date', 'DESC')
            ->addOrderBy('i.id', 'DESC')
            ->setFirstResult(($page - 1) * $parPage) // OFFSET : nombre de lignes à sauter
            ->setMaxResults($parPage)                // LIMIT : 10 lignes maximum
            ->getQuery();

        return new Paginator($query);
    }
}
