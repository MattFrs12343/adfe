<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    private $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    private function checkAdmin()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login.show')->with('message', 'Sessão fechada por inatividade');
        }
        return null;
    }

    // ===================== USUARIOS =====================

    public function indexUsuarios()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $usuarios = $this->firebaseService->getAllUsuarios();
        $clinicas = $this->firebaseService->getAllClinicas();
        $clinicasMap = [];
        foreach ($clinicas as $c) {
            $clinicasMap[$c['id']] = $c['nombre'];
        }

        return view('admin.usuarios.index', compact('usuarios', 'clinicasMap'));
    }

    public function createUsuario()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $clinicas = $this->firebaseService->getAllClinicas();
        return view('admin.usuarios.create', compact('clinicas'));
    }

    public function storeUsuario(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $data = $request->validate([
            'NOMBRES' => 'required|string',
            'APELLIDOS' => 'required|string',
            'USUARIO' => 'required|string',
            'PASSWORD' => 'required|string|min:6|confirmed',
            'ID_CLINICA' => 'required|string',
        ]);

        $result = $this->firebaseService->createUsuario($data);

        if ($result) {
            return redirect()->route('admin.usuarios.index')->with('success', 'Usuário criado com sucesso');
        }

        return back()->with('error', 'Erro ao criar usuário');
    }

    public function editUsuario($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $usuario = $this->firebaseService->getUsuarioById($id);
        $clinicas = $this->firebaseService->getAllClinicas();

        return view('admin.usuarios.edit', compact('usuario', 'clinicas'));
    }

    public function updateUsuario(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $data = $request->validate([
            'NOMBRES' => 'required|string',
            'APELLIDOS' => 'required|string',
            'USUARIO' => 'required|string',
            'ID_CLINICA' => 'required|string',
            'PASSWORD' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('PASSWORD')) {
            $data['PASSWORD'] = $request->input('PASSWORD');
        }

        $result = $this->firebaseService->updateUsuario($id, $data);

        if ($result) {
            return redirect()->route('admin.usuarios.index')->with('success', 'Usuário atualizado com sucesso');
        }

        return back()->with('error', 'Erro ao atualizar usuário');
    }

    public function destroyUsuario($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $result = $this->firebaseService->deleteUsuario($id);

        if ($result) {
            return redirect()->route('admin.usuarios.index')->with('success', 'Usuário eliminado com sucesso');
        }

        return redirect()->route('admin.usuarios.index')->with('error', 'Erro ao eliminar usuário');
    }

    // ===================== ADMINISTRADORES =====================

    public function indexAdministradores()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $administradores = $this->firebaseService->getAllAdministradores();
        return view('admin.administradores.index', compact('administradores'));
    }

    public function createAdministrador()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        return view('admin.administradores.create');
    }

    public function storeAdministrador(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $data = $request->validate([
            'NOMBRES' => 'required|string',
            'APELLIDOS' => 'required|string',
            'USUARIO' => 'required|string',
            'PASSWORD' => 'required|string|min:6|confirmed',
        ]);

        $result = $this->firebaseService->createAdministrador($data);

        if ($result) {
            return redirect()->route('admin.administradores.index')->with('success', 'Administrador criado com sucesso');
        }

        return back()->with('error', 'Erro ao criar administrador');
    }

    public function editAdministrador($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $administrador = $this->firebaseService->getAdministradorById($id);
        return view('admin.administradores.edit', compact('administrador'));
    }

    public function updateAdministrador(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $data = $request->validate([
            'NOMBRES' => 'required|string',
            'APELLIDOS' => 'required|string',
            'USUARIO' => 'required|string',
            'PASSWORD' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('PASSWORD')) {
            $data['PASSWORD'] = $request->input('PASSWORD');
        }

        $result = $this->firebaseService->updateAdministrador($id, $data);

        if ($result) {
            return redirect()->route('admin.administradores.index')->with('success', 'Administrador atualizado com sucesso');
        }

        return back()->with('error', 'Erro ao atualizar administrador');
    }

    public function destroyAdministrador($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $result = $this->firebaseService->deleteAdministrador($id);

        if ($result) {
            return redirect()->route('admin.administradores.index')->with('success', 'Administrador eliminado com sucesso');
        }

        return redirect()->route('admin.administradores.index')->with('error', 'Erro ao eliminar administrador');
    }
}