<?php
// Desenvolvido por Sandra Sistemas

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Services;

use App\Models\PacientesModel;
use App\Models\PessoasModel;
use App\Models\OrganizacoesModel;


class Ofuscate extends BaseController
{

    protected $solicitacoesSuporteModel;
    protected $pessoasModel;
    protected $organizacoesModel;
    protected $organizacao;
    protected $codOrganizacao;
    protected $validation;

    public function __construct()
    {

        $this->PacientesModel = new PacientesModel();
        $this->OrganizacoesModel = new OrganizacoesModel();
        $this->PessoasModel = new PessoasModel();
        $this->validation =  \Config\Services::validation();

        if ($_SERVER['SERVER_ADDR'] == '10.47.44.16') {

            $pacientes = $this->PacientesModel->pega_pacientes();
            $pessoas = $this->PessoasModel->pegaTudo();

            foreach ($pacientes as $key => $paciente) {
                $dadosPacientes['nomeExibicao'] = str_pad(substr($paciente->nomeExibicao, 0, 6), strlen($paciente->nomeExibicao), '*');
                $dadosPacientes['nomeCompleto'] = str_pad(substr($paciente->nomeCompleto, 0, 6), strlen($paciente->nomeCompleto), '*');
                $dadosPacientes['codBen'] = str_pad(substr($paciente->codBen, 0, 4), strlen($paciente->codBen), '*');
                $dadosPacientes['codProntuario'] = str_pad(substr($paciente->codProntuario, 0, 4), strlen($paciente->codProntuario), '*');
                $dadosPacientes['senha'] = '846f0892abc86dcbd390a661d10ca7fddf3f255b4afa89064a5e030e63b38966';
                $this->PacientesModel->update($paciente->codPaciente, $dadosPacientes);
            }

            foreach ($pessoas as $key => $pessoa) {
                $dadosPessoas['senha'] = '846f0892abc86dcbd390a661d10ca7fddf3f255b4afa89064a5e030e63b38966';
                $this->PessoasModel->update($pessoa->codPessoa, $dadosPessoas);
            }

            $this->OrganizacoesModel->ofuscacao();

        }
        return "Rotina executada com sucesso"; 
    }
}
