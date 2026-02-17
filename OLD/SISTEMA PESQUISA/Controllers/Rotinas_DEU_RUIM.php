<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LogsModel;
use App\Models\OrganizacoesModel;
use App\Models\RotinasModel;
use App\Models\PessoasModel;
use App\Models\PacientesModel;
use App\Models\AgendamentosModel;
use App\Models\AtendimentosModel;
use App\Models\AtendimentoAnamneseModel;
use App\Models\AtendimentoDiagnosticoModel;
use App\Models\AtendimentosEvolucoesModel;
use App\Models\AtendimentosCondutasModel;
use App\Models\ItensFarmaciaModel;

class Rotinas extends BaseController
{
	protected $usuariosModel;
	protected $validation;

	public function __construct()
	{

		helper('seguranca_helper');
		verificaSeguranca($this, session(), base_url());
		$this->LogsModel = new LogsModel();

		$this->OrganizacoesModel = new OrganizacoesModel();
		$this->AgendamentosModel = new AgendamentosModel();
		$this->AtendimentosModel = new AtendimentosModel();
		$this->ItensFarmaciaModel = new ItensFarmaciaModel();
		$this->AtendimentosCondutasModel = new AtendimentosCondutasModel();
		$this->AtendimentoAnamneseModel = new AtendimentoAnamneseModel();
		$this->AtendimentoDiagnosticoModel = new AtendimentoDiagnosticoModel();
		$this->AtendimentosEvolucoesModel = new AtendimentosEvolucoesModel();
		$this->PessoasModel = new PessoasModel();
		$this->PacientesModel = new PacientesModel();
		$this->RotinasModel = new RotinasModel();
		$this->validation =  \Config\Services::validation();

		$permissao = verificaPermissao('Rotinas', 'listar');
		if ($permissao == 0) {
			echo mensagemAcessoNegado(session()->organizacoes);
			$this->LogsModel->inserirLog('Acesso indevido ao Módulo Rotinas', session()->codPessoa);
			exit();
		}
	}


	public function salvarReferenciaLookup()
	{
		ini_set('max_execution_time', '0'); //300 seconds = 5 minutes
		set_time_limit(0);
		$codPessoa = "";


		for ($x = 0; $x <= 1000; $x++) {
			$dados['codPessoa'] = 0;
			$codPessoa = $this->request->getPost('codPessoa' . $x);
			if ($codPessoa !== NULL and $codPessoa !== "") {
				$codPessoa = $this->request->getPost('codPessoa' . $x);

				$dados = array();
				$dados['codPessoa'] = $this->request->getPost('codPessoa' . $x);
				$this->PessoasModel->updateLookupPessoas($x, $dados);
			}
		}
		$response['success'] = true;
		$response['csrf_hash'] = csrf_hash();
		$response['messages'] = "Associação realizada com sucesso";
		return $this->response->setJSON($response);
	}

