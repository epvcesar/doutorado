<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Services;

use App\Models\LogsModel;
use App\Models\PessoasModel;
use App\Models\OrganizacoesModel;
use App\Models\ArtigosDesafiosModel;

use App\Models\ArtigosModel;

class Artigos extends BaseController
{

	protected $ArtigosModel;
	protected $pessoasModel;
	protected $OrganizacoesModel;
	protected $ArtigosDesafiosModel;
	protected $organizacao;
	protected $codOrganizacao;
	protected $validation;

	public function __construct()
	{

		helper('seguranca_helper');
		verificaSeguranca($this, session(), base_url());
		$this->ArtigosModel = new ArtigosModel();
		$this->OrganizacoesModel = new OrganizacoesModel();
		$this->ArtigosDesafiosModel = new ArtigosDesafiosModel();
		$this->LogsModel = new LogsModel(); // $this->LogsModel->inserirLog('descrição da ocorrencia',$codPessoa);
		$this->validation =  \Config\Services::validation();
		$this->codOrganizacao = session()->codOrganizacao;
		$this->Organizacao =  $this->OrganizacoesModel->pegaOrganizacao($this->codOrganizacao);
	}

	public function index()
	{

		$permissao = verificaPermissao('Artigos', 'listar');
		if ($permissao == 0) {
			echo mensagemAcessoNegado(session()->organizacoes);
			$this->LogsModel->inserirLog('Acesso indevido ao Módulo "Artigos"', session()->codPessoa);
			exit();
		}


		$data = [
			'controller'    	=> 'artigos',
			'title'     		=> 'Artigos'
		];
		echo view('tema/cabecalho');
		echo view('tema/menu_vertical');
		echo view('tema/menu_horizontal');
		return view('artigos', $data);
	}

	public function listaArtigosDesafios()
	{
		$response = array();

		$data['data'] = array();

		$html = "";

		$html .= "<table border=1>";

		$listaDesafios = $this->ArtigosModel->listaDesafios();
		$listaArtigosDesafios = $this->ArtigosModel->listaArtigosDesafios();
		foreach ($listaDesafios as $desafio) {

			$html .= "<tr>";

			$html .= "<td>$desafio->descricao</td>";
			$html .= "<td>";
			foreach ($listaArtigosDesafios as $artigosDesafio) {
				if ($artigosDesafio->descricao == $desafio->descricao) {
					$html .= ' \cite{' . $artigosDesafio->identificador . '},';
				}
			}
			$html .= "</td>";

			$html .= "</tr>";
		}

		$html .= "</table>";
		print $html;
	}

	public function getAll()
	{
		$response = array();

		$data['data'] = array();

		$result = $this->ArtigosModel->pegaTudo();

		foreach ($result as $key => $value) {

			$ops = '<div class="btn-group">';
			$ops .= '	<button type="button" class="btn btn-sm btn-info"  data-toggle="tooltip" data-placement="top" title="Editar"  onclick="editartigos(' . $value->codArtigo . ')"><i class="fa fa-edit"></i></button>';
			$ops .= '</div>';



			$produtos = $this->ArtigosDesafiosModel->produtos($value->codArtigo);

			$listaProdutos = '';
			$x = 0;
			foreach ($produtos as $produto) {

				if ($x > 0) {

					$listaProdutos .= "," . $produto->descricao;
				} else {

					$listaProdutos .= $produto->descricao;
				}
				$x++;
			}



			$data['data'][$key] = array(
				$value->codArtigo,
				$value->titulo,
				$value->descricaoEstudo,
				$value->descricaoPesquisa,
				$listaProdutos,

				$ops,
			);
		}

		return $this->response->setJSON($data);
	}

	public function getOne()
	{
		$response = array();

		$id = $this->request->getPost('codArtigo');

		if ($this->validation->check($id, 'required|numeric')) {

			$data = $this->ArtigosModel->pegaPorCodigo($id);

			return $this->response->setJSON($data);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}

	public function add()
	{

		$response = array();

		$fields['codArtigo'] = $this->request->getPost('codArtigo');
		$fields['titulo'] = $this->request->getPost('titulo');
		$fields['codTipoEstudo'] = $this->request->getPost('codTipoEstudo');
		$fields['codTipoPesquisa'] = $this->request->getPost('codTipoPesquisa');


		$this->validation->setRules([
			'codArtigo' => ['label' => 'Código', 'rules' => 'required|numeric|max_length[11]'],
			'titulo' => ['label' => 'Título', 'rules' => 'permit_empty|max_length[150]'],
			'codTipoEstudo' => ['label' => 'Tipo Estudo', 'rules' => 'required|max_length[11]'],
			'codTipoPesquisa' => ['label' => 'Tipo Pesquisa', 'rules' => 'required|max_length[11]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($this->ArtigosModel->insert($fields)) {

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

		$fields['codArtigo'] = $this->request->getPost('codArtigo');
		$fields['titulo'] = $this->request->getPost('titulo');
		$fields['codTipoEstudo'] = $this->request->getPost('codTipoEstudo');
		$fields['codTipoPesquisa'] = $this->request->getPost('codTipoPesquisa');


		$this->validation->setRules([
			'codArtigo' => ['label' => 'Código', 'rules' => 'required|numeric|max_length[11]'],
			'titulo' => ['label' => 'Título', 'rules' => 'permit_empty|max_length[150]'],
			'codTipoEstudo' => ['label' => 'Tipo Estudo', 'rules' => 'required|max_length[11]'],
			'codTipoPesquisa' => ['label' => 'Tipo Pesquisa', 'rules' => 'required|max_length[11]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($this->ArtigosModel->update($fields['codArtigo'], $fields)) {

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

		$id = $this->request->getPost('codArtigo');

		if (!$this->validation->check($id, 'required|numeric')) {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		} else {

			if ($this->ArtigosModel->where('codArtigo', $id)->delete()) {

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
