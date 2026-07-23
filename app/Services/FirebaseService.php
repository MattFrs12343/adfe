<?php
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;

class FirebaseService
{
    private $projectId;
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        //$this->storageBucket = config('firebase.storage_bucket');
        $this->projectId = config('firebase.project_id');
        $this->apiKey = config('firebase.api_key');
        $this->baseUrl = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/(default)/documents";
        $this->firebase = (new Factory)
            ->withServiceAccount(base_path('storage/app/firebase/credenciales.json'));

        // Inicializar los servicios que necesites
        $this->firebaseAuth = $this->firebase->createAuth(); // Servicio de autenticación
        $this->firebaseStorage = $this->firebase->createStorage(); // Servicio

        $this->storageBucket = config('firebase.storage_bucket');
    }

    private function getHttpClient()
    {
        return Http::withOptions([
            'verify' => false // Deshabilita la verificación SSL
        ]);
    }

    public function validateUser($username, $password)
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "USUARIOS"]],
                "where" => [
                    "fieldFilter" => [
                        "field" => ["fieldPath" => "USUARIO"],
                        "op" => "EQUAL",
                        "value" => ["stringValue" => $username]
                    ]
                ]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        if ($response->successful()) {
            foreach ($response->json() as $item) {
                if (isset($item['document'])) {
                    $user = $this->parseFirestoreDocument($item['document']);
                    $documentName = $item['document']['name'] ?? '';
                    $user['id'] = basename($documentName);
                    if (isset($user['PASSWORD']) && Hash::check($password, $user['PASSWORD'])) {
                        return $user;
                    }
                }
            }
        }

        return null;
    }

    public function validateAdmin($username, $password)
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "ADMINISTRADORES"]],
                "where" => [
                    "fieldFilter" => [
                        "field" => ["fieldPath" => "USUARIO"],
                        "op" => "EQUAL",
                        "value" => ["stringValue" => $username]
                    ]
                ]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        if ($response->successful() && !empty($response[0]['document'])) {
            $admin = $this->parseFirestoreDocument($response[0]['document']);
            if (isset($admin['PASSWORD']) && Hash::check($password, $admin['PASSWORD'])) {
                return $admin;
            }
        }

        return null;
    }

    public function getLaudos($idClinica)
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "LAUDOS"]],
                "where" => [
                    "fieldFilter" => [
                        "field" => ["fieldPath" => "ID_CLINICA"],
                        "op" => "EQUAL",
                        "value" => ["stringValue" => $idClinica]
                    ]
                ],
                "select" => [
                    "fields" => [
                        ["fieldPath" => "DOCUMENTO"],
                        ["fieldPath" => "FECHA_ESTUDIO"],
                        ["fieldPath" => "NOMBRES"],
                        ["fieldPath" => "TIPO_ESTUDIO"]
                    ]
                ]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        if (!$response->successful()) {
            return [];
        }

        $tiposEstudios = $this->getTiposEstudios();
        $laudos = [];

        foreach ($response->json() as $item) {
            if (isset($item['document'])) {
                $data = $this->parseFirestoreDocument($item['document']);
                // Obtener el nombre del documento
                $documentName = $item['document']['name'] ?? '';
                $documentId = basename($documentName); // Extraer solo el ID del documento
                $tipoEstudioNombre = $tiposEstudios[$data['TIPO_ESTUDIO']] ?? 'Desconocido';

                $laudos[] = [
                    'documento' => $data['DOCUMENTO'],
                    'fecha_estudio' => $data['FECHA_ESTUDIO'],
                    'nombres' => $data['NOMBRES'],
                    'tipo_estudio' => $tipoEstudioNombre,
                    'id_documento' => $documentId
                ];
            }
        }

        return $laudos;
    }

    private function getTiposEstudios()
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "TIPOS_ESTUDIOS"]],
                "select" => [
                    "fields" => [
                        ["fieldPath" => "ID"],
                        ["fieldPath" => "NOMBRE_ESTUDIO"]
                    ]
                ]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        $tipos = [];
        if ($response->successful()) {
            foreach ($response->json() as $item) {
                if (isset($item['document'])) {
                    $data = $this->parseFirestoreDocument($item['document']);
                    $tipos[$data['ID']] = $data['NOMBRE_ESTUDIO'];
                }
            }
        }

        return $tipos;
    }

    private function parseFirestoreDocument($document)
    {
        $result = [];
        foreach ($document['fields'] as $field => $value) {
            $valueType = array_key_first($value);
            $result[$field] = $value[$valueType];
        }
        return $result;
    }

    public function getClinicaById($id_clinica)
{
    try {
        $baseUrl = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/(default)/documents/CLINICAS/{$id_clinica}";

        $response = $this->getHttpClient()
            ->get($baseUrl);

        if ($response->successful()) {
            $data = $response->json();
            return [
                'nombre' => $data['fields']['NOMBRE']['stringValue'] ?? null,
                // Otros campos que necesites
            ];
        }

        return null;
    } catch (\Exception $e) {
        Log::error('Error al obtener clínica: ' . $e->getMessage());
        return null;
    }
}