	public function importarAtendimentosAmbulatorios()
	{


		ini_set('max_execution_time', '0'); //300 seconds = 5 minutes
		set_time_limit(0);



		//ATENDIMENTOS POR ANAMNESE


		//CADASTRAR PRIMEIRO O ATENDIMENTO




		$importarAtendimentosAmbulatoriosPorAnamnese = $this->RotinasModel->importarAtendimentosAmbulatoriosPorAnamnese();

		foreach ($importarAtendimentosAmbulatoriosPorAnamnese as $atendimentoAnamese) {
			$codAtendimento = NULL;
			$fieldsAnamnese = array();
			$anamnese1 = array();
			//CADASTRAR PRIMEIRO O ATENDIMENTO


			$codPacienteLookup = codPacienteLookupPorProntuario($atendimentoAnamese->pron_id, $atendimentoAnamese->pron_nr);
			if ($codPacienteLookup > 0) {
			} else {
				$codPacienteLookup = NULL;
			}

			$codEspecialistaLookup = lookupEspecialista($atendimentoAnamese->resp);
			if ($codEspecialistaLookup > 0) {
			} else {
				$codEspecialistaLookup = NULL;
			}
			$codEspecialidadeLookup = lookupCodEspecialidade($atendimentoAnamese->clinica);
			if ($codEspecialidadeLookup > 0) {
			} else {
				$codEspecialidadeLookup = NULL;
			}
			
			$dataInicio = $atendimentoAnamese->data_lc;



			if ($codPacienteLookup !== NULL and $codEspecialistaLookup !== NULL and $codEspecialidadeLookup !== NULL and $dataInicio !== NULL) {

				$existeAtendimento = $this->AtendimentosModel->verificaExistenciaMigracao($codPacienteLookup, $codEspecialistaLookup, $codEspecialidadeLookup, $dataInicio);
			}


			$fieldsAnamnese['codOrganizacao'] = session()->codOrganizacao;
			$fieldsAnamnese['codPaciente'] = $codPacienteLookup;
			$fieldsAnamnese['codLocalAtendimento'] =  0;
			$fieldsAnamnese['legado'] =  1;
			$fieldsAnamnese['codEspecialista'] = $codEspecialistaLookup;
			$fieldsAnamnese['codEspecialidade'] = $codEspecialidadeLookup;
			$fieldsAnamnese['codStatus'] = 0; //Aguardando classificação
			$fieldsAnamnese['dataCriacao'] = $atendimentoAnamese->data_lc;
			$fieldsAnamnese['dataAtualizacao'] = $atendimentoAnamese->data_lc;
			$fieldsAnamnese['dataInicio'] = $dataInicio;
			$fieldsAnamnese['dataEncerramento'] = $atendimentoAnamese->data_lc;
			$fieldsAnamnese['codTipoAtendimento'] = 2; // Consulta Ambulatório
			$fieldsAnamnese['codAutor'] = lookupEspecialista($atendimentoAnamese->resp);



			if ($existeAtendimento == NULL and $codPacienteLookup !== NULL and $codEspecialistaLookup !== NULL and $codEspecialidadeLookup !== NULL and $dataInicio !== NULL) {
				//INSERT




				// ANAMNESE
				if ($fieldsAnamnese['codEspecialista'] !== NULL) {
					if ($codAtendimento = $this->AtendimentosModel->insert($fieldsAnamnese)) {



						//INSERIR ANAMNESE
						$anamnese1['codAtendimento'] = $codAtendimento;
						$anamnese1['codPaciente'] = $fieldsAnamnese['codPaciente'];
						$anamnese1['codEspecialidade'] = $fieldsAnamnese['codEspecialidade'];
						$anamnese1['codEspecialista'] = $fieldsAnamnese['codEspecialista'];
						$anamnese1['queixaPrincipal'] = $atendimentoAnamese->motivo;
						$anamnese1['hda'] = $atendimentoAnamese->motivo . ' ' . $atendimentoAnamese->hda;
						$anamnese1['hmp'] = $atendimentoAnamese->hmp;
						$anamnese1['historiaMedicamentos'] = $atendimentoAnamese->medicamentos;
						$anamnese1['historiaAlergias'] = $atendimentoAnamese->alergias;;
						$anamnese1['outrasInformacoes'] = $atendimentoAnamese->inicio;
						$anamnese1['chv'] = $atendimentoAnamese->chv;
						$anamnese1['parecer'] = $atendimentoAnamese->parecer;
						$anamnese1['outrasInformacoes'] = $atendimentoAnamese->outros;
						$anamnese1['codStatus'] = 1;
						$anamnese1['dataCriacao'] = $atendimentoAnamese->data_lc;
						$anamnese1['dataAtualizacao'] = $atendimentoAnamese->data_lc;

						if ($this->AtendimentoAnamneseModel->insert($anamnese1)) {
						}
					}
				}
			} else {
				//UPDATE

				//INSERIR ANAMNESE
				$anamneseUpdate['codPaciente'] = $fieldsAnamnese['codPaciente'];
				$anamneseUpdate['codEspecialidade'] = $fieldsAnamnese['codEspecialidade'];
				$anamneseUpdate['codEspecialista'] = $fieldsAnamnese['codEspecialista'];
				$anamneseUpdate['queixaPrincipal'] = $atendimentoAnamese->motivo;
				$anamneseUpdate['hda'] = $atendimentoAnamese->motivo . ' ' . $atendimentoAnamese->hda;
				$anamneseUpdate['hmp'] = $atendimentoAnamese->hmp;
				$anamneseUpdate['historiaMedicamentos'] = $atendimentoAnamese->medicamentos;
				$anamneseUpdate['historiaAlergias'] = $atendimentoAnamese->alergias;;
				$anamneseUpdate['outrasInformacoes'] = $atendimentoAnamese->inicio;
				$anamneseUpdate['chv'] = $atendimentoAnamese->chv;
				$anamneseUpdate['parecer'] = $atendimentoAnamese->parecer;
				$anamneseUpdate['outrasInformacoes'] = $atendimentoAnamese->outros;
				$anamneseUpdate['codStatus'] = 1;
				$anamneseUpdate['dataCriacao'] = $atendimentoAnamese->data_lc;
				$anamneseUpdate['dataAtualizacao'] = $atendimentoAnamese->data_lc;


				if ($this->AtendimentoAnamneseModel->update($existeAtendimento->codAtendimento, $anamneseUpdate)) {
				}
			}
		}



		//ATENDIMENTOS POR DOENÇAS



		$importarAtendimentosAmbulatoriosPorDoencas = $this->RotinasModel->importarAtendimentosAmbulatoriosPorDoencas();

		foreach ($importarAtendimentosAmbulatoriosPorDoencas as $atendimento) {
			$codAtendimento = NULL;
			$fields = array();
			$anamnese = array();
			$anamnese = array();
			$diagnostico = array();
			$evolucaoArray = array();
			$condutaArray = array();
			//CADASTRAR PRIMEIRO O ATENDIMENTO



			$codPacienteLookup = codPacienteLookupPorProntuario($atendimento->pron_id, $atendimento->pron_nr);
			if ($codPacienteLookup > 0) {
			} else {
				$codPacienteLookup = NULL;
			}
			$codEspecialistaLookup = lookupEspecialista($atendimento->resp);
			if ($codEspecialistaLookup > 0) {
			} else {
				$codEspecialistaLookup = NULL;
			}
			$codEspecialidadeLookup = lookupCodEspecialidade($atendimento->clinica);
			if ($codEspecialidadeLookup > 0) {
			} else {
				$codEspecialidadeLookup = NULL;
			}
			$dataInicio = $atendimento->data_lc;


			if ($codPacienteLookup !== NULL and $codEspecialistaLookup !== NULL and $codEspecialidadeLookup !== NULL and $dataInicio !== NULL) {

				$existeAtendimentoPorDoencas = $this->AtendimentosModel->verificaExistenciaMigracao($codPacienteLookup, $codEspecialistaLookup, $codEspecialidadeLookup, $dataInicio);
			}



			$fields['codOrganizacao'] = session()->codOrganizacao;
			$fields['codPaciente'] = $codPacienteLookup;
			$fields['codLocalAtendimento'] =  0;
			$fields['legado'] =  1;
			$fields['codEspecialista'] = $codEspecialistaLookup;
			$fields['codEspecialidade'] = $codEspecialidadeLookup;
			$fields['codStatus'] = 0; //Aguardando classificação
			$fields['dataCriacao'] = $atendimento->data_lc;
			$fields['dataAtualizacao'] = $atendimento->data_lc;
			$fields['dataInicio'] = $dataInicio;
			$fields['dataEncerramento'] = $atendimento->data_lc;
			$fields['codTipoAtendimento'] = 2; // Consulta Ambulatório
			$fields['codAutor'] = lookupEspecialista($atendimento->resp);


			if ($existeAtendimentoPorDoencas == NULL and $codPacienteLookup !== NULL and $codEspecialistaLookup !== NULL and $codEspecialidadeLookup !== NULL and $dataInicio !== NULL) {

				//INSERT


				// INSERE ATENDIMENTO
				if ($fields['codEspecialista'] !== NULL) {
					if ($codAtendimento = $this->AtendimentosModel->insert($fields)) {

						//INSERIR ANAMNESE
						$anamnese['codAtendimento'] = $codAtendimento;
						$anamnese['codPaciente'] = $fields['codPaciente'];
						$anamnese['codEspecialidade'] = $fields['codEspecialidade'];
						$anamnese['codEspecialista'] = $fields['codEspecialista'];
						$anamnese['queixaPrincipal'] = null;
						$anamnese['hda'] = $atendimento->lanc;
						$anamnese['hmp'] = $atendimento->cid;
						$anamnese['historiaMedicamentos'] = null;
						$anamnese['historiaAlergias'] = null;
						$anamnese['outrasInformacoes'] = $atendimento->inicio;
						$anamnese['chv'] = null;
						$anamnese['parecer'] = null;
						$anamnese['codStatus'] = 1;
						$anamnese['dataCriacao'] = $atendimento->data_lc;
						$anamnese['dataAtualizacao'] = $atendimento->data_lc;

						if ($this->AtendimentoAnamneseModel->insert($anamnese)) {
						}


						//DIAGNISTICO/CID
						if ($atendimento->cid !== NULL) {
							//INSERIR DIAGNISTICO
							$diagnostico['codAtendimento'] = $codAtendimento;
							$diagnostico['codCid'] = lookupCid10($atendimento->cid);
							$diagnostico['codAutor'] = $fields['codEspecialista'];
							$diagnostico['codTipoDiagnostico'] = 1;
							$diagnostico['dataCriacao'] = $atendimento->data_lc;


							$existeDiagnostico = $this->AtendimentosModel->verificaExistenciaDiagnostico($codAtendimento);

							if ($existeDiagnostico == NULL) {
								if ($this->AtendimentoDiagnosticoModel->insert($diagnostico)) {
								}
							}
						}



						//EVOLUÇÃO e CONDUTA

						if ($atendimento->pron_id !== NULL and $atendimento->pron_id !== ''  and $atendimento->pron_nr !== NULL  and $atendimento->pron_nr !== '' and $atendimento->id !== NULL and $atendimento->id !== '') {

							$evolucoes =  $this->RotinasModel->condutasApolo($atendimento->pron_id, $atendimento->pron_nr, $atendimento->id);

							if (!empty(($evolucoes))) {
								foreach ($evolucoes as $key => $evolucao) {
									if ($evolucao !== NULL) {

										$evolucaoArray['codAtendimento'] = $codAtendimento;
										$evolucaoArray['dataInicio'] = $evolucao->data_lc;
										$evolucaoArray['conteudoEvolucao'] = $evolucao->registro . '' . $evolucao->examefis; //registro e examefis = onde??
										$evolucaoArray['codStatus'] = 1;
										$evolucaoArray['codAutor'] = $fields['codEspecialista'];
										$evolucaoArray['dataEncerramento'] = $evolucao->data_lc;
										$evolucaoArray['dataCriacao'] = $evolucao->data_lc;
										$evolucaoArray['dataAtualizacao'] = $evolucao->data_lc;

										//INSERIR EVOLUÇÃO

										if (strlen($evolucao->registro . '' . $evolucao->examefis) > 2) {



											$existeEvolucao = $this->AtendimentosModel->verificaExistenciaEvolucao($fields['codPaciente'], $fields['codEspecialista'], $evolucao->data_lc);

											if ($existeEvolucao == NULL) {
												if ($this->AtendimentosEvolucoesModel->insert($evolucaoArray)) {
												}
											}
										}

										//INSERIR CONDUTA

										$condutaArray['codAtendimento'] = $codAtendimento;
										$condutaArray['dataInicio'] = $evolucao->data_lc;
										$condutaArray['conteudoConduta'] = $evolucao->conduta; //registro e examefis = onde??
										$condutaArray['codStatus'] = 1;
										$condutaArray['codAutor'] = $fields['codEspecialista'];
										$condutaArray['dataEncerramento'] = $evolucao->data_lc;
										$condutaArray['dataCriacao'] = $evolucao->data_lc;
										$condutaArray['dataAtualizacao'] = $evolucao->data_lc;

										if ($evolucao->conduta !== NULL and $evolucao->conduta !== '') {


											$existeConduta = $this->AtendimentosModel->verificaExistenciaConduta($fields['codPaciente'], $fields['codEspecialista'], $evolucao->data_lc);

											if ($existeConduta == NULL) {
												if ($this->AtendimentosCondutasModel->insert($condutaArray)) {
												}
											}
										}
									}
								}
							}
						}
					}
				} else {
					continue;
				}
			} else {
				//UPDATE



				//UPDATE ANAMNESE
				$anamneseUpdate2['codPaciente'] = $fields['codPaciente'];
				$anamneseUpdate2['codEspecialidade'] = $fields['codEspecialidade'];
				$anamneseUpdate2['codEspecialista'] = $fields['codEspecialista'];
				$anamneseUpdate2['queixaPrincipal'] = null;
				$anamneseUpdate2['hda'] = $atendimento->lanc;
				$anamneseUpdate2['hmp'] = $atendimento->cid;
				$anamneseUpdate2['historiaMedicamentos'] = null;
				$anamneseUpdate2['historiaAlergias'] = null;
				$anamneseUpdate2['outrasInformacoes'] = $atendimento->inicio;
				$anamneseUpdate2['chv'] = null;
				$anamneseUpdate2['parecer'] = null;
				$anamneseUpdate2['codStatus'] = 1;
				$anamneseUpdate2['dataCriacao'] = $atendimento->data_lc;
				$anamneseUpdate2['dataAtualizacao'] = $atendimento->data_lc;

				if ($this->AtendimentoAnamneseModel->update($existeAtendimentoPorDoencas->codAtendimento, $anamneseUpdate2)) {
				}



				// UPDATEDIAGNISTICO/CID
				if ($atendimento->cid !== NULL) {

					//VERIFICA SE JA FOI LENÇADO O DIAGNÓSTICO
					$existeDiagnostico = $this->AtendimentosModel->verificaExistenciaDiagnostico($existeAtendimentoPorDoencas->codAtendimento);

					if ($existeDiagnostico == NULL) {
						//INSERIR DIAGNISTICO
						$diagnostico['codAtendimento'] = $existeAtendimentoPorDoencas->codAtendimento;
						$diagnostico['codCid'] = lookupCid10($atendimento->cid);
						$diagnostico['codAutor'] = $fields['codEspecialista'];
						$diagnostico['codTipoDiagnostico'] = 1;
						$diagnostico['dataCriacao'] = $atendimento->data_lc;

						if ($this->AtendimentoDiagnosticoModel->insert($diagnostico)) {
						}
					} else {
						//UPDATE DIAGNISTICO = NÃO FAZ NADA
					}
				}




				//EVOLUÇÃO e CONDUTA

				if ($atendimento->pron_id !== NULL and $atendimento->pron_id !== ''  and $atendimento->pron_nr !== NULL  and $atendimento->pron_nr !== '' and $atendimento->id !== NULL and $atendimento->id !== '') {

					$evolucoes =  $this->RotinasModel->condutasApolo($atendimento->pron_id, $atendimento->pron_nr, $atendimento->id);

					if (!empty(($evolucoes))) {
						foreach ($evolucoes as $key => $evolucao) {
							if ($evolucao !== NULL) {

								$evolucaoArray['codAtendimento'] = $codAtendimento;
								$evolucaoArray['dataInicio'] = $evolucao->data_lc;
								$evolucaoArray['conteudoEvolucao'] = $evolucao->registro . '' . $evolucao->examefis; //registro e examefis = onde??
								$evolucaoArray['codStatus'] = 1;
								$evolucaoArray['codAutor'] = $fields['codEspecialista'];
								$evolucaoArray['dataEncerramento'] = $evolucao->data_lc;
								$evolucaoArray['dataCriacao'] = $evolucao->data_lc;
								$evolucaoArray['dataAtualizacao'] = $evolucao->data_lc;

								//INSERIR EVOLUÇÃO

								if (strlen($evolucao->registro . '' . $evolucao->examefis) > 2) {



									$existeEvolucao = $this->AtendimentosModel->verificaExistenciaEvolucao($fields['codPaciente'], $fields['codEspecialista'], $evolucao->data_lc);

									if ($existeEvolucao == NULL) {
										if ($this->AtendimentosEvolucoesModel->insert($evolucaoArray)) {
										}
									} else {

										if ($this->AtendimentosEvolucoesModel->update($existeEvolucao->codAtendimentoEvolucao, $evolucaoArray)) {
										}
									}
								}

								//INSERIR CONDUTA

								$condutaArray['codAtendimento'] = $codAtendimento;
								$condutaArray['dataInicio'] = $evolucao->data_lc;
								$condutaArray['conteudoConduta'] = $evolucao->conduta; //registro e examefis = onde??
								$condutaArray['codStatus'] = 1;
								$condutaArray['codAutor'] = $fields['codEspecialista'];
								$condutaArray['dataEncerramento'] = $evolucao->data_lc;
								$condutaArray['dataCriacao'] = $evolucao->data_lc;
								$condutaArray['dataAtualizacao'] = $evolucao->data_lc;

								if ($evolucao->conduta !== NULL and $evolucao->conduta !== '') {


									$existeConduta = $this->AtendimentosModel->verificaExistenciaConduta($fields['codPaciente'], $fields['codEspecialista'], $evolucao->data_lc);

									if ($existeConduta == NULL) {
										if ($this->AtendimentosCondutasModel->insert($condutaArray)) {
										}
									} else {

										if ($this->AtendimentosCondutasModel->update($existeConduta->codAtendimentoConduta, $condutaArray)) {
										}
									}
								}
							}
						}
					}
				}
			}
		}



		$response['success'] = true;
		$response['csrf_hash'] = csrf_hash();
		$response['messages'] = 'Atendimentos cadastrados com suceso';
		return $this->response->setJSON($response);
	}

