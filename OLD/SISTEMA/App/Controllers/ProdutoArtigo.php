<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Services;

use App\Models\LogsModel;
use App\Models\PessoasModel;
use App\Models\OrganizacoesModel;

use App\Models\ProdutoArtigoModel;

class ProdutoArtigo extends BaseController
{
	
    protected $ProdutoArtigoModel;
    protected $pessoasModel;
    protected $OrganizacoesModel;
    protected $organizacao;
    protected $codOrganizacao;
    protected $validation;

	public function __construct()
	{
		
		helper('seguranca_helper');
        verificaSeguranca($this, session(),base_url());
	    $this->ProdutoArtigoModel = new ProdutoArtigoModel();
		$this->OrganizacoesModel = new OrganizacoesModel();
		$this->LogsModel = new LogsModel(); // $this->LogsModel->inserirLog('descrição da ocorrencia',$codPessoa);
       	$this->validation =  \Config\Services::validation();
		$this->codOrganizacao = session()->codOrganizacao;
        $this->Organizacao =  $this->OrganizacoesModel->pegaOrganizacao($this->codOrganizacao);
		

		
	}
	
	public function index()
	{
		
		$permissao = verificaPermissao('ProdutoArtigo', 'listar');
		if ($permissao == 0) {
			echo mensagemAcessoNegado(session()->organizacoes);
			$this->LogsModel->inserirLog('Acesso indevido ao Módulo "ProdutoArtigo"', session()->codPessoa);
			exit();
		}
		

	    $data = [
                'controller'    	=> 'ProdutoArtigo',
                'title'     		=> 'Produto Desafio'				
			];
		echo view('tema/cabecalho');
		echo view('tema/menu_vertical');
		echo view('tema/menu_horizontal');
		return view('ProdutoArtigo', $data);
			
	}

	public function getAll()
	{
 		$response = array();		
		
	    $data['data'] = array();
 
		
		$codArtigo = $this->request->getPost('codArtigo');
		$result = $this->ProdutoArtigoModel->pegaTudo($codArtigo);
		$x=0;
		foreach ($result as $key => $value) {
							
			$ops = '<div class="btn-group">';
			$ops .= '	<button type="button" class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Remover"  onclick="removeProdutoArtigo('. $value->codProdutoArtigo .')"><i class="fa fa-trash"></i></button>';
			$ops .= '</div>';
			$x++;
			$data['data'][$key] = array(
				$x,
				$value->descricaoProduto,

				$ops,
			);
		} 

		return $this->response->setJSON($data);		
	}
	
	public function getOne()
	{
 		$response = array();
		
		$id = $this->request->getPost('codProdutoArtigo');
		
		if ($this->validation->check($id, 'required|numeric')) {
			
			$data = $this->ProdutoArtigoModel->pegaPorCodigo($id);
			
			return $this->response->setJSON($data);	
				
		} else {
			
			throw new \CodeIgniter\Exceptions\PageNotFoundException();

		}	
		
	}	
	
	public function add()
	{

        $response = array();

        $fields['codArtigo'] = $this->request->getPost('codArtigo');
        $fields['codProduto'] = $this->request->getPost('codProduto');


        $this->validation->setRules([
            'codArtigo' => ['label' => 'codArtigo', 'rules' => 'required|numeric|max_length[11]'],
            'codProduto' => ['label' => 'CodProduto', 'rules' => 'required|numeric|max_length[11]'],

        ]);

        if ($this->validation->run($fields) == FALSE) {

            $response['success'] = false;
            $response['messages'] = $this->validation->listErrors();
			
        } else {

            if ($this->ProdutoArtigoModel->insert($fields)) {
												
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
		
        $fields['codProdutoArtigo'] = $this->request->getPost('codProdutoArtigo');
        $fields['codArtigo'] = $this->request->getPost('codArtigo');
        $fields['codProduto'] = $this->request->getPost('codProduto');


        $this->validation->setRules([
            'codProdutoArtigo' => ['label' => 'codProdutoArtigo', 'rules' => 'required|numeric|max_length[11]'],
            'codArtigo' => ['label' => 'codArtigo', 'rules' => 'required|numeric|max_length[11]'],
            'codProduto' => ['label' => 'CodProduto', 'rules' => 'required|numeric|max_length[11]'],

        ]);

        if ($this->validation->run($fields) == FALSE) {

            $response['success'] = false;
            $response['messages'] = $this->validation->listErrors();
			
        } else {

            if ($this->ProdutoArtigoModel->update($fields['codProdutoArtigo'], $fields)) {
				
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
		
		$id = $this->request->getPost('codProdutoArtigo');
		
		if (!$this->validation->check($id, 'required|numeric')) {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
			
		} else {	
		
			if ($this->ProdutoArtigoModel->where('codProdutoArtigo', $id)->delete()) {
								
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