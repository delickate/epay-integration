<?php

namespace Modules\EPay\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EpayClientInfoSeeder extends Seeder
{
    public function run()
    {
        DB::table('epay_client_info')->updateOrInsert(
            ['epay_id' => 1],
            [
                'epay_client_id' => 'wqer76qw89r7w',
                'epay_client_secret_key' => 'as8f7as98f7asd98f7ads89f7ads98f7as',
                'epay_token_type' => null,
                'epay_access_token' => null,
                'epay_last_updated' => now(),
                'deleted_by' => null,
                'deleted_at' => null,
            ]
        );
    }
}
