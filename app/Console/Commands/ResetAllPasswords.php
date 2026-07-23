<?php

namespace App\Console\Commands;

use App\Services\FirebaseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAllPasswords extends Command
{
    protected $signature = 'admin:reset-all-passwords {--exclude-ids= : Comma-separated document IDs to exclude} {--length=12 : Password length}';
    protected $description = 'Reset all user passwords to unique random passwords (excludes admin accounts by ID)';

    private $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        parent::__construct();
        $this->firebaseService = $firebaseService;
    }

    private function generatePassword($length = 12)
    {
        $uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lowercase = 'abcdefghjkmnpqrstuvwxyz';
        $numbers = '23456789';
        $symbols = '!@#$%&*';
        $all = $uppercase . $lowercase . $numbers . $symbols;

        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $symbols[random_int(0, strlen($symbols) - 1)];

        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }

        return str_shuffle($password);
    }

    public function handle()
    {
        $excludeInput = $this->option('exclude-ids');
        $excludeIds = $excludeInput ? array_map('trim', explode(',', $excludeInput)) : [];

        $administradores = $this->firebaseService->getAllAdministradores();
        foreach ($administradores as $admin) {
            $excludeIds[] = $admin['id'];
        }

        $length = (int) $this->option('length');

        $this->info('Resetting USUARIOS passwords...');
        $this->info('Excluyendo IDs: ' . implode(', ', array_unique($excludeIds)));
        $this->newLine();

        $usuarios = $this->firebaseService->getAllUsuarios();
        $results = [];
        $counter = 0;

        foreach ($usuarios as $user) {
            $userId = $user['id'];
            $username = $user['USUARIO'];

            if (in_array($userId, $excludeIds)) {
                $this->line("  <comment>[SKIP]</comment> {$username} (ID: {$userId})");
                continue;
            }

            $newPassword = $this->generatePassword($length);
            $hashedPassword = Hash::make($newPassword);

            $this->firebaseService->updateUsuario($userId, ['PASSWORD' => $hashedPassword]);
            $counter++;
            $results[] = ['id' => $userId, 'usuario' => $username, 'password' => $newPassword];
            $this->line("  <info>[OK]</info> {$username}");
        }

        $this->newLine();
        $this->info("=== {$counter} CONTRASEÑAS RESETEADAS ===");
        $this->newLine();

        $tableRows = [];
        foreach ($results as $index => $item) {
            $label = $item['usuario'] . ' #' . ($index + 1);
            $tableRows[] = [$label, $item['password']];
        }

        $this->table(['Usuario', 'Nueva Contraseña'], $tableRows);

        $this->newLine();
        $this->warn('IMPORTANTE: Guarda estas contraseñas. No se pueden recuperar.');
        return Command::SUCCESS;
    }
}
