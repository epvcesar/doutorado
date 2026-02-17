<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Services;
use CodeIgniter\Files\File;

use App\Models\LogsModel;
use App\Models\PessoasModel;
use App\Models\OrganizacoesModel;
use App\Models\ArtigosDesafiosModel;
use App\Models\ArtigoColetasModel;
use App\Models\ArtigoQualidadeModel;
use App\Models\AbordagemArtigoModel;
use App\Models\ProdutoArtigoModel;

use App\Models\ArtigosModel;

class Artigos extends BaseController
{


	protected $helpers = ['form'];
	protected $ArtigosModel;
	protected $pessoasModel;
	protected $OrganizacoesModel;
	protected $ArtigosDesafiosModel;
	protected $ArtigoQualidadeModel;
	protected $organizacao;
	protected $codOrganizacao;
	protected $ArtigoColetasModel;
	protected $AbordagemArtigoModel;
	protected $ProdutoArtigoModel;
	protected $validation;

	public function __construct()
	{

		helper('seguranca_helper');
		verificaSeguranca($this, session(), base_url());
		$this->ArtigosModel = new ArtigosModel();
		$this->OrganizacoesModel = new OrganizacoesModel();
		$this->ArtigoColetasModel = new ArtigoColetasModel();
		$this->ArtigoQualidadeModel = new ArtigoQualidadeModel();
		$this->ArtigosDesafiosModel = new ArtigosDesafiosModel();
		$this->AbordagemArtigoModel = new AbordagemArtigoModel();
		$this->ProdutoArtigoModel = new ProdutoArtigoModel();
		$this->LogsModel = new LogsModel(); // $this->LogsModel->inserirLog('descrição da ocorrencia',$codPessoa);
		$this->validation =  \Config\Services::validation();
		$this->codOrganizacao = session()->codOrganizacao;
		$this->Organizacao =  $this->OrganizacoesModel->pegaOrganizacao($this->codOrganizacao);
	}

	public function index()
	{



		$data = [
			'controller'    	=> 'artigos',
			'title'     		=> 'Artigos'
		];
		echo view('tema/cabecalho');
		echo view('tema/menu_vertical');
		echo view('tema/menu_horizontal');
		return view('artigos', $data);
	}
	public function listaDropDownTiposColeta()
	{

		$result = $this->ArtigosModel->listaDropDownTiposColeta();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}
	public function listaDropDownPais()
	{

		$result = $this->ArtigosModel->listaDropDownPais();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}
	public function listaDropDownTipoEstudos()
	{

		$result = $this->ArtigosModel->listaDropDownTipoEstudos();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}

	public function listaDropDownAnalise()
	{

		$result = $this->ArtigosModel->listaDropDownAnalise();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}

