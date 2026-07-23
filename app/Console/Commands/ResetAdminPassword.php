<?php

namespace App\Console\Commands;

use App\Services\FirebaseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    protected $signature = 'admin:reset-password {username?} {--password= : New password}';
    protected $description = 'Reset an administrator password directly in Firestore';

    private $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        parent::__construct();
        $this->firebaseService = $firebaseService;
    }

    public function handle()
    {
        $username = $this->argument('username');
        $password = $this->option('password');

        if (!$username) {
            $username = $this->ask('Admin username');
        }

        if (!$password) {
            $password = $this->secret('New password');
        }

        $administradores = $this->firebaseService->getAllAdministradores();
        $admin = null;

        foreach ($administradores as $a) {
            if ($a['USUARIO'] === $username) {
                $admin = $a;
                break;
            }
        }

        if (!$admin) {
            $this->error("Administrador '{$username}' no encontrado.");
            return Command::FAILURE;
        }

        $hashedPassword = Hash::make($password);
        $this->firebaseService->updateAdministrador($admin['id'], ['PASSWORD' => $hashedPassword]);

        $this->info("Contraseña de '{$username}' actualizada exitosamente.");
        return Command::SUCCESS;
    }
}