public function getFirebaseToken()
    {
        try {
            // Obtén un token personalizado con Firebase Admin SDK
            $auth = $this->firebase->createAuth();
            $customToken = $auth->createCustomToken('QyLK8yuVpEeCCsZ2LO3HelAicYa2'); // Cambia el identificador si es necesario
            return $customToken->toString();
        } catch (\Exception $e) {
            Log::error('Error al generar token de Firebase: ' . $e->getMessage());
            return null;
        }
    }


    public function getFirebaseStorageToken($path, $expirationTimeInSeconds = 3600)
    {
        try {
            $storage = $this->firebase->createStorage();
            $bucket = $storage->getBucket();

            // Genera una URL firmada para el archivo
            $object = $bucket->object($path);
            $url = $object->signedUrl(new \DateTime('+ ' . $expirationTimeInSeconds . ' seconds'));
            return $url;
        } catch (\Exception $e) {
            Log::error('Error al generar URL de Firebase Storage: ' . $e->getMessage());
            return null;
        }
    }


    public function getPDFUrl($nombre_clinica, $id_laudo)
    {
        try {

            return $this->getFirebaseStorageToken("LAUDOS/{$nombre_clinica}/{$id_laudo}.pdf");

        } catch (\Exception $e) {
            Log::error('Error al generar URL de PDF: ' . $e->getMessage());
            return null;
        }
    }

    public function getAllLaudos()
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "LAUDOS"]],
                "select" => [
                    "fields" => [
                        ["fieldPath" => "DOCUMENTO"],
                        ["fieldPath" => "FECHA_ESTUDIO"],
                        ["fieldPath" => "NOMBRES"],
                        ["fieldPath" => "TIPO_ESTUDIO"],
                        ["fieldPath" => "ID_CLINICA"]
                    ]
                ]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        if (!$response->successful()) {
            return [];
        }

        // Obtener todas las clínicas una sola vez para evitar N+1 queries
        $clinicasMap = [];
        $clinicas = $this->getAllClinicas();
        foreach ($clinicas as $clinica) {
            $clinicasMap[$clinica['id']] = $clinica['nombre'];
        }

        $tiposEstudios = $this->getTiposEstudios();
        $laudos = [];

        foreach ($response->json() as $item) {
            if (isset($item['document'])) {
                $data = $this->parseFirestoreDocument($item['document']);
                $documentName = $item['document']['name'] ?? '';
                $documentId = basename($documentName);
                $tipoEstudioNombre = $tiposEstudios[$data['TIPO_ESTUDIO']] ?? 'Desconocido';

                $laudos[] = [
                    'documento' => $data['DOCUMENTO'],
                    'fecha_estudio' => $data['FECHA_ESTUDIO'],
                    'nombres' => $data['NOMBRES'],
                    'tipo_estudio' => $tipoEstudioNombre,
                    'id_documento' => $documentId,
                    'id_clinica' => $data['ID_CLINICA'],
                    'nombre_clinica' => $clinicasMap[$data['ID_CLINICA']] ?? 'Desconocida'
                ];
            }
        }

        return $laudos;
    }

    public function getAllClinicas()
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "CLINICAS"]],
                "select" => [
                    "fields" => [
                        ["fieldPath" => "NOMBRE"]
                    ]
                ]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        $clinicas = [];
        if ($response->successful()) {
            foreach ($response->json() as $item) {
                if (isset($item['document'])) {
                    $data = $this->parseFirestoreDocument($item['document']);
                    $documentName = $item['document']['name'] ?? '';
                    $documentId = basename($documentName);
                    $clinicas[] = [
                        'id' => $documentId,
                        'nombre' => $data['NOMBRE']
                    ];
                }
            }
        }

        return $clinicas;
    }

    public function deleteLaudo($id_clinica, $id_laudo)
    {
        try {
            $clinica = $this->getClinicaById($id_clinica);
            $nombre_clinica = $clinica['nombre'] ?? '';

            $storage = $this->firebase->createStorage();
            $bucket = $storage->getBucket();

            $path = "LAUDOS/{$nombre_clinica}/{$id_laudo}.pdf";
            $object = $bucket->object($path);

            if ($object->exists()) {
                $object->delete();
            }

            $documentPath = "{$this->baseUrl}/LAUDOS/{$id_laudo}";
            $response = $this->getHttpClient()
                ->delete($documentPath . "?key={$this->apiKey}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al eliminar laudo: ' . $e->getMessage());
            return false;
        }
    }

    // ===================== USUARIOS =====================

    public function getAllUsuarios()
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "USUARIOS"]]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        $usuarios = [];
        if ($response->successful()) {
            foreach ($response->json() as $item) {
                if (isset($item['document'])) {
                    $data = $this->parseFirestoreDocument($item['document']);
                    $documentName = $item['document']['name'] ?? '';
                    $data['id'] = basename($documentName);
                    $usuarios[] = $data;
                }
            }
        }

        return $usuarios;
    }

    public function getUsuarioById($id)
    {
        try {
            $response = $this->getHttpClient()
                ->get("{$this->baseUrl}/USUARIOS/{$id}?key={$this->apiKey}");

            if ($response->successful()) {
                $data = $this->parseFirestoreDocument($response->json());
                $data['id'] = $id;
                return $data;
            }
        } catch (\Exception $e) {
            Log::error('Error al obtener usuario: ' . $e->getMessage());
        }

        return null;
    }

    public function createUsuario($data)
    {
        try {
            if (isset($data['PASSWORD'])) {
                $data['PASSWORD'] = Hash::make($data['PASSWORD']);
            }
            $fields = $this->buildFirestoreFields($data);
            $response = $this->getHttpClient()
                ->post("{$this->baseUrl}/USUARIOS?key={$this->apiKey}", ['fields' => $fields]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al crear usuario: ' . $e->getMessage());
            return false;
        }
    }

    public function updateUsuario($id, $data)
    {
        try {
            $usuarioActual = $this->getUsuarioById($id);

            if (!$usuarioActual) {
                Log::error('Usuario no encontrado para actualizar: ' . $id);
                return false;
            }

            if (isset($data['PASSWORD']) && !empty($data['PASSWORD'])) {
                if (!$this->isHashed($data['PASSWORD'])) {
                    $data['PASSWORD'] = Hash::make($data['PASSWORD']);
                }
            } else {
                unset($data['PASSWORD']);
            }

            $mergedData = array_merge($usuarioActual, $data);

            $fields = $this->buildFirestoreFields($mergedData);
            $response = $this->getHttpClient()
                ->patch("{$this->baseUrl}/USUARIOS/{$id}?key={$this->apiKey}", [
                    'fields' => $fields
                ]);

            if (!$response->successful()) {
                Log::error('Error Firestore al actualizar usuario: ' . $response->body());
            }

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al actualizar usuario: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteUsuario($id)
    {
        try {
            $response = $this->getHttpClient()
                ->delete("{$this->baseUrl}/USUARIOS/{$id}?key={$this->apiKey}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al eliminar usuario: ' . $e->getMessage());
            return false;
        }
    }

    // ===================== ADMINISTRADORES =====================

    public function getAllAdministradores()
    {
        $query = [
            "structuredQuery" => [
                "from" => [["collectionId" => "ADMINISTRADORES"]]
            ]
        ];

        $response = $this->getHttpClient()
            ->post("{$this->baseUrl}:runQuery?key={$this->apiKey}", $query);

        $admins = [];
        if ($response->successful()) {
            foreach ($response->json() as $item) {
                if (isset($item['document'])) {
                    $data = $this->parseFirestoreDocument($item['document']);
                    $documentName = $item['document']['name'] ?? '';
                    $data['id'] = basename($documentName);
                    $admins[] = $data;
                }
            }
        }

        return $admins;
    }

    public function getAdministradorById($id)
    {
        try {
            $response = $this->getHttpClient()
                ->get("{$this->baseUrl}/ADMINISTRADORES/{$id}?key={$this->apiKey}");

            if ($response->successful()) {
                $data = $this->parseFirestoreDocument($response->json());
                $data['id'] = $id;
                return $data;
            }
        } catch (\Exception $e) {
            Log::error('Error al obtener administrador: ' . $e->getMessage());
        }

        return null;
    }

    public function createAdministrador($data)
    {
        try {
            if (isset($data['PASSWORD'])) {
                $data['PASSWORD'] = Hash::make($data['PASSWORD']);
            }
            $fields = $this->buildFirestoreFields($data);
            $response = $this->getHttpClient()
                ->post("{$this->baseUrl}/ADMINISTRADORES?key={$this->apiKey}", ['fields' => $fields]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al crear administrador: ' . $e->getMessage());
            return false;
        }
    }

    public function updateAdministrador($id, $data)
    {
        try {
            $adminActual = $this->getAdministradorById($id);

            if (!$adminActual) {
                Log::error('Administrador no encontrado para actualizar: ' . $id);
                return false;
            }

            if (isset($data['PASSWORD']) && !empty($data['PASSWORD'])) {
                if (!$this->isHashed($data['PASSWORD'])) {
                    $data['PASSWORD'] = Hash::make($data['PASSWORD']);
                }
            } else {
                unset($data['PASSWORD']);
            }

            $mergedData = array_merge($adminActual, $data);

            $fields = $this->buildFirestoreFields($mergedData);
            $response = $this->getHttpClient()
                ->patch("{$this->baseUrl}/ADMINISTRADORES/{$id}?key={$this->apiKey}", [
                    'fields' => $fields
                ]);

            if (!$response->successful()) {
                Log::error('Error Firestore al actualizar administrador: ' . $response->body());
            }

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al actualizar administrador: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteAdministrador($id)
    {
        try {
            $response = $this->getHttpClient()
                ->delete("{$this->baseUrl}/ADMINISTRADORES/{$id}?key={$this->apiKey}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al eliminar administrador: ' . $e->getMessage());
            return false;
        }
    }

    // ===================== CLINICAS =====================

    public function createClinica($data)
    {
        try {
            $fields = $this->buildFirestoreFields($data);
            $response = $this->getHttpClient()
                ->post("{$this->baseUrl}/CLINICAS?key={$this->apiKey}", ['fields' => $fields]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al crear clínica: ' . $e->getMessage());
            return false;
        }
    }

    public function updateClinica($id, $data)
    {
        try {
            $fields = $this->buildFirestoreFields($data);
            $response = $this->getHttpClient()
                ->patch("{$this->baseUrl}/CLINICAS/{$id}?key={$this->apiKey}&updateMask.fieldPaths=" . implode(',', array_keys($data)), [
                    'fields' => $fields
                ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al actualizar clínica: ' . $e->getMessage());
            return false;
        }
    }

    public function deleteClinica($id)
    {
        try {
            $response = $this->getHttpClient()
                ->delete("{$this->baseUrl}/CLINICAS/{$id}?key={$this->apiKey}");

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Error al eliminar clínica: ' . $e->getMessage());
            return false;
        }
    }

    // ===================== HELPERS =====================

    private function buildFirestoreFields($data)
    {
        $fields = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $fields[$key] = ['stringValue' => $value];
            } elseif (is_int($value)) {
                $fields[$key] = ['integerValue' => (string)$value];
            } elseif (is_bool($value)) {
                $fields[$key] = ['booleanValue' => $value];
            } elseif (is_float($value)) {
                $fields[$key] = ['doubleValue' => $value];
            }
        }
        return $fields;
    }

    private function isHashed($password)
    {
        return str_starts_with($password, '$2y$') || str_starts_with($password, '$2b$') || str_starts_with($password, '$argon');
    }
}
