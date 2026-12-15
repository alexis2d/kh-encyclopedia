<?php

namespace App\Controller\Admin;

use App\Admin\LinkType;
use App\Entity\Game;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ColorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

/** @extends ContentCrudController<Game> */
final class GameCrudController extends ContentCrudController
{
    public static function getEntityFqcn(): string
    {
        return Game::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('Jeu')
            ->setEntityLabelInPlural('Jeux');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IntegerField::new('position', 'Rang')->setHelp('Ordre des jeux dans les filtres et sur la carte.');
        yield $this->idField('dr');
        yield $this->requiredText('name', 'Nom');
        yield $this->requiredText('short', 'Abréviation');
        yield $this->requiredText('platform', 'Plateforme');
        yield $this->requiredText('years', 'Années');
        yield ColorField::new('color', 'Couleur');
        yield TextareaField::new('summary', 'Résumé')->setFormTypeOption('empty_data', '')->hideOnIndex();
        yield CollectionField::new('sources', 'Liens')
            ->setEntryType(LinkType::class)
            ->setEntryIsComplex()
            ->allowAdd()
            ->allowDelete()
            ->hideOnIndex();
    }
}
