<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ConvertShinobiToSpatie extends Migration
{
    public function up()
    {
        // Conservar los nombres visibles originales.
        Schema::table('roles', function (Blueprint $table) {
            $table->string('label', 120)->nullable();
            $table->string('guard_name')->default('web');
        });

        Schema::table('permissions', function (Blueprint $table) {
            $table->string('label', 120)->nullable();
            $table->string('guard_name')->default('web');
        });

        // Los nombres funcionales de Spatie serán los antiguos slugs.
        DB::statement('ALTER TABLE roles DROP INDEX roles_name_unique');

        DB::statement("
            UPDATE roles
            SET label = name, name = slug
        ");

        DB::statement("
            UPDATE permissions
            SET label = name, name = slug
        ");

        Schema::table('roles', function (Blueprint $table) {
            $table->unique(
                ['name', 'guard_name'],
                'roles_name_guard_name_unique'
            );
        });

        Schema::table('permissions', function (Blueprint $table) {
            $table->unique(
                ['name', 'guard_name'],
                'permissions_name_guard_name_unique'
            );
        });

        // Roles asignados a usuarios.
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedInteger('role_id');
            $table->string('model_type');
            $table->unsignedInteger('model_id');

            $table->index(
                ['model_id', 'model_type'],
                'model_has_roles_model_id_model_type_index'
            );

            $table->primary(
                ['role_id', 'model_id', 'model_type'],
                'model_has_roles_primary'
            );

            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->onDelete('cascade');
        });

        // Permisos asignados directamente a modelos.
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->unsignedInteger('permission_id');
            $table->string('model_type');
            $table->unsignedInteger('model_id');

            $table->index(
                ['model_id', 'model_type'],
                'model_has_permissions_model_id_model_type_index'
            );

            $table->primary(
                ['permission_id', 'model_id', 'model_type'],
                'model_has_permissions_primary'
            );

            $table->foreign('permission_id')
                ->references('id')
                ->on('permissions')
                ->onDelete('cascade');
        });

        // Permisos asignados a roles.
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->unsignedInteger('permission_id');
            $table->unsignedInteger('role_id');

            $table->primary(
                ['permission_id', 'role_id'],
                'role_has_permissions_primary'
            );

            $table->foreign('permission_id')
                ->references('id')
                ->on('permissions')
                ->onDelete('cascade');

            $table->foreign('role_id')
                ->references('id')
                ->on('roles')
                ->onDelete('cascade');
        });

        // Copiar las asignaciones de roles existentes.
        foreach (DB::table('role_user')->get() as $assignment) {
            DB::table('model_has_roles')->insert([
                'role_id' => $assignment->role_id,
                'model_type' => 'App\\User',
                'model_id' => $assignment->user_id,
            ]);
        }

        // Copiar los permisos asignados a roles.
        foreach (DB::table('permission_role')->get() as $assignment) {
            DB::table('role_has_permissions')->insert([
                'permission_id' => $assignment->permission_id,
                'role_id' => $assignment->role_id,
            ]);
        }

        // Copiar permisos individuales, si existieran.
        foreach (DB::table('permission_user')->get() as $assignment) {
            DB::table('model_has_permissions')->insert([
                'permission_id' => $assignment->permission_id,
                'model_type' => 'App\\User',
                'model_id' => $assignment->user_id,
            ]);
        }
    }

    public function down()
    {
        throw new RuntimeException(
            'Esta conversión requiere restaurar el respaldo para revertirse con seguridad.'
        );
    }
}