	public function importarItensHospitalares()
	{
		ini_set('max_execution_time', '0'); //300 seconds = 5 minutes
		set_time_limit(0);
		$itensHospitalares = $this->RotinasModel->importarItensHospitalares();


		foreach ($itensHospitalares as $itemHospitalar) {

			$data = array();
			$data['codOrganizacao'] = session()->codOrganizacao;
			$data['codAutor'] = session()->codPessoa;
			$data['nee'] = $itemHospitalar->nee;
			$data['descricaoItem'] = mb_strtoupper($itemHospitalar->descr, "utf-8");
			$data['valor'] =  $itemHospitalar->VALOR;
			$data['saldo'] = $itemHospitalar->disp;
			$data['observacao'] = $itemHospitalar->obs;
			$data['sire'] = $itemHospitalar->sire;
			$data['codCategoria'] = lookupCaegoriaItemFarmacia($itemHospitalar->conta);
			$data['ean'] = $itemHospitalar->ean;
			$data['nme'] = $itemHospitalar->nme;
			$data['pp'] = 0;
			$data['dataAtualizacao'] = date('Y-m-d H:i');
			$data['dataValidade'] = dataValidade($itemHospitalar->obs);
			$data['imagemItem'] = null;



			if ($itemHospitalar->nee !== NULL and $itemHospitalar->nee !== ""  and $itemHospitalar->nee !== " ") {
				$verificaExistenciaItem = $this->ItensFarmaciaModel->pegaPorDescricao($itemHospitalar->nee);
				if ($verificaExistenciaItem !== NULL) {
					$this->ItensFarmaciaModel->update($verificaExistenciaItem->codItem, $data);
				} else {
					$this->ItensFarmaciaModel->insert($data);
				}
			}
		}



		$response['success'] = true;
		$response['csrf_hash'] = csrf_hash();
		$response['messages'] = 'Itens da famácia importads com sucesso';
		return $this->response->setJSON($response);
	}

