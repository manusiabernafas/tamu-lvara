<?php namespace App\Migrations;

use CodeIgniter\Database\Migration;

class Migration_create_tamu extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','auto_increment'=>true],
            'nama' => ['type'=>'VARCHAR','constraint'=>255],
            'slug_unik' => ['type'=>'VARCHAR','constraint'=>100,'unique'=>true],
            'status_kehadiran' => ["type"=>"ENUM('Hadir','Tidak','Ragu')","default"=>"Ragu"],
            'ucapan' => ['type'=>'TEXT','null'=>true],
            'created_at' => ['type'=>'DATETIME','default'=>\DB\RawSql::raw('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('tamu');
    }
    public function down() { $this->forge->dropTable('tamu'); }
}
