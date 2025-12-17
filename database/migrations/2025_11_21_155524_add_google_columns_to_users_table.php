<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGoogleColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
			$table->string('provider')->nullable()->after('password');
			$table->string('provider_id')->nullable()->index()->after('provider');
			$table->string('avatar')->nullable()->after('provider_id');
			$table->text('access_token')->nullable()->after('avatar');
			$table->text('refresh_token')->nullable()->after('access_token');
			$table->timestamp('token_expires_at')->nullable()->after('refresh_token');
		});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
}