	public function listaDropDownBases()
	{

		$result = $this->ArtigosModel->listaDropDownBases();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
	}
	public function listaDropDownTipoPesquisas()
	{

		$result = $this->ArtigosModel->listaDropDownTipoPesquisas();

		if ($result !== NULL) {


			return $this->response->setJSON($result);
		} else {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		}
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
	public function listaDetalhadaDesafios()
	{
		$response = array();

		$data['data'] = array();

		$html = "";

		$html .= "<table border=1>";

		$listaDesafios = $this->ArtigosModel->listaDesafios();
		$listaArtigosDesafios = $this->ArtigosModel->listaDetalhadaDesafios();
		foreach ($listaDesafios as $desafio) {

			$html .= "\subsubsection{" . $desafio->descricao . "}";

			$i = 0;
			$len = count($listaArtigosDesafios);
			foreach ($listaArtigosDesafios as $artigosDesafio) {


				if ($artigosDesafio->categoria == $desafio->descricao) {
					$sinal = ";";

					if ($i == 0) {
					} else if ($i == $len - 1) {

						$sinal = ".";
					}
					$i++;
					$html .=  ' \textbf{' . $artigosDesafio->desafio . '} \textit{' . $artigosDesafio->citacao . '} \cite{' . $artigosDesafio->identificador . '}' . $sinal;
				}
			}
		}

		$html .= "</table>";
		print $html;
	}

	public function listaDetalhadaFatores()
	{
		$response = array();

		$data['data'] = array();

		$html = "";


		$listaDesafios = $this->ArtigosModel->listaDesafios();
		$listaDetalhadaFatores = $this->ArtigosModel->listaDetalhadaFatores();
		foreach ($listaDesafios as $desafio) {

			$html .= " \\textbf{" . $desafio->descricao . "}";

			$contador = 0;
			foreach ($listaDetalhadaFatores as $artigosFatores) {
				if ($artigosFatores->descricao == $desafio->descricao) {
					$contador++;
					$html .=  ' (' . $contador . ') ' . $artigosFatores->descricaoFator . ";";
				}
			}
		}

		print $html;
	}
	public function getAll()
	{
		$response = array();

		$data['data'] = array();

		$result = $this->ArtigosModel->pegaTudo();


		foreach ($result as $key => $value) {
			$falta = '';
			if ($value->arquivo !== NULL) {
				$btnArtigo = '	<a class="dropdown-item" target="_blank" href="./arquivos/artigos/' . $value->arquivo . '">Artigo completo</a>';
			} else {
				$btnArtigo = '	<a style="color:red" class="dropdown-item">FALTA artigo completo</a>';

				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta artigo</i></div>';
			}

			if ($value->resumo !== NULL and $value->resumo !== "") {
				$btnResumo = '	<a class="dropdown-item" onclick="abrirResumo(' . $value->codArtigo . ')">Resumo</a>';
			} else {
				$btnResumo = '	<a style="color:red" class="dropdown-item">FALTA Resumo</a>';
				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta resumo</i></div>';
			}



			//VERIFICA SE TEM METODO DE COLETAS


			$metodoColetas = $this->ArtigoColetasModel->pegaTudo($value->codArtigo);

			if (empty($metodoColetas)) {
				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta metodo coletas</i></div>';
			}

			//VERIFICA SE TEM DESAFIOS


			$listaDesafios = $this->ArtigosDesafiosModel->pegaTudo($value->codArtigo);

			if (empty($listaDesafios)) {
				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta desafios</i></div>';
			}

			//VERIFICA SE AVALIADA A QUALIDAE


			$qualidade = $this->ArtigoQualidadeModel->verificaSeFaltaQualidade($value->codArtigo);



			if (!empty($qualidade)) {
				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta Qualidade</i></div>';
			}


			//VERIFICA SE AVALIADA ABORDAGEM

			$abordagens = $this->AbordagemArtigoModel->pegaTudo($value->codArtigo);



			if (empty($abordagens)) {
				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta Abordagem</i></div>';
			}

			//VERIFICA SE AVALIADA ABORDAGEM

			$produtos = $this->ProdutoArtigoModel->pegaTudo($value->codArtigo);



			if (empty($produtos)) {
				$falta .= '<div><i style="color:red" class="fas fa-check"> Falta Produto</i></div>';
			}



			$ops = '


			<div class="btn-group">
                    <button type="button" class="btn btn-default">Action</button>
                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" role="menu" style="">
                       <a class="dropdown-item" onclick="editartigos(' . $value->codArtigo . ')">Editar</a>
					' . $btnArtigo  . $btnResumo . '
                    </div>
                  </div>

				  

			';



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
				$value->titulo . $falta,
				$value->descricaoEstudo,
				$value->descricaoPesquisa,
				$listaProdutos,
				$value->ano,

				$ops,
			);
		}

		return $this->response->setJSON($data);
	}


	public function getAllColetas()
	{
		$response = array();

		$data['data'] = array();

		$codArtigo = $this->request->getPost('codArtigo');
		$result = $this->ArtigoColetasModel->pegaTudo($codArtigo);

		$x = 0;
		foreach ($result as $key => $value) {
			$x++;

			$ops = '<div class="btn-group">';
			$ops .= '	<button type="button" class="btn btn-sm btn-danger"  data-toggle="tooltip" data-placement="top" title="Remover"  onclick="removeArtigoColeta(' . $value->codArtigoColeta  . ')"><i class="fa fa-trash"></i></button>';
			$ops .= '</div>';

			$data['data'][$key] = array(
				$x,
				$value->descricao,
				$value->citacao,
				$ops,
			);
		}

		return $this->response->setJSON($data);
	}



