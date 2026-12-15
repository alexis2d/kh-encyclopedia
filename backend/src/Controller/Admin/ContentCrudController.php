<?php

namespace App\Controller\Admin;

use App\Admin\DeletionGuard;
use App\Audit\AuditedEntities;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

/**
 * @template TEntity of object
 *
 * @extends AbstractCrudController<TEntity>
 */
abstract class ContentCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly DeletionGuard $deletionGuard,
        private readonly AdminUrlGenerator $urls,
        private readonly AuditedEntities $audited,
    ) {
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(50)
            ->setDefaultSort(['position' => 'ASC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $history = Action::new('history', 'Historique', 'fa fa-clock-rotate-left')
            ->linkToUrl(fn (object $entity) => $this->historyUrl($entity));

        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->add(Crud::PAGE_DETAIL, $history)
            ->add(Crud::PAGE_EDIT, $history);
    }

    public function deleteEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        $reason = $this->deletionGuard->reasonToKeep($entityInstance);
        if (null !== $reason) {
            $this->addFlash('danger', htmlspecialchars(\sprintf('« %s » n\'a pas été supprimé : %s', $entityInstance, $reason)));

            return;
        }

        parent::deleteEntity($entityManager, $entityInstance);
    }

    protected function idField(string $example): TextField
    {
        return TextField::new('id', 'Identifiant')
            ->hideWhenUpdating()
            ->setHelp("Minuscules, chiffres et tirets, par exemple « $example ». Ne peut plus être modifié ensuite.");
    }

    protected function requiredText(string $property, string $label): TextField
    {
        return TextField::new($property, $label)->setFormTypeOption('empty_data', '');
    }

    private function historyUrl(object $entity): string
    {
        return $this->urls
            ->unsetAll()
            ->setController(ChangeLogCrudController::class)
            ->setAction(Action::INDEX)
            ->set('filters', [
                'entityType' => ['comparison' => '=', 'value' => $this->audited->typeOf($entity)],
                'entityId' => ['comparison' => '=', 'value' => $entity->getId()],
            ])
            ->generateUrl();
    }
}
