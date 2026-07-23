<?php

namespace App\Console\Commands;

use App\Services\FirebaseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MigratePasswordsHash extends Command
{
    protected $signature = 'migrate:passwords-hash';
    protected $description = 'Migrate plain text passwords to hashed passwords in Firestore';

    private $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        parent::__construct();
        $this->firebaseService = $firebaseService;
    }

    public function handle()
    {
        $this->info('Iniciando migración de contraseñas...');

        $usuariosMigrated = $this->migrateUsuarios();
        $adminsMigrated = $this->migrateAdministradores();

        $this->info("Migración completada.");
        $this->info("Usuarios migrados: {$usuariosMigrated}");
        $this->info("Administradores migrados: {$adminsMigrated}");

        return Command::SUCCESS;
    }

    private function migrateUsuarios()
    {
        $this->info('Migrando contraseñas de USUARIOS...');

        $usuarios = $this->firebaseService->getAllUsuarios();
        $migrated = 0;

        $bar = $this->output->createProgressBar(count($usuarios));
        $bar->start();

        foreach ($usuarios as $usuario) {
            if (isset($usuario['PASSWORD']) && !$this->isHashed($usuario['PASSWORD'])) {
                $hashedPassword = Hash::make($usuario['PASSWORD']);
                $this->firebaseService->updateUsuario($usuario['id'], ['PASSWORD' => $hashedPassword]);
                $migrated++;
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        return $migrated;
    }

    private function migrateAdministradores()
    {
        $this->info('Migrando contraseñas de ADMINISTRADORES...');

        $administradores = $this->firebaseService->getAllAdministradores();
        $migrated = 0;

        $bar = $this->output->createProgressBar(count($administradores));
        $bar->start();

        foreach ($administradores as $admin) {
            if (isset($admin['PASSWORD']) && !$this->isHashed($admin['PASSWORD'])) {
                $hashedPassword = Hash::make($admin['PASSWORD']);
                $this->firebaseService->updateAdministrador($admin['id'], ['PASSWORD' => $hashedPassword]);
                $migrated++;
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        return $migrated;
    }

    private function isHashed($password)
    {
        return str_starts_with($password, '$2y$') || str_starts_with($password, '$2b$') || str_starts_with($password, '$argon');
    }
}
