<?php
namespace App\Tests\Controller;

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
}