	public function importarAgendas()
	{
		ini_set('max_execution_time', '0'); //300 seconds = 5 minutes
		set_time_limit(0);
		$agendas = $this->PessoasModel->agendasApolo();


		foreach ($agendas as $agenda) {

			$data = array();

			$data['codConfig'] = 0;
			$data['codOrganizacao'] = 1;
			$data['codEspecialista'] = lookupEspecialista($agenda->prec_cp);
			$data['codEspecialidade'] = lookupCodEspecialidade($agenda->nome_esp);
			$data['dataCriacao'] = $agenda->data_lc;
			$data['dataAtualizacao'] = $agenda->data_lc;
			$data['dataInicio'] = $agenda->gdh;
			$data['dataEncerramento'] = $agenda->gdh;
			$data['codAutor'] = session()->codPessoa;
			$data['protocolo'] = $agenda->obs;
			$data['ordemAtendimento'] = 0;
			$data['chegou'] = 0;
			$data['confirmou'] = 0;
			$data['horaChegada'] = null;



			//VERIFICA SE AGENDA JÁ EXITE



			if ($agenda->pron_id !== NULL and $agenda->pron_id !== "") {
				$paciente = $this->PacientesModel->pegaPacientePorCodProntuario($agenda->pron_id,  $agenda->pron_nr);

				$data['codPaciente'] = $paciente->codPaciente;
				$data['codStatus'] = 1;
			} else {
				$data['codPaciente'] = 0;
				$data['codStatus'] = 0;
			}

			if ($agenda->gdh < date('Y-m-d') and $data['codPaciente'] == 0) {
				//é agendamento passsado sem ter sido mardado. não tem serventia. não faz nada
			} else {




				if (lookupCodEspecialidade($agenda->nome_esp) !== NULL and lookupEspecialista($agenda->prec_cp) !== NULL and $agenda->gdh !== NULL and lookupCodEspecialidade($agenda->nome_esp) !== "" and lookupEspecialista($agenda->prec_cp) !== "" and $agenda->gdh !== "") {
					$verificaExistenciaAgendamento = $this->AgendamentosModel->verificaExistenciaAgendamento(lookupCodEspecialidade($agenda->nome_esp), lookupEspecialista($agenda->prec_cp), $agenda->gdh);

					if ($verificaExistenciaAgendamento !== NULL) {
						$this->AgendamentosModel->update($verificaExistenciaAgendamento->codAgendamento, $data);
					} else {
						$this->AgendamentosModel->insert($data);
					}
				}
			}
		}



		$response['success'] = true;
		$response['csrf_hash'] = csrf_hash();
		$response['messages'] = 'Agendas importadas com sucesso';
		return $this->response->setJSON($response);
	}

