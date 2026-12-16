<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS `fichier_dossiers`');
        DB::statement("
            CREATE VIEW `fichier_dossiers` AS
            SELECT
                `fichiers`.`id` AS `id`,
                `fichiers`.`nom` AS `nom`,
                `fichiers`.`mis_en_ligne` AS `mis_en_ligne`,
                `fichiers`.`date_creation` AS `date_creation`,
                `fichiers`.`path` AS `path`,
                `fichiers`.`online` AS `online`,
                `fichiers`.`folder_id` AS `folder_id`,
                `fichiers`.`user_id` AS `user_id`,
                `fichiers`.`created_at` AS `created_at`,
                `fichiers`.`updated_at` AS `updated_at`,
                `folders`.`nom_folder` AS `nom_folder`
            FROM `fichiers`
            JOIN `folders` ON `fichiers`.`folder_id` = `folders`.`id`
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS `fichier_dossiers`');
    }
};