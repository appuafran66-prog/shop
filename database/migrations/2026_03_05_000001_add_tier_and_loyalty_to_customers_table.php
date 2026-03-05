<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->enum('tier', ['bronze', 'silver', 'gold', 'platinum'])->default('bronze')->after('phone');
            $table->integer('loyalty_points')->default(0)->after('tier');
            $table->decimal('total_spent', 12, 2)->default(0)->after('loyalty_points');
            $table->integer('total_orders')->default(0)->after('total_spent');
            $table->timestamp('last_visit_at')->nullable()->after('total_orders');
        });
    }

    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['tier', 'loyalty_points', 'total_spent', 'total_orders', 'last_visit_at']);
        });
    }
};
