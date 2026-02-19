<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStagiairesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nom' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'profil' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'assigne_a' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'niveau' => [
                'type'       => 'ENUM',
                'constraint' => ['Avancé', 'Intermédiaire', 'Débutant'],
                'default'    => 'Débutant',
            ],
            'technologies_principales' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'formation' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'experience_pro' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'projets_notables' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'unique'     => true,
            ],
            'telephone' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'autre' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'cv_filename' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'cv_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('stagiaires');
    }

    public function down()
    {
        $this->forge->dropTable('stagiaires');
    }
}
