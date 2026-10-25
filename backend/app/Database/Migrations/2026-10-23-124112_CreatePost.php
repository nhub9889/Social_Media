<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePost extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'post_id'=> ['type' => 'INT', 'unique'=>true, 'auto_increment'=>true],
            'media'=>['type'=>'VARCHAR', 'null'=>true],
            'content'=>['type'=>'TEXT', 'null'=>true],
            'status'=>['type'=>'TINYINT', 'null'=>false, 'default'=>2],
            'user_id'=>['type'=>'SERIAL', 'null'=>false],
            'username' => ['type' => 'VARCHAR', 'null'=> false,'constraint'=> 32],
            'avatar' => ['type'=> 'VARCHAR','constraint'=> 11,'null'=> true],
            'created_at' => ['type' => 'DATETIME', 'null' => false],
            'updated_at' => ['type' => 'DATETIME', 'null' => false],
        ]);

        $this->forge->addKey('post_id', true, true, 'pk_posts');
        $this->forge->addForeignKey('user_id', 'users', 'user_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('posts');
    }

    public function down()
    {
        $this->forge->dropTable('posts');
    }
}