	public function salvaQualidade()
	{
		$response = array();

		$data['data'] = array();

		$codArtigo = $this->request->getPost('codArtigo');
		$codQualidade = $this->request->getPost('codQualidade');
		$resposta = $this->request->getPost('resposta');

		//VERIFICA EXISTENCIA

		$field['codArtigo'] = $codArtigo;
		$field['codQualidade'] = $codQualidade;
		$field['resposta'] = $resposta;
		$dados = $this->ArtigoQualidadeModel->verificaExistencia($codArtigo, $codQualidade);
		if (empty($dados)) {

			//ADICIONA
			$this->ArtigoQualidadeModel->insert($field);

			$response['success'] = true;
			$response['messages'] = 'Informação inserida com sucesso';

			return $this->response->setJSON($response);
		} else {
			//ATUALIZA

			$this->ArtigoQualidadeModel->update($dados->codArtigoQualidade, $field);

			$response['success'] = true;
			$response['messages'] = 'Atualizado com sucesso';

			return $this->response->setJSON($response);
		}
	}

	public function getAllQualidade()
	{
		$response = array();

		$data['data'] = array();

		$codArtigo = $this->request->getPost('codArtigo');
		$result = $this->ArtigoQualidadeModel->pegaTudo($codArtigo);

		$x = 0;
		foreach ($result as $key => $value) {
			$x++;

			$sim = '';
			$nao = '';

			if ($value->resposta == "1") {
				$sim = "selected";
			}
			if ($value->resposta == "0") {
				$nao = "selected";
			}

			$ops = '
			<select id="qualidade' . $codArtigo . $value->codQualidade . '" name="qualidade" onchange="atualizaQualidade(' . $codArtigo . ',' . $value->codQualidade . ')">
			<option></option>			
			<option ' . $sim . ' value=1>Sim</option>
			<option ' . $nao . ' value=0>Não</option>
			</select>

			';

			$data['data'][$key] = array(
				$x,
				$value->pergunta,
				$ops,
			);
		}

		return $this->response->setJSON($data);
	}

