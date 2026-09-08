<?php namespace App\Migrations;
use CodeIgniter\Database\Migration;
class Migration_create_pengaturan extends Migration {
public function up() {
$this->forge->addField([
'id'=>['type'=>'INT','auto_increment'=>true],
'nama_pria'=>['type'=>'VARCHAR','constraint'=>255],
'panggilan_pria'=>['type'=>'VARCHAR','constraint'=>255],
'nama_wanita'=>['type'=>'VARCHAR','constraint'=>255],
'panggilan_wanita'=>['type'=>'VARCHAR','constraint'=>255],
'tanggal_acara'=>['type'=>'DATE','null'=>true],
'waktu_acara'=>['type'=>'TIME','null'=>true],
'lokasi'=>['type'=>'TEXT','null'=>true],
'kutipan'=>['type'=>'TEXT','null'=>true],
]);
$this->forge->addPrimaryKey('id');
$this->forge->createTable('pengaturan');
}
public function down() { $this->forge->dropTable('pengaturan'); }
}
