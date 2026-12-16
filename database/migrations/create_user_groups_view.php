<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('DROP VIEW IF EXISTS `user_groups`');
        DB::statement("
            CREATE VIEW `user_groups` (`id`, `nom_prenoms`, `fonction`, `entreprise`, `email`, `password`, `telephone`, `groupes_id`, `active`, `created_at`, `updated_at`, `titre`) AS
            SELECT
                `users`.`id` AS `id`,
                `users`.`nom_prenoms` AS `nom_prenoms`,
                `users`.`fonction` AS `fonction`,
                `users`.`entreprise` AS `entreprise`,
                `users`.`email` AS `email`,
                `users`.`password` AS `password`,
                `users`.`telephone` AS `telephone`,
                `users`.`groupes_id` AS `groupes_id`,
                `users`.`active` AS `active`,
                `users`.`created_at` AS `created_at`,
                `users`.`updated_at` AS `updated_at`,
                `groupes`.`titre` AS `titre`
            FROM `users`
            JOIN `groupes` ON `users`.`groupes_id` = `groupes`.`id`
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS `user_groups`');
    }
};