	public function getOne()
	{
		$response = array();
		$data = array();

		$id = $this->request->getPost('codArtigo');

		if ($this->validation->check($id, 'required|numeric')) {

			$data['metadado'] = $this->ArtigosModel->pegaPorCodigo($id);

			$html = '';
			if ($data['metadado']->arquivo !== NULL) {
				$html = '	<a class="btn btn-success" target="_blank" href="./arquivos/artigos/' . $data['metadado']->arquivo . '">Abrir artigo</a>';
			} else {
				$html = '<div><i style="color:red" class="fas fa-check"> Falta artigo</i></div>';
			}
			$data['html'] = $html;
			$data['titulo'] = $data['metadado']->titulo;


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
		$fields['ano'] = $this->request->getPost('ano');
		$fields['identificador'] = $this->request->getPost('identificador');
		$fields['bibtex'] = $this->request->getPost('bibtex');
		$fields['resumo'] = $this->request->getPost('resumo');
		$fields['codTipoEstudo'] = $this->request->getPost('codTipoEstudo');
		$fields['codTipoEstudoSecundario'] = $this->request->getPost('codTipoEstudoSecundario');
		$fields['codTipoPesquisa'] = $this->request->getPost('codTipoPesquisa');
		$fields['codTipoAnalise'] = $this->request->getPost('codTipoAnalise');
		$fields['codBase'] = $this->request->getPost('codBase');
		$fields['resumo'] = $this->request->getPost('resumo');
		$fields['codPais'] = $this->request->getPost('codPais');


		$this->validation->setRules([
			'titulo' => ['label' => 'Título', 'rules' => 'permit_empty|max_length[300]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($codArtigo = $this->ArtigosModel->insert($fields)) {


				$response['success'] = true;
				$response['codArtigo'] = $codArtigo;
				$response['messages'] = 'Informação inserida com sucesso';
			} else {

				$response['success'] = false;
				$response['messages'] = 'Erro na inserção!';
			}
		}

		return $this->response->setJSON($response);
	}
	public function addTipoColeta()
	{

		$response = array();

		$fields['codArtigo'] = $this->request->getPost('codArtigo');
		$fields['codTipoColeta'] = $this->request->getPost('codTipoColeta');
		$fields['citacao'] = $this->request->getPost('citacao');


		$this->validation->setRules([
			'codArtigo' => ['label' => 'codArtigo', 'rules' => 'permit_empty|max_length[300]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($codArtigo = $this->ArtigoColetasModel->insert($fields)) {


				$response['success'] = true;
				$response['messages'] = 'Tipo de coleta inserida com sucesso';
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
		$fields['ano'] = $this->request->getPost('ano');
		$fields['identificador'] = $this->request->getPost('identificador');
		$fields['bibtex'] = $this->request->getPost('bibtex');
		$fields['resumo'] = $this->request->getPost('resumo');
		$fields['codTipoEstudo'] = $this->request->getPost('codTipoEstudo');
		$fields['codTipoEstudoSecundario'] = $this->request->getPost('codTipoEstudoSecundario');
		$fields['codTipoPesquisa'] = $this->request->getPost('codTipoPesquisa');
		$fields['codTipoAnalise'] = $this->request->getPost('codTipoAnalise');
		$fields['codBase'] = $this->request->getPost('codBase');
		$fields['resumo'] = $this->request->getPost('resumo');
		$fields['codPais'] = $this->request->getPost('codPais');


		$this->validation->setRules([
			'codArtigo' => ['label' => 'Código', 'rules' => 'required|numeric|max_length[11]'],
			'titulo' => ['label' => 'Título', 'rules' => 'permit_empty|max_length[300]'],

		]);

		if ($this->validation->run($fields) == FALSE) {

			$response['success'] = false;
			$response['messages'] = $this->validation->listErrors();
		} else {

			if ($this->ArtigosModel->update($fields['codArtigo'], $fields)) {

				$data['metadado'] = $this->ArtigosModel->pegaPorCodigo($fields['codArtigo']);

				$html = '';
				if ($data['metadado']->arquivo !== NULL) {
					$html = '	<a class="btn btn-success" target="_blank" href="./arquivos/artigos/' . $data['metadado']->arquivo . '">Abrir artigo</a>';
				} else {
					$html = '<div><i style="color:red" class="fas fa-check"> Falta artigo</i></div>';
				}
				$response['html'] = $html;
				$response['titulo'] = $data['metadado']->titulo;

				$response['success'] = true;
				$response['messages'] = 'Atualizado com sucesso';
			} else {

				$response['success'] = false;
				$response['messages'] = 'Erro na atualização!';
			}
		}

		return $this->response->setJSON($response);
	}



	public function envia_artigo()
	{


		$response = array();


		$validationRule = [
			'file' => [
				'label' => 'Artigo',
				'rules' => [
					'max_size[file,524200880]',
				],
				'errors' => [
					'max_size' => 'Arquivo muito grande',
				],
			],
		];
		if (!$this->validate($validationRule)) {

			$response['success'] = false;
			$response['messages'] = $this->validator->getError();
			return $this->response->setJSON($response);
		}

		$fields['codArtigo'] = $this->request->getPost('codArtigo');
		$fields['identificador'] = $this->request->getPost('identificador');


		if ($this->request->getFile('file') !== NULL) {

			$img = $this->request->getFile('file');
			$nomeArquivo = $fields['identificador'] . '.' . $img->getClientExtension();
			$img->move(WRITEPATH . '../arquivos/artigos/',  $nomeArquivo, true);

			$fields['arquivo'] = $nomeArquivo;
			$fields['dataAtualizacao'] = date('Y-m-d H:i');


			if ($fields['codArtigo'] !== NULL and $fields['codArtigo'] !== "") {
				if ($this->ArtigosModel->update($fields['codArtigo'], $fields)) {
				}
			}


			$response['success'] = true;
			$response['fundo'] = $nomeArquivo;
			$response['messages'] =  'Enviado com sucesso';
			return $this->response->setJSON($response);
		}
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
	public function removeArtigoColeta()
	{
		$response = array();

		$codArtigoColeta = $this->request->getPost('codArtigoColeta');

		if (!$this->validation->check($codArtigoColeta, 'required|numeric')) {

			throw new \CodeIgniter\Exceptions\PageNotFoundException();
		} else {

			if ($this->ArtigoColetasModel->where('codArtigoColeta', $codArtigoColeta)->delete()) {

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
