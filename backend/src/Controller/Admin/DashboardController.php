<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
final class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly AdminUrlGenerator $urls,
    ) {
    }

    public function index(): Response
    {
        return $this->redirect($this->urls->unsetAll()->setController(EventCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Encyclopédie Kingdom Hearts')
            ->setLocales(['fr']);
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::section('Contenu');
        yield MenuItem::linkTo(ChronicleCrudController::class, 'Chroniques', 'fa fa-book');
        yield MenuItem::linkTo(EraCrudController::class, 'Époques', 'fa fa-layer-group');
        yield MenuItem::linkTo(EventCrudController::class, 'Événements', 'fa fa-list-ol');
        yield MenuItem::linkTo(GameCrudController::class, 'Jeux', 'fa fa-gamepad');
        yield MenuItem::linkTo(SourceCrudController::class, 'Sources', 'fa fa-link');
        yield MenuItem::section('Suivi');
        yield MenuItem::linkTo(ChangeLogCrudController::class, 'Historique', 'fa fa-clock-rotate-left');
    }
}
