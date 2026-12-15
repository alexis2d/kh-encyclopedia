<?php

namespace App\Tests\Command;

use App\Command\CreateAdminCommand;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class CreateAdminCommandTest extends TestCase
{
    private const PASSWORD = 'un mot de passe solide';

    private ?User $persisted = null;

    public function testCreatesAnAdminWithAHashedPassword(): void
    {
        $tester = $this->tester(existing: null);
        $tester->setInputs([self::PASSWORD, self::PASSWORD]);

        self::assertSame(Command::SUCCESS, $tester->execute(['email' => ' Admin@Example.org ']));
        self::assertSame('admin@example.org', $this->persisted?->getEmail());
        self::assertContains(User::ROLE_ADMIN, $this->persisted->getRoles());
        self::assertSame('hash:'.self::PASSWORD, $this->persisted->getPassword());
        self::assertStringContainsString('créé', $tester->getDisplay());
    }

    public function testChangesThePasswordOfAnExistingAccount(): void
    {
        $existing = (new User('admin@example.org'))->setPassword('ancien');
        $tester = $this->tester($existing);
        $tester->setInputs([self::PASSWORD, self::PASSWORD]);

        self::assertSame(Command::SUCCESS, $tester->execute(['email' => 'admin@example.org']));
        self::assertSame($existing, $this->persisted);
        self::assertSame('hash:'.self::PASSWORD, $existing->getPassword());
        self::assertStringContainsString('changé', $tester->getDisplay());
    }

    public function testRejectsAnInvalidEmail(): void
    {
        $tester = $this->tester(existing: null);

        self::assertSame(Command::INVALID, $tester->execute(['email' => 'pas-une-adresse']));
        self::assertNull($this->persisted);
    }

    public function testRejectsAShortPassword(): void
    {
        $tester = $this->tester(existing: null);
        $tester->setInputs(['court', 'court']);

        self::assertSame(Command::INVALID, $tester->execute(['email' => 'admin@example.org']));
        self::assertNull($this->persisted);
    }

    public function testRejectsADifferentConfirmation(): void
    {
        $tester = $this->tester(existing: null);
        $tester->setInputs([self::PASSWORD, 'autre mot de passe']);

        self::assertSame(Command::INVALID, $tester->execute(['email' => 'admin@example.org']));
        self::assertNull($this->persisted);
    }

    private function tester(?User $existing): CommandTester
    {
        $users = $this->createStub(UserRepository::class);
        $users->method('findOneByEmail')->willReturn($existing);

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('persist')->willReturnCallback(function (object $user): void {
            $this->persisted = $user;
        });

        $hasher = $this->createStub(UserPasswordHasherInterface::class);
        $hasher->method('hashPassword')->willReturnCallback(fn (User $user, string $plain) => 'hash:'.$plain);

        return new CommandTester(new CreateAdminCommand($users, $em, $hasher));
    }
}
