<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Services;

use App\Models\LogsModel;
use App\Models\PessoasModel;
use App\Models\OrganizacoesModel;

use App\Models\ArtigosDesafiosModel;
use App\Models\AbordagemDesafioModel;
use App\Models\ProdutoDesafioModel;
use App\Models\FatorDesafioModel;

class ArtigosDesafios extends BaseController
{

	protected $ArtigosDesafiosModel;
	protected $AbordagemDesafioModel;
	protected $ProdutoDesafioModel;
	protected $FatorDesafioModel;
	protected $pessoasModel;
	protected $OrganizacoesModel;
	protected $organizacao;
	protected $codOrganizacao;
	protected $validation;

	public function __construct()
	{

		helper('seguranca_helper');
		verificaSeguranca($this, session(), base_url());
		$this->FatorDesafioModel = new FatorDesafioModel();
		$this->AbordagemDesafioModel = new AbordagemDesafioModel();
		$this->ProdutoDesafioModel = new ProdutoDesafioModel();
		$this->ArtigosDesafiosModel = new ArtigosDesafiosModel();
		$this->OrganizacoesModel = new OrganizacoesModel();
		$this->LogsModel = new LogsModel(); // $this->LogsModel->inserirLog('descrição da ocorrencia',$codPessoa);
		$this->validation =  \Config\Services::validation();
		$this->codOrganizacao = session()->codOrganizacao;
		$this->Organizacao =  $this->OrganizacoesModel->pegaOrganizacao($this->codOrganizacao);
	}

	public function index()
	{

		$permissao = verificaPermissao('ArtigosDesafios', 'listar');
		if ($permissao == 0) {
			echo mensagemAcessoNegado(session()->organizacoes);
			$this->LogsModel->inserirLog('Acesso indevido ao Módulo "ArtigosDesafios"', session()->codPessoa);
			exit();
		}


		$data = [
			'controller'    	=> 'artigosDesafios',
			'title'     		=> 'Desafios dos Artigo'
		];
		echo view('tema/cabecalho');
		echo view('tema/menu_vertical');
		echo view('tema/menu_horizontal');
		return view('artigosDesafios', $data);
	}

	public function getAll()
	{
		$response = array();

		$data['data'] = array();


		$codArtigo = $this->request->getPost('codArtigo');

		$result = $this->ArtigosDesafiosModel->pegaTudo($codArtigo);


		$x = 0;
		foreach ($result as $key => $value) {
			$x++;
			$ops = '<div class="btn-group">';
			$ops .= '	<button type="button" class="btn btn-sm btn-info"  data-toggle="tooltip" data-placement="top" title="Editar"  onclick="editartigosDesafios(' . $value->codArtigoDesafio . ')"><i class="fa fa-edit"></i></button>';
			$ops .= '	<button type="button" class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="Remover"  onclick="removeartigosDesafios(' . $value->codArtigoDesafio . ')"><i class="fa fa-trash"></i></button>';
			$ops .= '</div>';

			$data['data'][$key] = array(
				$x,
				$value->descricao,
				$value->grupoDescricao,
				$ops,
			);
		}

		return $this->response->setJSON($data);
	}

	public function listaDropDownGrupoDesafios()
	{

		$result = $this->ArtigosDesafiosModel->listaDropDownGrupoDesafios();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}
	public function listaDropDownFatores()
	{

		$result = $this->ArtigosDesafiosModel->listaDropDownFatores();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}
	public function listaDropDownProdutos()
	{

		$result = $this->ArtigosDesafiosModel->listaDropDownProdutos();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}

