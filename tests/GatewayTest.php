<?php

use Orchestra\Testbench\TestCase;
use Omraannn\Mpgs\Gateway;

class GatewayTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [\Omraannn\Mpgs\MpgsServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('mpgs', [
            'gateway_url' => 'https://example.com/api/rest',
            'gateway_base_url' => 'https://example.com',
            'pki_base_url' => 'https://example.com',
            'hosted_session_url' => 'https://example.com',
            'version' => '58',
            'merchant_id' => 'test',
            'password' => 'pass',
            'api_username' => 'user',
            'currency' => 'USD',
        ]);
    }

    public function test_facade_resolves()
    {
        $this->assertTrue($this->app->bound('mpgs'));
        $gateway = $this->app->make('mpgs');
        $this->assertInstanceOf(Gateway::class, $gateway);
    }
}
