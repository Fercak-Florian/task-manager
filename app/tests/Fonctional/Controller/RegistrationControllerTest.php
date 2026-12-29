<?php
namespace App\Tests\Fonctional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationControllerTest extends WebTestCase
{
    public function testRegisterPage(): void {
        {
            // 1. ARRANGE
            // This calls KernelTestCase::bootKernel(), and creates a
            // "client" that is acting as the browser
            $client = static::createClient();

            // 2. ACT
            // Request a specific page
            $crawler = $client->request('GET', '/register');

            // 3. ASSERT
            // Validate a successful response and some content
            $this->assertResponseIsSuccessful();
            $this->assertSelectorTextContains( 'div.fs-6','Déjà inscrit ?');
            $this->assertSelectorTextContains( 'div.fs-6','Me connecter');
            $this->assertSelectorTextContains( 'button.btn.btn-primary',"S'inscrire");
        }
    }
}
