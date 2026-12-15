<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Import\DataImporter;
use App\Import\JsonDataReader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

abstract class DatabaseTestCase extends WebTestCase
{
    protected const ADMIN_EMAIL = 'admin@example.org';
    protected const ADMIN_PASSWORD = 'un mot de passe solide';

    protected KernelBrowser $client;
    protected EntityManagerInterface $em;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);

        $this->em->getConnection()->executeStatement(
            'TRUNCATE event_game, event_source, event, era, chronicle, game, source, change_log, app_user RESTART IDENTITY CASCADE',
        );
        static::getContainer()->get(DataImporter::class)->import((new JsonDataReader())->read(__DIR__.'/../fixtures/data'));
        $this->em->clear();
    }

    protected function createUser(string $email = self::ADMIN_EMAIL, array $roles = [User::ROLE_ADMIN]): User
    {
        $user = (new User($email))->setRoles($roles);
        $user->setPassword(static::getContainer()->get(UserPasswordHasherInterface::class)->hashPassword($user, self::ADMIN_PASSWORD));
        $this->em->persist($user);
        $this->em->flush();

        return $user;
    }

    protected function logInAsAdmin(): void
    {
        $this->client->loginUser($this->createUser());
    }

    /** @return list<object> */
    protected function findAll(string $class): array
    {
        $this->em->clear();

        return $this->em->getRepository($class)->findAll();
    }
}
