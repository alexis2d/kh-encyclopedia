<?php

namespace App\Controller\Admin;

use App\Entity\Chronicle;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

/** @extends ContentCrudController<Chronicle> */
final class ChronicleCrudController extends ContentCrudController
{
    public static function getEntityFqcn(): string
    {
        return Chronicle::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('Chronique')
            ->setEntityLabelInPlural('Chroniques');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IntegerField::new('position', 'Rang')->setHelp('Place de la chronique dans l\'histoire complète.');
        yield $this->idField('ere-x');
        yield $this->requiredText('name', 'Nom')->setHelp('Nom court, affiché sur l\'accueil et dans le menu.');
        yield $this->requiredText('title', 'Titre de la page')->hideOnIndex();
        yield $this->requiredText('period', 'Période');
        yield TextareaField::new('summary', 'Résumé')->setFormTypeOption('empty_data', '')->hideOnIndex();
        yield BooleanField::new('published', 'Publiée')->renderAsSwitch(false)
            ->setHelp('Tant qu\'elle n\'est pas publiée, la chronique apparaît sur l\'accueil sans lien.');
    }
}
