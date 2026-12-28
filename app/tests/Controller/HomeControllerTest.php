<?php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class HomeControllerTest extends WebTestCase
{
    public function testHomePage(): void {

        // 1. ARRANGE
        // This calls KernelTestCase::bootKernel(), and creates a
        // "client" that is acting as the browser
        $client = static::createClient();
        // Génère l'URL exacte correspondant à la route 'app_task_index'
        $expectedUrl = static::getContainer()->get('router')->generate('app_task_index');


        // 2. ACT
        // Request a specific page
        $client->request('GET', '/');

        // 3. ASSERT
        // Validate a successful response and some content
        $this->assertResponseRedirects($expectedUrl);
//        $this->assertSelectorTextContains('h1', 'Hello World');
    }
}
