<?php

namespace App\Modules\administration\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Cooperative extends BaseController
{
    protected $globalModel;
    protected $request;
    protected $validation;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->globalModel = new Models();
        $this->request = \Config\Services::request();
        $this->validation = \Config\Services::validation();
        $this->db=\Config\Database::connect();
         $this->session = session();
    }

     public function index()
    {
        $coop_id = $this->session->get('coop_id');

        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $coop_id = $this->session->get('coop_id');

        $data['roles'] = $this->globalModel->getRequete("SELECT * FROM roles WHERE STATUT_ROLE=1 AND ID_ROLES != 1");
        
        return view('App\Modules\administration\Views\Cooperative_view', $data);
    }

    public function upload_documentLogo($file)
    {
        $rep_doc = FCPATH . 'uploads/logos/';
        $valid_ext = ['png', 'jpeg', 'jpg', 'pdf'];

        if (!is_dir($rep_doc)) {
            mkdir($rep_doc, 0777, true);
        }

        $nom_champ = $file->getName();
        $extension = strtolower($file->getExtension());

        if (!in_array($extension, $valid_ext)) {
            return null; // ou gérer une erreur
        }

        $newName = $nom_champ;
        $file->move($rep_doc, $newName);

        return 'uploads/logos/' . $newName;
    }

    public function upload_documentMembre($file)
    {
        $rep_doc = FCPATH . 'uploads/membres/';
        $valid_ext = ['png', 'jpeg', 'jpg', 'pdf'];

        if (!is_dir($rep_doc)) {
            mkdir($rep_doc, 0777, true);
        }

        $nom_champ = $file->getName();
        $extension = strtolower($file->getExtension());

        if (!in_array($extension, $valid_ext)) {
            return null; // ou gérer une erreur
        }

        $newName = $nom_champ;
        $file->move($rep_doc, $newName);

        return 'uploads/membres/' . $newName;
    }

    public function sendCooperat()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $id_user = $this->session->get('user_id');
        $todays  = date("Y-m-d H:i:s");
        $data    = $this->request->getPost();

        // 🔐 Validation des champs (inchangée)
        $rules = [
            // ✅ Coopérative
            'NOM_COOPER' => [
                'label'  => 'Nom de la coopérative',
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Le nom de la coopérative est obligatoire.',
                    'min_length' => 'Le nom doit contenir au moins 3 caractères.'
                ]
            ],
            'NIF_COOPER' => [
                'label'  => 'NIF',
                'rules'  => 'required',
                'errors' => ['required' => 'Le NIF est obligatoire.']
            ],
            'RC_COOPER' => [
                'label'  => 'Registre de commerce',
                'rules'  => 'required',
                'errors' => ['required' => 'Le registre de commerce est obligatoire.']
            ],
            'TELEPHONE_COOPER' => [
                'label'  => 'Téléphone coopérative',
                'rules'  => 'required',
                'errors' => ['required' => 'Le téléphone de la coopérative est obligatoire.']
            ],
            'EMAIL_COOPER' => [
                'label'  => 'Email coopérative',
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'L\'email de la coopérative est obligatoire.',
                    'valid_email' => 'L\'email de la coopérative n\'est pas valide.'
                ]
            ],
            'ADRESSE_COOPER' => [
                'label'  => 'Adresse coopérative',
                'rules'  => 'required',
                'errors' => ['required' => 'L\'adresse de la coopérative est obligatoire.']
            ],
            'INTERET' => [
                'label'  => 'Intérêt',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Le taux d\'intérêt est obligatoire.',
                    'numeric'  => 'Le taux d\'intérêt doit être un nombre.'
                ]
            ],
            'AMANDE_INT' => [
                'label'  => 'Amande intérêt',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'L\'amande sur intérêt est obligatoire.',
                    'numeric'  => 'L\'amande doit être un nombre.'
                ]
            ],
            'AMANDE_COTISATION' => [
                'label'  => 'Amande cotisation',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'L\'amande cotisation est obligatoire.',
                    'numeric'  => 'L\'amande doit être un nombre.'
                ]
            ],
            'AMANDE_ABS_REUNION' => [
                'label'  => 'Amande absence réunion',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'L\'amande absence réunion est obligatoire.',
                    'numeric'  => 'L\'amande doit être un nombre.'
                ]
            ],
            'AMANDE_RETAR_REUNION' => [
                'label'  => 'Amande retard réunion',
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'L\'amande retard réunion est obligatoire.',
                    'numeric'  => 'L\'amande doit être un nombre.'
                ]
            ],

            // ✅ Représentant
            'NOM_MEMBRES' => [
                'label'  => 'Nom',
                'rules'  => 'required|min_length[2]',
                'errors' => [
                    'required'   => 'Le nom est obligatoire.',
                    'min_length' => 'Le nom doit contenir au moins 2 caractères.'
                ]
            ],
            'PRENOM_MEMBRES' => [
                'label'  => 'Prénom',
                'rules'  => 'required|min_length[2]',
                'errors' => [
                    'required'   => 'Le prénom est obligatoire.',
                    'min_length' => 'Le prénom doit contenir au moins 2 caractères.'
                ]
            ],
            'TELEPHONE' => [
                'label'  => 'Téléphone',
                'rules'  => 'required',
                'errors' => ['required' => 'Le téléphone est obligatoire.']
            ],
            'GENRE_MEMBRES' => [
                'label'  => 'Genre',
                'rules'  => 'required',
                'errors' => ['required' => 'Le genre est obligatoire.']
            ],
            'EMAIL_MEMBRES' => [
                'label'  => 'Email',
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'L\'email est obligatoire.',
                    'valid_email' => 'Votre email n\'est pas valide.'
                ]
            ],
            'TYPE_IDENTITE_ID' => [
                'label'  => 'Type identité',
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Le type d\'identité est obligatoire.',
                    'integer'  => 'Le type d\'identité doit être un nombre.'
                ]
            ],
            'NUMERO_IDENTITE' => [
                'label'  => 'Numéro identité',
                'rules'  => 'required',
                'errors' => ['required' => 'Le numéro d\'identité est obligatoire.']
            ],
            'ADRESSE_MEMBRE' => [
                'label'  => 'Adresse',
                'rules'  => 'required',
                'errors' => ['required' => 'L\'adresse est obligatoire.']
            ],
            'DATE_NAISSANCE' => [
                'label'  => 'Date de naissance',
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'   => 'La date de naissance est obligatoire.',
                    'valid_date' => 'La date de naissance doit être valide.'
                ]
            ],
            'LIEU_NAISSANCE' => [
                'label'  => 'Lieu de naissance',
                'rules'  => 'required',
                'errors' => ['required' => 'Le lieu de naissance est obligatoire.']
            ],
            'ROLE_ID' => [
                'label'  => 'Rôle',
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Le rôle est obligatoire.',
                    'integer'  => 'Le rôle doit être un nombre.'
                ]
            ]
        ];


        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $this->validator->getErrors()
            ]);
        }

        /** ===============================
         * 0️⃣ Vérification unicité COOPÉRATIVE
         * =============================== */
        $errors = [];

        $checkCoop = $this->globalModel->getRequeteOne(
            "SELECT * FROM cooperatives 
            WHERE NIF_COOPER = ? OR RC_COOPER = ? OR TELEPHONE_COOPER = ? OR EMAIL_COOPER = ?",
            [$data['NIF_COOPER'], $data['RC_COOPER'], $data['TELEPHONE_COOPER'], $data['EMAIL_COOPER']]
        );

        if (!empty($checkCoop)) {
            if ($checkCoop['NIF_COOPER'] == $data['NIF_COOPER']) {
                $errors['NIF_COOPER'] = "Ce NIF existe déjà.";
            }
            if ($checkCoop['RC_COOPER'] == $data['RC_COOPER']) {
                $errors['RC_COOPER'] = "Ce registre de commerce existe déjà.";
            }
            if ($checkCoop['TELEPHONE_COOPER'] == $data['TELEPHONE_COOPER']) {
                $errors['TELEPHONE_COOPER'] = "Ce téléphone existe déjà.";
            }
            if ($checkCoop['EMAIL_COOPER'] == $data['EMAIL_COOPER']) {
                $errors['EMAIL_COOPER'] = "Cet email existe déjà.";
            }
        }

        /** ===============================
         * 0️⃣ Vérification unicité MEMBRE
         * =============================== */
        $checkMembre = $this->globalModel->getRequeteOne(
            "SELECT * FROM membres 
            WHERE EMAIL_MEMBRES = ? OR TELEPHONE = ? OR NUMERO_IDENTITE = ?",
            [$data['EMAIL_MEMBRES'], $data['TELEPHONE'], $data['NUMERO_IDENTITE']]
        );

        if (!empty($checkMembre)) {
            if ($checkMembre['EMAIL_MEMBRES'] == $data['EMAIL_MEMBRES']) {
                $errors['EMAIL_MEMBRES'] = "Cet email membre existe déjà.";
            }
            if ($checkMembre['TELEPHONE'] == $data['TELEPHONE']) {
                $errors['TELEPHONE'] = "Ce téléphone membre existe déjà.";
            }
            if ($checkMembre['NUMERO_IDENTITE'] == $data['NUMERO_IDENTITE']) {
                $errors['NUMERO_IDENTITE'] = "Ce numéro d'identité existe déjà.";
            }
        }

        if (!empty($errors)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $errors
            ]);
        }

        /** ===============================
         * 1️⃣ INSERTION DE LA COOPÉRATIVE
         * =============================== */
        $coopData = [
            'NOM_COOPER'        => $data['NOM_COOPER'],
            'NIF_COOPER'        => $data['NIF_COOPER'],
            'RC_COOPER'         => $data['RC_COOPER'],
            'TELEPHONE_COOPER'  => $data['TELEPHONE_COOPER'],
            'EMAIL_COOPER'      => $data['EMAIL_COOPER'],
            'ADRESSE_COOPER'    => $data['ADRESSE_COOPER'],
            'INTERET'           => $data['INTERET'] / 100,
            'AMANDE_INT'        => $data['AMANDE_INT'] / 100,
            'AMANDE_COTISATION' => $data['AMANDE_COTISATION'],
            'AMANDE_ABS_REUNION'=> $data['AMANDE_ABS_REUNION'],
            'AMANDE_RETAR_REUNION'=> $data['AMANDE_RETAR_REUNION'],
            'DATE_ACTION'       => $todays,
            'STATUT_COOPER'     => 1
        ];

        // ⚡ Gestion du logo avec upload_documentLogo()
        $file = $this->request->getFile('LOGO_CAMPANY');
        if ($file && $file->isValid()) {
            $coopData['LOGO_CAMPANY'] = $this->upload_documentLogo($file);
        }

        $coopId = $this->globalModel->create('cooperatives', $coopData);
        if (!$coopId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Erreur lors de la création de la coopérative.'
            ]);
        }

        /** ===============================
         * 2️⃣ INSERTION DU REPRÉSENTANT
         * =============================== */
        $nomPart    = strtoupper(substr($data['NOM_MEMBRES'], 0, 2));
        $prenomPart = strtoupper(substr($data['PRENOM_MEMBRES'], 0, 2));
        $telephone  = preg_replace('/\D/', '', $data['TELEPHONE']);
        $userName   = $nomPart . $prenomPart . $telephone;

        $membreData = [
            'NOM_MEMBRES'     => $data['NOM_MEMBRES'],
            'PRENOM_MEMBRES'  => $data['PRENOM_MEMBRES'],
            'TELEPHONE'       => $data['TELEPHONE'],
            'GENRE_MEMBRES'   => $data['GENRE_MEMBRES'],
            'EMAIL_MEMBRES'   => $data['EMAIL_MEMBRES'],
            'TYPE_IDENTITE_ID'=> $data['TYPE_IDENTITE_ID'],
            'NUMERO_IDENTITE' => $data['NUMERO_IDENTITE'],
            'ADRESSE_MEMBRE'  => $data['ADRESSE_MEMBRE'],
            'DATE_NAISSANCE'  => $data['DATE_NAISSANCE'],
            'LIEU_NAISSANCE'  => $data['LIEU_NAISSANCE'],
            'USERNAME'        => $userName,
            'PASSWORD'        => password_hash('0000', PASSWORD_DEFAULT),
            'ROLE_ID'         => $data['ROLE_ID'],
            'COOPERATIVE_ID'  => $coopId,
            'DATE_ADHESION'   => $todays,
            'DATE_MODIFICATION'=> $todays,
            'REFERENCE_MEMBRE'=> null,
            'FAIT_PAR'        => $id_user,
            'STATUT_MEMBRES'  => 1
        ];

        // ⚡ Photo du représentant avec upload_documentMembre()
        $photo = $this->request->getFile('PHOTO_PATH');
        if ($photo && $photo->isValid()) {
            $membreData['PHOTO_PATH'] = $this->upload_documentMembre($photo);
        }

        $membreId = $this->globalModel->create('membres', $membreData);
        if (!$membreId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Erreur lors de la création du représentant.'
            ]);
        }

        /** ===============================
         * 3️⃣ MISE À JOUR DE LA COOPÉRATIVE
         * =============================== */
        $this->globalModel->updateData('cooperatives', ['ID_COOPERATIVE' =>$coopId], ['REPRESENTANT_COOP' => $membreId]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Coopérative et représentant créés avec succès.',
            'coop_id' => $coopId,
            'membre_id' => $membreId
        ]);
    }

}
?>