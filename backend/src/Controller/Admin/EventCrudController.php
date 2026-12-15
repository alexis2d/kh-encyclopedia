<?php

namespace App\Controller\Admin;

use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

/** @extends ContentCrudController<Event> */
final class EventCrudController extends ContentCrudController
{
    public static function getEntityFqcn(): string
    {
        return Event::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('Événement')
            ->setEntityLabelInPlural('Événements')
            ->setDefaultSort([])
            ->setSearchFields(['id', 'title', 'summary', 'details', 'note']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add('era');
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $queryBuilder = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        if (!$searchDto->getRequest()->query->has('sort')) {
            $queryBuilder
                ->leftJoin('entity.era', 'era_order')
                ->addOrderBy('era_order.position', 'ASC')
                ->addOrderBy('entity.sortOrder', 'ASC');
        }

        return $queryBuilder;
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('era', 'Époque')
            ->setQueryBuilder(fn (QueryBuilder $qb) => $qb->orderBy('entity.position'));
        yield IntegerField::new('sortOrder', 'Ordre')
            ->setHelp('Ordre dans l\'époque. Les valeurs vont de 10 en 10 pour pouvoir insérer un événement entre deux autres.');
        yield $this->idField('livre-des-propheties');
        yield $this->requiredText('title', 'Titre');
        yield TextareaField::new('summary', 'Résumé')->setFormTypeOption('empty_data', '')->hideOnIndex();
        yield TextareaField::new('details', 'Récit détaillé')
            ->setNumOfRows(12)
            ->hideOnIndex()
            ->setHelp('Affiché sur la page du point. Séparez les paragraphes par une ligne vide. Laissé vide, la page reprend le résumé.');
        yield $this->orderedChoice('games', 'Jeux', Game::class)
            ->setHelp('Le premier jeu donne sa couleur à l\'événement.');
        yield ArrayField::new('characters', 'Personnages')->setRequired(false)->hideOnIndex();
        yield TextareaField::new('note', 'Note')->hideOnIndex();
        yield $this->orderedChoice('sources', 'Sources', Source::class)->hideOnIndex();
    }

    /** @param class-string<Game|Source> $class */
    private function orderedChoice(string $property, string $label, string $class): ArrayField
    {
        return ArrayField::new($property, $label)
            ->setRequired(false)
            ->setFormTypeOptions([
                'by_reference' => false,
                'entry_type' => EntityType::class,
                'entry_options' => [
                    'class' => $class,
                    'label' => false,
                    'placeholder' => 'Choisir…',
                    'query_builder' => fn (EntityRepository $repository) => $repository->createQueryBuilder('x')->orderBy('x.position'),
                ],
            ]);
    }
}
