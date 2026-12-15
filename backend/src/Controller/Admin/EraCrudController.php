<?php

namespace App\Controller\Admin;

use App\Entity\Era;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

/** @extends ContentCrudController<Era> */
final class EraCrudController extends ContentCrudController
{
    public static function getEntityFqcn(): string
    {
        return Era::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('Époque')
            ->setEntityLabelInPlural('Époques');
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add('chronicle');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IntegerField::new('position', 'Rang')->setHelp('Place de l\'époque dans l\'histoire complète.');
        yield $this->idField('contes');
        yield AssociationField::new('chronicle', 'Chronique');
        yield $this->requiredText('name', 'Nom');
        yield TextareaField::new('summary', 'Résumé')->setFormTypeOption('empty_data', '')->hideOnIndex();
    }
}