	public function lookupEspecialistasApolo()
	{
		$usuarios = $this->PessoasModel->usuariosAgendaApolo();
		$pessoasLocal = $this->PessoasModel->pegaTudo();
		$pessoasLookup = $this->PessoasModel->pessoasLookup();

		$arrayPrecsLookup = array();
		foreach ($pessoasLookup as $pessoaLookup) {
			array_push($arrayPrecsLookup, $pessoaLookup->prec);
		}

		$arrayPrecs = array();
		foreach ($pessoasLocal as $pessoa) {
			array_push($arrayPrecs, $pessoa->codBen);
		}



		foreach ($usuarios as $usuario) {
			$data = array();
			if (in_array($usuario->prec_cp, $arrayPrecs)) {
				//confere se nome pessoa pertence

				$nome = explode(" ", $usuario->nome);

				$nome = $nome[count($nome) - 1];

				$pessoa = $this->PessoasModel->pegaPorCodBen($usuario->prec_cp);
				if ($pessoa !== NULL) {


					$data['codPessoa'] = $pessoa->codPessoa;
					$data['conta'] = $pessoa->conta;
					$data['prec'] = $pessoa->codBen;
					if (!in_array($pessoa->codBen, $arrayPrecsLookup)) {
						$this->PessoasModel->insereLookupPessoas($data);
					}
				}
			} else {
				$dataApolo = array();
				$dataApolo['codPessoa'] = 0;
				$dataApolo['conta'] = $usuario->nome . " (" . $usuario->nome_esp . ")";
				$dataApolo['prec'] = $usuario->prec_cp;
				if (!in_array($usuario->prec_cp, $arrayPrecsLookup)) {
					$this->PessoasModel->insereLookupPessoas($dataApolo);
				}
			}
		}

		$pessoasLookup = $this->PessoasModel->pessoasLookup();

		$form = "";
		foreach ($pessoasLookup  as $lookup) {
			if ($lookup->codPessoa == 0) {
				$form .= '
				
				<div class="row">
				<input type="hidden" id="codLookup" name="codLookup" value="' . $lookup->codLookup . '" class="form-control" >

					<div  class="col-md-4">
					' . $lookup->conta . '
					</div>
					<div class="col-md-4">
					<div class="form-group text-left">
							<select style="width:300px" id="pessoa' . trim($lookup->codLookup) . '" name="codPessoa' . trim($lookup->codLookup) . '" class="pessoasLocal">
							<option value="0"></option>
						</select>

					</div>
				</div>			
				
				
				</div>
				
				';
			}
		}

		$response['success'] = true;
		$response['csrf_hash'] = csrf_hash();
		$response['form'] = $form;
		return $this->response->setJSON($response);
	}



