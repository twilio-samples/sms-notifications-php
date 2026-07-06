<?php

declare(strict_types=1);

namespace Tests\Api;

use Tests\Support\ApiTester;

final class AddPropertyCest
{
    public function tryToTest(ApiTester $I): void
    {
        $I->seeNumRecords(0, 'properties');
        $I->haveHttpHeader('Content-Type', 'application/json');
        $I->sendPost(
            '/properties',
            [
                'address' => '123 Ocean Ave',
                'name'    => 'Beach House',
                'phone'   => '+15551234567',
            ]
        );
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseContains('{"message":"Property created","property":"1"}');
        $I->seeNumRecords(1, 'properties');
    }
}
