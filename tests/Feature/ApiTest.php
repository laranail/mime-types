<?php

declare(strict_types=1);

namespace Simtabi\Laranail\MimeTypes\Tests\Feature;

use Simtabi\Laranail\MimeTypes\Tests\TestCase;

final class ApiTest extends TestCase
{
    private string $token = '';

    public function test_every_route_refuses_a_missing_or_wrong_token(): void
    {
        foreach (['types', 'types/image/png', 'extensions/png', 'groups'] as $path) {
            $this->getJson("laranail/mime-types/{$path}")->assertUnauthorized();
            $this->withToken($this->token . 'x')->getJson("laranail/mime-types/{$path}")->assertUnauthorized();
        }
    }

    public function test_an_unset_token_refuses_everything(): void
    {
        config()->set('laranail.mime-types.http.token', null);

        $this->getJson('laranail/mime-types/groups')->assertUnauthorized();
        $this->withToken('')->getJson('laranail/mime-types/groups')->assertUnauthorized();
    }

    public function test_lookups(): void
    {
        $api = $this->withToken($this->token);

        $api->getJson('laranail/mime-types/types/image/svg+xml')->assertOk()->assertJsonPath('data.group', 'image');
        $api->getJson('laranail/mime-types/types/image/jpg')->assertOk()->assertJsonPath('data.type', 'image/jpeg');
        $api->getJson('laranail/mime-types/extensions/pdf')->assertOk()->assertJsonPath('data.0.type', 'application/pdf');
        $api->getJson('laranail/mime-types/types?group=image&q=png&per_page=2')
            ->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('meta.per_page', 2);
        $api->getJson('laranail/mime-types/types?page=100000')->assertOk()->assertJsonCount(0, 'data');
        $api->getJson('laranail/mime-types/groups')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_bad_input_and_unknown_things(): void
    {
        $api = $this->withToken($this->token);

        foreach (['per_page=201', 'page=0', 'group=nope', 'q[]=a', 'q=' . str_repeat('a', 101)] as $query) {
            $api->getJson("laranail/mime-types/types?{$query}")->assertUnprocessable();
        }

        $api->getJson('laranail/mime-types/types/image/nope')->assertNotFound();
        $api->getJson('laranail/mime-types/extensions/nope')->assertNotFound();
        $api->postJson('laranail/mime-types/types')->assertMethodNotAllowed();
    }

    public function test_the_lookup_command(): void
    {
        $this->artisan('laranail::mime-types.lookup', ['value' => 'png'])->expectsOutputToContain('image/png')->assertSuccessful();
        $this->artisan('laranail::mime-types.lookup', ['value' => 'nope/nope'])->assertFailed();
    }

    protected function defineEnvironment($app): void
    {
        $this->token = bin2hex(random_bytes(16));
        $app['config']->set('laranail.mime-types.http.enabled', true);
        $app['config']->set('laranail.mime-types.http.token', $this->token);
    }
}
