<?php

namespace App\Controller\Admin;

use App\Audit\AuditedEntities;
use App\Entity\ChangeLog;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;

/** @extends AbstractCrudController<ChangeLog> */
final class ChangeLogCrudController extends AbstractCrudController
{
    private const ACTIONS = [
        'Création' => ChangeLog::CREATE,
        'Modification' => ChangeLog::UPDATE,
        'Suppression' => ChangeLog::DELETE,
    ];

    public static function getEntityFqcn(): string
    {
        return ChangeLog::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Modification')
            ->setEntityLabelInPlural('Historique')
            ->setDefaultSort(['occurredAt' => 'DESC', 'id' => 'DESC'])
            ->setPaginatorPageSize(50)
            ->setSearchFields(['entityId', 'entityLabel', 'author']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::NEW, Action::EDIT, Action::DELETE, Action::BATCH_DELETE)
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(ChoiceFilter::new('entityType', 'Type')->setChoices(self::typeChoices()))
            ->add(TextFilter::new('entityId', 'Identifiant'))
            ->add(ChoiceFilter::new('action', 'Action')->setChoices(self::ACTIONS))
            ->add(TextFilter::new('author', 'Auteur'));
    }

    public function configureFields(string $pageName): iterable
    {
        yield DateTimeField::new('occurredAt', 'Date')->setFormat('dd/MM/yyyy HH:mm');
        yield TextField::new('author', 'Auteur');
        yield ChoiceField::new('action', 'Action')->setChoices(self::ACTIONS);
        yield ChoiceField::new('entityType', 'Type')->setChoices(self::typeChoices());
        yield TextField::new('entityId', 'Identifiant');
        yield TextField::new('entityLabel', 'Élément');
        yield Field::new('changes', 'Changements')
            ->onlyOnDetail()
            ->setTemplatePath('admin/field/changes.html.twig');
    }

    /** @return array<string, string> */
    private static function typeChoices(): array
    {
        return array_flip(AuditedEntities::LABELS);
    }
}
