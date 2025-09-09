<?php

namespace App\EventListener;

use App\Entity\Student;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class StudentListener
{
    public function postPersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof Student) {
            return;
        }

        // si déjà renseigné, ne rien faire
        if ($entity->getMatricule()) {
            return;
        }

        $em = $args->getObjectManager();
        $id = $entity->getId();
        $matricule = sprintf('CSSSA%04d', $id);

        // récupération du nom réel de la table (au cas où)
        $meta = $em->getClassMetadata(get_class($entity));
        $tableName = $meta->getTableName();

        // mise à jour directe via DBAL pour éviter flush récursif
        $conn = $em->getConnection();
        $conn->executeStatement("UPDATE {$tableName} SET matricule = :mat WHERE id = :id", [
            'mat' => $matricule,
            'id'  => $id,
        ]);

        // mettre à jour l'objet en mémoire (pratique si on l'utilise après)
        $entity->setMatricule($matricule);
    }
}

