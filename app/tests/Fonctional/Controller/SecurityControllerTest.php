<?php
namespace App\Tests\Fonctional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class SecurityControllerTest extends WebTestCase
{
    public function testLoginPage(): void {
        // 1. ARRANGE
        $client = static::createClient();
        // 2. ACT
        $client->request('GET', '/login');
        // 3. ASSERT
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains( 'div.fs-6',"Vous n'avez pas de compte ?");
        $this->assertSelectorTextContains( 'div.fs-6','Inscrivez-vous');
    }

    public function testLogoutPage(): void {
        // A AMELIORER
        /* Il faut un utilisateur connecté + tester logout + verifier deconnexion est bien réalisée */
        // 1. ARRANGE
        $client = static::createClient();
        $expectedUrl = static::getContainer()->get('router')->generate('app_login');

        // 2. ACT
        $client->request('GET', '/logout');

        // 3. ASSERT
        $this->assertResponseRedirects($expectedUrl, 302);
    }
}
