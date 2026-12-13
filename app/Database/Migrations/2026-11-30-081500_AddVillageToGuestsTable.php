<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVillageToGuestsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('guests', [
            'village' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'name',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('guests', 'village');
    }
}