	public function listaDropDownAbordagens()
	{

		$result = $this->ArtigosDesafiosModel->listaDropDownAbordagens();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}
	public function getOne()
	{
		$response = array();

		$id = $this->request->getPost('codArtigoDesafio');

		if ($this->validation->check($id, 'required|numeric')) {

			$data = $this->ArtigosDesafiosModel->pegaPorCodigo($id);

			return $this->response->setJSON($data);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}

	public function add()
	{

		$response = array();

		$fields['descricao'] = $this->request->getPost('descricao');
		$fields['codDesafio'] = $this->request->getPost('codDesafio');
		$fields['citacao'] = $this->request->getPost('citacao');
		$fields['solucaoProposta'] = $this->request->getPost('solucaoProposta');
		$fields['codArtigo'] = $this->request->getPost('codArtigo');
		$codFator = $this->request->getPost('codFator');
		$codAbordagem = $this->request->getPost('codAbordagem');
		$codProduto = $this->request->getPost('codProduto');


		$this->validation->setRules([
			'descricao' => ['label' => 'Descricao', 'rules' => 'required'],
			'codDesafio' => ['label' => 'Desafio', 'rules' => 'required|max_length[11]'],
			'codArtigo' => ['label' => 'CodArtigo', 'rules' => 'required|numeric|max_length[11]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($codArtigoDesafio = $this->ArtigosDesafiosModel->insert($fields)) {

				if ($codFator !== 0 and $codFator !== "") {

					$fieldsFator['codArtigoDesafio'] = $codArtigoDesafio;
					$fieldsFator['codFator'] = $codFator;
					$this->FatorDesafioModel->insert($fieldsFator);
				}
				if ($codAbordagem !== 0 and $codAbordagem !== "") {

					$fieldsAbordagem['codArtigoDesafio'] = $codArtigoDesafio;
					$fieldsAbordagem['codAbordagem'] = $codAbordagem;
					$this->AbordagemDesafioModel->insert($fieldsAbordagem);
				}
				
				if ($codProduto !== 0 and $codProduto !== "") {

					$fieldsProduto['codArtigoDesafio'] = $codArtigoDesafio;
					$fieldsProduto['codProduto'] = $codProduto;
					$this->ProdutoDesafioModel->insert($fieldsProduto);
				}
				$response['success'] = true;
				$response['messages'] = 'Informação inserida com sucesso';
			} else {

				$response['success'] = false;
				$response['messages'] = 'Erro na inserção!';
			}
		}

		return $this->response->setJSON($response);
	}

	public function novoDesafio()
	{
		$desafio = mb_strtoupper($this->request->getPost('desafio'), 'utf-8');

		if ($desafio !== NULL and $desafio !== "") {
			$codDesafio = $this->ArtigosDesafiosModel->addNovoDesafio($desafio);
			$response['success'] = true;
			$response['codDesafio'] = $codDesafio;
			$response['messages'] = 'Desafio Criado!';
			return $this->response->setJSON($response);
		} else {
			$response['success'] = false;
			$response['messages'] = 'Erro na inserção!';
			return $this->response->setJSON($response);
		}
	}

	public function novoFator()
	{
		$fator = $this->request->getPost('fator');

		if ($fator !== NULL and $fator !== "") {
			$codFator = $this->ArtigosDesafiosModel->addNovoFator($fator);
			$response['success'] = true;
			$response['codFator'] = $codFator;
			$response['messages'] = 'Fator Criado!';
			return $this->response->setJSON($response);
		} else {
			$response['success'] = false;
			$response['messages'] = 'Erro na inserção!';
			return $this->response->setJSON($response);
		}
	}

	public function novoProduto()
	{
		$produto = $this->request->getPost('produto');

		if ($produto !== NULL and $produto !== "") {
			$codProduto = $this->ArtigosDesafiosModel->addNovoProduto($produto);
			$response['success'] = true;
			$response['codProduto'] = $codProduto;
			$response['messages'] = 'Produto Criado!';
			return $this->response->setJSON($response);
		} else {
			$response['success'] = false;
			$response['messages'] = 'Erro na inserção!';
			return $this->response->setJSON($response);
		}
	}


	public function novaAbordagem()
	{
		$abordagem = $this->request->getPost('abordagem');

		if ($abordagem !== NULL and $abordagem !== "") {
			$codAbordagem = $this->ArtigosDesafiosModel->addNovoAbordagem($abordagem);
			$response['success'] = true;
			$response['codAbordagem'] = $codAbordagem;
			$response['messages'] = 'Abordagem Criada!';
			return $this->response->setJSON($response);
		} else {
			$response['success'] = false;
			$response['messages'] = 'Erro na inserção!';
			return $this->response->setJSON($response);
		}
	}


	public function edit()
	{

		$response = array();

		$fields['codArtigoDesafio'] = $this->request->getPost('codArtigoDesafio');
		$fields['descricao'] = $this->request->getPost('descricao');
		$fields['citacao'] = $this->request->getPost('citacao');
		$fields['solucaoProposta'] = $this->request->getPost('solucaoProposta');
		$fields['codDesafio'] = $this->request->getPost('codDesafio');


		$this->validation->setRules([
			'codArtigoDesafio' => ['label' => 'CodArtigoDesafio', 'rules' => 'required|numeric|max_length[11]'],
			'descricao' => ['label' => 'Descricao', 'rules' => 'required'],
			'codDesafio' => ['label' => 'Desafio', 'rules' => 'required|max_length[11]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($this->ArtigosDesafiosModel->update($fields['codArtigoDesafio'], $fields)) {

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

		$codArtigoDesafio = $this->request->getPost('codArtigoDesafio');

		if (!$this->validation->check($codArtigoDesafio, 'required|numeric')) {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		} else {

			if ($this->ArtigosDesafiosModel->where('codArtigoDesafio', $codArtigoDesafio)->delete()) {

				$this->ArtigosDesafiosModel->removerFilhos($codArtigoDesafio);

				$response['success'] = true;
				$response['messages'] = 'Deletado com sucesso';
			} else {

				$response['success'] = false;
				$response['messages'] = 'Erro na deleção!';
			}
		}

		return $this->response->setJSON($response);
	}	public function removerProdutoDesafio()
	{
		$response = array();

		$codProdutoDesafio = $this->request->getPost('codProdutoDesafio');

		if (!$this->validation->check($codProdutoDesafio, 'required|numeric')) {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		} else {

			if (
				$this->ArtigosDesafiosModel->removerProdutoDesafio($codProdutoDesafio)) {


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
