<?php

namespace App\Tests\Functional;

final class AdminAccessTest extends DatabaseTestCase
{
    public function testAnonymousVisitorsAreSentToTheLoginPage(): void
    {
        foreach (['/admin', '/admin/event', '/admin/change-log', '/admin/event/livre/edit'] as $url) {
            $this->client->request('GET', $url);

            self::assertResponseRedirects('/admin/login', message: $url);
        }
    }

    public function testAnAdminCanLogInAndOut(): void
    {
        $this->createUser();

        $this->logIn(self::ADMIN_EMAIL, self::ADMIN_PASSWORD);
        self::assertResponseRedirects('/admin');

        $this->client->followRedirect();
        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Le livre');

        $logoutUrl = $this->client->getCrawler()->filter('a[href*="/admin/logout"]')->attr('href');
        $this->client->request('GET', $logoutUrl);
        $this->client->request('GET', '/admin/event');
        self::assertResponseRedirects('/admin/login');
    }

    public function testALogoutLinkWithoutTokenDoesNotLogOut(): void
    {
        $this->client->loginUser($this->createUser());

        $this->client->request('GET', '/admin/logout');
        $this->client->request('GET', '/admin/event');

        self::assertResponseIsSuccessful();
    }

    public function testAWrongPasswordIsRefused(): void
    {
        $this->createUser();

        $this->logIn(self::ADMIN_EMAIL, 'mauvais mot de passe');
        self::assertResponseRedirects('/admin/login');

        $this->client->followRedirect();
        self::assertSelectorExists('.alert-danger');
        $this->client->request('GET', '/admin/event');
        self::assertResponseRedirects('/admin/login');
    }

    public function testALoginWithoutCsrfTokenIsRefused(): void
    {
        $this->createUser();

        $this->client->request('POST', '/admin/login', ['_username' => self::ADMIN_EMAIL, '_password' => self::ADMIN_PASSWORD]);
        $this->client->request('GET', '/admin/event');

        self::assertResponseRedirects('/admin/login');
    }

    public function testAccountsWithoutTheAdminRoleAreForbidden(): void
    {
        $this->client->loginUser($this->createUser('lecteur@example.org', []));

        $this->client->request('GET', '/admin/event');

        self::assertResponseStatusCodeSame(403);
    }

    public function testTheApiStaysPublic(): void
    {
        $this->client->request('GET', '/api/chronicles');

        self::assertResponseIsSuccessful();
    }

    private function logIn(string $email, string $password): void
    {
        $crawler = $this->client->request('GET', '/admin/login');
        $form = $crawler->filter('form')->form(['_username' => $email, '_password' => $password]);
        $this->client->submit($form);
    }
}