	public function diferencaEsquema()
	{

		$response = array();



		$tabelasProducao = $this->RotinasModel->tabelasProducao();
		$tabelasDesenvolvimento = $this->RotinasModel->tabelasDesenvolvimento();


		$arrayTabelasProducao = array();
		foreach ($tabelasProducao as $tabelaProducao) {
			array_push($arrayTabelasProducao, $tabelaProducao->TABLE_NAME);
		}

		$arrayTabelasDesenvolvimento = array();
		foreach ($tabelasDesenvolvimento as $tabelaDesenvolvimento) {
			array_push($arrayTabelasDesenvolvimento, $tabelaDesenvolvimento->TABLE_NAME);
		}



		$texto = "";
		$texto .= "Tabelas Novas<br>";







		$texto .= "<hr>";
		$texto .= "NOVAS TABELAS";
		$texto .= '<br>';

		foreach ($arrayTabelasDesenvolvimento as $tabelaDesenvolvimento) {

			if (!in_array($tabelaDesenvolvimento, $arrayTabelasProducao)) {
				$texto .= $tabelaDesenvolvimento . "<br>";
			}
		}




		$texto .= "<hr>";
		$texto .= "ATRIBUTOS NOVOS";
		$texto .= '<br>';




		foreach ($tabelasDesenvolvimento as $tabelaDesenvolvimento) {

			if (in_array($tabelaDesenvolvimento->TABLE_NAME, $arrayTabelasProducao)) {


				$atributosTabelasDev = $this->RotinasModel->atributosDesenvolvimento($tabelaDesenvolvimento->TABLE_NAME);


				foreach ($atributosTabelasDev as $atributosTabelaDev) {

					$atributosAmbDev = $atributosTabelaDev->TABLE_NAME;
					$atributosAmbDev .= $atributosTabelaDev->COLUMN_NAME;
					$atributosAmbDev .= $atributosTabelaDev->IS_NULLABLE;
					$atributosAmbDev .= $atributosTabelaDev->DATA_TYPE;

					$atributosTabelasProd = $this->RotinasModel->atributosProducaoPorTabela($atributosTabelaDev->TABLE_NAME, $atributosTabelaDev->COLUMN_NAME);

					foreach ($atributosTabelasProd as $atributosTabelaProd) {
						$atributosAmbProd = $atributosTabelaProd->TABLE_NAME;
						$atributosAmbProd .= $atributosTabelaProd->COLUMN_NAME;
						$atributosAmbProd .= $atributosTabelaProd->IS_NULLABLE;
						$atributosAmbProd .= $atributosTabelaProd->DATA_TYPE;
					}

					if ($atributosTabelaDev->COLUMN_DEFAULT == NULL) {
						$default = "";
					} else {
						$default = " DEFAULT " . $atributosTabelaDev->COLUMN_DEFAULT;
					}

					if ($atributosTabelaDev->IS_NULLABLE == 'YES') {
						$nulo = "NULL";
					} else {
						$nulo = "NOT NULL";
					}


					if ($atributosTabelasProd == NULL) {
						$texto .= "ALTER TABLE " . $tabelaDesenvolvimento->TABLE_NAME . " ADD " . $atributosTabelaDev->COLUMN_NAME . " " . $atributosTabelaDev->COLUMN_TYPE . " " . $nulo . " " . $default . ";" . "<br>";
					} else {
					}
				}
			}
		}





		$texto .= "<hr>";
		$texto .= "ATRIBUTOS ALTERADOS";
		$texto .= '<br>';




		foreach ($tabelasDesenvolvimento as $tabelaDesenvolvimento) {

			if (in_array($tabelaDesenvolvimento->TABLE_NAME, $arrayTabelasProducao)) {


				$atributosTabelasDev = $this->RotinasModel->atributosDesenvolvimento($tabelaDesenvolvimento->TABLE_NAME);


				foreach ($atributosTabelasDev as $atributosTabelaDev) {

					$atributosAmbDev = $atributosTabelaDev->TABLE_NAME;
					$atributosAmbDev .= $atributosTabelaDev->COLUMN_NAME;
					$atributosAmbDev .= $atributosTabelaDev->IS_NULLABLE;
					$atributosAmbDev .= $atributosTabelaDev->DATA_TYPE;

					$atributosTabelasProd = $this->RotinasModel->atributosProducaoPorTabela($atributosTabelaDev->TABLE_NAME, $atributosTabelaDev->COLUMN_NAME);

					foreach ($atributosTabelasProd as $atributosTabelaProd) {
						$atributosAmbProd = $atributosTabelaProd->TABLE_NAME;
						$atributosAmbProd .= $atributosTabelaProd->COLUMN_NAME;
						$atributosAmbProd .= $atributosTabelaProd->IS_NULLABLE;
						$atributosAmbProd .= $atributosTabelaProd->DATA_TYPE;
					}

					if ($atributosTabelaDev->COLUMN_DEFAULT == NULL) {
						$default = "";
					} else {
						$default = " DEFAULT " . $atributosTabelaDev->COLUMN_DEFAULT;
					}

					if ($atributosTabelaDev->IS_NULLABLE == 'YES') {
						$nulo = "NULL";
					} else {
						$nulo = "NOT NULL";
					}


					if ($atributosTabelasProd == NULL) {
					} else {

						if ($atributosAmbProd !== $atributosAmbDev) {
							$texto .= "ALTER TABLE " . $tabelaDesenvolvimento->TABLE_NAME . "  CHANGE " . $atributosTabelaDev->COLUMN_NAME . " " . $atributosTabelaDev->COLUMN_NAME . " " . $atributosTabelaDev->COLUMN_TYPE . " " . $nulo . $default . ";" . "<br>";
						}
					}
				}
			}
		}





		$texto .= "<hr>";
		$texto .= "TABELAS REMOVIDAS";
		$texto .= "***** ATENÇÃO ****";
		$texto .= "CONFIRA E SÓ RODE EM PRODUÇÃO";
		$texto .= '<br>';

		foreach ($arrayTabelasProducao as $tabelaProducao) {

			if (!in_array($tabelaProducao, $arrayTabelasDesenvolvimento)) {
				$texto .= $tabelaProducao . "<br>";
			}
		}



		$texto .= "<hr>";
		$texto .= "ATRIBUTOS REMOVIDOS";
		$texto .= "***** ATENÇÃO ****";
		$texto .= "CONFIRA E SÓ RODE EM PRODUÇÃO";
		$texto .= '<br>';




		foreach ($tabelasProducao as $tabelaProducao) {


			$atributosTabelasProd = $this->RotinasModel->atributosProducao($tabelaProducao->TABLE_NAME);


			foreach ($atributosTabelasProd as $atributosTabelaProd) {

				$atributosAmbProd = $atributosTabelaProd->TABLE_NAME;
				$atributosAmbProd .= $atributosTabelaProd->COLUMN_NAME;
				$atributosAmbProd .= $atributosTabelaProd->IS_NULLABLE;
				$atributosAmbProd .= $atributosTabelaProd->DATA_TYPE;

				$atributosTabelasDev = $this->RotinasModel->atributosDesenvolvimentoPorTabela($atributosTabelaProd->TABLE_NAME, $atributosTabelaProd->COLUMN_NAME);

				if (empty($atributosTabelasDev)) {
					$texto .= 'ALTER TABLE ' . $tabelaProducao->TABLE_NAME . ' DROP COLUMN ' . $atributosTabelaProd->COLUMN_NAME .	  "</br>";
				}
			}
		}



		$response['success'] = true;
		$response['csrf_hash'] = csrf_hash();
		$response['alteracoes'] = $texto;
		return $this->response->setJSON($response);
	}


	public function index()
	{


		$data['organizacao'] = $this->OrganizacoesModel->select('codOrganizacao,descricao')->findAll();
		helper('form');
		echo view('tema/cabecalho');
		echo view('tema/menu_vertical');
		echo view('tema/menu_horizontal');
		return view('rotinas', $data);
	}
}
