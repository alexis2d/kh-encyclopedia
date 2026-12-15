<?php

namespace App\Controller\Admin;

use App\Entity\Source;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

/** @extends ContentCrudController<Source> */
final class SourceCrudController extends ContentCrudController
{
    public static function getEntityFqcn(): string
    {
        return Source::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('Source')
            ->setEntityLabelInPlural('Sources');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IntegerField::new('position', 'Rang');
        yield $this->idField('wp-x');
        yield $this->requiredText('label', 'Libellé');
        yield UrlField::new('url', 'Adresse')->setFormTypeOption('empty_data', '');
    }
}
