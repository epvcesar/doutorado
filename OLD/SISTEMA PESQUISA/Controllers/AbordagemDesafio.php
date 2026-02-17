<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Services;

use App\Models\LogsModel;
use App\Models\PessoasModel;
use App\Models\OrganizacoesModel;

use App\Models\AbordagemDesafioModel;

class AbordagemDesafio extends BaseController
{
	
    protected $AbordagemDesafioModel;
    protected $pessoasModel;
    protected $OrganizacoesModel;
    protected $organizacao;
    protected $codOrganizacao;
    protected $validation;

	public function __construct()
	{
		
		helper('seguranca_helper');
        verificaSeguranca($this, session(),base_url());
	    $this->AbordagemDesafioModel = new AbordagemDesafioModel();
		$this->OrganizacoesModel = new OrganizacoesModel();
		$this->LogsModel = new LogsModel(); // $this->LogsModel->inserirLog('descrição da ocorrencia',$codPessoa);
       	$this->validation =  \Config\Services::validation();
		$this->codOrganizacao = session()->codOrganizacao;
        $this->Organizacao =  $this->OrganizacoesModel->pegaOrganizacao($this->codOrganizacao);
		

		
	}
	
	public function index()
	{
		
		$permissao = verificaPermissao('AbordagemDesafio', 'listar');
		if ($permissao == 0) {
			echo mensagemAcessoNegado(session()->organizacoes);
			$this->LogsModel->inserirLog('Acesso indevido ao Módulo "AbordagemDesafio"', session()->codPessoa);
			exit();
		}
		

	    $data = [
                'controller'    	=> 'abordagemDesafio',
                'title'     		=> 'Abordagem Desafio'				
			];
		echo view('tema/cabecalho');
		echo view('tema/menu_vertical');
		echo view('tema/menu_horizontal');
		return view('abordagemDesafio', $data);
			
	}

	public function getAll()
	{
 		$response = array();		
		
	    $data['data'] = array();
 
		$codArtigoDesafio = $this->request->getPost('codArtigoDesafio');
		$result = $this->AbordagemDesafioModel->pegaTudo($codArtigoDesafio);
		$x=0;
		foreach ($result as $key => $value) {
							
			$ops = '<div class="btn-group">';
			$ops .= '	<button type="button" class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Remover"  onclick="removeabordagemDesafio('. $value->codAbordagensdesafios .')"><i class="fa fa-trash"></i></button>';
			$ops .= '</div>';
			$x++;
			$data['data'][$key] = array(
				$x,
				$value->descricaoAbordagem,

				$ops,
			);
		} 

		return $this->response->setJSON($data);		
	}
	
	public function getOne()
	{
 		$response = array();
		
		$id = $this->request->getPost('codAbordagensdesafios');
		
		if ($this->validation->check($id, 'required|numeric')) {
			
			$data = $this->AbordagemDesafioModel->pegaPorCodigo($id);
			
			return $this->response->setJSON($data);	
				
		} else {
			
			throw new \CodeIgniter\Exceptions\PageNotFoundException();

		}	
		
	}	
	
	public function add()
	{

        $response = array();

        $fields['codArtigoDesafio'] = $this->request->getPost('codArtigoDesafio');
        $fields['codAbordagem'] = $this->request->getPost('codAbordagem');


        $this->validation->setRules([
            'codArtigoDesafio' => ['label' => 'CodArtigoDesafio', 'rules' => 'required|numeric|max_length[11]'],
            'codAbordagem' => ['label' => 'CodAbordagem', 'rules' => 'required|numeric|max_length[11]'],

        ]);

        if ($this->validation->run($fields) == FALSE) {

            $response['success'] = false;
            $response['messages'] = $this->validation->listErrors();
			
        } else {

            if ($this->AbordagemDesafioModel->insert($fields)) {
												
                $response['success'] = true;
                $response['messages'] = 'Informação inserida com sucesso';	
				
            } else {
				
                $response['success'] = false;
                $response['messages'] = 'Erro na inserção!';
				
            }
        }
		
        return $this->response->setJSON($response);
	}

	public function edit()
	{

        $response = array();
		
        $fields['codAbordagensdesafios'] = $this->request->getPost('codAbordagensdesafios');
        $fields['codArtigoDesafio'] = $this->request->getPost('codArtigoDesafio');
        $fields['codAbordagem'] = $this->request->getPost('codAbordagem');


        $this->validation->setRules([
            'codAbordagensdesafios' => ['label' => 'Seq', 'rules' => 'required|numeric|max_length[11]'],
            'codArtigoDesafio' => ['label' => 'CodArtigoDesafio', 'rules' => 'required|numeric|max_length[11]'],
            'codAbordagem' => ['label' => 'CodAbordagem', 'rules' => 'required|numeric|max_length[11]'],

        ]);

        if ($this->validation->run($fields) == FALSE) {

            $response['success'] = false;
            $response['messages'] = $this->validation->listErrors();
			
        } else {

            if ($this->AbordagemDesafioModel->update($fields['codAbordagensdesafios'], $fields)) {
				
                $response['success'] = true;
                $response['messages'] = 'Atualizado com sucesso';	
				
            } else {
				
                $response['success'] = false;
                $response['messages'] = 'Erro na atualização!';	
				
            }
        }
		
        return $this->response->setJSON($response);
		
	}
	
	public function remove()
	{
		$response = array();
		
		$id = $this->request->getPost('codAbordagensdesafios');
		
		if (!$this->validation->check($id, 'required|numeric')) {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
			
		} else {	
		
			if ($this->AbordagemDesafioModel->where('codAbordagensdesafios', $id)->delete()) {
								
				$response['success'] = true;
				$response['messages'] = 'Deletado com sucesso';	
				
			} else {
				
				$response['success'] = false;
				$response['messages'] = 'Erro na deleção!';
				
			}
		}	
	
        return $this->response->setJSON($response);		
	}	
		
}	