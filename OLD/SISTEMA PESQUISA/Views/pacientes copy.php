<?php
//É NECESSÁRIO EM TODAS AS VIEWS

$codOrganizacao = session()->codOrganizacao;


if (session()->mensagem_sucesso !== NULL) {
	alerta(session()->mensagem_sucesso, 'success');
}
if (session()->mensagem_erro !== NULL) {
	alerta(session()->mensagem_erro, 'error');
}
if (session()->mensagem_informacao !== NULL) {
	alerta(session()->mensagem_informacao, 'info');
}
if (session()->mensagem_alerta !== NULL) {
	alerta(session()->mensagem_alerta, 'warning');
}

$verMeusPacientes = $_GET['meusPacientes'];

if (!empty(session()->filtroEspecialidade)) {

	if (session()->filtroEspecialidade["codEspecialista"] !== NULL) {
		$codEspecialista = session()->filtroEspecialidade["codEspecialista"];
	} else {
		$codEspecialista = null;
	}
	$codEspecialidade = session()->filtroEspecialidade["codEspecialidade"];
} else {
	$codEspecialidade = NULL;
	$codEspecialista = NULL;
}

if (session()->filtroEspecialidade["dataInicio"] !== NULL) {
	$dataInicio = session()->filtroEspecialidade["dataInicio"];
} else {
	$dataInicio = date('Y-m-d H:i');
}

if (session()->filtroEspecialidade["dataEncerramento"] !== NULL) {
	$dataEncerramento = session()->filtroEspecialidade["dataEncerramento"];
} else {
	$dataEncerramento = date('Y-m-d H:i');;
}




?>
<!-- Main content -->

<link rel="stylesheet" href="<?php echo base_url() ?>/assets/adminlte/plugins/summernote/summernote-bs4.min.css">

<style>
	.modal {
		overflow: auto !important;
	}

	#minhaFoto {
		width: 160px;
		height: 125px;
		border: 1px solid black;
	}

	#fotoPerfilCadastro {
		width: 160px;
		height: 125px;
		border: 1px solid black;
	}

	.select2-container {
		z-index: 100000;
	}


	.swal2-container {
		z-index: 9999999;
	}
</style>

<div style="visibility:hidden" id="setEstilo"></div>

<section class="content">
	<div class="row">
		<div class="col-12">
			<div class="card">
				<div class="card-header">
					<div class="row">
						<div class="col-sm-8 mt-2">
							<h3 style="font-size:30px;font-weight: bold;" class="card-title">PACIENTES</h3>
						</div>
						<div class="col-sm-12">
							<div style="margin-top:10px" class="row">
								<div class="col-md-4">
									<div class="form-group">
										<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="agendadosAmbulatorio()" title="Adicionar">
											<div><i class="fa fa-calendar-check fa-3x" aria-hidden="true"></i></div>
											<div>Agendados Consultas</div>
										</button>
									</div>
								</div>

								<div class="col-md-4">
									<div class="form-group">
										<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="agendadosExames()" title="Adicionar">
											<div><i class="fa fa-calendar-check fa-3x" aria-hidden="true"></i></div>
											<div>Agendados Exames</div>
										</button>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="listaInternados()" title="Adicionar">
											<div><i class="fa fa-bed fa-3x" aria-hidden="true"></i></div>
											<div>Internados</div>
										</button>
									</div>
								</div>
							</div>

							<div style="margin-top:10px" class="row">
								<div class="col-md-4">
									<div class="form-group">
										<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-danger btn-lg" onclick="listaUrgenciaEmergencia()" title="Adicionar">
											<div><i class="fa fa-briefcase-medical fa-3x" aria-hidden="true"></i></div>
											<div>Urgência/Emergência</div>
										</button>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="listarTodosPacientes()" title="Adicionar">
											<div><i class="fa fa-users fa-3x" aria-hidden="true"></i></div>
											<div>Todos os Pacientes</div>
										</button>
									</div>
								</div>
							</div>


						</div>
					</div>
				</div>
				<!-- /.card-header -->
				<div class="card-body">



				</div>
				<!-- /.card-body -->
			</div>
			<!-- /.card -->
		</div>
		<!-- /.col -->
	</div>
	<!-- /.row -->
</section>

<div id="addMedicamentosContinuoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="info-header-modalLabel">Medicamento Continuo</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<form id="addMedicamentosContinuoForm" class="pl-3 pr-3">
						<input type="hidden" id="<?php echo csrf_token() ?>addMedicamentosContinuoModal" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

						<input type="hidden" id="codPacienteMedicamentosContinuoAdd" name="codPaciente">


						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="codMedicamentoAdd"> Tipo Alergênicos: <span class="text-danger">*</span> </label>
									<select id="codMedicamentoAdd" name="codMedicamento" class="custom-select" required>
										<option value=""></option>
									</select>
								</div>
							</div>

						</div>

						<div class="row">
							<div>
								<button type="button" class="btn btn-primary" onclick="addMedicamentoContinuo()" title="Adicionar Medicamento Continuo">Adicionar</button>
							</div>
						</div>
					</form>

				</div>
			</div>
		</div>
	</div>

</div>


<div id="addAlergiasModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Alergia</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<form id="addAlergiasForm" class="pl-3 pr-3">
						<input type="hidden" id="<?php echo csrf_token() ?>addAlergiasModal" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

						<input type="hidden" id="codPacienteAlergiaAdd" name="codPaciente">


						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="codTipoAlergenico"> Tipo Alergênicos: <span class="text-danger">*</span> </label>
									<select id="codTipoAlergenicoAdd" name="codTipoAlergenico" class="custom-select" required>
										<option value=""></option>
									</select>
								</div>
							</div>

							<div class="col-md-4">
								<div class="form-group">
									<label for="descricaoAlergenicoAdd">Detalhe do alergênico<span class="text-danger">*</span></label>
									<input required="" type="text" autocomplete="off" id="descricaoAlergenicoAdd" name="descricaoAlergenico" class="form-control" placeholder="Descrição do Alergênico" maxlength="60">
								</div>
							</div>

						</div>

						<div class="row">
							<div>
								<button type="button" class="btn btn-primary" onclick="addAlergia()" title="Adicionar Alergia">Adicionar</button>
							</div>
						</div>
					</form>

				</div>
			</div>
		</div>
	</div>

</div>


<div style="width:500px" id="modificarStatusAtendimentoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div>
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white">Modificar Status</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<form id="modificarStatusAtendimento" class="pl-3 pr-3">
						<input type="hidden" id="<?php echo csrf_token() ?>agendarConsultaModal" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">


						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label for="codStatusAtendimentoAlter"> Status: <span class="text-danger">*</span> </label>
									<select id="codStatusAtendimentoAlter" name="codStatus" class="custom-select" required>
										<option value=""></option>
									</select>
								</div>
							</div>
						</div>
						<div>
							<button type="button" class="btn btn-primary" onclick="modificarStatusAgora()" title="Procurar"> <i class="fas fa-filter"></i>Modificar Status</button>
						</div>

					</form>
				</div>
			</div>

		</div>

	</div>

</div>




<div id="editarAtendimentoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="editarAtendimentoModalHeader"></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<div class="row">
						<div class="col-md-6">

							<div class="small-box bg-info">
								<div class="inner">
									<h3><span id="AtendimentoStatusInfo" class="right badge badge-warning"></span></h3>
									<p>Status Atendimento</p>
									<div>
										<button type="button" class="btn btn-light" onclick="modificarStatus()">
											Modificar Status
										</button>
									</div>
								</div>
								<div class="icon">
									<i class="fas fa-hand-holding-medical zoom fa-1x"></i>
								</div>
							</div>



						</div>
						<div class="col-md-6">
							<div class="small-box bg-danger">
								<div class="inner">
									<h3><span id="tempoAtendimentoInfo" class="right badge badge-warning"></span></h3>
									<h3><span id="tempoAtendimentoInfoContador" class="right badge badge-warning"></span></h3>


									<p>Tempo de atendimento/tratamento</p>
								</div>
								<div class="icon">
									<i class="fas fa-briefcase-medical zoom fa-1x"></i>
								</div>
							</div>
						</div>
					</div>

					<input type="hidden" id="<?php echo csrf_token() ?>editarAtendimentoModal" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<input type="hidden" id="codAtendimentoAnamnese" name="codAtendimentoAnamnese">

					<div class="col-12 col-sm-12">
						<div class="card card-primary card-tabs">
							<div class="card-header p-0 pt-1">
								<ul class="nav nav-tabs" id="editarAtendimento-tab" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" id="editarAtendimento-anamnese-tab" data-toggle="pill" href="#editarAtendimento-home" role="tab" aria-controls="editarAtendimento-home" aria-selected="true">Anamnese</a>
									</li>
									<li id="abaDiagnostico" class="nav-item">
										<a class="nav-link" id="editarAtendimento-diagnostico-tab" data-toggle="pill" href="#editarAtendimento-diagnostico" role="tab" aria-controls="editarAtendimento-diagnostico" aria-selected="false">Diagnóstico</a>
									</li>
									<li id="abaConduta" class="nav-item">
										<a class="nav-link" id="editarAtendimento-condutas-tab" data-toggle="pill" href="#editarAtendimento-condutas" role="tab" aria-controls="editarAtendimento-condutas" aria-selected="false">Condutas</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="editarAtendimento-evolucao-tab" data-toggle="pill" href="#editarAtendimento-evolucao" role="tab" aria-controls="editarAtendimento-evolucao" aria-selected="false">Evoluções</a>
									</li>
									<li id="abaPrescricoes" class="nav-item">
										<a class="nav-link" id="editarAtendimento-prescricao-tab" data-toggle="pill" href="#editarAtendimento-prescricao" role="tab" aria-controls="editarAtendimento-prescricao" aria-selected="false">Prescrições</a>
									</li>
									<li id="abaPareceres" class="nav-item">
										<a class="nav-link" id="editarAtendimento-parecer-tab" data-toggle="pill" href="#editarAtendimento-parecer" role="tab" aria-controls="editarAtendimento-parecer" aria-selected="false">Pareceres</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="editarAtendimento-tabContent">
									<div class="tab-pane fade show active" id="editarAtendimento-home" role="tabpanel" aria-labelledby="editarAtendimento-anamnese-tab">


										<div class="row">
											<div class="col-5 col-sm-3">
												<div class="nav flex-column nav-tabs h-100" id="anamneseTabs-tab" role="tablist" aria-orientation="vertical">
													<a class="nav-link active" id="anamneseTabs-hda-tab" data-toggle="pill" href="#anamneseTabs-hda" role="tab" aria-controls="anamneseTabs-hda" aria-selected="true">História da doença atual (HDA)</a>
													<a class="nav-link" id="anamneseTabs-qp-tab" data-toggle="pill" href="#anamneseTabs-qp" role="tab" aria-controls="anamneseTabs-qp" aria-selected="false">Queixa principal (QP)</a>
													<a class="nav-link" id="anamneseTabs-hmp-tab" data-toggle="pill" href="#anamneseTabs-hmp" role="tab" aria-controls="anamneseTabs-hmp" aria-selected="false">História Médica Pregressa (HMP)</a>
													<a class="nav-link" id="anamneseTabs-alergias-tab" data-toggle="pill" href="#anamneseTabs-alergias" role="tab" aria-controls="anamneseTabs-alergias" aria-selected="false">Possui Alergias?</a>
													<a class="nav-link" id="anamneseTabs-medicamentos-tab" data-toggle="pill" href="#anamneseTabs-medicamentos" role="tab" aria-controls="anamneseTabs-medicamentos" aria-selected="false">Medicamentos que faz uso</a>
													<a class="nav-link" id="anamneseTabs-parametrosClinicos-tab" data-toggle="pill" href="#anamneseTabs-parametrosClinicos" role="tab" aria-controls="anamneseTabs-parametrosClinicos" aria-selected="false">Parâmetros Clínicos</a>
													<a class="nav-link" id="anamneseTabs-morbidades-tab" data-toggle="pill" href="#anamneseTabs-morbidades" role="tab" aria-controls="anamneseTabs-morbidades" aria-selected="false">Morbidades</a>
													<a class="nav-link" id="anamneseTabs-outrasInformacoes-tab" data-toggle="pill" href="#anamneseTabs-outrasInformacoes" role="tab" aria-controls="anamneseTabs-outrasInformacoes" aria-selected="false">Outras Informações</a>
												</div>
											</div>
											<div class="col-7 col-sm-9">
												<button type="button" class="btn btn-app" onclick="salvarAnamnese()" title="Salvar"><i class="fas fa-save"></i>Salvar</button>

												<div class="tab-content" id="anamneseTabs-tabContent">
													<div class="tab-pane fade active show" id="anamneseTabs-hda" role="tabpanel" aria-labelledby="anamneseTabs-hda-tab">
														<textarea id="hdaTextarea" name="hda" class="form-control" placeholder="queixa Principal"></textarea>
													</div>
													<div class="tab-pane fade" id="anamneseTabs-qp" role="tabpanel" aria-labelledby="anamneseTabs-qp-tab">
														<textarea id="queixaPrincipalTextarea" name="queixaPrincipal" class="form-control" placeholder="queixa Principal"></textarea>
													</div>
													<div class="tab-pane fade" id="anamneseTabs-hmp" role="tabpanel" aria-labelledby="anamneseTabs-hmp-tab">
														<textarea id="hmpTextarea" name="hmp" class="form-control" placeholder="queixa Principal"></textarea>
													</div>
													<div class="tab-pane fade" id="anamneseTabs-alergias" role="tabpanel" aria-labelledby="anamneseTabs-alergias-tab">
														<div class="row">

															<div class="col-md-6">
																<div class="card card-primary shadow-lg">
																	<div class="card-header">
																		<h3 class="card-title">Lista Alergias</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																		<!-- /.card-tools -->
																	</div>
																	<!-- /.card-header -->
																	<div class="card-body">
																		<div>
																			<button type="button" class="btn btn-primary btn-xs" onclick="addAlergiaModal()" title="Adicionar Alergia">Adicionar</button>
																		</div>

																		<table id="data_tablepacientesAlergia" class="table table-striped table-hover table-sm">
																			<thead>
																				<tr>
																					<th>Nº</th>
																					<th>Descrição Alergênico</th>
																					<th></th>
																				</tr>
																			</thead>
																		</table>

																	</div>
																	<!-- /.card-body -->
																</div>
																<!-- /.card -->
															</div>

															<div class="col-md-6">
																<div class="card card-primary shadow-lg">
																	<div class="card-header">
																		<h3 class="card-title">História da Alergia</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																		<!-- /.card-tools -->
																	</div>
																	<!-- /.card-header -->
																	<div class="card-body">
																		<textarea id="historiaAlergiasTextarea" name="hda" class="form-control" placeholder="queixa Principal"></textarea>
																	</div>
																	<!-- /.card-body -->
																</div>
																<!-- /.card -->
															</div>
														</div>
													</div>
													<div class="tab-pane fade" id="anamneseTabs-medicamentos" role="tabpanel" aria-labelledby="anamneseTabs-medicamentos-tab">


														<div class="row">

															<div class="col-md-6">
																<div class="card card-primary shadow-lg">
																	<div class="card-header">
																		<h3 class="card-title">Lista Medicamentos</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																		<!-- /.card-tools -->
																	</div>
																	<!-- /.card-header -->
																	<div class="card-body">
																		<div>
																			Adicione aqui apenas os medicamentos de uso continuado do Paciente. </div>
																		<div>
																			<button type="button" class="btn btn-primary btn-xs" onclick="addMedicamentoContinuoModal()" title="Adicionar Medicamento">Adicionar</button>
																		</div>

																		<table id="data_tablepacientesMedicamentosContinuo" class="table table-striped table-hover table-sm">
																			<thead>
																				<tr>
																					<th>Nº</th>
																					<th>Descrição Medicamento</th>
																					<th></th>
																				</tr>
																			</thead>
																		</table>

																	</div>
																	<!-- /.card-body -->
																</div>
																<!-- /.card -->
															</div>

															<div class="col-md-6">
																<div class="card card-primary shadow-lg">
																	<div class="card-header">
																		<h3 class="card-title">História dos Medicamentos</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																		<!-- /.card-tools -->
																	</div>
																	<!-- /.card-header -->
																	<div class="card-body">
																		<textarea id="historiaMedicamentosContinuoTextarea" name="hda" class="form-control" placeholder="queixa Principal"></textarea>
																	</div>
																	<!-- /.card-body -->
																</div>
																<!-- /.card -->
															</div>
														</div>
													</div>

													<div class="tab-pane fade" id="anamneseTabs-parametrosClinicos" role="tabpanel" aria-labelledby="anamneseTabs-parametrosClinicos-tab">
														<div class="row">

															<div class="col-md-12">
																<div class="card card-secondary">

																	<div class="card-header">
																		<h3 class="card-title">ANTROPOMETRIA</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																	</div>
																	<div class="card-body">

																		<div class="row">
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="peso"> Peso: </label>
																					<input type="number" autocomplete="off" id="peso" name="peso" class="form-control" placeholder="Kg">

																				</div>
																			</div>
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="altura"> Altura: </label>
																					<input type="number" autocomplete="off" id="altura" name="altura" class="form-control" placeholder="metros">

																				</div>
																			</div>

																			<div class="col-md-4">

																				<button type="button" class="btn btn-block btn-outline-primary btn-lg"> IMC = 51,1
																				</button>
																			</div>
																		</div>
																		<div class="row">
																			<div class="col-md-4">
																				<div class="form-group">
																					<label for="perimetroCefalico"> Perímetro Cefálico: </label>
																					<input type="number" autocomplete="off" id="perimetroCefalico" name="perimetroCefalico" class="form-control" placeholder="Kg">

																				</div>
																			</div>
																			<div class="col-md-4">
																				<div class="form-group">
																					<label for="parimetroAbdominal"> Perímetro Abdominal: </label>
																					<input type="number" autocomplete="off" id="parimetroAbdominal" name="parimetroAbdominal" class="form-control" placeholder="cm">

																				</div>
																			</div>

																		</div>


																	</div>
																</div>
															</div>

															<div class="col-md-12">
																<div class="card card-secondary">

																	<div class="card-header">
																		<h3 class="card-title">SINAIS VITAIS</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																	</div>
																	<div class="card-body">

																		<div class="row">
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="paSistolica"> PA Sistólica: </label>
																					<input type="number" autocomplete="off" id="paSistolica" name="paSistolica" class="form-control" placeholder="mmHg">

																				</div>
																			</div>
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="paDiastolicas"> PA Diatólica: </label>
																					<input type="number" autocomplete="off" id="paDiastolica" name="paDiastolica" class="form-control" placeholder="mmHg">

																				</div>
																			</div>
																			<div class="col-md-3">
																				<div class="form-group">
																					<label for="fc"> Freq Cardíaca: </label>
																					<input type="number" autocomplete="off" id="fc" name="fc" class="form-control" placeholder="Bpm">

																				</div>
																			</div>
																			<div class="col-md-3">
																				<div class="form-group">
																					<label for="fr"> Freq Respiratória: </label>
																					<input type="number" autocomplete="off" id="fr" name="fr" class="form-control" placeholder="Mpm">

																				</div>
																			</div>


																		</div>

																		<div class="row">
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="temperatura">Temperatura: </label>
																					<input type="number" autocomplete="off" id="temperatura" name="temperatura" class="form-control" placeholder="ºC">

																				</div>
																			</div>
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="saturacao"> Saturaçãoa: </label>
																					<input type="number" autocomplete="off" id="saturacao" name="saturacao" class="form-control" placeholder="%">

																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="col-md-12">
																<div class="card card-secondary">

																	<div class="card-header">
																		<h3 class="card-title">GLICEMIA</h3>

																		<div class="card-tools">
																			<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
																			</button>
																		</div>
																	</div>
																	<div class="card-body">

																		<div class="row">
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="glicemiaJejum"> Jejum </label>
																					<input type="number" autocomplete="off" id="glicemiaJejum" name="glicemiaJejum" class="form-control" placeholder="mg/dL">

																				</div>
																			</div>
																			<div class="col-md-2">
																				<div class="form-group">
																					<label for="glicemiaPosPrandial"> Pós-Prandial: </label>
																					<input type="number" autocomplete="off" id="glicemiaPosPrandial" name="glicemiaPosPrandial" class="form-control" placeholder="mg/dL">

																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>


														</div>

													</div>
													<div class="tab-pane fade" id="anamneseTabs-morbidades" role="tabpanel" aria-labelledby="anamneseTabs-morbidades-tab">





														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='diabetesMellitus' id='diabetesMellitus' type="checkbox">


																	</div><span style="margin-left:5px"><b>DIABETES MELLITUS</b> - Qualquer indivíduo com diabetes.</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='pneumopatiaCronicaGrave' id='pneumopatiaCronicaGrave' type="checkbox">


																	</div><span style="margin-left:5px"><b>PNEUMOPATIA CRÔNICA GRAVE</b> - Indivíduo com pneumopatia grave incluindo doença
																		pulmonar obstrutiva crônica, fibrose cística, fibroses pulmonares, pneumoconioses, displasia broncopulmonar e asma
																		grave (uso recorrente de corticoides sistêmicos, internação prévia por crise asmática).</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='har' id='har' type="checkbox">


																	</div><span style="margin-left:5px"><b>HIPERTENSÃO ARTERIAL RESISTENTE (HAR)</b> - Quando a pressão arterial (PA) permanece
																		acima das metas recomendadas com o uso de três ou mais anti-hipertensivos de diferentes classes, em doses máximas
																		preconizadas e toleradas, administradas com frequência, dosagem apropriada e comprovada adesão ou PA controlada
																		em uso de quatro ou mais fármacos antihipertensivos.</span>

																</div>
															</div>
														</div>


														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='hae3' id='hae3' type="checkbox">


																	</div><span style="margin-left:5px"><b>HIPERTENSÃO ARTERIAL ESTÁGIO 3</b> -PA sistólica ≥180mmHg e/ou diastólica ≥110mmHg
																		independente da presença de lesão em órgão-alvo (LOA) ou comorbidade.</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='hae12' id='hae12' type="checkbox">


																	</div><span style="margin-left:5px"><b>HIPERTENSÃO ARTERIAL ESTÁGIOS 1 E 2 COM LESÃO EM ÓRGÃO-ALVO E/OU
																			COMORBIDADE</b>
																		- PA sistólica entre 140 e 179mmHg e/ou diastólica entre 90 e 109mmHg na presença de lesão
																		em órgão-alvo e/ou comorbidade.
																	</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='ic' id='ic' type="checkbox">


																	</div><span style="margin-left:5px"><b>INSUFICIÊNCIA CARDÍACA (IC)</b> - IC com fração de ejeção reduzida, intermediária ou preservada; em
																		estágios B, C ou D, independente de classe funcional da New York Heart Association.

																	</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='cphp' id='cphp' type="checkbox">


																	</div><span style="margin-left:5px"><b>COR-PULMONALE E HIPERTENSÃO PULMONAR</b>
																		- Cor-pulmonale crônico, hipertensão
																		pulmonar primária ou secundária.
																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='ch' id='ch' type="checkbox">


																	</div><span style="margin-left:5px"><b>CARDIOPATIA HIPERTENSIVA </b>
																		- Cardiopatia hipertensiva (hipertrofia ventricular esquerda ou
																		dilatação, sobrecarga atrial e ventricular, disfunção diastólica e/ou sistólica, lesões em outros órgãos-alvo).

																	</span>

																</div>
															</div>
														</div>


														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='sc' id='sc' type="checkbox">


																	</div><span style="margin-left:5px"><b>SÍNDROME CORONARIANA </b>

																		- Síndrome coronariana crônica (Angina Pectoris estável,
																		cardiopatia isquêmica, pós Infarto Agudo do Miocárdio, outras).

																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='valvopatia' id='valvopatia' type="checkbox">


																	</div><span style="margin-left:5px"><b>VALVOPATIA</b>

																		- Lesão valvar com repercussão hemodinâmica ou sintomática ou com comprometimento
																		miocárdico (estenose ou insuficiência aórtica; estenose ou insuficiência mitral; estenose ou insuficiência pulmonar;
																		estenose ou insuficiência tricúspide, e outras).


																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='miocarPericar' id='miocarPericar' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>MIOCARDIOPATIA E PERICARDIOPATIA</b>

																		- Miocardiopatia de quaisquer etiologias ou fenótipos; pericardite crônica; cardiopatia reumática.

																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='aortaVasosFistulas' id='aortaVasosFistulas' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>DOENÇA DA AORTA, DOS GRANDES VASOS E FÍSTULAS ARTERIOVENOSAS</b>

																		- Aneurismas, dissecções, hematomas da aorta e demais grandes vasos.

																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='arritimiasCardiacas' id='arritimiasCardiacas' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>ARRITMIAS CARDÍACAS</b>

																		- Arritmias cardíacas com importância clínica e/ou cardiopatia associada
																		(fibrilação e flutter atriais; e outras).


																	</span>

																</div>
															</div>
														</div>



														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='cardiopatiaCongenitaAdulto' id='cardiopatiaCongenitaAdulto' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>CARDIOPATIA CONGÊNITA EM ADULTO</b>

																		- Cardiopatia congênitas com repercussão hemodinâmica, crises hipoxêmicas; insuficiência cardíaca; arritmias; comprometimento miocárdico.



																	</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='protesesValvaresDispCardImplatados' id='protesesValvaresDispCardImplatados' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>PRÓTESES VALVARES E DISPOSITIVOS CARDÍACOS IMPLANTADOS</b>

																		- Portadores de próteses valvares biológicas ou mecânicas; e dispositivos cardíacos implantados (marca-passos, cardio
																		desfibriladores, ressincronizadores, assistência circulatória de média e longa permanência).

																	</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='doencaCerebroVascular' id='doencaCerebroVascular' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>DOENÇA CEREBROVASCULAR </b>

																		- Acidente vascular cerebral isquêmico ou hemorrágico; ataque isquêmico transitório; demência vascular.


																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='doencaRenalCronica' id='doencaRenalCronica' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>DOENÇA RENAL CRÔNICA</b>

																		- Doença renal crônica estágio 3 ou mais (taxa de filtração glomerular < 60 ml/min/1,73 m&sup2;) e/ou síndrome nefrótica. </span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='imuninosuprimido' id='imuninosuprimido' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>IMUNOSSUPRIMIDO</b>

																		- Indivíduo transplantado de órgão sólido ou de medula óssea; pessoa vivendo
																		com HIV; doenças reumáticas imunomediadas sistêmicas em atividade e em uso de dose de prednisona ou
																		equivalente > 10 mg/dia ou recebendo pulsoterapia com corticoide e/ou ciclofosfamida; demais indivíduos em uso de
																		imunossupressores ou com imunodeficiências primárias; pacientes oncológicos que realizaram tratamento
																		quimioterápico ou radioterápico nos últimos 6 meses; neoplasias hematológicas.

																	</span>

																</div>
															</div>
														</div>

														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='hemoglobinopatiaGrave' id='hemoglobinopatiaGrave' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>HEMOGLOBINOPATIA GRAVES</b>

																		- Doença falciforme e talassemia maior.

																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='obesidadeMorbida' id='obesidadeMorbida' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>OBESIDADE MÓRBIDA</b>

																		- Índice de massa corpórea (IMC) ≥ 40 kg/m&sup2;

																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='sindromeDown' id='sindromeDown' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>SÍNDROME DE DOWN</b>

																		- Trissomia do cromossomo 21.

																	</span>

																</div>
															</div>
														</div>
														<div class="row">
															<div class="col-md-12">
																<div class="form-group">
																	<div class="icheck-primary d-inline">
																		<style>
																			input[type=checkbox] {
																				transform: scale(1.8);
																			}
																		</style>
																		<input style="margin-left:5px;" name='cirroseHepatica' id='cirroseHepatica' type="checkbox">


																	</div>
																	<span style="margin-left:5px"><b>CIRROSE HEPÁTICA</b>

																		- Cirrose hepática Child-Pugh A, B ou C.
																	</span>

																</div>
															</div>
														</div>




													</div>

													<div class="tab-pane fade" id="anamneseTabs-outrasInformacoes" role="tabpanel" aria-labelledby="anamneseTabs-outrasInformacoes-tab">
														<div class="row">
															<div class="col-md-12">
																<div class="card-body">
																	<textarea id="outrasInformacoesTextarea" name="outrasInformacoesTextarea" class="form-control"></textarea>
																</div>
															</div>


														</div>
													</div>

												</div>

											</div>

										</div>

									</div>
									<div class="tab-pane fade" id="editarAtendimento-diagnostico" role="tabpanel" aria-labelledby="editarAtendimento-diagnostico-tab">



										<div class="col-md-4">
											<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addatendimentoDiagnostico()" title="Adicionar">Adicionar</button>
										</div>

										<table id="data_tableatendimentoDiagnostico" class="table table-striped table-hover table-sm">
											<thead>
												<tr>
													<th>Seq</th>
													<th>Diagnóstico/CID10</th>
													<th>Tipo Diagnóstico</th>
													<th>Autor</th>
													<th>Data Diagnóstico</th>

													<th></th>
												</tr>
											</thead>
										</table>


									</div>

									<div class="tab-pane fade" id="editarAtendimento-evolucao" role="tabpanel" aria-labelledby="editarAtendimento-evolucao-tab">



										<div class="row">
											<input type="hidden" id="codAtendimentosEvolucoesAdd">
											<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addAtendimentosEvolucoes()"><i class="fa fa-edit"></i>Nova</button>
										</div>

										<div class="row">
											<div class="col-sm-12">
												<table id="data_tableatendimentosEvolucoes" class="table table-striped table-hover table-sm">
													<thead>
														<tr>
															<th>Código</th>
															<th>Evolução</th>
															<th>Autor</th>
															<th>Data Evolução</th>
															<th>Status</th>
															<th></th>
														</tr>
													</thead>
												</table>


											</div>
										</div>
									</div>

									<div class="tab-pane fade" id="editarAtendimento-condutas" role="tabpanel" aria-labelledby="editarAtendimento-condutas-tab">


										<div class="row">
											<input type="hidden" id="codAtendimentosCondutasAdd">
											<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addAtendimentosCondutas()"><i class="fa fa-edit"></i>Nova</button>
										</div>


										<div class="row">
											<div class="col-sm-12">
												<table id="data_tableatendimentosCondutas" class="table table-striped table-hover table-sm">
													<thead>
														<tr>
															<th>Código</th>
															<th>Conduta</th>
															<th>Autor</th>
															<th>Data Conduta</th>
															<th>Status</th>
															<th></th>
														</tr>
													</thead>
												</table>
											</div>

										</div>

									</div>
									<div class="tab-pane fade" id="editarAtendimento-prescricao" role="tabpanel" aria-labelledby="editarAtendimento-prescricao-tab">


										<div class="row">
											<input type="hidden" id="codAtendimentosPrescricoesAdd">
											<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addAtendimentosPrescricoes()"><i class="fa fa-edit"></i>Novo</button>
										</div>


										<div class="row">
											<div class="col-sm-12">
												<table id="data_tableatendimentosPrescricoes" class="table table-striped table-hover table-sm">
													<thead>
														<tr>
															<th>Código</th>
															<th>Prescrição</th>
															<th>Especialista</th>
															<th>Data Prescrição</th>
															<th>Período</th>
															<th>Status</th>

															<th></th>
														</tr>
													</thead>
												</table>
											</div>

										</div>

									</div>


									<div class="tab-pane fade" id="editarAtendimento-parecer" role="tabpanel" aria-labelledby="editarAtendimento-parecer-tab">


										<div class="row">
											<input type="hidden" id="codAtendimentosPareceresAdd">
											<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addAtendimentosPareceres()"><i class="fa fa-edit"></i>Novo</button>
										</div>


										<div class="row">
											<div class="col-sm-12">
												<table id="data_tableatendimentosPareceres" class="table table-striped table-hover table-sm">
													<thead>
														<tr>
															<th>Código</th>
															<th>Parecer</th>
															<th>Especialista</th>
															<th>Data Parecer</th>
															<th>Status</th>
															<th></th>
														</tr>
													</thead>
												</table>
											</div>

										</div>

									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</div>




<div id="todosPacientesModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="info-header-modalLabel">Todos os Pacientes</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">



					<div class="row">
						<div class="col-sm-8 mt-2">
							<h3 style="font-size:30px;font-weight: bold;" class="card-title">PACIENTES</h3>
						</div>
						<div class="col-sm-12">
							<div style="margin-top:10px" class="row justify-content-end">
								<div class="col-md-3">
									<div class="form-group">
										<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="add(<?php echo session()->codOrganizacao ?>)" title="Adicionar">
											<div><i class="fa fa-user-plus fa-1x" aria-hidden="true"></i></div>
											<div>Adicionar Paciente</div>
										</button>
									</div>
								</div>
							</div>


						</div>
					</div>

					<div style="margin-top:30px;margin-bottom:30px" class="row">
						<div class="col-md-8 offset-md-2">
							<div class="input-group input-group-lg">
								<input autocomplete="off" id="pacienteFiltro" type="search" class="form-control form-control-lg" placeholder="Informe o Nome, CPF, PREC-CP ou Nº Prontuário">
								<div class="input-group-append">
									<button onclick="localizarPaciente()" class="btn btn-lg btn-default">
										<i class="fa fa-search"></i>
									</button>
								</div>
							</div>
						</div>
					</div>



					<table id="data_tablepaciente" class="table table-striped table-hover table-sm">
						<thead>
							<tr>
								<th>Código</th>
								<th>Nome exibição</th>
								<th>cpf</th>
								<th>Nº Beneficiário</th>
								<th>Nº Prontuário</th>

								<th style="text-align:center">Ações</th>
							</tr>
						</thead>
					</table>


				</div>
			</div>
		</div>
	</div>
</div>


<div id="agendarConsultaModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="info-header-modalLabel">Agendamento</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<div class="col-md-12">

						<div class="row">
							<div class="col-md-12 text-right">
								<button class="btn btn-warning" onclick="profissionaisSaude()">
									<div><img style="width:60px" src="<?php echo base_url('/imagens/medico.png') ?>"></div>Conheça os Especialistas
								</button>
							</div>
						</div>
						<form id="filtroForm" class="pl-3 pr-3">
							<input type="hidden" id="<?php echo csrf_token() ?>agendarConsultaModal" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="codEspecialidadeAdd"> Especialidade: <span class="text-danger">*</span> </label>
										<select id="codEspecialidadeAdd" name="codEspecialidade" class="custom-select" required>
											<option value=""></option>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="codEspecialistaAdd"> Especialista: <span class="text-danger">*</span> </label>
										<select id="codEspecialistaAdd" name="codEspecialista" class="custom-select" required>
											<option></option>
										</select>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label for="dataInicioAdd"> Data Início: </label>
										<input type="date" id="dataInicioAdd" name="dataInicio" class="form-control" dateISO="true" required>
									</div>
								</div>

								<div class="col-md-3">
									<div class="form-group">
										<label for="dataEncerramentoAdd"> Data Encerramento: </label>
										<input type="date" id="dataEncerramentoAdd" name="dataEncerramento" class="form-control" dateISO="true" required>
									</div>
								</div>

							</div>

							<div>
								<button type="button" class="btn btn-primary" onclick="filtrar()" title="Procurar"> <i class="fas fa-filter"></i>Procurar</button>
							</div>



						</form>

					</div>

					<div style="margin-top:10px" class="row">
						<div class="col-sm-12">
							<div id="slotsLivres"> </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<div id="agendarExameModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="info-header-modalLabel">Exame</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<div class="col-md-12">

						<div class="row">
							<div class="col-md-12 text-right">
								<button class="btn btn-warning" onclick="profissionaisSaude()">
									<div><img style="width:60px" src="<?php echo base_url('/imagens/medico.png') ?>"></div>Conheça os Especialistas
								</button>
							</div>
						</div>
						<form id="filtroExameForm" class="pl-3 pr-3">
							<input type="hidden" id="<?php echo csrf_token() ?>filtroExameForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

							<div class="row">
								<div class="col-md-4">
									<div class="form-group">
										<label for="codExameListaAdd"> Especialidade: <span class="text-danger">*</span> </label>
										<select id="codExameListaAdd" name="codExameLista" class="custom-select" required>
											<option value=""></option>
										</select>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="codExameEspecialistaAdd"> Especialista: <span class="text-danger">*</span> </label>
										<select id="codExameEspecialistaAdd" name="codEspecialista" class="custom-select" required>
											<option></option>
										</select>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label for="dataInicioAdd"> Data Início: </label>
										<input type="date" id="dataInicioAdd" name="dataInicio" class="form-control" dateISO="true" required>
									</div>
								</div>

								<div class="col-md-3">
									<div class="form-group">
										<label for="dataEncerramentoAdd"> Data Encerramento: </label>
										<input type="date" id="dataEncerramentoAdd" name="dataEncerramento" class="form-control" dateISO="true" required>
									</div>
								</div>

							</div>

							<div>
								<button type="button" class="btn btn-primary" onclick="filtrarExames()" title="Procurar"> <i class="fas fa-filter"></i>Procurar</button>
							</div>



						</form>

					</div>

					<div style="margin-top:10px" class="row">
						<div class="col-sm-12">
							<div id="slotsLivresExames"> </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="cartaoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div id="print-me">
				<div class="modal-header bg-primary text-center p-3">
					<h4 class="modal-title text-white" id="info-header-modalLabel">Cartão de Identificação</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">

					<div style="margin-left:10px" id="areaImpressaoCartao">
						<div style="width: 105mm important;height: 75mm important!;" class="row">
							<div class="border col-sm-6">
								<div style="background:blue;height: 20mm;" class="row">
									<div style="margin-top:8px;" class="col-sm-3">
										<img alt="" style="width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>">

									</div>
									<div style="margin-top:30px;color:#FFF;font-weight: bold;font-size:16px" class="col-sm-9">
										<?php echo session()->descricaoOrganizacao; ?>
									</div>


								</div>
								<div style="height: 30mm;" class="row">
									<div style="margin-top:8px;" class="col-sm-1">
										<img alt="" id="fotoPerfilCartao" style="border: double 0.2em transparent;border-radius: 30px;background-image: linear-gradient(white, white), linear-gradient(to right, #006df5, gold);background-origin: border-box;background-clip: content-box, border-box;;width:100px;height:100px;">

									</div>
									<div style="margin-top:30px;color:#000;" class="col-sm-11">
										<div style="text-align:center;font-weight: bold;font-size:12px"><span id="nomeCompletoCartao"></span></div>
										<div style="text-align:center;font-size:10px">(CPF: <span id="cpfCartao"></span>)</div>
										<div style="text-align:center;font-size:10px"><span id="postoGraduacaoCartao"></span></div>
										<div style="text-align:center;font-size:10px"><span id="tipoBeneficiarioCartao"></span></div>
									</div>
								</div>
								<div style="height: 20mm;">
									<div style="text-align:left;font-size:14px"><b>Prontuário Nº </b>:<span id="codProntuarioCartao"></span></div>
									<div style="text-align:left;font-size:14px"><b>Beneficiário Nº </b>:<span id="codBenCartao"></span></div>
									<div style="text-align:left;font-size:14px"><b>Validade</b>: <span id="validadeCartao"></span></div>
								</div>
								<div style="background:red;height: 5mm;" class="row">
								</div>
							</div>
							<div style="height: 75mm;" class="border col-sm-6">

								<div>CARTÃO DE IDENTIFICAÇÃO</div>



								<div id="qrcodeCartao"></div>


								<div style="margin-top:50px" class="row">
									Responsável Emissão: <span id="responsavelEmissaoCartao"></span>
								</div>
								<div class="row">
									Data Emissão: <span id="dataEmissaoCartao"></span>
								</div>

							</div>

						</div>

						<div style="margin-top:20px; border-top-style: dotted;" class="row">

						</div>
						<div style="margin-left:10px;margin-top:20px;font-size:16px" class="row">

						</div>
						<div class="row">
							<b>Prezado usuário, leia atentamente as orientações a seguir</b>:
						</div>
						<div class="row">
							Este é seu cartão de identificação provisório para a localização do seu prontuário.
						</div>

						<div class="row">
							Este cartão não substitue o uso do seu cartão de beneficiário(FUSEX), devendo ser apresentado quando solicitado.
							Recorte a linha tracejada acima e traga-o consigo para a realização de consultas, bem como para a marcação de exames.
						</div>

						<div class="row">
							<b>PRIMEIRO ACESSO PELA INTERNET</b> (via computador, tablet ou smartphones)
						</div>
						<div class="row">
							<b>IMPORTANTE</b>: Deverá ser feita solicitação de acesso pelo interessado diretamente ao SAME para que haja a liberação. É necessário fornecer um e-mail para acessar os recurdos de marcação de consultas e exames.
							Recomenda-se o uso dos navegadores Google Chrome ou Firefox nas verões mais atualizadas.
						</div>
						<div class="row">
							Acesse o site: <?php echo base_url() ?>

						</div>
						<div class="row">
							<b>Login</b>: Seu CPF
						</div>
						<div class="row">
							<b>Senha</b>: Enviado para seu email no momento do cadastro, fornecido no pelo atendimento presencial ou pelo "Esqueci minha senha", existente na tela de login do sistema.
						</div>
						<div class="row">

							Para sua melhor segurança, recomendamos a troca imediata da sua senha.
						</div>

					</div>
				</div>
				<div class="modal-footer">
					<button class="btn btn-primary" id="botaoImprimirCartao">Imprimir</button>
					<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
				</div>
			</div>

		</div>
	</div>
</div>

<div style="width:500px" id="confirmacaoDesativacaoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Desativação de Pessoa</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="confirmacaoDesativacaoForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>confirmacaoDesativacaoForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<input type="hidden" id="codPacienteConfirmacaoDesativacao" name="codPaciente" class="form-control" placeholder="Código" maxlength="11" required>
					<div style="font-size:14px">Você tem certeza que deseja desativar <b><span id="nomeExibicaoConfirmacaoDesativacao"></span></b>?</div>
					<div style="font-size:14px">
						Para confirmar a desativação deste paciente é necessário classificar o motivo
					</div>

					<div class="row">
						<div class="col-sm-12">
							<div class="input-group mb-3">
								<select style="width:86%" required id="codMotivoInativo" name="codMotivoInativo" class="form-control" data-select2-id="codMotivoInativo" tabindex="-1" aria-hidden="true">
									<option value=""></option>

								</select>
							</div>
						</div>

					</div>
					<button type="button" onclick="desativarPacienteAgora()" class="btn btn-xs btn-success">Confirmar</button>
					<button type="button" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Cancelar</button>
				</form>
			</div>
		</div>

	</div>
</div>

<div id="iniciarAtendimentoAmbulatorioModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">INICIAR ATENDIMENTO</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<form id="iniciarAtendimentoAmbulatorioForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>iniciarAtendimentoAmbulatorioForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">



					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">DADOS PACIENTE</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div id="dadosPaciente"></div>
						</div>
					</div>

					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">ESPECIALIDADE ATENDIMENTO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div id="definirEspecialidade"></div>
						</div>
					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">LOCAL DE ATENDIMENTO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div id="definirLocalAtendimento"></div>
						</div>
					</div>

					<button type="button" onclick="iniciarAtendimentoAmbulatorioAgora()" class="btn btn-lg btn-success">INICIAR</button>
					<button type="button" class="btn btn-lg btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">CANCELAR</button>
				</form>

			</div>
		</div>
	</div>
</div>


<div id="iniciarAtendimentoUrgenciaEmergenciaModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">INICIAR ATENDIMENTO URGÊNCIA/EMERGÊNCIA</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<form id="iniciarAtendimentoUrgenciaEmergenciaForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>iniciarAtendimentoUrgenciaEmergenciaForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">



					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">DADOS PACIENTE</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div id="dadosPacienteUrgenciaEmergencia"></div>
						</div>
					</div>



					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">QUEIXA</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<textarea id="queixaPrincipalUrgenciaEmergenciaTextarea" name="queixaPrincipal" class="form-control" placeholder="Queixa Principal"></textarea>

						</div>
					</div>

					<button type="button" onclick="iniciarAtendimentoUrgenciaEmergenciaAgora()" class="btn btn-lg btn-success">REGISTRAR</button>
					<button type="button" class="btn btn-lg btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">CANCELAR</button>
				</form>

			</div>
		</div>
	</div>
</div>




<div style="width:400px" id="carregaFotoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Foto Perfil</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<input id="inp" type='file'>


			</div>
		</div>
	</div>
</div>


<div style="width:400px" id="tiraFotoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Foto Perfil</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div id="minhaFoto"></div>
				<button style="width:320px; margin-bottom:5px" type="button" class="btn btn-block btn-primary btn-xs" onclick="TiraFotoWebcam()" title="Tirar Foto"> Tirar Foto</button>
				<button style="width:320px; margin-bottom:5px" type="button" class="btn btn-block btn-primary btn-xs" onclick="carregaArquivo()" title="Carregar de arquivo"> Carregar de arquivo</button>


			</div>
		</div>
	</div>
</div>


<div style="width:400px" id="addOutrosContatosModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Incluir contato</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="incluiContatoForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>incluiContatoForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">


					<div class="row">
						<div class="col-sm-12">
							<label for="codTipoContato">Tipo Contato: <span class="text-danger">*</span> </label>
							<div class="input-group mb-3">
								<select style="width:86%" required="" id="codTipoContatoAdd" name="codTipoContato" class="form-control select2-hidden-accessible" data-select2-id="forcaAdd" tabindex="40" aria-hidden="true">
									<option value=""></option>

								</select>
							</div>
						</div>

					</div>

					<div class="row">
						<div class="col-sm-12">
							<label for="codParentesco">Parentesco:</label>
							<div class="input-group mb-3">
								<select style="width:86%" id="codParentescoAdd" name="codParentesco" class="form-control select2-hidden-accessible" data-select2-id="codParentescoAdd" tabindex="41" aria-hidden="true">
									<option value="0"></option>

								</select>
							</div>
						</div>

					</div>
					<div class="row">
						<div class="col-sm-12">
							<label for="nomeContato">Nome do Contato: <span class="text-danger">*</span></label>
							<div class="input-group mb-3">
								<input tabindex="42" required="" type="text" autocomplete="off" id="nomeContatoAdd" name="nomeContato" class="form-control" placeholder="Nome do Contato" maxlength="30">
								<div class="input-group-append">
									<div class="input-group-text">
										<span class="fas fa-user"></span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<label for="numeroContato">Número do Contato: <span class="text-danger">*</span></label>
							<div class="input-group mb-3">
								<input tabindex="43" required="" type="text" autocomplete="off" id="numeroContatoAdd" name="numeroContato" class="form-control" placeholder="Número do Contato" maxlength="20">
								<div class="input-group-append">
									<div class="input-group-text">
										<span class="fas fa-mobile-alt"></span>
									</div>
								</div>
							</div>
						</div>
					</div>



					<div class="row">
						<div class="col-sm-12">
							<label for="observacoesAdd">Observações: <span class="text-danger">*</span></label>
							<div class="input-group mb-3">
								<textarea tabindex="44" id="observacoesAdd" name="observacoes" rows="4" cols="50" maxlength="100"></textarea>

							</div>
						</div>
					</div>


					<button type="button" class="btn btn-block btn-primary  btn-xs" onclick="incluiContatoTmp()" title="Incluir"> <i class="fa fa-plus"></i> Adicionar</button>
				</form>

			</div>

		</div>
	</div>
</div>


<div style="width:400px" id="editOutrosContatosModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Incluir contato</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="editIncluiContatoForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>editIncluiContatoForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<input type="hidden" id="codPacienteOutrosContatosEdit" name="codPaciente" class="form-control" placeholder="Código" maxlength="11" required="">

					<div class="row">
						<div class="col-sm-12">
							<label for="codTipoContato">Tipo Contato: <span class="text-danger">*</span> </label>
							<div class="input-group mb-3">
								<select style="width:86%" required="" id="codTipoContatoManual" name="codTipoContato" class="form-control" aria-hidden="true">
									<option value=""></option>
									<option value="1">PESSOAL</option>
									<option value="2">TRABALHO</option>
									<option value="3">FAMILIAR</option>
									<option value="4">MÉDICO FAM</option>
									<option value="5">AMIGO(A)</option>
									<option value="6">OUTRO(A)</option>
									<option value="7">FUNCIONAL</option>
									<option value="8">RESIDENCIAL</option>

								</select>
							</div>
						</div>

					</div>

					<div class="row">

						<div class="col-sm-12">
							<label for="codParentesco">Parentesco:</label>
							<div class="input-group mb-3">
								<select style="width:86%" id="codParentescoManual" name="codParentesco" class="form-control" tabindex="42" aria-hidden="true">
									<option value="0">NÃO SE APLICA</option>
									<option value="1">PAI</option>
									<option value="2">MÃE</option>
									<option value="3">ESPOSO(A)</option>
									<option value="4">FILHO(A)</option>
									<option value="5">IRMÃO(Ã)</option>
									<option value="6">OUTRO</option>

								</select>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<label for="nomeContato">Nome do Contato: <span class="text-danger">*</span></label>
							<div class="input-group mb-3">
								<input tabindex="43" required="" type="text" autocomplete="off" id="nomeContatoEdit" name="nomeContato" class="form-control" placeholder="Nome do Contato" maxlength="30">
								<div class="input-group-append">
									<div class="input-group-text">
										<span class="fas fa-user"></span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12">
							<label for="numeroContato">Número do Contato: <span class="text-danger">*</span></label>
							<div class="input-group mb-3">
								<input tabindex="44" required="" type="text" autocomplete="off" id="numeroContatoEdit" name="numeroContato" class="form-control" placeholder="Número do Contato" maxlength="20">
								<div class="input-group-append">
									<div class="input-group-text">
										<span class="fas fa-mobile-alt"></span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">


						<div class="row">
							<div class="col-sm-12">
								<label for="observacoesEdit">Observações: <span class="text-danger">*</span></label>
								<div class="input-group mb-3">
									<textarea tabindex="45" id="observacoesEdit" name="observacoes" rows="4" cols="50" maxlength="100"></textarea>

								</div>
							</div>
						</div>

					</div>
					<button type="button" class="btn btn-block btn-primary  btn-xs" onclick="incluiContatoEdit()" title="Incluir"> <i class="fa fa-plus"></i> Adicionar</button>
				</form>

			</div>

		</div>
	</div>
</div>

<div id="addPacienteModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Novo Paciente</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<form autocomplete="off" id="addPacienteForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>addPacienteForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<input type="hidden" id="codPacienteAdd" name="codPaciente" class="form-control" placeholder="Código" maxlength="11" required="">
					<input type="hidden" id="codOrganizacaoAdd" name="codOrganizacao" class="form-control" placeholder="CodOrganizacao" maxlength="11" value="1">

					<div class="row">

						<div class="col-sm-3">
							<label for="fotoPerfil">Foto Perfil: </label>
							<img alt="" id="fotoPerfilFormularioAdd" style="width:100px">
							<div id="fotoPerfilCadastroAdd"></div>

							<button style="width:160px; margin-bottom:5px" type="button" class="btn btn-block btn-primary  btn-xs" onclick="trocarFoto()" title="Tirar Foto">Trocar Foto</button>

						</div>







					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">DOCUMENTO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div class="row">

								<div class="col-sm-7">
									<label for="nomeCompleto">Nome Completo: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="10" required="" type="text" autocomplete="off" id="nomeCompletoAdd" name="nomeCompleto" class="form-control" placeholder="Nome Completo" maxlength="100">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-user"></span>
											</div>
										</div>
									</div>

								</div>
								<div class="col-sm-1">
									<label for="sexo">Sexo: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select tabindex="11" style="width:86%" required="" id="sexoAdd" name="sexo" class="form-control" data-select2-id="sexoAdd" aria-hidden="true">
											<option value=""></option>
											<option value="M">M</option>
											<option value="F">F</option>

										</select>
									</div>
								</div>

								<div class="col-sm-2">
									<label for="dataNascimento">Data Nascimento: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="12" required="" type="date" id="dataNascimentoAdd" name="dataNascimento" class="form-control" placeholder="Data Nascimento">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-calendar-day"></span>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-2">
									<label for="dataInicioEmpresa">Data de Praça:</label>
									<div class="input-group mb-3">
										<input tabindex="13" type="date" id="dataInicioEmpresaAdd" name="dataInicioEmpresa" class="form-control" placeholder="Data Ingresso Empresa">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-calendar-day"></span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-sm-4">
									<label for="conta">Nº Beneficiário: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="14" required="" type="text" id="codBenAdd" name="codBen" oninput="numberOnly(this.id);" class="form-control" placeholder="Informe o Nº PRECCP,FUSMA ou FUNSA" maxlength="11">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-user"></span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<label for="cpf">CPF: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="15" required="" type="text" autocomplete="off" id="cpfAdd" name="cpf" class="form-control" placeholder="cpf" maxlength="14">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<label for="identidade">Identidade: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="16" required="" type="text" id="identidadeAdd" name="identidade" oninput="numberOnly(this.id);" class="form-control" placeholder="Identidade" maxlength="15">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-sm-6">
									<label for="nomePaiAdd">Nome do Pai: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="17" required="" type="text" autocomplete="off" id="nomePaiAdd" name="nomePai" class="form-control" placeholder="Nome do Pai" maxlength="60">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<label for="nomeMaeAdd">Nome da Mãe: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="18" required="" type="text" autocomplete="off" id="nomeMaeAdd" name="nomeMae" class="form-control" placeholder="Nome da Mãe" maxlength="60">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">CLASSIFICAÇÃO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<div class="row">
								<div class="col-sm-2">
									<label for="forca">Força: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="forcaAdd" name="codForca" class="form-control select2-hidden-accessible" data-select2-id="forcaAdd" tabindex="19" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>

								<div class="col-sm-3">
									<label for="Cargo">Posto/Graduação: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codCargoAdd" name="codCargo" class="form-control select2-hidden-accessible" data-select2-id="codCargoAdd" tabindex="20" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="codOmAdd">Organização de Vinculo: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codOmAdd" name="codOm" class="form-control select2-hidden-accessible" data-select2-id="codOmAdd" tabindex="21" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="codTipoBeneficiario">Tipo Beneficiário: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codTipoBeneficiarioAdd" name="codTipoBeneficiario" class="form-control select2-hidden-accessible" data-select2-id="codTipoBeneficiarioAdd" tabindex="22" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
							</div>
						</div>
					</div>



					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">CONTATO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<div class="col-12 col-sm-12">
								<div class="card card-primary card-tabs">
									<div class="card-header p-0 pt-1">
										<ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="custom-tabs-one-homeAdd-tab" data-toggle="pill" href="#custom-tabs-one-homeAdd" role="tab" aria-controls="custom-tabs-one-homeAdd" aria-selected="true">Contato Principal</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="custom-tabs-one-profileAdd-tab" data-toggle="pill" href="#custom-tabs-one-profileAdd" role="tab" aria-controls="custom-tabs-one-profileAdd" aria-selected="false">Outros Contatos</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="custom-tabs-one-tabContent">
											<div class="tab-pane fade show active" id="custom-tabs-one-homeAdd" role="tabpanel" aria-labelledby="custom-tabs-one-homeAdd-tab">
												<div class="row">
													<div class="col-sm-4">
														<label for="emailPessoal">Email Pessoal: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="23" type="text" autocomplete="off" id="emailPessoalAdd" name="emailPessoal" class="form-control" placeholder="Email Pessoal" maxlength="40">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-at"></span>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-2">
														<label for="celular">Celular: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="24" required="" type="text" autocomplete="off" id="celularAdd" name="celular" class="form-control" placeholder="Celular" maxlength="16">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-mobile-alt"></span>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-6">
														<label for="endereco">Endereço: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="25" required="" type="text" autocomplete="off" id="enderecoAdd" name="endereco" class="form-control" placeholder="Endereço" maxlength="200">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-map-marker-alt"></span>
																</div>
															</div>
														</div>
													</div>
												</div>

												<div class="row">

													<div class="col-sm-3">
														<label for="cep">CEP: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="26" required="" type="text" autocomplete="off" id="cepAdd" name="cep" class="form-control" placeholder="CEP" maxlength="9">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-map-marker-alt"></span>
																</div>
															</div>
														</div>
													</div>
												</div>

											</div>
											<div class="tab-pane fade" id="custom-tabs-one-profileAdd" role="tabpanel" aria-labelledby="custom-tabs-one-profileAdd-tab">
												<div class="col-sm-4">
													<button type="button" class="btn btn-block btn-primary  btn-xs" onclick="modalOutrosContatos()" title="Adicionar"> <i class="fa fa-plus"></i> Adicionar</button>
												</div>

												<table id="data_outrosContatosAdd" class="table table-striped table-hover table-sm">
													<thead>
														<tr>
															<th>Código</th>
															<th>Tipo</th>
															<th>Nome Contato</th>
															<th>Parentesco</th>
															<th>Nº Contato</th>
															<th>Observações</th>
															<th style="text-align:center">Ações</th>
														</tr>
													</thead>
												</table>

											</div>

										</div>
									</div>
									<!-- /.card -->
								</div>
							</div>
						</div>
					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">OUTROS</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div class="row">
								<div class="col-sm-3">
									<label for="codStatusCadastroPaciente">Status Cadastro: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codStatusCadastroPacienteAdd" name="codStatusCadastroPaciente" class="form-control select2-hidden-accessible" data-select2-id="codStatusCadastroPacienteAdd" tabindex="27" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>

								<div class="col-sm-3">
									<label for="cep">Validade: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="28" required="" type="date" id="validadeAdd" name="validade" class="form-control" placeholder="Validade">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-map-marker-alt"></span>
											</div>
										</div>
									</div>
								</div>


								<div class="col-sm-3">
									<label for="codRaca">Raça: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codRacaAdd" name="codRaca" class="form-control select2-hidden-accessible" data-select2-id="codStatusCadastroPacienteAdd" tabindex="29" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="codTipoSanguineo">Tipo Sanguineo: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codTipoSanguineoAdd" name="codTipoSanguineo" class="form-control select2-hidden-accessible" data-select2-id="codTipoSanguineo" tabindex="30" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>



							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label for="informacoesComplementares"> Informações Complementares : <span class="text-danger">*</span> </label>
										<textarea tabindex="31" cols="40" rows="5" id="informacoesComplementaresAdd" name="informacoesComplementares" class="form-control" placeholder="Descrição " required></textarea>
									</div>
								</div>

							</div>

						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="button" class="btn btn-block btn-primary  btn-xs" onclick="adicionarPaciente(<?php echo session()->codOrganizacao ?>)" title="Adicionar">Adicionar</button>
							<button type="button" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>

			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<div id="perfilPacienteModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 id="tituloPerfilModal" class="modal-title text-white" id="info-header-modalLabel"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="row">
					<div class="col-md-4">

						<!-- Profile Image -->
						<div class="card card-primary card-outline">
							<div class="card-body box-profile">
								<div class="text-center">
									<div id="fotoPerfilCadastroPerfil"></div>
								</div>

								<h3 class="profile-username text-center">
									<div style="font-size:20px; font-weight: bold;" id="nomeCompletoPerfil"></div>
								</h3>

								<h3 style="font-size:16px; " class="profile-username text-center">
									<div id="nomeTipoBeneficiarioPerfil"></div>
								</h3>


								<h3 style="font-size:16px; " class="profile-username text-center">
									<div id="descricaoCargoPerfil"></div>
								</h3>

							</div>
							<!-- /.card-body -->
						</div>
						<!-- /.card -->

						<!-- About Me Box -->
						<div class="card card-primary">
							<div class="card-header">
								<h3 class="card-title">Informações Complementares</h3>
							</div>
							<!-- /.card-header -->
							<div class="card-body">

								<strong><i class="fas fa-map-marker-alt mr-1"></i> CPF</strong>
								<span id="cpfPerfil" class="text-muted">
								</span>
								<hr>

								<strong><i class="fas fa-map-marker-alt mr-1"></i> PREC-CP</strong>
								<span id="codBenPerfil" class="text-muted">
								</span>
								<hr>

								<strong><i class="fas fa-id-card-alt"></i> Endereço</strong>
								<span id="enderecoPerfil" class="text-muted">
								</span>
								<hr>

								<strong><i class="fas fa-at"></i> Email</strong>
								<span id="emailPessoalPerfil" class="text-muted"></span>
								<hr>

								<strong><i class="fas fa-mobile-alt"></i> Celular</strong>
								<span id="celularPerfil" class="text-muted">
								</span>
								<hr>

								<strong><i class="fas fa-calendar-day"></i> Validade </strong>
								<span id="validadePerfil" class="text-muted">
								</span>
								<hr>

								<strong><i class="fas fa-calendar-day"></i> Informações Complementares </strong>
								<span id="informacoesComplementaresPerfil" class="text-muted">
								</span>
								<hr>
							</div>
							<!-- /.card-body -->
						</div>
						<!-- /.card -->
					</div>
					<!-- /.col -->
					<div class="col-md-8">

						<div class="card">

							<div class="card-body">
								<div class="row">

									<div class="col-md-4">
										<!-- small box -->
										<div class="small-box bg-info">
											<div class="inner">
												<h4> Nº
													<span id="codProntuarioInfo"></span>
												</h4>

												<p>PRONTUÁRIO</p>
											</div>
											<div class="icon">
												<i class="ion ion-bag"></i>
											</div>
										</div>

									</div>

									<div class="col-md-4">
										<div id="codStatusCadastroPacienteColor" class="small-box">
											<div class="inner">
												<h4><span id="codStatusCadastroPacienteInfo"></span></h4>

												<p>STATUS</p>
											</div>
											<div class="icon">
												<i class="ion ion-bag"></i>
											</div>
										</div>

									</div>

									<div class="col-md-4">
										<!-- small box -->
										<div class="small-box bg-warning">
											<div class="inner">
												<h4><span id="idadeInfo"></span></h4>

												<p>IDADE</p>
											</div>
											<div class="icon">
												<i class="ion ion-bag"></i>
											</div>
										</div>

									</div>
								</div>

							</div>

						</div>
						<div class="card">
							<div class="card-body">

								<div id="botoesPerfil">
								</div>
							</div>
						</div>


					</div>
				</div>

			</div>


			<div class="modal-footer">

			</div>



		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div id="prontuarioModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 id="tituloProntuarioModal" class="modal-title text-white" id="info-header-modalLabel">PRONTUÁRIO</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">



				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="prontuarios-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="atendimentoEmAberto-tab" data-toggle="pill" href="#atendimentoEmAberto" role="tab" aria-controls="atendimentoEmAberto" aria-selected="true">Atendimento/caso</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="custom-tabs-one-tabContent">
								<div class="tab-pane fade show active" id="atendimentoEmAberto" role="tabpanel" aria-labelledby="atendimentoEmAberto-tab">

									<div class="row">
										<div id="botaoIniciaAtendimentoProntuario"></div>
									</div>
									<table id="data_tableAtendimentos" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Especialidade</th>
												<th>Especialista</th>
												<th>Local</th>
												<th>Tipo Atendimento</th>
												<th>HDA</th>
												<th>Data Inicio</th>
												<th>Status</th>
												<th>Data Encerramento</th>
												<th style="text-align:center">Ações</th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>



			</div>
		</div>

	</div>
</div>




<div id="agendadosAmbulatorioModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 id="nomeLocalAtendimento" class="modal-title text-white"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">


				<div class="row">

					<div class="col-md-8">
						<div class="card card-secondary">
							<form style="margin-bottom:10px;margin-top:10px" id="filtroAgendadosForm" class="pl-3 pr-3">
								<input type="hidden" id="<?php echo csrf_token() ?>filtroAgendadosForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label for="codEspecialidadeAgendadosAdd"> Especialidade: <span class="text-danger">*</span> </label>
											<select id="codEspecialidadeAgendadosAdd" name="codEspecialidade" class="custom-select" required>
												<option value=""></option>
											</select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="codEspecialistaAgendadosAdd"> Especialista: <span class="text-danger">*</span> </label>
											<select id="codEspecialistaAgendadosAdd" name="codEspecialista" class="custom-select" required>
												<option></option>
											</select>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3">
										<div class="form-group">
											<label for="dataInicioAgendadosAdd"> Data Início: </label>
											<input type="date" id="dataInicioAgendadosAdd" name="dataInicio" class="form-control" dateISO="true" required>
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											<label for="dataEncerramentoAgendadosAdd"> Data Encerramento: </label>
											<input type="date" id="dataEncerramentoAgendadosAdd" name="dataEncerramento" class="form-control" dateISO="true" required>
										</div>
									</div>

								</div>

								<div>
									<button type="button" class="btn btn-primary" onclick="filtrarAgendados()" title="Procurar"> <i class="fas fa-filter"></i>Procurar</button>
								</div>

							</form>
						</div>
					</div>
					<div class="col-md-4">
						<div class="card card-secondary">
							<div style="margin-top:10px" class="bg-light text-dark" class="row">

								<div class="col-md-12">
									<div style="margin-bottom:10px;width:100% !important" id="botaoSala">
									</div>
								</div>
								<div class="col-md-12">
									<button type="button" onclick="showListaPacientes()" class="btn btn-block btn-outline-primary btn-lg" data-toggle="tooltip" data-placement="top" title="Adicionar" id="add-formatalhos-btn">
										<div><img style="width:60px" src="<?php echo base_url('/imagens/impressora.png') ?>">
										</div>
										<div>Imprimir Pacientes
										</div>
									</button>

								</div>
							</div>
						</div>
					</div>
				</div>





				<div class="row">
					<div class="col-md-12">
						<table id="data_tableagendamentos" class="table table-striped table-hover table-sm">
							<thead>
								<tr>
									<th>Paciente</th>
									<th>Especialidade</th>
									<th>Período</th>
									<th>Contato</th>
									<th>Confirmado</th>
									<th>Chegou</th>
									<th>Hora Chegada</th>
									<th>Tempo Espera</th>

									<th></th>
								</tr>
							</thead>
						</table>

					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div id="agendadosExamesModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 id="nomeLocalAtendimentoExames" class="modal-title text-white"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">


				<div class="row">

					<div class="col-md-8">
						<div class="card card-secondary">
							<form style="margin-bottom:10px;margin-top:10px" id="filtroExamesAgendadosForm" class="pl-3 pr-3">
								<input type="hidden" id="<?php echo csrf_token() ?>filtroExamesAgendadosForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label for="codExamesAgendadosAdd"> Exame: <span class="text-danger">*</span> </label>
											<select id="codExamesAgendadosAdd" name="codExame" class="custom-select" required>
												<option value=""></option>
											</select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="codEspecialistaExameAgendadosAdd"> Especialista: <span class="text-danger">*</span> </label>
											<select id="codEspecialistaExameAgendadosAdd" name="codEspecialista" class="custom-select" required>
												<option></option>
											</select>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3">
										<div class="form-group">
											<label for="dataInicioExameAgendadosAdd"> Data Início: </label>
											<input type="date" id="dataInicioExameAgendadosAdd" name="dataInicio" class="form-control" dateISO="true" required>
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											<label for="dataEncerramentoExameAgendadosAdd"> Data Encerramento: </label>
											<input type="date" id="dataEncerramentoExameAgendadosAdd" name="dataEncerramento" class="form-control" dateISO="true" required>
										</div>
									</div>

								</div>

								<div>
									<button type="button" class="btn btn-primary" onclick="filtrarExamesAgendados()" title="Procurar"> <i class="fas fa-filter"></i>Procurar</button>
								</div>

							</form>
						</div>
					</div>
					<div class="col-md-4">
						<div class="card card-secondary">
							<div style="margin-top:10px" class="bg-light text-dark" class="row">

								<div class="col-md-12">
									<div style="margin-bottom:10px;width:100% !important" id="botaoSalaExames">
									</div>
								</div>
								<div class="col-md-12">
									<button type="button" onclick="showListaPacientesExames()" class="btn btn-block btn-outline-primary btn-lg" data-toggle="tooltip" data-placement="top" title="Adicionar" id="add-formatalhos-btn">
										<div><img style="width:60px" src="<?php echo base_url('/imagens/impressora.png') ?>">
										</div>
										<div>Imprimir Pacientes
										</div>
									</button>

								</div>
							</div>
						</div>
					</div>
				</div>





				<div class="row">
					<div class="col-md-12">
						<table id="data_tableexames" class="table table-striped table-hover table-sm">
							<thead>
								<tr>
									<th>Paciente</th>
									<th>Exame</th>
									<th>Observações</th>
									<th>Período</th>
									<th>Contato</th>
									<th>Confirmado</th>
									<th>Chegou</th>
									<th>Hora Chegada</th>
									<th>Tempo Espera</th>

									<th></th>
								</tr>
							</thead>
						</table>

					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div id="iniciarAtendimentoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 id="tituloIniciarAtendimentoModal" class="modal-title text-white" id="info-header-modalLabel">INICIAR ATENDIMENTO</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="row">
					<!-- URGENCIA EMERGENCIA !-->


					<div class="col-md-4">
						<button onclick="iniciarAtendimentoUrgenciaEmergencia()" type="button" class="btn btn-block btn-outline-primary btn-lg">
							<div class="text-center">
								<img style="width:160px" src="<?php echo base_url('imagens/urgenciaemergencia.png') ?>">
							</div>
							<div style="font-size:20px;font-weight: bold;" class="text-center">URGÊNCIA/EMERGÊNCIA</div>
						</button>
					</div>





					<!-- CONSULTA AMBULATÓRIAL !-->
					<div class="col-md-4">
						<button onclick="iniciarAtendimentoAmbulatorio()" type="button" class="btn btn-block btn-outline-primary btn-lg">
							<div class="text-center">
								<img style="width:190px" src="<?php echo base_url('imagens/atendimentomedico.png') ?>">
							</div>
							<div style="font-size:20px;font-weight: bold;" class="text-center">ATENDIMENTO AMBULATÓRIO</div>
						</button>
					</div>


					<!-- EXAME !-->
					<div class="col-md-4">
						<button type="button" class="btn btn-block btn-outline-primary btn-lg">
							<div class="text-center">
								<img style="width:160px" src="<?php echo base_url('imagens/exame.png') ?>">
							</div>
							<div style="font-size:20px;font-weight: bold;" class="text-center">EXAME</div>
					</div>
				</div>
				<div style="margin-top:20px" class="row">
					<!-- INTERNAÇÃO !-->

					<div class="col-md-4">
						<button type="button" class="btn btn-block btn-outline-primary btn-lg">
							<div class="text-center">
								<img style="width:160px" src="<?php echo base_url('imagens/internacao.png') ?>">
							</div>
							<div style="font-size:20px;font-weight: bold;" class="text-center">INTERNAÇÃO</div>
					</div>
				</div>

			</div>
		</div>

	</div>

</div>

<div id="editPacienteModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 id="tituloEditPacienteModal" class="modal-title text-white" id="info-header-modalLabel">ATUALIZAÇÃO CADASTRO</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<form id="editPacienteForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>editPacienteForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<input type="hidden" id="codPacienteEdit" name="codPaciente" class="form-control" placeholder="Código" maxlength="11" required="">
					<input type="hidden" id="codOrganizacaoEdit" name="codOrganizacao" value=<?php echo session()->codOrganizacao ?> class="form-control" placeholder="CodOrganizacao" maxlength="11" value="1">

					<div class="row">

						<div class="col-sm-3">
							<label for="fotoPerfil">Foto Perfil: </label>
							<img alt="" id="fotoPerfilFormularioEdit" style="width:100px">
							<div id="fotoPerfilCadastroEdit"></div>

							<button style="width:160px; margin-bottom:5px" type="button" class="btn btn-block btn-primary  btn-xs" onclick="trocarFoto()" title="Tirar Foto">Trocar Foto</button>

						</div>


					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">DOCUMENTO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div class="row">

								<div class="col-sm-7">
									<label for="nomeCompleto">Nome Completo: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="10" required="" type="text" autocomplete="off" id="nomeCompletoEdit" name="nomeCompleto" class="form-control" placeholder="Nome Completo" maxlength="100">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-user"></span>
											</div>
										</div>
									</div>

								</div>
								<div class="col-sm-1">
									<label for="sexo">Sexo: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="sexoEdit" name="sexo" class="form-control" data-select2-id="sexoEdit" tabindex="11" aria-hidden="true">
											<option value=""></option>
											<option value="M">M</option>
											<option value="F">F</option>

										</select>
									</div>
								</div>

								<div class="col-sm-2">
									<label for="dataNascimento">Data Nascimento: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="12" required="" type="date" id="dataNascimentoEdit" name="dataNascimento" class="form-control" placeholder="Data Nascimento">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-calendar-day"></span>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-2">
									<label for="dataInicioEmpresa">Data de Praça:</label>
									<div class="input-group mb-3">
										<input tabindex="13" type="date" id="dataInicioEmpresaEdit" name="dataInicioEmpresa" class="form-control" placeholder="Data Ingresso Empresa">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-calendar-day"></span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-sm-4">
									<label for="conta">Nº Beneficiário: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="14" required="" type="text" id="codBenEdit" oninput="numberOnly(this.id);" name="codBen" class="form-control" placeholder="Informe o Nº PRECCP,FUSMA ou FUNSA" maxlength="11">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-user"></span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<label for="cpf">CPF: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="15" required="" type="text" autocomplete="off" id="cpfEdit" name="cpf" class="form-control" placeholder="cpf" maxlength="14">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-4">
									<label for="identidade">Identidade: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="16" required="" type="text" id="identidadeEdit" oninput="numberOnly(this.id);" name="identidade" class="form-control" placeholder="Identidade" maxlength="15">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-sm-6">
									<label for="nomePaiEdit">Nome do Pai: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="17" required="" type="text" autocomplete="off" id="nomePaiEdit" name="nomePai" class="form-control" placeholder="Nome do Pai" maxlength="60">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-6">
									<label for="nomeMaeEdit">Nome da Mãe: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="18" required="" type="text" autocomplete="off" id="nomeMaeEdit" name="nomeMae" class="form-control" placeholder="Nome da Mãe" maxlength="60">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-id-card-alt"></span>
											</div>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">CLASSIFICAÇÃO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<div class="row">
								<div class="col-sm-2">
									<label for="forca">Força: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="forcaEdit" name="codForca" class="form-control select2-hidden-accessible" data-select2-id="forcaEdit" tabindex="19" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>

								<div class="col-sm-3">
									<label for="Cargo">Posto/Graduação: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codCargoEdit" name="codCargo" class="form-control select2-hidden-accessible" data-select2-id="codCargoEdit" tabindex="20" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="codOmEdit">Organização de Vinculo: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codOmEdit" name="codOm" class="form-control select2-hidden-accessible" data-select2-id="codOmEdit" tabindex="21" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="codTipoBeneficiario">Tipo Beneficiário: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codTipoBeneficiarioEdit" name="codTipoBeneficiario" class="form-control select2-hidden-accessible" data-select2-id="codTipoBeneficiarioEdit" tabindex="22" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
							</div>
						</div>
					</div>



					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">CONTATO</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">

							<div class="col-12 col-sm-12">
								<div class="card card-primary card-tabs">
									<div class="card-header p-0 pt-1">
										<ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="custom-tabs-one-home-tab" data-toggle="pill" href="#custom-tabs-one-home" role="tab" aria-controls="custom-tabs-one-home" aria-selected="true">Contato Principal</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="custom-tabs-one-profile-tab" data-toggle="pill" href="#custom-tabs-one-profile" role="tab" aria-controls="custom-tabs-one-profile" aria-selected="false">Outros Contatos</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="custom-tabs-one-tabContent">
											<div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
												<div class="row">
													<div class="col-sm-4">
														<label for="emailPessoal">Email Pessoal: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="23" type="text" autocomplete="off" id="emailPessoalEdit" name="emailPessoal" class="form-control" placeholder="Email Pessoal" maxlength="40">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-at"></span>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-2">
														<label for="celular">Celular: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="24" required="" type="text" autocomplete="off" id="celularEdit" name="celular" class="form-control" placeholder="Celular" maxlength="16">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-mobile-alt"></span>
																</div>
															</div>
														</div>
													</div>
													<div class="col-sm-6">
														<label for="endereco">Endereço: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="25" required="" type="text" autocomplete="off" id="enderecoEdit" name="endereco" class="form-control" placeholder="Endereço" maxlength="200">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-map-marker-alt"></span>
																</div>
															</div>
														</div>
													</div>
												</div>

												<div class="row">

													<div class="col-sm-3">
														<label for="cep">CEP: <span class="text-danger">*</span></label>
														<div class="input-group mb-3">
															<input tabindex="26" required="" type="text" autocomplete="off" id="cepEdit" name="cep" class="form-control" placeholder="CEP" maxlength="9">
															<div class="input-group-append">
																<div class="input-group-text">
																	<span class="fas fa-map-marker-alt"></span>
																</div>
															</div>
														</div>
													</div>
												</div>

											</div>
											<div class="tab-pane fade" id="custom-tabs-one-profile" role="tabpanel" aria-labelledby="custom-tabs-one-profile-tab">
												<div class="col-sm-4">
													<button type="button" class="btn btn-block btn-primary  btn-xs" onclick="modalOutrosContatosEdit()" title="Adicionar"> <i class="fa fa-plus"></i> Adicionar</button>
												</div>

												<table id="data_outrosContatosEdit" class="table table-striped table-hover table-sm">
													<thead>
														<tr>
															<th>Código</th>
															<th>Tipo</th>
															<th>Nome Contato</th>
															<th>Parentesco</th>
															<th>Nº Contato</th>
															<th>Observações</th>
															<th style="text-align:center">Ações</th>
														</tr>
													</thead>
												</table>

											</div>

										</div>
									</div>
									<!-- /.card -->
								</div>
							</div>
						</div>
					</div>


					<div class="card card-secondary">
						<div class="card-header">
							<h3 class="card-title">OUTROS</h3>
						</div>
						<!-- /.card-header -->
						<div class="card-body">
							<div class="row">
								<div class="col-sm-3">
									<label for="codStatusCadastroPaciente">Status Cadastro: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codStatusCadastroPacienteEdit" name="codStatusCadastroPaciente" class="form-control select2-hidden-accessible" data-select2-id="codStatusCadastroPacienteEdit" tabindex="27" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="cep">Validade: <span class="text-danger">*</span></label>
									<div class="input-group mb-3">
										<input tabindex="28" required="" type="date" id="validadeEdit" name="validade" class="form-control" placeholder="Validade">
										<div class="input-group-append">
											<div class="input-group-text">
												<span class="fas fa-map-marker-alt"></span>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-3">
									<label for="codRaca">Raça: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select tabindex="29" style="width:86%" required="" id="codRacaEdit" name="codRaca" class="form-control select2-hidden-accessible" data-select2-id="codStatusCadastroPacienteEdit" tabindex="-1" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>
								<div class="col-sm-3">
									<label for="codTipoSanguineo">Tipo Sanguineo: <span class="text-danger">*</span> </label>
									<div class="input-group mb-3">
										<select style="width:86%" required="" id="codTipoSanguineoEdit" name="codTipoSanguineo" class="form-control select2-hidden-accessible" data-select2-id="codTipoSanguineo" tabindex="30" aria-hidden="true">
											<option value=""></option>

										</select>
									</div>
								</div>



							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label for="informacoesComplementares"> Descrição : <span class="text-danger">*</span> </label>
										<textarea tabindex="31" cols="40" rows="5" id="informacoesComplementaresEdit" name="informacoesComplementares" class="form-control" placeholder="Descrição " required></textarea>
									</div>
								</div>

							</div>

						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="button" class="btn btn-block btn-primary  btn-xs" onclick="salvarPaciente()" title="Salvar">Salvar</button>
							<button type="button" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>

			</div>


			<div class="modal-footer">

				<div>Última Alteração:
					<span id="ultimaAuteracaoEdit"></span>
				</div>
			</div>



		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div id="modalPacientesVCARD" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Lista de Pacientes VCARD</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div><span>Autor:</span><span id="listaVCARD"></span></div>

			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->




<div style="width:600px" id="showPacientesExameModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Confirmaçao do Exame</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div id="nomePacienteExame"></div>
				<div id="dadosConfirmacaoExame"></div>

				<form autocomplete="off" id="escolhaPacienteExameForm" class="pl-3 pr-3">
					<div class="row">
						<input type="hidden" id="<?php echo csrf_token() ?>escolhaPacienteForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

						<input type="hidden" id="codPacienteMarcacaoExame" name="codPacienteMarcacao" class="form-control" placeholder="codExame" maxlength="11" required>
						<input type="hidden" id="codExameMarcacao" name="codExame" class="form-control" placeholder="codExame" maxlength="11" required>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="button" onclick="marcarPacienteExame()" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" title="Agendar Agora" id="add-formatalhos-btn">Agendar Agora</button>
							<button type="button" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div style="width:600px" id="showPacientesModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Confirmaçao do Agendamento</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div id="nomePaciente"></div>
				<div id="dadosConfirmacao"></div>

				<form autocomplete="off" id="escolhaPacienteForm" class="pl-3 pr-3">
					<div class="row">
						<input type="hidden" id="<?php echo csrf_token() ?>escolhaPacienteForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

						<input type="hidden" id="codPacienteMarcacao" name="codPacienteMarcacao" class="form-control" placeholder="codAgendamento" maxlength="11" required>
						<input type="hidden" id="codAgendamentoMarcacao" name="codAgendamento" class="form-control" placeholder="codAgendamento" maxlength="11" required>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="button" onclick="marcarPaciente()" class="btn btn-xs btn-primary" data-toggle="tooltip" data-placement="top" title="Agendar Agora" id="add-formatalhos-btn">Agendar Agora</button>
							<button type="button" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div id="tipoImpressoraModal" class="modal fade col-md-6" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Tipo de Impressora</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div style="margin-bottom:10px;font-size:20px">
					Selecione o modelo de impressão de papel
				</div>

				<div id="botoesImprimirComprovante" class="row">
				</div>
			</div>


		</div>
	</div><!-- /.modal-content -->
</div>


<div id="tipoImpressoraExameModal" class="modal fade col-md-6" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Tipo de Impressora</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div style="margin-bottom:10px;font-size:20px">
					Selecione o modelo de impressão de papel
				</div>

				<div id="botoesImprimirComprovanteExame" class="row">
				</div>
			</div>


		</div>
	</div><!-- /.modal-content -->
</div>


<div id="atendimentosCondutasEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosCondutasEditModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="row">
					<div class="col-md-2 text-right">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="imprimirConduta()" title="Imprimir Conduta">
								<div><i class="fas fa-print fa-1x" aria-hidden="true"></i></div>
								Imprimir
							</button>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosCondutasEdit"></div>
						<div id="cpfPacienteAtendimentosCondutasEdit"></div>
					</div>
				</div>

				<input type="hidden" id="codAtendimentoCondutasEdit">


				<div class="row">
					<div class="col-md-12">
						<textarea id="condutasTextareaEdit" name="condutasTextarea" class="form-control"></textarea>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosCondutasEdit"></div>
					</div>
				</div>

				<div style="margin-top:10px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosCondutasEdit"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosCondutasEdit"></div>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div id="listaModelosEvolucoesModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white">MODELOS DE EVOLUÇÕES</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="modelosEvolucoes-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="modelosEvolucoes-meusModelos-tab" data-toggle="pill" href="#modelosEvolucoes-meusModelos" role="tab" aria-controls="modelosEvolucoes-meusModelos" aria-selected="true">Meus Modelos</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="modelosEvolucoes-outrosModelos-tab" data-toggle="pill" href="#modelosEvolucoes-outrosModelos" role="tab" aria-controls="modelosEvolucoes-outrosModelos" aria-selected="false">Outros Modelos</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="modelosEvolucoes-tabContent">
								<div class="tab-pane fade active show" id="modelosEvolucoes-meusModelos" role="tabpanel" aria-labelledby="modelosEvolucoes-meusModelos-tab">

									<table id="data_tablemeusmodelosevolucoes" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Título</th>
												<th>Conteúdo</th>
												<th>Data Criação</th>
												<th>Autor</th>
												<th></th>
											</tr>
										</thead>
									</table>

								</div>
								<div class="tab-pane fade" id="modelosEvolucoes-outrosModelos" role="tabpanel" aria-labelledby="modelosEvolucoes-outrosModelos-tab">

									<table id="data_tableoutrosmodelosevolucoes" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Título</th>
												<th>Conteúdo</th>
												<th>Data Criação</th>
												<th>Autor</th>
												<th></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>


			</div>
		</div>
	</div>
</div>
<div id="listaModelosCondutasModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white">MODELOS DE CONDUTAS</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="modelosCondutas-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="modelosCondutas-meusModelos-tab" data-toggle="pill" href="#modelosCondutas-meusModelos" role="tab" aria-controls="modelosCondutas-meusModelos" aria-selected="true">Meus Modelos</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="modelosCondutas-outrosModelos-tab" data-toggle="pill" href="#modelosCondutas-outrosModelos" role="tab" aria-controls="modelosCondutas-outrosModelos" aria-selected="false">Outros Modelos</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="modelosCondutas-tabContent">
								<div class="tab-pane fade active show" id="modelosCondutas-meusModelos" role="tabpanel" aria-labelledby="modelosCondutas-meusModelos-tab">

									<table id="data_tablemeusmodeloscondutas" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Título</th>
												<th>Conteúdo</th>
												<th>Data Criação</th>
												<th>Autor</th>
												<th></th>
											</tr>
										</thead>
									</table>

								</div>
								<div class="tab-pane fade" id="modelosCondutas-outrosModelos" role="tabpanel" aria-labelledby="modelosCondutas-outrosModelos-tab">

									<table id="data_tableoutrosmodeloscondutas" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Título</th>
												<th>Conteúdo</th>
												<th>Data Criação</th>
												<th>Autor</th>
												<th></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>


			</div>
		</div>
	</div>
</div>


<div id="listaModelosPareceresModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white">MODELOS DE PARECERES</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="modelosPareceres-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="modelosPareceres-meusModelos-tab" data-toggle="pill" href="#modelosPareceres-meusModelos" role="tab" aria-controls="modelosPareceres-meusModelos" aria-selected="true">Meus Modelos</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="modelosPareceres-outrosModelos-tab" data-toggle="pill" href="#modelosPareceres-outrosModelos" role="tab" aria-controls="modelosPareceres-outrosModelos" aria-selected="false">Outros Modelos</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="modelosPareceres-tabContent">
								<div class="tab-pane fade active show" id="modelosPareceres-meusModelos" role="tabpanel" aria-labelledby="modelosPareceres-meusModelos-tab">

									<table id="data_tablemeusmodelospareceres" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Título</th>
												<th>Conteúdo</th>
												<th>Data Criação</th>
												<th>Autor</th>
												<th></th>
											</tr>
										</thead>
									</table>

								</div>
								<div class="tab-pane fade" id="modelosPareceres-outrosModelos" role="tabpanel" aria-labelledby="modelosPareceres-outrosModelos-tab">

									<table id="data_tableoutrosmodelospareceres" class="table table-striped table-hover table-sm">
										<thead>
											<tr>
												<th>Código</th>
												<th>Título</th>
												<th>Conteúdo</th>
												<th>Data Criação</th>
												<th>Autor</th>
												<th></th>
											</tr>
										</thead>
									</table>
								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>


			</div>
		</div>
	</div>
</div>


<div id="atendimentosPareceresEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosPareceresEditModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="row">
					<div class="col-md-2 text-right">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="imprimirParecer()" title="Imprimir Parecer">
								<div><i class="fas fa-print fa-1x" aria-hidden="true"></i></div>
								Imprimir
							</button>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosParecerEdit"></div>
						<div id="cpfPacienteAtendimentosParecerEdit"></div>
					</div>
				</div>

				<input type="hidden" id="codAtendimentoParecerEdit">


				<div class="row">
					<div class="col-md-12">
						<textarea id="parecerTextareaEdit" name="parecerTextarea" class="form-control"></textarea>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosParecerEdit"></div>
					</div>
				</div>

				<div style="margin-top:10px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosParecerEdit"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosParecerEdit"></div>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>



<div id="atendimentosEvolucoesEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosEvolucoesEditModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="row">
					<div class="col-md-2 text-right">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="imprimirEvolucao()" title="Imprimir Evolucao">
								<div><i class="fas fa-print fa-1x" aria-hidden="true"></i></div>
								Imprimir
							</button>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosEvolucoesEdit"></div>
						<div id="cpfPacienteAtendimentosEvolucoesEdit"></div>
					</div>
				</div>

				<input type="hidden" id="codAtendimentoEvolucoesEdit">


				<div class="row">
					<div class="col-md-12">
						<textarea id="evolucoesTextareaEdit" name="evolucoesTextarea" class="form-control"></textarea>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosEvolucoesEdit"></div>
					</div>
				</div>

				<div style="margin-top:10px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosEvolucoesEdit"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosEvolucoesEdit"></div>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>

<div id="atendimentosCondutasImpressaoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div style="margin-left:50px;margin-right:50px" id="areaImpressaoConduta" class="modal-body">


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>




				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosCondutasImpressao"></div>
						<div id="cpfPacienteAtendimentosCondutasImpressao"></div>
					</div>
				</div>


				<div style="margin-top:30px" class="row">
					<div class="col-md-12">
						<div id="condutaImpressao"></div>
					</div>
				</div>



				<div style="margin-top:70px" class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosCondutasImpressao"></div>
					</div>
				</div>

				<div style="margin-top:70px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosCondutasImpressao"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosCondutasImpressao"></div>
					</div>
				</div>



				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>



<div id="atendimentosPrescricaoImpressaoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div style="margin-left:10px;margin-right:10px;margin-bottom:50px" id="areaImpressaoPrescricao" class="modal-body">


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>


				<div style="margin-top:20px" class="row">
					<div class="col-md-12">
						<div id="conteudoImpressaoPrescricao"></div>
					</div>
				</div>



				<div style="margin-top:20px" class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>

<div id="atendimentosParecerImpressaoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div style="margin-left:50px;margin-right:50px" id="areaImpressaoParecer" class="modal-body">


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>




				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosParecerImpressao"></div>
						<div id="cpfPacienteAtendimentosParecerImpressao"></div>
					</div>
				</div>


				<div style="margin-top:30px" class="row">
					<div class="col-md-12">
						<div id="parecerImpressao"></div>
					</div>
				</div>



				<div style="margin-top:70px" class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosParecerImpressao"></div>
					</div>
				</div>

				<div style="margin-top:70px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosParecerImpressao"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosParecerImpressao"></div>
					</div>
				</div>



				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>



<div id="atendimentosEvolucoesImpressaoModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div style="margin-left:50px;margin-right:50px" id="areaImpressaoEvolucao" class="modal-body">


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>




				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosEvolucoesImpressao"></div>
						<div id="cpfPacienteAtendimentosEvolucoesImpressao"></div>
					</div>
				</div>


				<div style="margin-top:30px" class="row">
					<div class="col-md-12">
						<div id="evolucaoImpressao"></div>
					</div>
				</div>



				<div style="margin-top:70px" class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosEvolucoesImpressao"></div>
					</div>
				</div>

				<div style="margin-top:70px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosEvolucoesImpressao"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosEvolucoesImpressao"></div>
					</div>
				</div>



				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>



<div id="atendimentosEvolucoesAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosEvolucoesAddModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>

			<div class="modal-body">


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosEvolucoesAdd"></div>
						<div id="cpfPacienteAtendimentosEvolucoesAdd"></div>
					</div>
				</div>


				<input type="hidden" id="codAtendimentoEvolucoesAdd">


				<div class="row">
					<div class="col-md-12">
						<textarea id="evolucoesTextareaAdd" name="evolucoesTextarea" class="form-control"></textarea>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosEvolucoesAdd"></div>
					</div>
				</div>

				<div style="margin-top:10px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosEvolucoesAdd"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosEvolucoesAdd"></div>
					</div>
				</div>



				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div id="atendimentosCondutasAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosCondutasAddModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">


				<div class="row">
					<div class="col-md-12">
						<?php echo session()->cabecalho; ?>
					</div>
				</div>

				<div class="row">
					<div class="col-md-12">
						<div id="nomePacienteAtendimentosCondutasAdd"></div>
						<div id="cpfPacienteAtendimentosCondutasAdd"></div>
					</div>
				</div>


				<input type="hidden" id="codAtendimentoCondutasAdd">


				<div class="row">
					<div class="col-md-12">
						<textarea id="condutasTextareaAdd" name="condutasTextarea" class="form-control"></textarea>
					</div>
				</div>


				<div class="row">
					<div class="col-md-12">
						<div class="text-right" id="dataCriacaoAtendimentosCondutasAdd"></div>
					</div>
				</div>

				<div style="margin-top:10px" class="row">
					<div class="col-md-12">
						<div style="font-weight: bold;" class="text-center" id="nomeEspecialistaAtendimentosCondutasAdd"></div>
						<div style="font-weight: bold;" class="text-center" id="numeroConselhoAtendimentosCondutasAdd"></div>
					</div>
				</div>



				<div class="row">
					<div class="col-md-12">
						<?php echo session()->rodape; ?>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>

<div id="atendimentosPrescricoesAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosPrescricoesAddModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="prescricoes-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="prescricoes-prescricao-tab" data-toggle="pill" href="#prescricoes-prescricao" role="tab" aria-controls="prescricoes-prescricao" aria-selected="true">Prescrição</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="prescricoes-tabContent">
								<div class="tab-pane fade show active" id="prescricoes-prescricao" role="tabpanel" aria-labelledby="prescricoes-prescricao-tab">


									<div class="row">
										<div class="col-md-12">
											<?php echo session()->cabecalho; ?>
										</div>
									</div>

									<input type="hidden" id="codAtendimentoPrescricaoEdit">

									<div class="row">
										<div class="col-md-3">
											<div class="form-group">
												<label for="dataInicioPrescricaoAdd"> Data Início: </label>
												<input type="date" id="dataInicioPrescricaoAdd" name="dataInicio" class="form-control" dateiso="true" required>
											</div>
										</div>

										<div class="col-md-3">
											<div class="form-group">
												<label for="dataEncerramentoPrescricaoAdd"> Data Encerramento: </label>
												<input type="date" id="dataEncerramentoPrescricaoAdd" name="dataEncerramento" class="form-control" dateiso="true" required>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<textarea id="prescricaoTextareaAdd" name="prescricaoTextarea" class="form-control"></textarea>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<?php echo session()->rodape; ?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>

			</div>
		</div>
	</div>
</div>
<div id="atendimentosPareceresAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosPareceresAddModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="pareceres-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="pareceres-parecer-tab" data-toggle="pill" href="#pareceres-parecer" role="tab" aria-controls="pareceres-parecer" aria-selected="true">Parecer</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="pareceres-tabContent">
								<div class="tab-pane fade show active" id="pareceres-prescricao" role="tabpanel" aria-labelledby="pareceres-parecer-tab">


									<div class="row">
										<div class="col-md-12">
											<?php echo session()->cabecalho; ?>
										</div>
									</div>

									<input type="hidden" id="codAtendimentoParecerEdit">

									<div id="especialidadeParecerAdd">

									</div>


									<div class="row">
										<div class="col-md-12">
											<textarea id="parecerTextareaAdd" name="parecerTextarea" class="form-control"></textarea>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<?php echo session()->rodape; ?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div id="atendimentosPrescricoesCloneModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white">Clonar Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">



				<input type="hidden" id="codAtendimentoPrescricaoCloneEdit">

				<div class="row">
					<div class="col-md-2">
						<div class="form-group">
							<div class="row">
								Medicamentos
							</div>
							<div class="row">
								<div class="icheck-primary d-inline center">
									<style>
										input[type=checkbox] {
											transform: scale(1.8);
											margin-left: 10px
										}
									</style>
									<input id="clonarMedicamentosAdd" name="medicamentos" type="checkbox" checked>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<div class="row">
								Kits
							</div>
							<div class="row">
								<div class="icheck-primary d-inline center">
									<style>
										input[type=checkbox] {
											transform: scale(1.8);
											margin-left: 10px
										}
									</style>
									<input id="clonarKitsAdd" name="kits" type="checkbox" checked>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<div class="row">
								Materiais
							</div>
							<div class="row">
								<div class="icheck-primary d-inline center">
									<style>
										input[type=checkbox] {
											transform: scale(1.8);
											margin-left: 10px
										}
									</style>
									<input id="clonarMateriaisAdd" name="materiais" type="checkbox" checked>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<div class="row">
								Cuidados
							</div>
							<div class="row">
								<div class="icheck-primary d-inline center">
									<style>
										input[type=checkbox] {
											transform: scale(1.8);
											margin-left: 10px
										}
									</style>
									<input id="clonarCuidadosAdd" name="cuidados" type="checkbox" checked>
								</div>
							</div>
						</div>
					</div>


					<div class="col-md-2">
						<div class="form-group">
							<div class="row">
								Recomentações Dietas
							</div>
							<div class="row">
								<div class="icheck-primary d-inline center">
									<style>
										input[type=checkbox] {
											transform: scale(1.8);
											margin-left: 10px
										}
									</style>
									<input id="clonarDietasAdd" name="dietas" type="checkbox" checked>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-2">
						<div class="form-group">
							<div class="row">
								Outras Prescrições
							</div>
							<div class="row">
								<div class="icheck-primary d-inline center">
									<style>
										input[type=checkbox] {
											transform: scale(1.8);
											margin-left: 10px
										}
									</style>
									<input id="clonarOutrasAdd" name="outras" type="checkbox" checked>
								</div>
							</div>
						</div>
					</div>


				</div>

				<div class="row">
					<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="clonarPrescricaoAgora()"><i class="fa fa-edit"></i>Clonar agora</button>
				</div>

			</div>

		</div>
	</div>

</div>


<div id="atendimentosPrescricoesEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="atendimentosPrescricoesEditModalHeader"></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="prescricoesEdit-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="prescricoesEdit-prescricao-tab" data-toggle="pill" href="#prescricoesEdit-prescricao" role="tab" aria-controls="prescricoesEdit-prescricao" aria-selected="true">Prescrição</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="prescricoesEdit-medicamentos-tab" data-toggle="pill" href="#prescricoesEdit-medicamentos" role="tab" aria-controls="prescricoesEdit-medicamentos" aria-selected="false">Medicamentos</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="prescricoesEdit-kits-tab" data-toggle="pill" href="#prescricoesEdit-kits" role="tab" aria-controls="prescricoesEdit-kits" aria-selected="false">Kits</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="prescricoesEdit-material-tab" data-toggle="pill" href="#prescricoesEdit-material" role="tab" aria-controls="prescricoesEdit-material" aria-selected="false">Material</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="prescricoesEdit-cuidados-tab" data-toggle="pill" href="#prescricoesEdit-cuidados" role="tab" aria-controls="prescricoesEdit-cuidados" aria-selected="false">Cuidados de Enfermagem</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="prescricoesEdit-dietas-tab" data-toggle="pill" href="#prescricoesEdit-dietas" role="tab" aria-controls="prescricoesEdit-dietas" aria-selected="false">Dieta</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="prescricoesEdit-outras-tab" data-toggle="pill" href="#prescricoesEdit-outras" role="tab" aria-controls="prescricoesEdit-outras" aria-selected="false">Outras Prescrições</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="prescricoesEdit-tabContent">
								<div class="tab-pane fade show active" id="prescricoesEdit-prescricao" role="tabpanel" aria-labelledby="prescricoesEdit-prescricao-tab">


									<div class="row">
										<div class="col-md-12">
											<?php echo session()->cabecalho; ?>
										</div>
									</div>

									<input type="hidden" id="codAtendimentoPrescricaoEdit">

									<div class="row">
										<div class="col-md-3">
											<div class="form-group">
												<label for="dataInicioPrescricaoEdit"> Data Início: </label>
												<input type="date" id="dataInicioPrescricaoEdit" name="dataInicio" class="form-control" dateiso="true" required>
											</div>
										</div>

										<div class="col-md-3">
											<div class="form-group">
												<label for="dataEncerramentoPrescricaoEdit"> Data Encerramento: </label>
												<input type="date" id="dataEncerramentoPrescricaoEdit" name="dataEncerramento" class="form-control" dateiso="true" required>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<textarea id="prescricaoTextareaEdit" name="prescricaoTextarea" class="form-control"></textarea>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<?php echo session()->rodape; ?>
										</div>
									</div>
								</div>

								<div class="tab-pane fade" id="prescricoesEdit-medicamentos" role="tabpanel" aria-labelledby="prescricoesEdit-medicamentos-tab">

									<div class="row">
										<div class="col-md-4">
											<button id="botaoNovoMedicamento" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addprescricaoMedicamentos()"><i class="fa fa-edit"></i>Novo Medicamento</button>
										</div>

										<div class="col-md-4">
											<button id="botaoUsarModelo" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="usarModeloMedicamentos()"><i class="fa fa-edit"></i>Usar Modelos de Prescrição</button>
										</div>

										<div class="col-md-4">
											<button id="botaoSalvarModelo" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="salvarModeloMedicamentos()"><i class="fa fa-edit"></i>Salvar Modelo de Prescrição</button>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">

											<table id="data_tableprescricaoMedicamentos" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Código</th>
														<th>Item</th>
														<th>Qtde</th>
														<th>Und</th>
														<th>Via</th>
														<th>Parâmetros</th>
														<th>Classificação</th>
														<th>Observação</th>
														<th>Total</th>
														<th>Status</th>
														<th>Autor</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>

								</div>
								<div class="tab-pane fade" id="prescricoesEdit-material" role="tabpanel" aria-labelledby="prescricoesEdit-material-tab">



									<div class="row">
										<button id="botaoNovoMaterial" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addprescricoesMaterial()"><i class="fa fa-edit"></i>Novo Material</button>
									</div>

									<div class="row">
										<div class="col-md-12">
											<table id="data_tableprescricoesMaterial" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Código</th>
														<th>Material</th>
														<th>Qtde</th>
														<th>Observação</th>
														<th>Especialista</th>
														<th>Ult Atualização</th>
														<th>Status</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>


								</div>
								<div class="tab-pane fade" id="prescricoesEdit-kits" role="tabpanel" aria-labelledby="prescricoesEdit-kits-tab">


									<div class="row">
										<button id="botaoNovoKit" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addprescricoesKit()"><i class="fa fa-edit"></i>Novo kit</button>
									</div>

									<div class="row">
										<div class="col-md-12">
											<table id="data_tableprescricoesKit" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Código</th>
														<th>Kit</th>
														<th>Qtde</th>
														<th>Observação</th>
														<th>Especialista</th>
														<th>Ult Atualização</th>
														<th>Status</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>

								</div>
								<div class="tab-pane fade" id="prescricoesEdit-cuidados" role="tabpanel" aria-labelledby="prescricoesEdit-cuidados-tab">

									<div class="row">
										<button id="botaoNovoCuidado" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addprescricoesCuidados()"><i class="fa fa-edit"></i>Novo</button>
									</div>

									<div class="row">
										<div class="col-md-12">
											<table id="data_tableprescricoesCuidados" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Código</th>
														<th>Cuidado</th>
														<th>Observações</th>
														<th>Apraza</th>
														<th>Especialista</th>
														<th>Ult Atualização</th>
														<th>Status</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>

								</div>
								<div class="tab-pane fade" id="prescricoesEdit-dietas" role="tabpanel" aria-labelledby="prescricoesEdit-dietas-tab">

									<div class="row">
										<div class="col-md-12">
											<textarea id="dietaTextareaEdit" name="dietaTextarea" class="form-control"></textarea>
										</div>
									</div>


								</div>
								<div class="tab-pane fade" id="prescricoesEdit-outras" role="tabpanel" aria-labelledby="prescricoesEdit-outras-tab">




									<div class="row">
										<button id="botaoNovoOutra" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="addprescricoesOutras()"><i class="fa fa-edit"></i>Novo</button>
									</div>

									<div class="row">
										<div class="col-md-12">
											<table id="data_tableprescricoesOutras" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Código</th>
														<th>Tipo</th>
														<th>Descrição</th>
														<th>Apraza</th>
														<th>Especialista</th>
														<th>Ult Atualização</th>
														<th>Status</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>



								</div>
							</div>
						</div>
						<!-- /.card -->
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div id="addAtendimentosPrescricoesModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-top:10px" class="row">
					<div class="col-md-4">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="prescricao()" title="Adicionar">
								<div><i class="fas fa-edit fa-3x" aria-hidden="true"></i></div>
								<div>Ambulatorial</div>
							</button>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="prescricaoInternados()" title="Adicionar">
								<div><i class="fas fa-pills fa-3x" aria-hidden="true"></i></div>
								<div>Internados</div>
							</button>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div id="addAtendimentosCondutasModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Condutas</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-top:10px" class="row">
					<div class="col-md-4">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="prescricao()" title="Adicionar">
								<div><i class="fas fa-edit fa-3x" aria-hidden="true"></i></div>
								<div>Ambulatorial</div>
							</button>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<button style="margin-left:10px" type="button" class="btn btn-block btn-outline-primary btn-lg" onclick="prescricaoInternados()" title="Adicionar">
								<div><i class="fas fa-pills fa-3x" aria-hidden="true"></i></div>
								<div>Internados</div>
							</button>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>

<div id="imprimirListaModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Lista de Pacientes</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">


				<div id="teste"></div>

				<table id="data_listaPacientesImprimir" class="table table-striped table-hover table-sm">
					<thead>
						<tr>
							<th>Nº</th>
							<th>Paciente</th>
							<th>Especialidade</th>
							<th>Período</th>
							<th>Contato</th>
							<th>Nº Beneficiário</th>
							<th>Prontuário</th>
						</tr>
					</thead>
				</table>

			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div style="position: fixed;height: 800px" id="comprovanteA4Modal" class="modal fade" role="dialog" aria-hidden="true">

	<div class="modal-dialog modal-xl">
		<div class="modal-content">

			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteA4">
					<div class="row">
						<div style="width:50% !important" class="col-sm-6 border">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 80mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteA4"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">ESPECIALISTA: <span id="nomeEspecialistaComprovanteA4"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">LOCAL DE ATENDIMENTO: <span id="nomeLocalComprovanteA4"></span></div>
								<div style="text-align:left;font-size:12px">DIA: <span id="dataInicioComprovanteA4"></span></div>
								<div style="text-align:left;font-size:12px">LOCAL <span id="localComprovanteA4"></span></div>
								<div style="text-align:left;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteA4"></span></div>
								<div style="text-align:left;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteA4"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-left" id="qrcodeComprovanteA4"></div>

							</div>

							<div class="row">
								<?php

								echo "CPF autor: " . session()->cpf . " | IP:"  . session()->ip
								?>
							</div>

							<div class="row">
								<?php

								echo session()->cidade . '-' . session()->uf . ', ' . date('d', strtotime(date('Y-m-d'))) . ' de ' . nomeMesPorExtenso(date('m', strtotime(date('Y-m-d')))) . ' de ' . date('Y', strtotime(date('Y-m-d'))) . '.';

								?>
							</div>
						</div>
						<div style="width:50% !important" class="col-sm-6 border">

							<div style="margin-left:10px;margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
								<div class="row">
									<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
								</div>
								<div class="row">
									* Este é seu comprovante de marcação de consulta.
								</div>

								<div class="row">
									* Compareça no dia da consulta 30 minutos antes.
								</div>

								<div class="row">
									* Esta consulta só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
								</div>

								<div class="row">
									* Evite faltas, compareça à consulta.
								</div>
								<div class="row">
									* Evite bloqueio de marcações de consultas por motivo de faltas.
								</div>

								<div class="row">
									* Evite atrasos.
								</div>

							</div>

						</div>

					</div>






				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary" id="botaoImprimirComprovanteA4">Imprimir</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
			</div>
		</div>



	</div>
</div>


<div style="position: fixed;height: 800px" id="comprovanteA4ExameModal" class="modal fade" role="dialog" aria-hidden="true">

	<div class="modal-dialog modal-xl">
		<div class="modal-content">

			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante de Exame</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteExameA4">
					<div class="row">
						<div style="width:50% !important" class="col-sm-6 border">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 80mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteExameA4"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">EXAME: <span id="nomeExameComprovanteExameA4"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">LOCAL DE ATENDIMENTO: <span id="nomeLocalComprovanteExameA4"></span></div>
								<div style="text-align:left;font-size:12px">DIA: <span id="dataInicioComprovanteExameA4"></span></div>
								<div style="text-align:left;font-size:12px">LOCAL <span id="localComprovanteExameA4"></span></div>
								<div style="text-align:left;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteExameA4"></span></div>
								<div style="text-align:left;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteExameA4"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-left" id="qrcodeComprovanteExameA4"></div>

							</div>

							<div class="row">
								<?php

								echo "CPF autor: " . session()->cpf . " | IP:"  . session()->ip
								?>
							</div>
						</div>
						<div style="width:50% !important" class="col-sm-6 border">

							<div style="margin-left:10px;margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
								<div class="row">
									<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
								</div>
								<div class="row">
									* Este é seu comprovante de marcação do exame.
								</div>

								<div class="row">
									* Compareça no dia do exame 30 minutos antes.
								</div>

								<div class="row">
									* Esta exame só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
								</div>

								<div class="row">
									* Evite faltas, compareça ao exame.
								</div>
								<div class="row">
									* Evite bloqueio de marcações de exame por motivo de faltas.
								</div>

								<div class="row">
									* Evite atrasos.
								</div>

							</div>

						</div>

					</div>






				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary" id="botaoImprimirComprovanteExameA4">Imprimir</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
			</div>
		</div>



	</div>
</div>



<div style="position: fixed;height: 800px" id="comprovanteExamePorEmailModal" class="modal fade" role="dialog" aria-hidden="true">

	<div class="modal-dialog modal-xl">
		<div class="modal-content">

			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante de Exame</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteExamePorEmail">
					<div class="row">
						<div style="width:50% !important" class="col-sm-6 border">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 80mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteExamePorEmail"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">EXAME: <span id="nomeExameComprovanteExamePorEmail"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">LOCAL DE ATENDIMENTO: <span id="nomeLocalComprovanteExamePorEmail"></span></div>
								<div style="text-align:left;font-size:12px">DIA: <span id="dataInicioComprovanteExamePorEmail"></span></div>
								<div style="text-align:left;font-size:12px">LOCAL <span id="localComprovanteExamePorEmail"></span></div>
								<div style="text-align:left;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteExamePorEmail"></span></div>
								<div style="text-align:left;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteExamePorEmail"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-left" id="qrcodeComprovanteExamePorEmail"></div>

							</div>

							<div class="row">
								<?php
								echo "CPF autor: " . session()->cpf . " | IP:"  . session()->ip
								?>
							</div>

							<div class="row">
								<?php

								echo session()->cidade . '-' . session()->uf . ', ' . date('d', strtotime(date('Y-m-d'))) . ' de ' . nomeMesPorExtenso(date('m', strtotime(date('Y-m-d')))) . ' de ' . date('Y', strtotime(date('Y-m-d'))) . '.';

								?>
							</div>
						</div>
						<div style="width:50% !important" class="col-sm-6 border">

							<div style="margin-left:10px;margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
								<div class="row">
									<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
								</div>
								<div class="row">
									* Este é seu comprovante de marcação do exame.
								</div>

								<div class="row">
									* Compareça no dia do exame 30 minutos antes.
								</div>

								<div class="row">
									* Esta exame só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
								</div>

								<div class="row">
									* Evite faltas, compareça ao exame.
								</div>
								<div class="row">
									* Evite bloqueio de marcações de exame por motivo de faltas.
								</div>

								<div class="row">
									* Evite atrasos.
								</div>

							</div>

						</div>

					</div>






				</div>
			</div>
			<div class="modal-footer">
				<span id="infoEmailPessoalEnviarExame"></span>
				<button class="btn btn-primary" id="botaoImprimirComprovanteExamePorEmail">Enviar E-mail</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Cancelar </button>
			</div>
		</div>



	</div>
</div>




<div style="position: absolute; height: 300mm" id="comprovanteEtiqueta80Modal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div style="width: 80mm" class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteEtiqueta80">
					<div style="width: 80mm important;height: 75mm important!;" class="row">
						<div class="col-sm-12">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 80mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteEtiqueta80"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">ESPECIALISTA: <span id="nomeEspecialistaComprovanteEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">DIA: <span id="dataInicioComprovanteEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">LOCAL <span id="localComprovanteEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteEtiqueta80"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-center" id="qrcodeComprovanteEtiqueta80"></div>

							</div>

						</div>

					</div>



					<div style="margin-top:10px; border-top-style: dotted;" class="row">

					</div>
					<div style="margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
						<div class="row">
							<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
						</div>
						<div class="row">
							* Este é seu comprovante de marcação de consulta.
						</div>

						<div class="row">
							* Compareça no dia da consulta 30 minutos antes.
						</div>

						<div class="row">
							* Esta consulta só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
						</div>

						<div class="row">
							* Evite faltas, compareça à consulta.
						</div>
						<div class="row">
							* Evite bloqueio de marcações de consultas por motivo de faltas.
						</div>

						<div class="row">
							* Evite atrasos.
						</div>

					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary" id="botaoImprimirComprovanteEtiqueta80">Imprimir</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
			</div>

		</div>
	</div>
</div>



<div style="position: absolute; height: 300mm" id="comprovanteExameEtiqueta80Modal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div style="width: 80mm" class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteExameEtiqueta80">
					<div style="width: 80mm important;height: 75mm important!;" class="row">
						<div class="col-sm-12">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 80mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteExameEtiqueta80"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">EXAME: <span id="nomeExameComprovanteEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">DIA: <span id="dataInicioComprovanteExameEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">LOCAL <span id="localComprovanteExameEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteExameEtiqueta80"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteExameEtiqueta80"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-center" id="qrcodeComprovanteExameEtiqueta80"></div>

							</div>

						</div>

					</div>



					<div style="margin-top:10px; border-top-style: dotted;" class="row">

					</div>
					<div style="margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
						<div class="row">
							<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
						</div>
						<div class="row">
							* Este é seu comprovante de marcação do Exame.
						</div>

						<div class="row">
							* Compareça no dia do Exame 30 minutos antes.
						</div>

						<div class="row">
							* Este Exame só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
						</div>

						<div class="row">
							* Evite faltas, compareça o Exame.
						</div>
						<div class="row">
							* Evite bloqueio de marcações do Exame por motivo de faltas.
						</div>

						<div class="row">
							* Evite atrasos.
						</div>

					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary" id="botaoImprimirComprovanteExameEtiqueta80">Imprimir</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
			</div>

		</div>
	</div>
</div>



<div style="position: absolute;height: 300mm" id="comprovanteEtiqueta58Modal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div style="width: 58mm" class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteEtiqueta58">
					<div style="width: 58mm important;height: 75mm important!;" class="row">
						<div class="col-sm-12">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 90mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteEtiqueta58"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">ESPECIALISTA: <span id="nomeEspecialistaComprovanteEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">DIA: <span id="dataInicioComprovanteEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">LOCAL <span id="localComprovanteEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteEtiqueta58"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-center" id="qrcodeComprovanteEtiqueta58"></div>

							</div>

						</div>

					</div>



					<div style="margin-top:10px; border-top-style: dotted;" class="row">

					</div>
					<div style="margin-left:10px;margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
						<div class="row">
							<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
						</div>
						<div class="row">
							* Este é seu comprovante de marcação de consulta.
						</div>

						<div class="row">
							* Compareça no dia da consulta 30 minutos antes.
						</div>

						<div class="row">
							* Esta consulta só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
						</div>

						<div class="row">
							* Evite faltas, compareça à consulta.
						</div>
						<div class="row">
							* Evite bloqueio de marcações de consultas por motivo de faltas.
						</div>

						<div class="row">
							* Evite atrasos.
						</div>

					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary" id="botaoImprimirComprovanteEtiqueta58">Imprimir</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
			</div>

		</div>
	</div>
</div>




<div style="position: absolute;height: 300mm" id="comprovanteExameEtiqueta58Modal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div style="width: 58mm" class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Comprovante Exame</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div style="margin-left:10px" id="areaImpressaoComprovanteExameEtiqueta58">
					<div style="width: 58mm important;height: 75mm important!;" class="row">
						<div class="col-sm-12">

							<div>
								<center><img alt="" style="text-align:center;width:60px;height:60px;" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>"></center>
							</div>
							<div style="text-align:center;font-weight: bold">
								<?php echo session()->descricaoOrganizacao; ?>



							</div>

							<div style="font-family: 'Arial';margin-top:20px;height: 90mm;">
								<div style="text-align:left;font-weight: bold;font-size:12px">USUÁRIO: <span id="nomeCompletoComprovanteExameEtiqueta58"></span></div>
								<div style="text-align:left;font-weight: bold;font-size:12px">EXAME: <span id="nomeExameComprovanteEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">DIA: <span id="dataInicioComprovanteExameEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">LOCAL <span id="localComprovanteExameEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px">PROTOCOLO Nº: <span id="protocoloComprovanteExameEtiqueta58"></span></div>
								<div style="text-align:left;;font-weight: bold;font-size:12px"><b>Prontuário Nº: </b>:<span id="codProntuarioComprovanteExameEtiqueta58"></span></div>
								<div style="margin-top:10px" class="d-flex justify-content-center" id="qrcodeComprovanteExameEtiqueta58"></div>

							</div>

						</div>

					</div>



					<div style="margin-top:10px; border-top-style: dotted;" class="row">

					</div>
					<div style="margin-left:10px;margin-top:10px;font-family: 'Arial';margin-top:20px;text-align:left;font-weight: bold;font-size:12px">
						<div class="row">
							<b>Prezado usuário, leia atentamente as orientações a seguir:</b>
						</div>
						<div class="row">
							* Este é seu comprovante de marcação do Exame.
						</div>

						<div class="row">
							* Compareça no dia do Exame 30 minutos antes.
						</div>

						<div class="row">
							* Este Exame só pode ser desmarcada até 24 horas antes. Para desmarcar utilize nossa plataforma online através do endereço <?php echo base_url() ?>, contate-nos através do telefone <?php echo session()->telefoneOrganizacao ?>
						</div>

						<div class="row">
							* Evite faltas, compareça ao Exame.
						</div>
						<div class="row">
							* Evite bloqueio de marcações do Exame por motivo de faltas.
						</div>

						<div class="row">
							* Evite atrasos.
						</div>

					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary" id="botaoImprimirComprovanteExameEtiqueta58">Imprimir</button>
				<button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
			</div>

		</div>
	</div>
</div>


<div id="agendamentosReservasAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">ENTRAR NA LISTA DE RESERVAS</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<form id="agendamentosReservasAddForm" class="pl-3 pr-3">
					<div class="row">
						<input type="hidden" id="<?php echo csrf_token() ?>agendamentosReservasAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

						<input type="hidden" id="codPacienteReserva" name="codPaciente" class="form-control" maxlength="11" required>
						<input type="hidden" id="codEspecialidadeReserva" name="codEspecialidade" class="form-control" maxlength="11" required>

						<input type="hidden" id="codAgendamentoReserva" name="codAgendamentoReserva" class="form-control" placeholder="CodAgendamentoReserva" maxlength="11" required>
					</div>


					<div class="row">


						<div class="col-md-4">
							<div class="form-group">
								<label for="codEspecialista"> Especialista: <span class="text-danger">*</span> </label>
								<span id="codEspecialistaReserva"></span>
							</div>
						</div>


					</div>




					<div class="row">

						<div class="col-md-8">
							<div class="card card-secondary">

								<div class="card-header">
									<h3 class="card-title">PREFERÊNCIA DE DIA</h3>
									<div class="card-tools">
										<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
										</button>
									</div>
								</div>
								<div class="card-body">

									<div class="row">
										<div class="col-md-1">
											<div class="form-group">
												<div class="row">
													Segunda
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="segundaAdd" name="segunda" type="checkbox">
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-1">
											<div class="form-group">
												<div class="row">
													Terça
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="tercaAdd" name="terca" type="checkbox">
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-1">
											<div class="form-group">
												<div class="row">
													Quarta
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="quartaAdd" name="quarta" type="checkbox">
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-1">
											<div class="form-group">
												<div class="row">
													Quinta
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="quintaAdd" name="quinta" type="checkbox">
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-1">
											<div class="form-group">
												<div class="row">
													Sexta
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="sextaAdd" name="sexta" type="checkbox">
													</div>
												</div>
											</div>
										</div>

										<div style="display: none;" class="col-md-1">
											<div class="form-group">
												<div class="row">
													Sábado
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="sabadoAdd" name="sabado" type="checkbox">
													</div>
												</div>
											</div>
										</div>
										<div style="display: none;" class="col-md-1">
											<div class="form-group">
												<div class="row">
													Domingo
												</div>
												<div class="row">
													<div class="icheck-primary d-inline center">
														<style>
															input[type=checkbox] {
																transform: scale(1.8);
																margin-left: 10px
															}
														</style>
														<input id="domingoAdd" name="domingo" type="checkbox">
													</div>
												</div>
											</div>
										</div>

									</div>
								</div>
							</div>
						</div>


						<div class="col-md-4">
							<div class="card card-secondary">

								<div class="card-header">
									<h3 class="card-title">PREFERÊNCIA DE TURNO</h3>

									<div class="card-tools">
										<button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i>
										</button>
									</div>
								</div>
								<div class="card-body">
									<div class="col-md-12">
										<div class="form-group">
											<label for="preferenciaHora"> Preferência Hora: <span class="text-danger">*</span> </label>

											<select id="preferenciaHora" name="preferenciaHora" class="custom-select">
												<option value="0">QUALQUER HORA</option>
												<option value="1">MANHA</option>
												<option value="2">TARDE</option>
											</select>
										</div>
									</div>

								</div>
							</div>
						</div>


					</div>


					<div class="form-group text-center">
						<div class="btn-group">
							<button type="button" onclick="salvarReserva()" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="agendamentosReservasAddForm-btn">Salvar Reserva</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>

<div id="atendimentoDiagnosticoAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Diagnósstico</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="atendimentoDiagnosticoAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>atendimentoDiagnosticoAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoDiagnosticoAdd" name="codAtendimento" class="form-control" required>
					</div>
					<div class="row">

						<div class="col-md-4">
							<div class="form-group">
								<label for="cidPrincipal"> CID: <span class="text-danger">*</span> </label>
								<select id="cidPrincipal" name="codCid" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>

					</div>

					<div class="row">

						<div class="form-group clearfix">
							<div class="row">
								<div class="icheck-primary d-inline">
									<input type="radio" id="diagnosticoPrincipal" name="tipoDiagnostico" value=1>
									<label for="diagnosticoPrincipal">Diagnóstico Principal
									</label>
								</div>
							</div>
							<div class="row">
								<div class="icheck-primary d-inline">
									<input type="radio" id="diagnosticoSecundario" name="tipoDiagnostico" value=2>
									<label for="diagnosticoSecundario">Diagnóstico Secundário
									</label>
								</div>
							</div>
						</div>

					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="atendimentoDiagnosticoAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<div id="profissionaisSaudeModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Profissionais de Saúde</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<style>
					.borda {
						background: -webkit-linear-gradient(left top, #fffe01 0%, #28a745 100%);
						border-radius: 1000px;
						padding: 6px;
						width: 300px;
						height: 300px;

					}

					.callout {
						height: 250px !important;

					}

					.callout.callout-info {
						border-left-color: green
					}
				</style>

				<div class="row">


					<?php


					$profissionaisSaude = array();
					foreach ($especialistas as $medico) {
						if ($medico->atende == 1) {
							$atende = '<span class="right badge badge-danger">Atende</span>';
						} else {
							$atende = '';
						}
						if (!in_array($medico->nomeExibicao, $profissionaisSaude)) {


							array_push(
								$profissionaisSaude,
								array(
									'nomeExibicao' => $medico->nomeExibicao,
									'fotoPerfil' => $medico->fotoPerfil,
									'nomeConselho' => $medico->nomeConselho,
									'numeroInscricao' => $medico->numeroInscricao,
									'siglaEstadoFederacao' => $medico->siglaEstadoFederacao,
									'nomeArea' => $medico->nomeArea,
									'atende' => $atende,
								)
							);
						}
					}

					foreach ($profissionaisSaude as $medico) {

						$fotoPerfil = "no_image.jpg";
						if ($medico['fotoPerfil'] !== NULL and $medico['fotoPerfil'] !== "") {
							$fotoPerfil = base_url() . '/arquivos/imagens/pessoas/' . $medico['fotoPerfil'];
						} else {
							$fotoPerfil = base_url() . '/arquivos/imagens/pessoas/no_image.jpg';
						}

					?>
						<div class="col-md-6">


							<div class="card card-widget widget-user shadow">
								<!-- Add the bg color to the header using any of the bg-* classes -->
								<div style="background:#56ff0052;height:330px" class="widget-user-header">
									<h3 style="font-size:30px !important;margin-bottom:10px;font-weight: bold;" class="widget-user-username"><?php echo $medico['nomeExibicao']; ?></h3>

									<img class="borda" alt="" src="<?php echo $fotoPerfil ?>">

								</div>
								<div class="card-footer">
									<div class="row">
										<div class="col-sm-6 border-right">
											<div style="font-size:14px;font-weight: bold; color:green" class="description-block">
												<h5 class="description-header">
													<h5 class="widget-user-desc"><?php echo $medico['nomeArea']; ?></h5>
													<h5 class="widget-user-desc"><?php echo $medico['nomeConselho'] . "/" . $medico['siglaEstadoFederacao']     . " " . $medico['numeroInscricao']; ?></h5>

												</h5>
											</div>
											<!-- /.description-block -->
										</div>
										<!-- /.col -->
										<div class="col-sm-6">
											<div class="description-block">
												<h5 class="description-header">
													<div style="font-size:14px;font-weight: bold ; color:green">

														<?php
														$especialidade = "";
														foreach ($especialistas as $medico2) {
															if ($medico['nomeExibicao'] == $medico2->nomeExibicao) {

																$especialidade .= $medico2->descricaoEspecialidade . " | ";
														?>
														<?php
															}
														}
														$especialidade = rtrim($especialidade, "| ");
														?>

														<div style="font-size:14px;"><?php echo $especialidade ?></div>


														<?php echo $medico['atende']; ?>
													</div>
												</h5>
											</div>
											<!-- /.description-block -->
										</div>
										<!-- /.col -->
									</div>
									<!-- /.row -->
								</div>
							</div>



						</div>
					<?php

					}
					?>
				</div>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>




<div id="salaAtendimentoModel" class="modal fade col-md-8" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Definição da Sala de atendimento</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<div style="margin-bottom:10px;font-size:20px">
					Para iniciar a chamada dos pacientes é necessário definir o local de atendimento


					<form id="salaAtendimentoForm" class="pl-3 pr-3">
						<input type="hidden" id="<?php echo csrf_token() ?>salaAtendimentoForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="codSalaAtendimentoAdd"> Departamento: <span class="text-danger">*</span> </label>
									<select id="codSalaAtendimentoAdd" name="codDepartamento" class="custom-select" required>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="codLocalAtendimento"> Local: <span class="text-danger">*</span> </label>
									<select id="codLocalAtendimentoAdd" name="codLocalAtendimento" class="custom-select" required>
									</select>
								</div>
							</div>
						</div>




						<div>
							<button type="button" class="btn btn-primary" onclick="gravarSala()" title="Gravar Sala"> <i class="fas fa-filter"></i>Gravar Sala</button>
						</div>



					</form>




				</div>

			</div>


		</div>
	</div><!-- /.modal-content -->
</div>


<div id="prescricoesKitAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Kits da Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form autocomplete="off" id="prescricoesKitAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesKitAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoKitAdd" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoKit" name="codPrescricaoKit" class="form-control" placeholder="CodPrescricaoKit" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codKitAdd"> Kit: <span class="text-danger">*</span> </label>
								<select id="codKitAdd" name="codKit" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="qtde"> Qtde: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="number" id="qtde" name="qtde" class="form-control" placeholder="Qtde" required>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="observacaoKit">Observação: </label>
								<textarea cols="40" rows="5" id="observacaoKit" name="observacao" class="form-control" placeholder="Observacao"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesKitAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<div id="prescricoesMaterialAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Materials da Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricoesMaterialAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesMaterialAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoMaterialAdd" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoMaterial" name="codPrescricaoMaterial" class="form-control" placeholder="CodPrescricaoMaterial" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codMaterialAdd"> Material: <span class="text-danger">*</span> </label>
								<select id="codMaterialAdd" name="codMaterial" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="qtde"> Qtde: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="number" id="qtde" name="qtde" class="form-control" placeholder="Qtde" required>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="observacaoMaterial">Observação: </label>
								<textarea cols="40" rows="5" id="observacaoMaterial" name="observacao" class="form-control" placeholder="Observacao"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesMaterialAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div id="prescricoesOutrasAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar outras Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricoesOutrasAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesOutrasAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoOutrasAdd" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoOutrasAdd" name="codPrescricaoOutra" class="form-control" placeholder="CodPrescricaoOutras" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codOutrasAdd"> Tipo Outra Prescrição: <span class="text-danger">*</span> </label>
								<select id="codOutrasAdd" name="codTipoOutraPrescricao" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-12">
							<div class="form-group">
								<label for="descricaoOutrasAdd"> Descrição: <span class="text-danger">*</span> </label>
								<textarea id="descricaoOutrasAdd" name="descricao" class="form-control" placeholder="Descrição"></textarea>

							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="aprazaOutras">Apraza: </label>
								<textarea id="aprazaOutrasAdd" name="apraza" class="form-control" placeholder="Apraza"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesOutrasAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>



<div id="prescricoesCuidadosAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar outras Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricoesCuidadosAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesCuidadosAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoCuidadosAdd" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoCuidadosAdd" name="codPrescricaoCuidado" class="form-control" placeholder="CodPrescricaoCuidados" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codTipoCuidadoPrescricaosAdd"> Tipo Cuidado: <span class="text-danger">*</span> </label>
								<select id="codTipoCuidadoPrescricaosAdd" name="codTipoCuidadoPrescricao" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-12">
							<div class="form-group">
								<label for="descricaoCuidadosAdd"> Observações/Recomendações: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="descricaoCuidadosAdd" name="descricao" class="form-control" placeholder="Descrição"></textarea>

							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="aprazaCuidados">Apraza: </label>
								<textarea cols="40" rows="5" id="aprazaCuidadosAdd" name="apraza" class="form-control" placeholder="Apraza"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesCuidadosAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<div id="prescricoesOutrasEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Editar outras Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricoesOutrasEditForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesOutrasEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoOutrasEdit" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoOutrasEdit" name="codPrescricaoOutra" class="form-control" placeholder="CodPrescricaoOutras" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codOutrasEdit"> Tipo Outra Prescrição: <span class="text-danger">*</span> </label>
								<select id="codOutrasEdit" name="codTipoOutraPrescricao" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-12">
							<div class="form-group">
								<label for="descricaoOutrasEdit"> Descrição: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="descricaoOutrasEdit" name="descricao" class="form-control" placeholder="Descrição"></textarea>

							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="aprazaOutrasEdit">Apraza: </label>
								<textarea cols="40" rows="5" id="aprazaOutrasEdit" name="apraza" class="form-control" placeholder="Apraza"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesOutrasEditForm-btn">Salvar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>





<div id="prescricoesCuidadosEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Editar outras Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricoesCuidadosEditForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesCuidadosEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoCuidadosEdit" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoCuidadosEdit" name="codPrescricaoCuidado" class="form-control" placeholder="CodPrescricaoCuidados" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codCuidadosEdit"> Tipo Cuidado Prescrição: <span class="text-danger">*</span> </label>
								<select id="codCuidadosEdit" name="codTipoCuidadoPrescricao" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-12">
							<div class="form-group">
								<label for="descricaoCuidadosEdit"> Descrição: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="descricaoCuidadosEdit" name="descricao" class="form-control" placeholder="Descrição"></textarea>

							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="aprazaCuidadosEdit">Apraza: </label>
								<textarea cols="40" rows="5" id="aprazaCuidadosEdit" name="apraza" class="form-control" placeholder="Apraza"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesCuidadosEditForm-btn">Salvar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>




<div id="prescricoesMaterialEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Editar Materials da Prescrição</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricoesMaterialEditForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricoesMaterialEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoMaterialEdit" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoMaterialEdit" name="codPrescricaoMaterial" class="form-control" placeholder="CodPrescricaoMaterial" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codMaterialEdit"> Material: <span class="text-danger">*</span> </label>
								<select id="codMaterialEdit" name="codMaterial" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="qtdeEdit"> Qtde: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="number" id="qtdeEdit" name="qtde" class="form-control" placeholder="Qtde" required>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="observacaoMaterialEdit">Observação: </label>
								<textarea cols="40" rows="5" id="observacaoMaterialEdit" name="observacao" class="form-control" placeholder="Observacao"></textarea>
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricoesMaterialAddForm-btn">Salvar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<div id="prescricaoMedicamentosAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Prescrição de Medicamentos</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form autocomplete="off" id="prescricaoMedicamentosAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricaoMedicamentosAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoMedicamentoAdd" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoMedicamento" name="codPrescricaoMedicamento" class="form-control" placeholder="Código" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codMedicamentoPrescritoAdd"> Item: <span class="text-danger">*</span> </label>
								<select id="codMedicamentoPrescritoAdd" name="codMedicamento" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="qtde"> Qtde: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="number" id="qtdeAdd" name="qtde" class="form-control" placeholder="Qtde" required>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="und"> Und: <span class="text-danger">*</span> </label>
								<select id="undPrescricaoAdd" name="und" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="via"> Via: <span class="text-danger">*</span> </label>
								<select id="viaPrescricaoAdd" name="via" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-1">
							<div class="form-group">
								<label for="freq"> Freq: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="text" id="freqPrescricaoAdd" name="freq" class="form-control" placeholder="Freq" maxlength="2" number="true" required>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="perPrescricaoAdd"> Periodo: <span class="text-danger">*</span> </label>
								<select id="perPrescricaoAdd" name="per" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="dias"> Dias: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="text" id="diasPrescricaoAdd" name="dias" class="form-control" placeholder="Dias" maxlength="3" number="true" required>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="horaIni"> HoraIni: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="time" id="horaIniPrescricaoAdd" name="horaIni" class="form-control" placeholder="HoraIni" maxlength="10">
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="aplicarAgoraPrescricaoAdd"> Agora: <span class="text-danger">*</span> </label>
								<select id="aplicarAgoraPrescricaoAdd" name="agora" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="risco"> Risco: <span class="text-danger">*</span> </label>
								<select id="riscoPrescricaoAdd" name="risco" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="total"> Total: <span class="text-danger">*</span> </label>
								<input autocomplete="off" type="text" id="total" name="total" class="form-control" placeholder="Total" required>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="obsPrescricaoAdd"> Observação:</span> </label>
								<textarea cols="40" rows="5" id="obsPrescricaoAdd" name="obs" class="form-control" placeholder="Obs"></textarea>
							</div>
						</div>

					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricaoMedicamentosAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>




<div id="prescricaoMedicamentosEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Editar Prescrição de Medicamentos</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="prescricaoMedicamentosEditForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>prescricaoMedicamentosEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codAtendimentoPrescricaoMedicamentoEdit" name="codAtendimentoPrescricao" class="form-control" placeholder="Código" maxlength="11" required>
						<input type="hidden" id="codPrescricaoMedicamentoEdit" name="codPrescricaoMedicamento" class="form-control" placeholder="Código" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codMedicamentoPrescritoEdit"> Item: <span class="text-danger">*</span> </label>
								<select id="codMedicamentoPrescritoEdit" name="codMedicamento" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="qtde"> Qtde: <span class="text-danger">*</span> </label>
								<input type="number" id="qtdeEdit" name="qtde" class="form-control" placeholder="Qtde" required>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="und"> Und: <span class="text-danger">*</span> </label>
								<select id="undPrescricaoEdit" name="und" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="via"> Via: <span class="text-danger">*</span> </label>
								<select id="viaPrescricaoEdit" name="via" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-1">
							<div class="form-group">
								<label for="freq"> Freq: <span class="text-danger">*</span> </label>
								<input type="text" id="freqPrescricaoEdit" name="freq" class="form-control" placeholder="Freq" maxlength="2" number="true" required>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="perPrescricaoEdit"> Periodo: <span class="text-danger">*</span> </label>
								<select id="perPrescricaoEdit" name="per" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="dias"> Dias: <span class="text-danger">*</span> </label>
								<input type="text" id="diasPrescricaoEdit" name="dias" class="form-control" placeholder="Dias" maxlength="3" number="true" required>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="horaIni"> HoraIni: <span class="text-danger">*</span> </label>
								<input type="time" id="horaIniPrescricaoEdit" name="horaIni" class="form-control" placeholder="HoraIni" maxlength="10">
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="aplicarAgoraPrescricaoEdit"> Agora: <span class="text-danger">*</span> </label>
								<select id="aplicarAgoraPrescricaoEdit" name="agora" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="risco"> Risco: <span class="text-danger">*</span> </label>
								<select id="riscoPrescricaoEdit" name="risco" class="custom-select" required>
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label for="totalEdit"> Total: <span class="text-danger">*</span> </label>
								<input type="text" id="totalEdit" name="total" class="form-control" placeholder="Total" required>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="obsPrescricaoEdit"> Observação:</span> </label>
								<textarea cols="40" rows="5" id="obsPrescricaoEdit" name="obs" class="form-control" placeholder="Obs"></textarea>
							</div>
						</div>

					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="prescricaoMedicamentosEditForm-btn">Salvar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<!-- /.content -->
</div>
<?php
echo view('tema/rodape');


if (empty(session()->minhasEspecialidades)) {
	$statusMinhasEspecialidades = 0;
} else {

	$statusMinhasEspecialidades = 1;

	$selectEspecialidadeAtendimento = '<div>Você atende por mais de uma especialidade. Antes de iniciar o atendimento defina por qual você irá atender.</div><select style="width:300px" id="codEspecialidadeAtendimento" name="codEspecialidadeAtendimento" class="custom-select">';

	foreach (session()->minhasEspecialidades as $minhaEspecialidade) {
		$selectEspecialidadeAtendimento .= '<option value="' . $minhaEspecialidade->codEspecialidade . '">' . $minhaEspecialidade->descricaoEspecialidade . '</option>';
	}
	$selectEspecialidadeAtendimento .= '</select>';
}


?>
<script src="<?php echo base_url() ?>/assets/adminlte/plugins/summernote/summernote-bs4.min.js"></script>
<script src="<?php echo base_url() ?>/assets/adminlte/plugins/webcamjs/webcam.min.js"></script>


<script>
	var fotoPerfilTmp = 0;
	var codPacienteTmp = "";
	var codStatusTmp = null;
	var nomePacienteTmp = "";
	var codProntuarioTmp = "";
	var codAtendimentoTmp = "";
	var idadePacienteTmp = "";
	var cpfPacienteTmp = "";
	var fotoPerfilPacienteTmp = "";


	var codEspecialidade = "<?php echo $codEspecialidade ?>";
	var codEspecialista = "<?php echo $codEspecialista ?>";
	var dataInicio = "<?php echo $dataInicio ?>";
	var dataEncerramento = "<?php echo $dataEncerramento ?>";
	var verMeusPacientes = "<?php echo $verMeusPacientes ?>";

	if (verMeusPacientes == 1) {
		agendadosAmbulatorio();
	}



	$(document).on('show.bs.modal', '.modal', function() {
		var zIndex = 1040 + (10 * $('.modal:visible').length);
		$(this).css('z-index', zIndex);
		setTimeout(function() {
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});






	$('#queixaPrincipalTextarea').summernote({
		height: 150,
		maximumImageFileSize: 1024 * 1024, // 1Mb
		fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
		lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
		toolbar: [
			['style', ['style']],
			['fontname', ['fontname']],
			['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
			['fontsize', ['fontsize']],
			['height', ['height']],
			['para', ['ul', 'ol', 'paragraph']],
			['table', ['table']],
			['insert', ['link', 'hr']],
			['view', ['fullscreen', 'codeview', 'help']],
			['redo'],
			['undo'],
		],

		callbacks: {
			onImageUploadError: function(msg) {
				var Toast = Swal.mixin({
					toast: true,
					position: 'top-end',
					showConfirmButton: false,
					timer: 5000
				});
				Toast.fire({
					icon: 'error',
					title: 'Tamanho máximo de imagens é 1Mb'
				})
			}
		}
	})

	$('#hdaTextarea').summernote({
		height: 150,
		maximumImageFileSize: 1024 * 1024, // 1Mb
		fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
		lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
		toolbar: [
			['style', ['style']],
			['fontname', ['fontname']],
			['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
			['fontsize', ['fontsize']],
			['height', ['height']],
			['para', ['ul', 'ol', 'paragraph']],
			['table', ['table']],
			['insert', ['link', 'hr']],
			['view', ['fullscreen', 'codeview', 'help']],
			['redo'],
			['undo'],
		],

		callbacks: {
			onImageUploadError: function(msg) {
				var Toast = Swal.mixin({
					toast: true,
					position: 'top-end',
					showConfirmButton: false,
					timer: 5000
				});
				Toast.fire({
					icon: 'error',
					title: 'Tamanho máximo de imagens é 1Mb'
				})
			}
		}
	})
	$('#hmpTextarea').summernote({
		height: 150,
		maximumImageFileSize: 1024 * 1024, // 1Mb
		fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
		lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
		toolbar: [
			['style', ['style']],
			['fontname', ['fontname']],
			['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
			['fontsize', ['fontsize']],
			['height', ['height']],
			['para', ['ul', 'ol', 'paragraph']],
			['table', ['table']],
			['insert', ['link', 'hr']],
			['view', ['fullscreen', 'codeview', 'help']],
			['redo'],
			['undo'],
		],

		callbacks: {
			onImageUploadError: function(msg) {
				var Toast = Swal.mixin({
					toast: true,
					position: 'top-end',
					showConfirmButton: false,
					timer: 5000
				});
				Toast.fire({
					icon: 'error',
					title: 'Tamanho máximo de imagens é 1Mb'
				})
			}
		}
	})


	$('#outrasInformacoesTextarea').summernote({
		height: 150,
		maximumImageFileSize: 1024 * 1024, // 1Mb
		fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
		lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
		toolbar: [
			['font', ['bold']],
			['fontsize', ['fontsize']],
			['para', ['ul', 'ol', 'paragraph']],
			['redo'],
			['undo'],
		],

		callbacks: {
			onImageUploadError: function(msg) {
				var Toast = Swal.mixin({
					toast: true,
					position: 'top-end',
					showConfirmButton: false,
					timer: 5000
				});
				Toast.fire({
					icon: 'error',
					title: 'Tamanho máximo de imagens é 1Mb'
				})
			}
		}
	})

	$('#historiaMedicamentosContinuoTextarea').summernote({
		height: 150,
		maximumImageFileSize: 1024 * 1024, // 1Mb
		fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
		lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
		toolbar: [
			['font', ['bold']],
			['fontsize', ['fontsize']],
			['para', ['ul', 'ol', 'paragraph']],
			['redo'],
			['undo'],
		],

		callbacks: {
			onImageUploadError: function(msg) {
				var Toast = Swal.mixin({
					toast: true,
					position: 'top-end',
					showConfirmButton: false,
					timer: 5000
				});
				Toast.fire({
					icon: 'error',
					title: 'Tamanho máximo de imagens é 1Mb'
				})
			}
		}
	})

	$('#historiaAlergiasTextarea').summernote({
		height: 150,
		maximumImageFileSize: 1024 * 1024, // 1Mb
		fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
		lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
		toolbar: [
			['font', ['bold']],
			['fontsize', ['fontsize']],
			['para', ['ul', 'ol', 'paragraph']],
			['redo'],
			['undo'],
		],

		callbacks: {
			onImageUploadError: function(msg) {
				var Toast = Swal.mixin({
					toast: true,
					position: 'top-end',
					showConfirmButton: false,
					timer: 5000
				});
				Toast.fire({
					icon: 'error',
					title: 'Tamanho máximo de imagens é 1Mb'
				})
			}
		}
	})



	function showDefinirSala() {




		$('#salaAtendimentoModel').modal('show');





		$.ajax({
			url: '<?php echo base_url('departamentos/listaDropDown') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(codSalaAtendimentoAdd) {

				$("#codSalaAtendimentoAdd").select2({
					data: codSalaAtendimentoAdd,
				})

				$('#codSalaAtendimentoAdd').val('<?php echo session()->codDepartamento ?>'); // Select the option with a value of '1'
				$('#codSalaAtendimentoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		})


		$("#codSalaAtendimentoAdd").on("change", function() {



			$('#codLocalAtendimentoAdd').html('').select2({
				data: [{
					id: null,
					text: ''
				}]
			});

			if ($(this).val() !== '') {
				codDepartamento = $(this).val();
			} else {
				codDepartamento = 0;
			}

			$.ajax({
				url: '<?php echo base_url('atendimentosLocais/listaDropDownAtivos') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					codDepartamento: codDepartamento,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},

				success: function(codLocalAtendimentoAdd) {

					$("#codLocalAtendimentoAdd").select2({
						data: codLocalAtendimentoAdd,
					})



				}
			})


		});




	}

	function printElement(elem) {
		var domClone = elem.cloneNode(true);

		var $printSection = document.getElementById("printSection");

		if (!$printSection) {
			var $printSection = document.createElement("div");
			$printSection.id = "printSection";
			document.body.appendChild($printSection);
		}

		$printSection.innerHTML = "";

		$printSection.appendChild(domClone);
	}



	function trocarFoto() {
		$('#tiraFotoModal').modal('show');

		Webcam.set({
			width: 320,
			height: 240,
			image_format: 'jpeg',
			jpeg_quality: 90
		});
		Webcam.attach('#minhaFoto');


	}

	function agendadosAmbulatorio() {
		$('#agendadosAmbulatorioModal').modal('show');



		$('#data_tableagendamentos').DataTable({

			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('agendamentos/marcados') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		})




		$.ajax({
			url: '<?php echo base_url('especialidades/listaDropDownEspecialidadesDisponivelMarcacao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(especialidadesAdm) {

				$("#codEspecialidadeAgendadosAdd").select2({
					data: especialidadesAdm,
				})

				$('#codEspecialidadeAgendadosAdd').val(codEspecialidade); // Select the option with a value of '1'
				$('#codEspecialidadeAgendadosAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		});



		$.ajax({
			url: '<?php echo base_url('especialidades/listaDropDownEspecialistasDisponivelMarcacao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(EspecialistasAdd) {

				$("#codEspecialistaAgendadosAdd").select2({
					data: EspecialistasAdd,
				})

				$('#codEspecialistaAgendadosAdd').val(codEspecialista); // Select the option with a value of '1'
				$('#codEspecialistaAgendadosAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});


			}
		})






		$.ajax({
			url: '<?php echo base_url('agendamentos/verificaSala') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(verificacaoSala) {

				if (verificacaoSala.success === true) {
					document.getElementById("botaoSala").innerHTML = verificacaoSala.botao;
					document.getElementById("nomeLocalAtendimento").innerHTML = 'LOCAL DE ATENDIMENTO: ' + verificacaoSala.nomeLocalAtendimento;

				}
			}
		})



	}


	function agendadosExames() {
		$('#agendadosExamesModal').modal('show');



		$('#data_tableexames').DataTable({

			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('exames/marcados') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		})




		$.ajax({
			url: '<?php echo base_url('examesLista/listaDropDownExamesLista') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(examesLista) {

				$("#codExamesAgendadosAdd").select2({
					data: examesLista,
				})

				$('#codExamesAgendadosAdd').val(null); // Select the option with a value of '1'
				$('#codExamesAgendadosAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		});



		$.ajax({
			url: '<?php echo base_url('examesLista/listaDropDownEspecialistasDisponivelMarcacao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(examesAdd) {

				$("#codEspecialistaExameAgendadosAdd").select2({
					data: examesAdd,
				})

				$('#codEspecialistaExameAgendadosAdd').val(codEspecialista); // Select the option with a value of '1'
				$('#codEspecialistaExameAgendadosAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});


			}
		})

		$.ajax({
			url: '<?php echo base_url('exames/verificaSala') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(verificacaoSala) {

				if (verificacaoSala.success === true) {
					document.getElementById("botaoSalaExames").innerHTML = verificacaoSala.botao;
					document.getElementById("nomeLocalAtendimentoExames").innerHTML = 'LOCAL DE ATENDIMENTO: ' + verificacaoSala.nomeLocalAtendimento;

				}
			}
		})



	}

	function agendarConsulta() {
		$('#agendarConsultaModal').modal('show');
		document.getElementById('slotsLivres').innerHTML = '';

		$.ajax({
			url: '<?php echo base_url('especialidades/listaDropDownEspecialidadesDisponivelMarcacao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(especialidadesAdm) {

				$("#codEspecialidadeAdd").select2({
					data: especialidadesAdm,
				})

				$('#codEspecialidadeAdd').val(null); // Select the option with a value of '1'
				$('#codEspecialidadeAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		})


		$("#codEspecialidadeAdd").on("change", function() {



			$('#codEspecialistaAdd').html('').select2({
				data: [{
					id: null,
					text: ''
				}]
			});

			if ($(this).val() !== '') {
				codEspecialidade = $(this).val();
			} else {
				codEspecialidade = 0;
			}

			$.ajax({
				url: '<?php echo base_url('especialidades/listaDropDownEspecialistasDisponivelMarcacao') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					codEspecialidade: codEspecialidade,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},

				success: function(EspecialistasAdd) {

					$("#codEspecialistaAdd").select2({
						data: EspecialistasAdd,
					})

					$('#codEspecialistaAdd').val(null); // Select the option with a value of '1'
					$('#codEspecialistaAdd').trigger('change');
					$(document).on('select2:open', () => {
						document.querySelector('.select2-search__field').focus();
					});


				}
			})


		});




	}



	function agendarExame() {
		$('#agendarExameModal').modal('show');
		document.getElementById('slotsLivresExames').innerHTML = '';

		$.ajax({
			url: '<?php echo base_url('examesLista/listaDropDownExamesLista') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(ExameListaAdd) {

				$("#codExameListaAdd").select2({
					data: ExameListaAdd,
				})

				$('#codExameListaAdd').val(null); // Select the option with a value of '1'
				$('#codExameListaAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		})


		$("#codExameListaAdd").on("change", function() {



			$('#codExameEspecialistaAdd').html('').select2({
				data: [{
					id: null,
					text: ''
				}]
			});

			if ($(this).val() !== '') {
				codExameLista = $(this).val();
			} else {
				codExameLista = 0;
			}

			$.ajax({
				url: '<?php echo base_url('examesLista/listaDropDownEspecialistasDisponivelMarcacao') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					codExameLista: codExameLista,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},

				success: function(EspecialistasExameAdd) {

					$("#codExameEspecialistaAdd").select2({
						data: EspecialistasExameAdd,
					})

					$('#codExameEspecialistaAdd').val(null); // Select the option with a value of '1'
					$('#codExameEspecialistaAdd').trigger('change');
					$(document).on('select2:open', () => {
						document.querySelector('.select2-search__field').focus();
					});


				}
			})


		});




	}


	function comprovante(codAgendamento) {
		$('#tipoImpressoraModal').modal('show');



		document.getElementById("botoesImprimirComprovante").innerHTML =

			'<div class="col-md-3"><button style="margin-left:0px" type="button" onclick="comprovanteA4(' + codAgendamento + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Impressora A4</button></div>' +
			'<div class="col-md-3"><button style="margin-left:5px" type="button" onclick="comprovanteEtiqueta80(' + codAgendamento + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Etiqueta 80mm</button></div>' +
			'<div class="col-md-3"><button style="margin-left:5px" type="button" onclick="comprovanteEtiqueta58(' + codAgendamento + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Etiqueta 58mm</button></div>';

	}



	function comprovanteExame(codExame) {
		$('#tipoImpressoraExameModal').modal('show');



		document.getElementById("botoesImprimirComprovanteExame").innerHTML =

			'<div class="col-md-3"><button style="margin-left:0px" type="button" onclick="comprovanteA4Exame(' + codExame + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Impressora A4</button></div>' +
			'<div class="col-md-3"><button style="margin-left:5px" type="button" onclick="comprovanteEtiqueta80Exame(' + codExame + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Etiqueta 80mm</button></div>' +
			'<div class="col-md-3"><button style="margin-left:5px" type="button" onclick="comprovanteEtiqueta58Exame(' + codExame + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Etiqueta 58mm</button></div>' +
			'<div class="col-md-3"><button style="margin-left:5px" type="button" onclick="comprovanteExamePorEmail(' + codExame + ')" class="btn btn-primary" data-toggle="tooltip" data-placement="top" id="add-formatalhos-btn">Por E-mail</button></div>';

	}



	function comprovanteEtiqueta58(codAgendamento) {

		$('#comprovanteEtiqueta58Modal').modal('show');
		$('#tipoImpressoraModal').modal('hide');

		document.getElementById("botaoImprimirComprovanteEtiqueta58").onclick = function() {
			printElement(document.getElementById("areaImpressaoComprovanteEtiqueta58"));

			window.print();
		}

		$.ajax({
			url: '<?php echo base_url('agendamentos/comprovante') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(agendamentoComprovante) {
				document.getElementById("nomeCompletoComprovanteEtiqueta58").innerHTML = agendamentoComprovante.nomePaciente;
				document.getElementById("nomeEspecialistaComprovanteEtiqueta58").innerHTML = agendamentoComprovante.nomeEspecialista;
				document.getElementById("protocoloComprovanteEtiqueta58").innerHTML = agendamentoComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteEtiqueta58").innerHTML = agendamentoComprovante.codProntuario;



				document.getElementById("localComprovanteEtiqueta58").innerHTML = agendamentoComprovante.local;
				document.getElementById("dataInicioComprovanteEtiqueta58").innerHTML = agendamentoComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/atendimentos/?codagendamento=" ?>' + agendamentoComprovante.codAgendamento + '&chechsum=' + agendamentoComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteEtiqueta58").innerHTML = "";
				qrcode = new QRCode("qrcodeComprovanteEtiqueta58", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: 58mm 150mm;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 58mm;' +
					'height: 75mm;' +

					'}' +
					'}</style>';


			}

		})


	}



	function comprovanteEtiqueta58Exame(codExame) {

		$('#comprovanteExameEtiqueta58Modal').modal('show');
		//$('#tipoImpressoraExameModal').modal('hide');

		document.getElementById("botaoImprimirComprovanteExameEtiqueta58").onclick = function() {
			printElement(document.getElementById("areaImpressaoComprovanteExameEtiqueta58"));

			window.print();
		}

		$.ajax({
			url: '<?php echo base_url('exames/comprovante') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codExame: codExame,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(exameComprovante) {
				document.getElementById("nomeCompletoComprovanteExameEtiqueta58").innerHTML = exameComprovante.nomePaciente;
				document.getElementById("nomeExameComprovanteEtiqueta58").innerHTML = exameComprovante.nomeExame;
				document.getElementById("protocoloComprovanteExameEtiqueta58").innerHTML = exameComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteExameEtiqueta58").innerHTML = exameComprovante.codProntuario;



				document.getElementById("localComprovanteExameEtiqueta58").innerHTML = exameComprovante.local;
				document.getElementById("dataInicioComprovanteExameEtiqueta58").innerHTML = exameComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/exames/?codExame=" ?>' + exameComprovante.codExame + '&chechsum=' + exameComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteExameEtiqueta58").innerHTML = "";
				qrcode = new QRCode("qrcodeComprovanteExameEtiqueta58", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: 58mm 150mm;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 58mm;' +
					'height: 75mm;' +

					'}' +
					'}</style>';


			}

		})


	}



	function comprovanteA4(codAgendamento) {

		$('#comprovanteA4Modal').modal('show');
		$('#tipoImpressoraModal').modal('hide');

		document.getElementById("botaoImprimirComprovanteA4").onclick = function() {
			printElement(document.getElementById("areaImpressaoComprovanteA4"));

			window.print();
		}

		$.ajax({
			url: '<?php echo base_url('agendamentos/comprovante') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(agendamentoComprovante) {
				document.getElementById("nomeCompletoComprovanteA4").innerHTML = agendamentoComprovante.nomePaciente;
				document.getElementById("nomeEspecialistaComprovanteA4").innerHTML = agendamentoComprovante.nomeEspecialista;
				document.getElementById("nomeLocalComprovanteA4").innerHTML = agendamentoComprovante.descricaoDepartamento;
				document.getElementById("protocoloComprovanteA4").innerHTML = agendamentoComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteA4").innerHTML = agendamentoComprovante.codProntuario;



				document.getElementById("localComprovanteA4").innerHTML = agendamentoComprovante.local;
				document.getElementById("dataInicioComprovanteA4").innerHTML = agendamentoComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/atendimentos/?codagendamento=" ?>' + agendamentoComprovante.codAgendamento + '&chechsum=' + agendamentoComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteA4").innerHTML = "";

				qrcode = new QRCode("qrcodeComprovanteA4", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: A4;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 210mm;' +
					'height: 297mm;' +

					'}' +
					'}</style>';


			}

		})


	}



	function comprovanteA4Exame(codExame) {

		$('#comprovanteA4ExameModal').modal('show');
		//$('#tipoImpressoraExameModal').modal('hide');

		document.getElementById("botaoImprimirComprovanteExameA4").onclick = function() {
			printElement(document.getElementById("areaImpressaoComprovanteExameA4"));

			window.print();
		}

		$.ajax({
			url: '<?php echo base_url('exames/comprovante') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codExame: codExame,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(exameComprovante) {
				document.getElementById("nomeCompletoComprovanteExameA4").innerHTML = exameComprovante.nomePaciente;
				document.getElementById("nomeExameComprovanteExameA4").innerHTML = exameComprovante.nomeExame;
				document.getElementById("nomeLocalComprovanteExameA4").innerHTML = exameComprovante.descricaoDepartamento;
				document.getElementById("protocoloComprovanteExameA4").innerHTML = exameComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteExameA4").innerHTML = exameComprovante.codProntuario;



				document.getElementById("localComprovanteExameA4").innerHTML = exameComprovante.local;
				document.getElementById("dataInicioComprovanteExameA4").innerHTML = exameComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/exames/?codExame=" ?>' + exameComprovante.codAgendamento + '&chechsum=' + exameComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteExameA4").innerHTML = "";

				qrcode = new QRCode("qrcodeComprovanteExameA4", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: A4;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 210mm;' +
					'height: 297mm;' +

					'}' +
					'}</style>';


			}

		})


	}


	function comprovanteExamePorEmail(codExame) {

		$('#comprovanteExamePorEmailModal').modal('show');
		//$('#tipoImpressoraExameModal').modal('hide');







		document.getElementById("botaoImprimirComprovanteExamePorEmail").onclick = function() {
			$.ajax({
				url: '<?php echo base_url('exames/comprovantePorEmailAgora') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					codExame: codExame,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
				success: function(exameComprovantePorEmail) {

					if (exameComprovantePorEmail.success === true) {
						Swal.fire({
							position: 'bottom-end',
							icon: 'success',
							html: exameComprovantePorEmail.messages,
							showConfirmButton: false,
							timer: 4000
						})
					} else {

					}



				}

			}).always(
				Swal.fire({
					title: 'Estamos processando seu ingresso na lista de espera',
					html: 'Aguarde....',
					timerProgressBar: true,
					didOpen: () => {
						Swal.showLoading()
					}

				}))
		}




		$.ajax({
			url: '<?php echo base_url('exames/enviarPorEmailDados') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codExame: codExame,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(exameComprovante) {
				document.getElementById("nomeCompletoComprovanteExamePorEmail").innerHTML = exameComprovante.nomePaciente;
				document.getElementById("nomeExameComprovanteExamePorEmail").innerHTML = exameComprovante.nomeExame;
				document.getElementById("nomeLocalComprovanteExamePorEmail").innerHTML = exameComprovante.descricaoDepartamento;
				document.getElementById("protocoloComprovanteExamePorEmail").innerHTML = exameComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteExamePorEmail").innerHTML = exameComprovante.codProntuario;
				//document.getElementById("emailPessoalEnviarExame").innerHTML = exameComprovante.emailPessoal;
				document.getElementById("infoEmailPessoalEnviarExame").innerHTML = exameComprovante.emailPessoalInfo;



				document.getElementById("localComprovanteExamePorEmail").innerHTML = exameComprovante.local;
				document.getElementById("dataInicioComprovanteExamePorEmail").innerHTML = exameComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/exames/?codExame=" ?>' + exameComprovante.codAgendamento + '&chechsum=' + exameComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteExamePorEmail").innerHTML = "";

				qrcode = new QRCode("qrcodeComprovanteExamePorEmail", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: A4;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 210mm;' +
					'height: 297mm;' +

					'}' +
					'}</style>';


			}

		})


	}






	function comprovanteEtiqueta80(codAgendamento) {

		$('#comprovanteEtiqueta80Modal').modal('show');
		$('#tipoImpressoraModal').modal('hide');

		document.getElementById("botaoImprimirComprovanteEtiqueta80").onclick = function() {
			printElement(document.getElementById("areaImpressaoComprovanteEtiqueta80"));

			window.print();
		}

		$.ajax({
			url: '<?php echo base_url('agendamentos/comprovante') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(agendamentoComprovante) {
				document.getElementById("nomeCompletoComprovanteEtiqueta80").innerHTML = agendamentoComprovante.nomePaciente;
				document.getElementById("nomeEspecialistaComprovanteEtiqueta80").innerHTML = agendamentoComprovante.nomeEspecialista;
				document.getElementById("protocoloComprovanteEtiqueta80").innerHTML = agendamentoComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteEtiqueta80").innerHTML = agendamentoComprovante.codProntuario;



				document.getElementById("localComprovanteEtiqueta80").innerHTML = agendamentoComprovante.local;
				document.getElementById("dataInicioComprovanteEtiqueta80").innerHTML = agendamentoComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/atendimentos/?codagendamento=" ?>' + agendamentoComprovante.codAgendamento + '&chechsum=' + agendamentoComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteEtiqueta80").innerHTML = "";
				qrcode = new QRCode("qrcodeComprovanteEtiqueta80", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: 80mm 150mm;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 80mm;' +
					'height: 75mm;' +

					'}' +
					'}</style>';


			}

		})


	}




	function comprovanteEtiqueta80Exame(codExame) {

		$('#comprovanteExameEtiqueta80Modal').modal('show');
		//$('#tipoImpressoraExameModal').modal('hide');

		document.getElementById("botaoImprimirComprovanteExameEtiqueta80").onclick = function() {
			printElement(document.getElementById("areaImpressaoComprovanteExameEtiqueta80"));

			window.print();
		}

		$.ajax({
			url: '<?php echo base_url('exames/comprovante') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codExame: codExame,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(exameComprovante) {
				document.getElementById("nomeCompletoComprovanteExameEtiqueta80").innerHTML = exameComprovante.nomePaciente;
				document.getElementById("nomeExameComprovanteEtiqueta80").innerHTML = exameComprovante.nomeExame;
				document.getElementById("protocoloComprovanteExameEtiqueta80").innerHTML = exameComprovante.protocolo;
				document.getElementById("codProntuarioComprovanteExameEtiqueta80").innerHTML = exameComprovante.codProntuario;



				document.getElementById("localComprovanteExameEtiqueta80").innerHTML = exameComprovante.local;
				document.getElementById("dataInicioComprovanteExameEtiqueta80").innerHTML = exameComprovante.dataInicio;
				var URLComprovante = '<?php echo base_url() . "/exames/?codExame=" ?>' + exameComprovante.codAgendamento + '&chechsum=' + exameComprovante.valorChecksum;

				document.getElementById("qrcodeComprovanteExameEtiqueta80").innerHTML = "";
				qrcode = new QRCode("qrcodeComprovanteExameEtiqueta80", {
					text: URLComprovante,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});


				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: 80mm 150mm;' +
					'margin: 5px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 80mm;' +
					'height: 75mm;' +

					'}' +
					'}</style>';


			}

		})


	}



	function gravarSala() {




		$('#salaAtendimentoModel').modal('hide');



		$.ajax({
			url: '<?php echo base_url('agendamentos/gravarSala') ?>',
			type: 'post',
			data: {
				codDepartamento: $("#salaAtendimentoForm #codSalaAtendimentoAdd").val(),
				codLocalAtendimento: $("#salaAtendimentoForm #codLocalAtendimentoAdd").val(),
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(setaSala) {

				if (setaSala.success === true) {

					$.ajax({
						url: '<?php echo base_url('agendamentos/verificaSala') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						success: function(verificacaoSala) {

							if (verificacaoSala.success === true) {
								document.getElementById("nomeLocalAtendimento").innerHTML = 'LOCAL DE ATENDIMENTO: ' + verificacaoSala.nomeLocalAtendimento;
								document.getElementById("nomeLocalAtendimentoExames").innerHTML = 'LOCAL DE ATENDIMENTO: ' + verificacaoSala.nomeLocalAtendimento;

								document.getElementById("botaoSala").innerHTML = verificacaoSala.botao;
								//document.getElementById("nomeLocalAtendimento").innerHTML = verificacaoSala.nomeLocalAtendimento;


							}
						}
					})

				}
			}
		})

	}


	function salvarReserva() {



		var form = $('#agendamentosReservasAddForm');

		$.ajax({
			url: '<?php echo base_url('AgendamentosReservas/add') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(procuraPaciente) {
				if (procuraPaciente.success === true) {
					$('#agendamentosReservasAddModal').modal('hide');
					$('#agendarConsultaModal').modal('hide');
					var Toast = Swal.mixin({
						toast: true,
						position: 'bottom-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'success',
						title: procuraPaciente.messages
					})


				} else {

					$('#agendamentosReservasAddModal').modal('hide');
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: procuraPaciente.messages,
						showConfirmButton: false,
						timer: 5000

					})
				}
			}

		}).always(
			Swal.fire({
				title: 'Estamos processando seu ingresso na lista de espera',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()
				}

			}))
	}

	function profissionaisSaude() {
		$('#profissionaisSaudeModal').modal('show');
	}

	function entrarListaReserva(codEspecialidadeReserva, especialista) {

		$("#agendamentosReservasAddForm")[0].reset();

		$('#agendamentosReservasAddModal').modal('show');
		document.getElementById("codEspecialistaReserva").innerHTML = '';

		document.getElementById('codEspecialidadeReserva').value = codEspecialidadeReserva;
		document.getElementById('codPacienteReserva').value = codPacienteTmp;


		$.ajax({
			url: '<?php echo base_url('especialidades/listaDropDownEspecialistasDisponivelMarcacaoManual') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codEspecialidade: codEspecialidadeReserva,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},

			success: function(EspecialistasReserva) {

				document.getElementById("codEspecialistaReserva").innerHTML = EspecialistasReserva.html;



			}
		})





	}


	function marcarPaciente() {

		var form = $('#escolhaPacienteForm');
		var codPacienteMarcacao = document.getElementById('codPacienteMarcacao').value;
		var codAgendamento = document.getElementById('codAgendamentoMarcacao').value;


		$.ajax({
			url: '<?php echo base_url('agendamentos/marcarPaciente') ?>',
			type: 'post',
			data: {
				codPacienteMarcacao: codPacienteMarcacao,
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(marcacaoPaciente) {

				$('#showPacientesModal').modal('hide');

				if (marcacaoPaciente.success === true) {

					document.getElementById("slotsLivres").innerHTML = '';
					comprovante(marcacaoPaciente.codAgendamento);

					var Toast = Swal.mixin({
						toast: true,
						position: 'bottom-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: marcacaoPaciente.messages
					})
				} else {




					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: marcacaoPaciente.messages,
						showConfirmButton: true,
						confirmButtonText: 'Ok',
					})

					//document.getElementById("slotsLivres").innerHTML = '';


					var Toast = Swal.mixin({
						toast: true,
						position: 'bottom-end',
						showConfirmButton: false,
						timer: 5000
					});


				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos processando sua requisição',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))
	}


	function marcarPacienteExame() {

		var form = $('#escolhaPacienteExameForm');
		var codPacienteMarcacao = document.getElementById('codPacienteMarcacaoExame').value;
		var codExame = document.getElementById('codExameMarcacao').value;
		var observacoes = document.getElementById('observacoesMarcacaoExame').value;


		$.ajax({
			url: '<?php echo base_url('exames/marcarPaciente') ?>',
			type: 'post',
			data: {
				codPacienteMarcacao: codPacienteMarcacao,
				observacoes: observacoes,
				codExame: codExame,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(marcacaoPacienteExames) {

				$('#showPacientesExameModal').modal('hide');

				if (marcacaoPacienteExames.success === true) {

					document.getElementById("slotsLivresExames").innerHTML = '';
					comprovanteExame(marcacaoPacienteExames.codExame);

					var Toast = Swal.mixin({
						toast: true,
						position: 'bottom-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: marcacaoPacienteExames.messages
					})
				} else {
					var Toast = Swal.mixin({
						toast: true,
						position: 'bottom-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'error',
						title: marcacaoPacienteExames.messages
					}).then(function() {
						$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);
						document.getElementById("slotsLivresExames").innerHTML = '';


					})
				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos processando sua requisição',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))
	}

	function desmarcar(codAgendamento) {
		Swal.fire({
			title: 'Você tem certeza que deseja desmarcar este agendamento?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('agendamentos/desmarcar') ?>',
					type: 'post',
					data: {
						codAgendamento: codAgendamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);
								filtrar();
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos realizando a desmarcação da consulta',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}




	function addprescricoesKit() {
		// reset the form 
		$("#prescricoesKitAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#prescricoesKitAddModal').modal('show');




		document.getElementById("codAtendimentoPrescricaoKitAdd").value = document.getElementById("codAtendimentoPrescricaoEdit").value;



		$.ajax({
			url: '<?php echo base_url('prescricoesKit/listaDropDownKits') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaKitsAdd) {

				$("#codKitAdd").select2({
					data: listaKitsAdd,
				})

				$('#codKitAdd').val(null); // Select the option with a value of '1'
				$('#codKitAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


		// submit the add from 
		$.validator.setDefaults({
			highlight: function(element) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			errorElement: 'div ',
			errorClass: 'invalid-feedback',
			errorPlacement: function(error, element) {
				if (element.parent('.input-group').length) {
					error.insertAfter(element.parent());
				} else if ($(element).is('.select')) {
					element.next().after(error);
				} else if (element.hasClass('select2')) {
					//error.insertAfter(element);
					error.insertAfter(element.next());
				} else if (element.hasClass('selectpicker')) {
					error.insertAfter(element.next());
				} else {
					error.insertAfter(element);
				}
			},

			submitHandler: function(form) {

				var form = $('#prescricoesKitAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('prescricoesKit/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						$('#prescricoesKitAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#prescricoesKitAddModal').modal('hide');

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesKit').DataTable().ajax.reload(null, false).draw(false);
							})

						} else {

							if (response.messages instanceof Object) {
								$.each(response.messages, function(index, value) {
									var id = $("#" + index);

									id.closest('.form-control')
										.removeClass('is-invalid')
										.removeClass('is-valid')
										.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

									id.after(value);

								});
							} else {

								var Toast = Swal.mixin({
									toast: true,
									position: 'bottom-end',
									showConfirmButton: false,
									timer: 2000
								});
								Toast.fire({
									icon: 'error',
									title: response.messages
								})

							}
						}
						$('#prescricoesKitAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#prescricoesKitAddForm').validate();
	}

	function addprescricoesMaterial() {
		// reset the form 
		$("#prescricoesMaterialAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#prescricoesMaterialAddModal').modal('show');




		document.getElementById("codAtendimentoPrescricaoMaterialAdd").value = document.getElementById("codAtendimentoPrescricaoEdit").value;



		$.ajax({
			url: '<?php echo base_url('prescricoesMaterial/listaDropDownMaterials') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaMaterialsAdd) {

				$("#codMaterialAdd").select2({
					data: listaMaterialsAdd,
				})

				$('#codMaterialAdd').val(null); // Select the option with a value of '1'
				$('#codMaterialAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


		// submit the add from 
		$.validator.setDefaults({
			highlight: function(element) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			errorElement: 'div ',
			errorClass: 'invalid-feedback',
			errorPlacement: function(error, element) {
				if (element.parent('.input-group').length) {
					error.insertAfter(element.parent());
				} else if ($(element).is('.select')) {
					element.next().after(error);
				} else if (element.hasClass('select2')) {
					//error.insertAfter(element);
					error.insertAfter(element.next());
				} else if (element.hasClass('selectpicker')) {
					error.insertAfter(element.next());
				} else {
					error.insertAfter(element);
				}
			},

			submitHandler: function(form) {

				var form = $('#prescricoesMaterialAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('prescricoesMaterial/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						$('#prescricoesMaterialAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#prescricoesMaterialAddModal').modal('hide');

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesMaterial').DataTable().ajax.reload(null, false).draw(false);
							})

						} else {

							if (response.messages instanceof Object) {
								$.each(response.messages, function(index, value) {
									var id = $("#" + index);

									id.closest('.form-control')
										.removeClass('is-invalid')
										.removeClass('is-valid')
										.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

									id.after(value);

								});
							} else {

								var Toast = Swal.mixin({
									toast: true,
									position: 'bottom-end',
									showConfirmButton: false,
									timer: 2000
								});
								Toast.fire({
									icon: 'error',
									title: response.messages
								})

							}
						}
						$('#prescricoesMaterialAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#prescricoesMaterialAddForm').validate();
	}



	function addprescricoesOutras() {
		// reset the form 
		$("#prescricoesOutrasAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#prescricoesOutrasAddModal').modal('show');




		document.getElementById("codAtendimentoPrescricaoOutrasAdd").value = document.getElementById("codAtendimentoPrescricaoEdit").value;



		$.ajax({
			url: '<?php echo base_url('prescricoesOutras/listaDropDownOutras') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaOutrasAdd) {

				$("#codOutrasAdd").select2({
					data: listaOutrasAdd,
				})

				$('#codOutrasAdd').val(null); // Select the option with a value of '1'
				$('#codOutrasAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})




		$("#descricaoOutrasAdd").summernote('destroy');
		$("#aprazaOutrasAdd").summernote('destroy');


		$('#descricaoOutrasAdd').summernote({
			height: 200,
			maximumImageFileSize: 1024 * 1024, // 1Mb
			fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
			lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
			toolbar: [
				['style', ['style']],
				['fontname', ['fontname']],
				['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
				['fontsize', ['fontsize']],
				['height', ['height']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'hr']],
				['view', ['fullscreen', 'codeview', 'help']],
				['redo'],
				['undo'],
			],
			callbacks: {
				onImageUploadError: function(msg) {
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'error',
						title: 'Tamanho máximo de imagens é 1Mb'
					})
				}
			}
		})


		$('#aprazaOutrasAdd').summernote({
			height: 200,
			maximumImageFileSize: 1024 * 1024, // 1Mb
			fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
			lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
			toolbar: [
				['style', ['style']],
				['fontname', ['fontname']],
				['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
				['fontsize', ['fontsize']],
				['height', ['height']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'hr']],
				['view', ['fullscreen', 'codeview', 'help']],
				['redo'],
				['undo'],
			],
			callbacks: {
				onImageUploadError: function(msg) {
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'error',
						title: 'Tamanho máximo de imagens é 1Mb'
					})
				}
			}
		})









		// submit the add from 
		$.validator.setDefaults({
			highlight: function(element) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			errorElement: 'div ',
			errorClass: 'invalid-feedback',
			errorPlacement: function(error, element) {
				if (element.parent('.input-group').length) {
					error.insertAfter(element.parent());
				} else if ($(element).is('.select')) {
					element.next().after(error);
				} else if (element.hasClass('select2')) {
					//error.insertAfter(element);
					error.insertAfter(element.next());
				} else if (element.hasClass('selectpicker')) {
					error.insertAfter(element.next());
				} else {
					error.insertAfter(element);
				}
			},

			submitHandler: function(form) {

				var form = $('#prescricoesOutrasAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('prescricoesOutras/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						$('#prescricoesOutrasAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#prescricoesOutrasAddModal').modal('hide');

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesOutras').DataTable().ajax.reload(null, false).draw(false);
							})

						} else {

							if (response.messages instanceof Object) {
								$.each(response.messages, function(index, value) {
									var id = $("#" + index);

									id.closest('.form-control')
										.removeClass('is-invalid')
										.removeClass('is-valid')
										.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

									id.after(value);

								});
							} else {

								var Toast = Swal.mixin({
									toast: true,
									position: 'bottom-end',
									showConfirmButton: false,
									timer: 2000
								});
								Toast.fire({
									icon: 'error',
									title: response.messages
								})

							}
						}
						$('#prescricoesOutrasAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#prescricoesOutrasAddForm').validate();
	}




	function addprescricoesCuidados() {
		// reset the form 
		$("#prescricoesCuidadosAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#prescricoesCuidadosAddModal').modal('show');




		document.getElementById("codAtendimentoPrescricaoCuidadosAdd").value = document.getElementById("codAtendimentoPrescricaoEdit").value;



		$.ajax({
			url: '<?php echo base_url('prescricoesCuidados/listaDropDownCuidados') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaCuidadosAdd) {

				$("#codTipoCuidadoPrescricaosAdd").select2({
					data: listaCuidadosAdd,
				})

				$('#codTipoCuidadoPrescricaosAdd').val(null); // Select the option with a value of '1'
				$('#codTipoCuidadoPrescricaosAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


		// submit the add from 
		$.validator.setDefaults({
			highlight: function(element) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			errorElement: 'div ',
			errorClass: 'invalid-feedback',
			errorPlacement: function(error, element) {
				if (element.parent('.input-group').length) {
					error.insertAfter(element.parent());
				} else if ($(element).is('.select')) {
					element.next().after(error);
				} else if (element.hasClass('select2')) {
					//error.insertAfter(element);
					error.insertAfter(element.next());
				} else if (element.hasClass('selectpicker')) {
					error.insertAfter(element.next());
				} else {
					error.insertAfter(element);
				}
			},

			submitHandler: function(form) {

				var form = $('#prescricoesCuidadosAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('prescricoesCuidados/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						$('#prescricoesCuidadosAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#prescricoesCuidadosAddModal').modal('hide');

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesCuidados').DataTable().ajax.reload(null, false).draw(false);
							})

						} else {

							if (response.messages instanceof Object) {
								$.each(response.messages, function(index, value) {
									var id = $("#" + index);

									id.closest('.form-control')
										.removeClass('is-invalid')
										.removeClass('is-valid')
										.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

									id.after(value);

								});
							} else {

								var Toast = Swal.mixin({
									toast: true,
									position: 'bottom-end',
									showConfirmButton: false,
									timer: 2000
								});
								Toast.fire({
									icon: 'error',
									title: response.messages
								})

							}
						}
						$('#prescricoesCuidadosAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#prescricoesCuidadosAddForm').validate();
	}



	function editprescricoesOutras(codPrescricaoOutra) {

		$.ajax({
			url: '<?php echo base_url('prescricoesOutras/getOne') ?>',
			type: 'post',
			data: {
				codPrescricaoOutra: codPrescricaoOutra,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(responseOutrasEdit) {


				// reset the form 
				$("#prescricoesOutrasEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#prescricoesOutrasEditModal').modal('show');

				$("#prescricoesOutrasEditForm #codAtendimentoPrescricaoOutrasEdit").val(responseOutrasEdit.codAtendimentoPrescricao);
				$("#prescricoesOutrasEditForm #codPrescricaoOutrasEdit").val(responseOutrasEdit.codPrescricaoOutra);
				//$("#prescricoesOutrasEditForm #descricaoOutrasEdit").val(responseOutrasEdit.descricao);
				//$("#prescricoesOutrasEditForm #aprazaOutrasEdit").val(responseOutrasEdit.apraza);


				$.ajax({
					url: '<?php echo base_url('prescricoesOutras/listaDropDownOutras') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaOutrasEdit) {

						$("#codOutrasEdit").select2({
							data: listaOutrasEdit,
						})

						$('#codOutrasEdit').val(responseOutrasEdit.codTipoOutraPrescricao); // Select the option with a value of '1'
						$('#codOutrasEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})




				$("#descricaoOutrasEdit").summernote('destroy');
				$("#aprazaOutrasEdit").summernote('destroy');


				$("#descricaoOutrasEdit").val(responseOutrasEdit.descricao);

				$("#aprazaOutrasEdit").val(responseOutrasEdit.apraza);


				$('#descricaoOutrasEdit').summernote({
					height: 200,
					maximumImageFileSize: 1024 * 1024, // 1Mb
					fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
					lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
					toolbar: [
						['style', ['style']],
						['fontname', ['fontname']],
						['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
						['fontsize', ['fontsize']],
						['height', ['height']],
						['para', ['ul', 'ol', 'paragraph']],
						['table', ['table']],
						['insert', ['link', 'hr']],
						['view', ['fullscreen', 'codeview', 'help']],
						['redo'],
						['undo'],
					],
					callbacks: {
						onImageUploadError: function(msg) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'top-end',
								showConfirmButton: false,
								timer: 5000
							});
							Toast.fire({
								icon: 'error',
								title: 'Tamanho máximo de imagens é 1Mb'
							})
						}
					}
				})


				$('#aprazaOutrasEdit').summernote({
					height: 200,
					maximumImageFileSize: 1024 * 1024, // 1Mb
					fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
					lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
					toolbar: [
						['style', ['style']],
						['fontname', ['fontname']],
						['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
						['fontsize', ['fontsize']],
						['height', ['height']],
						['para', ['ul', 'ol', 'paragraph']],
						['table', ['table']],
						['insert', ['link', 'hr']],
						['view', ['fullscreen', 'codeview', 'help']],
						['redo'],
						['undo'],
					],
					callbacks: {
						onImageUploadError: function(msg) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'top-end',
								showConfirmButton: false,
								timer: 5000
							});
							Toast.fire({
								icon: 'error',
								title: 'Tamanho máximo de imagens é 1Mb'
							})
						}
					}
				})





				// submit the edit from 
				$.validator.setDefaults({
					highlight: function(element) {
						$(element).addClass('is-invalid').removeClass('is-valid');
					},
					unhighlight: function(element) {
						$(element).removeClass('is-invalid').addClass('is-valid');
					},
					errorElement: 'div ',
					errorClass: 'invalid-feedback',
					errorPlacement: function(error, element) {
						if (element.parent('.input-group').length) {
							error.insertAfter(element.parent());
						} else if ($(element).is('.select')) {
							element.next().after(error);
						} else if (element.hasClass('select2')) {
							//error.insertAfter(element);
							error.insertAfter(element.next());
						} else if (element.hasClass('selectpicker')) {
							error.insertAfter(element.next());
						} else {
							error.insertAfter(element);
						}
					},

					submitHandler: function(form) {
						var form = $('#prescricoesOutrasEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('prescricoesOutras/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								$('#prescricoesOutrasEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#prescricoesOutrasEditModal').modal('hide');


									var Toast = Swal.mixin({
										toast: true,
										position: 'bottom-end',
										showConfirmButton: false,
										timer: 2000
									});
									Toast.fire({
										icon: 'success',
										title: response.messages
									}).then(function() {
										$('#data_tableprescricoesOutras').DataTable().ajax.reload(null, false).draw(false);
									})

								} else {

									if (response.messages instanceof Object) {
										$.each(response.messages, function(index, value) {
											var id = $("#" + index);

											id.closest('.form-control')
												.removeClass('is-invalid')
												.removeClass('is-valid')
												.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

											id.after(value);

										});
									} else {
										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: response.messages
										})

									}
								}
								$('#prescricoesOutrasEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#prescricoesOutrasEditForm').validate();

			}
		});
	}




	function editprescricoesCuidados(codPrescricaoCuidado) {

		$.ajax({
			url: '<?php echo base_url('prescricoesCuidados/getOne') ?>',
			type: 'post',
			data: {
				codPrescricaoCuidado: codPrescricaoCuidado,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(responseCuidadoslEdit) {


				// reset the form 
				$("#prescricoesCuidadosEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#prescricoesCuidadosEditModal').modal('show');

				$("#prescricoesCuidadosEditForm #codAtendimentoPrescricaoCuidadosEdit").val(responseCuidadoslEdit.codAtendimentoPrescricao);
				$("#prescricoesCuidadosEditForm #codPrescricaoCuidadosEdit").val(responseCuidadoslEdit.codPrescricaoCuidado);
				$("#prescricoesCuidadosEditForm #descricaoCuidadosEdit").val(responseCuidadoslEdit.descricao);
				$("#prescricoesCuidadosEditForm #aprazaCuidadosEdit").val(responseCuidadoslEdit.apraza);


				$.ajax({
					url: '<?php echo base_url('prescricoesCuidados/listaDropDownCuidados') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaCuidadosEdit) {

						$("#codCuidadosEdit").select2({
							data: listaCuidadosEdit,
						})

						$('#codCuidadosEdit').val(responseCuidadoslEdit.codTipoCuidadoPrescricao); // Select the option with a value of '1'
						$('#codCuidadosEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				// submit the edit from 
				$.validator.setDefaults({
					highlight: function(element) {
						$(element).addClass('is-invalid').removeClass('is-valid');
					},
					unhighlight: function(element) {
						$(element).removeClass('is-invalid').addClass('is-valid');
					},
					errorElement: 'div ',
					errorClass: 'invalid-feedback',
					errorPlacement: function(error, element) {
						if (element.parent('.input-group').length) {
							error.insertAfter(element.parent());
						} else if ($(element).is('.select')) {
							element.next().after(error);
						} else if (element.hasClass('select2')) {
							//error.insertAfter(element);
							error.insertAfter(element.next());
						} else if (element.hasClass('selectpicker')) {
							error.insertAfter(element.next());
						} else {
							error.insertAfter(element);
						}
					},

					submitHandler: function(form) {
						var form = $('#prescricoesCuidadosEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('prescricoesCuidados/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								$('#prescricoesCuidadosEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#prescricoesCuidadosEditModal').modal('hide');


									var Toast = Swal.mixin({
										toast: true,
										position: 'bottom-end',
										showConfirmButton: false,
										timer: 2000
									});
									Toast.fire({
										icon: 'success',
										title: response.messages
									}).then(function() {
										$('#data_tableprescricoesCuidados').DataTable().ajax.reload(null, false).draw(false);
									})

								} else {

									if (response.messages instanceof Object) {
										$.each(response.messages, function(index, value) {
											var id = $("#" + index);

											id.closest('.form-control')
												.removeClass('is-invalid')
												.removeClass('is-valid')
												.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

											id.after(value);

										});
									} else {
										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: response.messages
										})

									}
								}
								$('#prescricoesCuidadosEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#prescricoesCuidadosEditForm').validate();

			}
		});
	}




	function removeprescricaoMedicamentos(codPrescricaoMedicamento) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/remove') ?>',
					type: 'post',
					data: {
						codPrescricaoMedicamento: codPrescricaoMedicamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricaoMedicamentos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}

	function removeprescricoesMaterial(codPrescricaoMaterial) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('prescricoesMaterial/remove') ?>',
					type: 'post',
					data: {
						codPrescricaoMaterial: codPrescricaoMaterial,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesMaterial').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}

	function removeprescricoesOutras(codPrescricaoOutra) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('prescricoesOutras/remove') ?>',
					type: 'post',
					data: {
						codPrescricaoOutra: codPrescricaoOutra,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesOutras').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function removeprescricoesCuidados(codPrescricaoCuidado) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('prescricoesCuidados/remove') ?>',
					type: 'post',
					data: {
						codPrescricaoCuidado: codPrescricaoCuidado,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesCuidados').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function editprescricaoMedicamentos(codPrescricaoMedicamento) {

		$.ajax({
			url: '<?php echo base_url('prescricaoMedicamentos/getOne') ?>',
			type: 'post',
			data: {
				codPrescricaoMedicamento: codPrescricaoMedicamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {


				// reset the form 
				$("#prescricaoMedicamentosEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#prescricaoMedicamentosEditModal').modal('show');

				$("#prescricaoMedicamentosEditForm #codPrescricaoMedicamentoEdit").val(response.codPrescricaoMedicamento);
				$("#prescricaoMedicamentosEditForm #codAtendimentoPrescricaoMedicamentoEdit").val(response.codAtendimentoPrescricao);
				$("#prescricaoMedicamentosEditForm #qtdeEdit").val(response.qtde);
				$("#prescricaoMedicamentosEditForm #freqPrescricaoEdit").val(response.freq);
				$("#prescricaoMedicamentosEditForm #diasPrescricaoEdit").val(response.dias);
				$("#prescricaoMedicamentosEditForm #horaIniPrescricaoEdit").val(response.horaIni);
				$("#prescricaoMedicamentosEditForm #obsPrescricaoEdit").val(response.obs);
				$("#prescricaoMedicamentosEditForm #totalEdit").val(response.total);






				$.ajax({
					url: '<?php echo base_url('itensFarmacia/listaDropDownMedicamentos') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaMedicamentosEdit) {

						$("#codMedicamentoPrescritoEdit").select2({
							data: listaMedicamentosEdit,
						})

						$('#codMedicamentoPrescritoEdit').val(response.codMedicamento); // Select the option with a value of '1'
						$('#codMedicamentoPrescritoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})



				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownUnidades') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaUnidadePrescricaoEdit) {

						$("#undPrescricaoEdit").select2({
							data: listaUnidadePrescricaoEdit,
						})

						$('#undPrescricaoEdit').val(response.und); // Select the option with a value of '1'
						$('#undPrescricaoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})




				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownVias') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaViasPrescricaoEdit) {

						$("#viaPrescricaoEdit").select2({
							data: listaViasPrescricaoEdit,
						})

						$('#viaPrescricaoEdit').val(response.via); // Select the option with a value of '1'
						$('#viaPrescricaoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownPeriodo') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaPeriodoPrescricaoEdit) {

						$("#perPrescricaoEdit").select2({
							data: listaPeriodoPrescricaoEdit,
						})

						$('#perPrescricaoEdit').val(response.per); // Select the option with a value of '1'
						$('#perPrescricaoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownAgora') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaApicarAgoraPrescricaoEdit) {

						$("#aplicarAgoraPrescricaoEdit").select2({
							data: listaApicarAgoraPrescricaoEdit,
						})

						$('#aplicarAgoraPrescricaoEdit').val(response.agora); // Select the option with a value of '1'
						$('#aplicarAgoraPrescricaoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})



				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownRiscoPrescricao') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaRiscoPrescricaoEdit) {

						$("#riscoPrescricaoEdit").select2({
							data: listaRiscoPrescricaoEdit,
						})

						$('#riscoPrescricaoEdit').val(response.risco); // Select the option with a value of '1'
						$('#riscoPrescricaoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})





				// submit the edit from 
				$.validator.setDefaults({
					highlight: function(element) {
						$(element).addClass('is-invalid').removeClass('is-valid');
					},
					unhighlight: function(element) {
						$(element).removeClass('is-invalid').addClass('is-valid');
					},
					errorElement: 'div ',
					errorClass: 'invalid-feedback',
					errorPlacement: function(error, element) {
						if (element.parent('.input-group').length) {
							error.insertAfter(element.parent());
						} else if ($(element).is('.select')) {
							element.next().after(error);
						} else if (element.hasClass('select2')) {
							//error.insertAfter(element);
							error.insertAfter(element.next());
						} else if (element.hasClass('selectpicker')) {
							error.insertAfter(element.next());
						} else {
							error.insertAfter(element);
						}
					},

					submitHandler: function(form) {
						var form = $('#prescricaoMedicamentosEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('prescricaoMedicamentos/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								$('#prescricaoMedicamentosEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#prescricaoMedicamentosEditModal').modal('hide');


									var Toast = Swal.mixin({
										toast: true,
										position: 'bottom-end',
										showConfirmButton: false,
										timer: 2000
									});
									Toast.fire({
										icon: 'success',
										title: response.messages
									}).then(function() {
										$('#data_tableprescricaoMedicamentos').DataTable().ajax.reload(null, false).draw(false);
									})

								} else {

									if (response.messages instanceof Object) {
										$.each(response.messages, function(index, value) {
											var id = $("#" + index);

											id.closest('.form-control')
												.removeClass('is-invalid')
												.removeClass('is-valid')
												.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

											id.after(value);

										});
									} else {
										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: response.messages
										})

									}
								}
								$('#prescricaoMedicamentosEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#prescricaoMedicamentosEditForm').validate();

			}
		});
	}



	function editprescricoesMaterial(codPrescricaoMaterial) {

		$.ajax({
			url: '<?php echo base_url('prescricoesMaterial/getOne') ?>',
			type: 'post',
			data: {
				codPrescricaoMaterial: codPrescricaoMaterial,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(responseMaterialEdit) {


				// reset the form 
				$("#prescricoesMaterialEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#prescricoesMaterialEditModal').modal('show');

				$("#prescricoesMaterialEditForm #codAtendimentoPrescricaoMaterialEdit").val(responseMaterialEdit.codAtendimentoPrescricao);
				$("#prescricoesMaterialEditForm #codPrescricaoMaterialEdit").val(responseMaterialEdit.codPrescricaoMaterial);
				$("#prescricoesMaterialEditForm #qtdeEdit").val(responseMaterialEdit.qtde);
				$("#prescricoesMaterialEditForm #observacaoMaterialEdit").val(responseMaterialEdit.observacao);







				$.ajax({
					url: '<?php echo base_url('prescricoesMaterial/listaDropDownMaterials') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaMaterialsEdit) {

						$("#codMaterialEdit").select2({
							data: listaMaterialsEdit,
						})

						$('#codMaterialEdit').val(responseMaterialEdit.codMaterial); // Select the option with a value of '1'
						$('#codMaterialEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})




				// submit the edit from 
				$.validator.setDefaults({
					highlight: function(element) {
						$(element).addClass('is-invalid').removeClass('is-valid');
					},
					unhighlight: function(element) {
						$(element).removeClass('is-invalid').addClass('is-valid');
					},
					errorElement: 'div ',
					errorClass: 'invalid-feedback',
					errorPlacement: function(error, element) {
						if (element.parent('.input-group').length) {
							error.insertAfter(element.parent());
						} else if ($(element).is('.select')) {
							element.next().after(error);
						} else if (element.hasClass('select2')) {
							//error.insertAfter(element);
							error.insertAfter(element.next());
						} else if (element.hasClass('selectpicker')) {
							error.insertAfter(element.next());
						} else {
							error.insertAfter(element);
						}
					},

					submitHandler: function(form) {
						var form = $('#prescricoesMaterialEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('prescricoesMaterial/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								$('#prescricoesMaterialEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#prescricoesMaterialEditModal').modal('hide');


									var Toast = Swal.mixin({
										toast: true,
										position: 'bottom-end',
										showConfirmButton: false,
										timer: 2000
									});
									Toast.fire({
										icon: 'success',
										title: response.messages
									}).then(function() {
										$('#data_tableprescricoesMaterial').DataTable().ajax.reload(null, false).draw(false);
									})

								} else {

									if (response.messages instanceof Object) {
										$.each(response.messages, function(index, value) {
											var id = $("#" + index);

											id.closest('.form-control')
												.removeClass('is-invalid')
												.removeClass('is-valid')
												.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

											id.after(value);

										});
									} else {
										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: response.messages
										})

									}
								}
								$('#prescricoesMaterialEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#prescricoesMaterialEditForm').validate();

			}
		});
	}




	function addprescricaoMedicamentos() {
		// reset the form 
		$("#prescricaoMedicamentosAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#prescricaoMedicamentosAddModal').modal('show');

		document.getElementById("codAtendimentoPrescricaoMedicamentoAdd").value = document.getElementById("codAtendimentoPrescricaoEdit").value;






		$.ajax({
			url: '<?php echo base_url('itensFarmacia/listaDropDownMedicamentos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaMedicamentosAdd) {

				$("#codMedicamentoPrescritoAdd").select2({
					data: listaMedicamentosAdd,
				})

				$('#codMedicamentoPrescritoAdd').val(null); // Select the option with a value of '1'
				$('#codMedicamentoPrescritoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})



		$.ajax({
			url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownUnidades') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaUnidadePrescricaoAdd) {

				$("#undPrescricaoAdd").select2({
					data: listaUnidadePrescricaoAdd,
				})

				$('#undPrescricaoAdd').val(null); // Select the option with a value of '1'
				$('#undPrescricaoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})




		$.ajax({
			url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownVias') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaViasPrescricaoAdd) {

				$("#viaPrescricaoAdd").select2({
					data: listaViasPrescricaoAdd,
				})

				$('#viaPrescricaoAdd').val(null); // Select the option with a value of '1'
				$('#viaPrescricaoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


		$.ajax({
			url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownPeriodo') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaPeriodoPrescricaoAdd) {

				$("#perPrescricaoAdd").select2({
					data: listaPeriodoPrescricaoAdd,
				})

				$('#perPrescricaoAdd').val(null); // Select the option with a value of '1'
				$('#perPrescricaoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


		$.ajax({
			url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownAgora') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaApicarAgoraPrescricaoAdd) {

				$("#aplicarAgoraPrescricaoAdd").select2({
					data: listaApicarAgoraPrescricaoAdd,
				})

				$('#aplicarAgoraPrescricaoAdd').val(null); // Select the option with a value of '1'
				$('#aplicarAgoraPrescricaoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})



		$.ajax({
			url: '<?php echo base_url('prescricaoMedicamentos/listaDropDownRiscoPrescricao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaRiscoPrescricaoAdd) {

				$("#riscoPrescricaoAdd").select2({
					data: listaRiscoPrescricaoAdd,
				})

				$('#riscoPrescricaoAdd').val(null); // Select the option with a value of '1'
				$('#riscoPrescricaoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})









		// submit the add from 
		$.validator.setDefaults({
			highlight: function(element) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			errorElement: 'div ',
			errorClass: 'invalid-feedback',
			errorPlacement: function(error, element) {
				if (element.parent('.input-group').length) {
					error.insertAfter(element.parent());
				} else if ($(element).is('.select')) {
					element.next().after(error);
				} else if (element.hasClass('select2')) {
					//error.insertAfter(element);
					error.insertAfter(element.next());
				} else if (element.hasClass('selectpicker')) {
					error.insertAfter(element.next());
				} else {
					error.insertAfter(element);
				}
			},

			submitHandler: function(form) {

				var form = $('#prescricaoMedicamentosAddForm');
				$('#prescricaoMedicamentosAddModal').modal('hide');

				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('prescricaoMedicamentos/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						$('#prescricaoMedicamentosAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#prescricaoMedicamentosAddModal').modal('hide');

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricaoMedicamentos').DataTable().ajax.reload(null, false).draw(false);
							})

						} else {

							if (response.messages instanceof Object) {
								$.each(response.messages, function(index, value) {
									var id = $("#" + index);

									id.closest('.form-control')
										.removeClass('is-invalid')
										.removeClass('is-valid')
										.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

									id.after(value);

								});
							} else {

								var Toast = Swal.mixin({
									toast: true,
									position: 'bottom-end',
									showConfirmButton: false,
									timer: 2000
								});
								Toast.fire({
									icon: 'error',
									title: response.messages
								})

							}
						}
						$('#prescricaoMedicamentosAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#prescricaoMedicamentosAddForm').validate();
	}

	function desmarcarExame(codExame) {
		Swal.fire({
			title: 'Você tem certeza que deseja desmarcar este agendamento?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('exames/desmarcarExame') ?>',
					type: 'post',
					data: {
						codExame: codExame,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);
								filtrar();
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos realizando a desmarcação deste Exame',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}


	function chegou(codAgendamento) {
		Swal.fire({
			title: 'Deseja confirmar que o paciente chegou?',
			text: "O médico será notificado da presença do paciente na sala de espera",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('agendamentos/chegou') ?>',
					type: 'post',
					data: {
						codAgendamento: codAgendamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos registrando a presença do paciente na consulta',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}




	function chegouExame(codExame) {
		Swal.fire({
			title: 'Deseja confirmar que o paciente chegou?',
			text: "O médico será notificado da presença do paciente na sala de espera",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('exames/chegouExame') ?>',
					type: 'post',
					data: {
						codExame: codExame,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos registrando a presença do paciente no exame',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}



	function confirmou(codAgendamento) {
		Swal.fire({
			title: 'O paciente confirmou que virá para consulta?',
			text: "A agenda do médico será atualizada após essa confirmação",

			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('agendamentos/confirmou') ?>',
					type: 'post',
					data: {
						codAgendamento: codAgendamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos registrando a presença',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}


	function confirmouExame(codExame) {
		Swal.fire({
			title: 'O paciente confirmou ida ao Exame?',
			text: "A agenda do médico será atualizada após essa confirmação",

			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('exames/confirmouExame') ?>',
					type: 'post',
					data: {
						codExame: codExame,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos registrando a presença',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}


	function faltou(codAgendamento) {
		Swal.fire({
			title: 'Tem certeza que deseja marcar este paciente com falta?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('agendamentos/faltou') ?>',
					type: 'post',
					data: {
						codAgendamento: codAgendamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(responseFaltou) {

						if (responseFaltou.success === true) {

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: responseFaltou.messages
							}).then(function() {
								$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: responseFaltou.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos Registrando a falta',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}



	function faltouExame(codExame) {
		Swal.fire({
			title: 'Tem certeza que deseja marcar este paciente com falta?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('exames/faltou') ?>',
					type: 'post',
					data: {
						codExame: codExame,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(responseFaltou) {

						if (responseFaltou.success === true) {

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: responseFaltou.messages
							}).then(function() {
								$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: responseFaltou.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos Registrando a falta',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}


	function encerrarConsulta(codAgendamento) {
		Swal.fire({
			title: 'Tem certeza que deseja encerar consulta?',
			icon: 'info',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('agendamentos/encerrarConsulta') ?>',
					type: 'post',
					data: {
						codAgendamento: codAgendamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(responseFaltou) {

						if (responseFaltou.success === true) {

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: responseFaltou.messages
							}).then(function() {
								$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: responseFaltou.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos Encerramento a Consulta',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}

	function encerrarExame(codExame) {
		Swal.fire({
			title: 'Tem certeza que deseja encerar Exame?',
			icon: 'info',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('exames/encerrarExame') ?>',
					type: 'post',
					data: {
						codExame: codExame,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(responseFaltou) {

						if (responseFaltou.success === true) {

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: responseFaltou.messages
							}).then(function() {
								$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: responseFaltou.messages
							})


						}
					}
				}).always(
					Swal.fire({
						title: 'Estamos Encerramento a Consulta',
						html: 'Aguarde....',
						timerProgressBar: true,
						didOpen: () => {
							Swal.showLoading()


						}

					}))
			}
		})
	}


	function chamarPainel(codAgendamento) {

		$.ajax({
			url: '<?php echo base_url('agendamentos/chamarPacienteAgora') ?>',
			type: 'post',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(chamaPaciente) {
				if (chamaPaciente.success === true) {
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'success',
						title: chamaPaciente.messages
					})

				} else {
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'error',
						title: chamaPaciente.messages
					})
				}

			}
		})

	}

	function chamarPainelExame(codExame) {

		$.ajax({
			url: '<?php echo base_url('exames/chamarPacienteAgora') ?>',
			type: 'post',
			data: {
				codExame: codExame,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(chamaPaciente) {
				if (chamaPaciente.success === true) {
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'success',
						title: chamaPaciente.messages
					})

				} else {
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'error',
						title: chamaPaciente.messages
					})
				}

			}
		})

	}


	function removepacientesAlergia(codPacienteAlergia) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover este alergênico?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('pacientesAlergia/remove') ?>',
					type: 'post',
					data: {
						codPacienteAlergia: codPacienteAlergia,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablepacientesAlergia').DataTable().ajax.reload(null, false).draw(false);

							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function filtrarAgendados() {




		var form = $('#filtroAgendadosForm');
		$.ajax({
			url: '<?php echo base_url('agendamentos/filtrarVagas') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(filtrar) {

				if (filtrar.success === true) {
					Swal.close();
					$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);



				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos buscando pacienets marcados',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))
	}

	function filtrarExamesAgendados() {




		var form = $('#filtroExamesAgendadosForm');
		$.ajax({
			url: '<?php echo base_url('exames/filtrarVagas') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(filtrar) {

				if (filtrar.success === true) {
					Swal.close();
					$('#data_tableexames').DataTable().ajax.reload(null, false).draw(false);



				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos buscando pacienets marcados',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))
	}





	function clonarAtendimentoPrescricao(codAtendimentoPrescricao) {


		document.getElementById("codAtendimentoPrescricaoCloneEdit").value = codAtendimentoPrescricao;

		// reset the form 
		$('#atendimentosPrescricoesCloneModal').modal('show');


	}


	function jaAssinado(codAtendimentoPrescricao) {
		Swal.fire({
			title: 'Documento já foi assinado!',
			icon: 'info',
			showConfirmButton: true,
			confirmButtonText: 'Ok',
		})
	}


	function assinarPrescricao(codAtendimentoPrescricao) {
		Swal.fire({
			title: 'Você tem certeza que deseja assinar esta prescrição?',
			text: "Você não poderá mais alterar nenhuma informação da prescrição",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosPrescricoes/assinatura') ?>',
					type: 'post',
					data: {
						codAtendimentoPrescricao: codAtendimentoPrescricao,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosPrescricoes').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function assinarConduta(codAtendimentoConduta) {
		Swal.fire({
			title: 'Você tem certeza que deseja assinar esta conduta?',
			text: "Você não poderá mais alterar nenhuma informação da conduta",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosCondutas/assinatura') ?>',
					type: 'post',
					data: {
						codAtendimentoConduta: codAtendimentoConduta,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosCondutas').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}




	function assinarEvolucao(codAtendimentoEvolucao) {
		Swal.fire({
			title: 'Você tem certeza que deseja assinar esta evolução?',
			text: "Você não poderá mais alterar nenhuma informação da evolução",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosEvolucoes/assinatura') ?>',
					type: 'post',
					data: {
						codAtendimentoEvolucao: codAtendimentoEvolucao,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosEvolucoes').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function assinarParecer(codAtendimentoParecer) {
		Swal.fire({
			title: 'Você tem certeza que deseja assinar esta parecer?',
			text: "Você não poderá mais alterar nenhuma informação da parecer",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosPareceres/assinatura') ?>',
					type: 'post',
					data: {
						codAtendimentoParecer: codAtendimentoParecer,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosPareceres').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}



	function clonarPrescricaoAgora() {

		$.ajax({
			url: '<?php echo base_url('atendimentosPrescricoes/clonarPrescricao') ?>',
			type: 'post',
			data: {
				codAtendimentoPrescricao: document.getElementById("codAtendimentoPrescricaoCloneEdit").value,
				medicamentos: $("#clonarMedicamentosAdd").is(":checked"),
				kits: $("#clonarKitsAdd").is(":checked"),
				materiais: $("#clonarMateriaisAdd").is(":checked"),
				cuidados: $("#clonarCuidadosAdd").is(":checked"),
				dietas: $("#clonarDietasAdd").is(":checked"),
				outras: $("#clonarOutrasAdd").is(":checked"),
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(clonarPrescricaoAdd) {

				$('#atendimentosPrescricoesCloneModal').modal('hide');

				if (clonarPrescricaoAdd.success === true) {

					$('#data_tableatendimentosPrescricoes').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						title: clonarPrescricaoAdd.messages,
						showConfirmButton: false,
						timer: 4000
					})

				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: clonarPrescricaoAdd.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}
			}
		})


	}



	function editatendimentosPrescricoes(codAtendimentoPrescricao) {


		document.getElementById("codAtendimentoPrescricaoEdit").value = codAtendimentoPrescricao;

		// reset the form 
		$('#atendimentosPrescricoesEditModal').modal('show');
		document.getElementById("atendimentosPrescricoesEditModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;


		$.ajax({
			url: '<?php echo base_url('atendimentosPrescricoes/getOne') ?>',
			type: 'post',
			data: {
				codAtendimentoPrescricao: codAtendimentoPrescricao,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(prescricaoEdit) {
				$("#prescricaoTextareaEdit").summernote('destroy');
				$("#dietaTextareaEdit").summernote('destroy');

				//PRESCRIÇÃO ASSINADA, BLOQUEAR ALTERAÇÃO
				if (prescricaoEdit.codStatus == 2 || prescricaoEdit.editavel == 0) {
					document.getElementById("botaoNovoMedicamento").disabled = true;
					document.getElementById("botaoNovoKit").disabled = true;
					document.getElementById("botaoNovoMaterial").disabled = true;
					document.getElementById("botaoNovoCuidado").disabled = true;
					document.getElementById("botaoNovoOutra").disabled = true;
					document.getElementById("dataInicioPrescricaoEdit").disabled = true;
					document.getElementById("dataEncerramentoPrescricaoEdit").disabled = true
				} else {
					document.getElementById("botaoNovoMedicamento").disabled = false;
					document.getElementById("botaoNovoKit").disabled = false;
					document.getElementById("botaoNovoMaterial").disabled = false;
					document.getElementById("botaoNovoCuidado").disabled = false;
					document.getElementById("botaoNovoOutra").disabled = false;
					document.getElementById("dataInicioPrescricaoEdit").disabled = false;
					document.getElementById("dataEncerramentoPrescricaoEdit").disabled = false
				}

				$("#prescricaoTextareaEdit").val(prescricaoEdit.conteudoPrescricao);
				$("#dietaTextareaEdit").val(prescricaoEdit.dieta);

				document.getElementById("dataInicioPrescricaoEdit").value = prescricaoEdit.dataInicio;
				document.getElementById("dataEncerramentoPrescricaoEdit").value = prescricaoEdit.dataEncerramento;


				$(function() {

					var salvarBtn = function(context) {
						var uiSalvar = $.summernote.ui;

						// create button
						var buttonSalvar = uiSalvar.button({
							contents: '<i class="fas fa-save"></i> SALVAR',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								editPrescricao(codAtendimentoPrescricao);
							}
						});

						return buttonSalvar.render(); // return button as jquery object 
					}


					var modelosBtn = function(context) {
						var uiModelos = $.summernote.ui;

						// create button
						var buttonModelos = uiModelos.button({
							contents: '<i class="fas fa-save"></i> SALVAR',
							tooltip: 'Modelos',
							click: function() {
								// Chama uma função
								modelosPrescricao();
							}
						});

						return buttonSalvar.render(); // return button as jquery object 
					}

					var fecharBtn = function(context) {
						var uiFechar = $.summernote.ui;

						// create button
						var buttonFechar = uiFechar.button({
							contents: '<i class="fas fa-window-close"></i> FECHAR',
							tooltip: 'fechar',
							click: function() {
								// Chama uma função
								$('#atendimentosPrescricoesEditModal').modal('hide');
							}
						});

						return buttonFechar.render(); // return button as jquery object 
					}

					//ADD text editor
					$('#prescricaoTextareaEdit').summernote({
						height: 200,
						maximumImageFileSize: 1024 * 1024, // 1Mb
						fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
						lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
						toolbar: [
							['mybutton1', ['salvar']],
							['style', ['style']],
							['fontname', ['fontname']],
							['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
							['fontsize', ['fontsize']],
							['height', ['height']],
							['para', ['ul', 'ol', 'paragraph']],
							['table', ['table']],
							['insert', ['link', 'hr']],
							['view', ['fullscreen', 'codeview', 'help']],
							['redo'],
							['undo'],
							['mybutton2', ['fechar']],
						],
						buttons: {
							salvar: salvarBtn,
							fechar: fecharBtn,
						},
						callbacks: {
							onImageUploadError: function(msg) {
								var Toast = Swal.mixin({
									toast: true,
									position: 'top-end',
									showConfirmButton: false,
									timer: 5000
								});
								Toast.fire({
									icon: 'error',
									title: 'Tamanho máximo de imagens é 1Mb'
								})
							}
						}
					})




					$('#dietaTextareaEdit').summernote({
						height: 200,
						maximumImageFileSize: 1024 * 1024, // 1Mb
						fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
						lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
						toolbar: [
							['mybutton1', ['salvar']],
							['style', ['style']],
							['fontname', ['fontname']],
							['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
							['fontsize', ['fontsize']],
							['height', ['height']],
							['para', ['ul', 'ol', 'paragraph']],
							['table', ['table']],
							['insert', ['link', 'hr']],
							['view', ['fullscreen', 'codeview', 'help']],
							['redo'],
							['undo'],
							['mybutton2', ['fechar']],
						],
						buttons: {
							salvar: salvarBtn,
							fechar: fecharBtn,
						},
						callbacks: {
							onImageUploadError: function(msg) {
								var Toast = Swal.mixin({
									toast: true,
									position: 'top-end',
									showConfirmButton: false,
									timer: 5000
								});
								Toast.fire({
									icon: 'error',
									title: 'Tamanho máximo de imagens é 1Mb'
								})
							}
						}
					})

					if (prescricaoEdit.codStatus == 2 || prescricaoEdit.editavel == 0) {
						$("#dietaTextareaEdit").summernote("disable");
						$("#prescricaoTextareaEdit").summernote("disable");
					}


					document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
						'#printSection {' +
						'display: none;' +

						'}' +
						'}' +

						'@media print {' +
						'@page {' +
						'size: A4;' +
						'margin: 5px;' +
						'}' +

						'body>*:not(#printSection) {' +
						'display: none;' +
						'}' +

						'#printSection,' +
						'#printSection * {' +
						'visibility: visible;' +

						'}' +
						'#printSection {' +
						'position: absolute;' +
						'left: 0;' +
						'top: 0;' +
						'width: 210mm;' +
						'height: 297mm;' +

						'}' +
						'}</style>';
				})





				//medicamentos

				$('#data_tableprescricaoMedicamentos').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"pageLength": 50,
					"lengthChange": false,
					"searching": true,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": false,
					"ajax": {
						"url": '<?php echo base_url('prescricaoMedicamentos/getAllPorPrescricao') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codAtendimentoPrescricao: codAtendimentoPrescricao,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});



				//KITs

				$('#data_tableprescricoesKit').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": true,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('prescricoesKit/getAllPorPrescricao') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codAtendimentoPrescricao: codAtendimentoPrescricao,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});


				//MATERIAIS

				$('#data_tableprescricoesMaterial').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": true,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('prescricoesMaterial/getAllPorPrescricao') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codAtendimentoPrescricao: codAtendimentoPrescricao,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});



				//OUTRAS

				$('#data_tableprescricoesOutras').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": true,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('prescricoesOutras/getAllPorPrescricao') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codAtendimentoPrescricao: codAtendimentoPrescricao,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});






				//CUIDADOS

				$('#data_tableprescricoesCuidados').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": true,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('prescricoesCuidados/getAllPorPrescricao') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codAtendimentoPrescricao: codAtendimentoPrescricao,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});



			}
		})





	}


	function editatendimentosPareceres(codAtendimentoParecer) {


		document.getElementById("codAtendimentoParecerEdit").value = codAtendimentoParecer;

		// reset the form 
		$('#atendimentosPareceresEditModal').modal('show');
		document.getElementById("atendimentosPareceresEditModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;


		$.ajax({
			url: '<?php echo base_url('atendimentosPareceres/getOne') ?>',
			type: 'post',
			data: {
				codAtendimentoParecer: codAtendimentoParecer,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(parecerEdit) {
				$("#parecerTextareaEdit").summernote('destroy');

				$("#parecerTextareaEdit").val(parecerEdit.conteudoParecer);

				document.getElementById("dataCriacaoAtendimentosParecerEdit").innerHTML = parecerEdit.dataCriacao;
				document.getElementById("nomePacienteAtendimentosParecerEdit").innerHTML = parecerEdit.nomePaciente;
				document.getElementById("cpfPacienteAtendimentosParecerEdit").innerHTML = parecerEdit.cpfPaciente;
				document.getElementById("nomeEspecialistaAtendimentosParecerEdit").innerHTML = parecerEdit.nomeEspecialista;
				document.getElementById("numeroConselhoAtendimentosParecerEdit").innerHTML = parecerEdit.numeroConselho;

				document.getElementById("dataCriacaoAtendimentosParecerImpressao").innerHTML = parecerEdit.dataCriacao;
				document.getElementById("nomePacienteAtendimentosParecerImpressao").innerHTML = parecerEdit.nomePaciente;
				document.getElementById("cpfPacienteAtendimentosParecerImpressao").innerHTML = parecerEdit.cpfPaciente;
				document.getElementById("nomeEspecialistaAtendimentosParecerImpressao").innerHTML = parecerEdit.nomeEspecialista;
				document.getElementById("numeroConselhoAtendimentosParecerImpressao").innerHTML = parecerEdit.numeroConselho;


				$(function() {

					var salvarBtn = function(context) {
						var uiSalvar = $.summernote.ui;

						// create button
						var buttonSalvar = uiSalvar.button({
							contents: '<i class="fas fa-save"></i> SALVAR',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								editParecer(codAtendimentoParecer);
							}
						});

						return buttonSalvar.render(); // return button as jquery object 
					}


					var modeloBtn = function(context) {
						var uiModelo = $.summernote.ui;

						// create button
						var buttonModelo = uiModelo.button({
							contents: '<i class="fas fa-save"></i> MODELOS',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								listaModelosParecer();
							}
						});

						return buttonModelo.render(); // return button as jquery object 
					}


					var salvarModeloBtn = function(context) {
						var uiSalvarModelo = $.summernote.ui;

						// create button
						var buttonSalvarModelo = uiSalvarModelo.button({
							contents: '<i class="fas fa-save"></i> SALVAR COMO MODELO',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								salvarModeloParecer();
							}
						});

						return buttonSalvarModelo.render(); // return button as jquery object 
					}

					var fecharBtn = function(context) {
						var uiFechar = $.summernote.ui;

						// create button
						var buttonFechar = uiFechar.button({
							contents: '<i class="fas fa-window-close"></i> FECHAR',
							tooltip: 'fechar',
							click: function() {
								// Chama uma função
								$('#atendimentosPareceresEditModal').modal('hide');
							}
						});

						return buttonFechar.render(); // return button as jquery object 
					}

					var imprimirBtn = function(context) {
						var uiImprimir = $.summernote.ui;

						// create button
						var buttonImprimir = uiImprimir.button({
							contents: '<i class="fas fa-print"></i> IMPRIMIR',
							tooltip: 'imprimir',
							click: function() {
								// Chama uma função

								//$('#atendimentosCondutasImpressaoModal').modal('show');

								document.getElementById("parecerImpressao").innerHTML = document.getElementById("parecerTextareaEdit").value;

								printElement(document.getElementById("areaImpressaoParecer"));


								window.print();

							}
						});

						return buttonImprimir.render(); // return button as jquery object 
					}


					//ADD text editor
					$('#parecerTextareaEdit').summernote({
						height: 200,
						maximumImageFileSize: 1024 * 1024, // 1Mb
						fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
						lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
						toolbar: [
							['mybutton1', ['salvar']],
							['mybutton2', ['imprimir']],
							['style', ['style']],
							['fontname', ['fontname']],
							['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
							['fontsize', ['fontsize']],
							['height', ['height']],
							['para', ['ul', 'ol', 'paragraph']],
							['table', ['table']],
							['insert', ['link', 'hr']],
							['view', ['fullscreen', 'codeview', 'help']],
							['redo'],
							['undo'],
							['mybutton3', ['fechar']],
							['mybutton4', ['modelo']],
							['mybutton5', ['salvarModelo']],
						],
						buttons: {
							salvar: salvarBtn,
							fechar: fecharBtn,
							imprimir: imprimirBtn,
							modelo: modeloBtn,
							salvarModelo: salvarModeloBtn,
						},
						callbacks: {
							onImageUploadError: function(msg) {
								var Toast = Swal.mixin({
									toast: true,
									position: 'top-end',
									showConfirmButton: false,
									timer: 5000
								});
								Toast.fire({
									icon: 'error',
									title: 'Tamanho máximo de imagens é 1Mb'
								})
							}
						}
					})





					if (parecerEdit.editavel == 0 || parecerEdit.codStatus == 2) {
						$("#parecerTextareaEdit").summernote("disable");
					}

					document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
						'#printSection {' +
						'display: none;' +

						'}' +
						'}' +

						'@media print {' +
						'@page {' +
						'size: A4;' +
						'margin: 5px;' +
						'}' +

						'body>*:not(#printSection) {' +
						'display: none;' +
						'}' +

						'#printSection,' +
						'#printSection * {' +
						'visibility: visible;' +

						'}' +
						'#printSection {' +
						'position: absolute;' +
						'left: 0;' +
						'top: 0;' +
						'width: 210mm;' +
						'height: 297mm;' +

						'}' +
						'}</style>';
				})

			}
		})





	}


	function removeatendimentosPrescricoes(codAtendimentoPrescricao) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosPrescricoes/remove') ?>',
					type: 'post',
					data: {
						codAtendimentoPrescricao: codAtendimentoPrescricao,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosPrescricoes').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}

	function addConduta() {



		if (document.getElementById("codAtendimentoCondutasAdd").value !== null && document.getElementById("codAtendimentoCondutasAdd").value !== 'undefined') {
			codAtendimentoConduta = document.getElementById("codAtendimentoCondutasAdd").value;
		} else {
			codAtendimentoConduta = null;
		}
		$.ajax({
			url: '<?php echo base_url('atendimentosCondutas/salvaConduta') ?>',
			type: 'post',
			data: {
				conduta: document.getElementById('condutasTextareaAdd').value,
				codAtendimento: codAtendimentoTmp,
				codAtendimentoConduta: codAtendimentoConduta,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(condutasTextareaAdd) {

				if (condutasTextareaAdd.success === true) {

					document.getElementById("codAtendimentoCondutasAdd").value = condutasTextareaAdd.codAtendimentoConduta;

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: condutasTextareaAdd.messages
					})

					$('#atendimentosCondutasAddModal').modal('hide');

					editAtendimentosConduta(condutasTextareaAdd.codAtendimentoConduta);


				}
				$('#data_tableatendimentosCondutas').DataTable().ajax.reload(null, false).draw(false);

			}
		})

	}


	function addEvolucoes() {



		$.ajax({
			url: '<?php echo base_url('atendimentosEvolucoes/addEvolucao') ?>',
			type: 'post',
			data: {
				evolucao: document.getElementById('evolucoesTextareaAdd').value,
				codAtendimento: codAtendimentoTmp,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(evolucoesTextareaAdd) {

				if (evolucoesTextareaAdd.success === true) {

					document.getElementById("codAtendimentoEvolucoesAdd").value = evolucoesTextareaAdd.codAtendimentoEvolucao;

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: evolucoesTextareaAdd.messages
					})

					$('#atendimentosEvolucoesAddModal').modal('hide');

					editAtendimentosEvolucao(evolucoesTextareaAdd.codAtendimentoEvolucao);


				}
				$('#data_tableatendimentosEvolucoes').DataTable().ajax.reload(null, false).draw(false);

			}
		})

	}



	function editConduta(codAtendimentoConduta) {

		$.ajax({
			url: '<?php echo base_url('atendimentosCondutas/editarConduta') ?>',
			type: 'post',
			data: {
				codAtendimentoConduta: codAtendimentoConduta,
				conduta: document.getElementById('condutasTextareaEdit').value,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(condutaSalvar) {

				if (condutaSalvar.success === true) {

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: condutaSalvar.messages
					})

				}
				$('#data_tableatendimentosCondutas').DataTable().ajax.reload(null, false).draw(false);

			}
		})

	}




	function editEvolucao(codAtendimentoEvolucao) {

		$.ajax({
			url: '<?php echo base_url('atendimentosEvolucoes/editarEvolucao') ?>',
			type: 'post',
			data: {
				codAtendimentoEvolucao: codAtendimentoEvolucao,
				evolucao: document.getElementById('evolucoesTextareaEdit').value,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(evolucaoSalvar) {

				if (evolucaoSalvar.success === true) {

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: evolucaoSalvar.messages
					})

				}
				$('#data_tableatendimentosEvolucoes').DataTable().ajax.reload(null, false).draw(false);

			}
		})

	}

	function editPrescricao() {

		if (document.getElementById("codAtendimentoPrescricaoEdit").value !== null && document.getElementById("codAtendimentoPrescricaoEdit").value !== 'undefined') {
			codAtendimentoPrescricao = document.getElementById("codAtendimentoPrescricaoEdit").value;

			$.ajax({
				url: '<?php echo base_url('atendimentosPrescricoes/salvaPrescricao') ?>',
				type: 'post',
				data: {
					prescricao: document.getElementById('prescricaoTextareaEdit').value,
					dieta: document.getElementById('dietaTextareaEdit').value,
					dataInicio: document.getElementById('dataInicioPrescricaoEdit').value,
					dataEncerramento: document.getElementById('dataEncerramentoPrescricaoEdit').value,
					codAtendimento: codAtendimentoTmp,
					codAtendimentoPrescricao: codAtendimentoPrescricao,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
				dataType: 'json',
				success: function(prescricaoTextareaEdit) {

					if (prescricaoTextareaEdit.success === true) {

						var Toast = Swal.mixin({
							toast: true,
							position: 'top-end',
							showConfirmButton: false,
							timer: 3000
						});
						Toast.fire({
							icon: 'success',
							title: prescricaoTextareaEdit.messages
						})


					} else {
						Swal.fire({
							position: 'bottom-end',
							icon: 'error',
							title: prescricaoTextareaEdit.messages,
							showConfirmButton: false,
							timer: 4000
						})
					}
					$('#data_tableatendimentosPrescricoes').DataTable().ajax.reload(null, false).draw(false);

				}
			})

		}
	}



	function editParecer() {

		if (document.getElementById("codAtendimentoParecerEdit").value !== null && document.getElementById("codAtendimentoParecerEdit").value !== 'undefined') {
			codAtendimentoParecer = document.getElementById("codAtendimentoParecerEdit").value;

			$.ajax({
				url: '<?php echo base_url('atendimentosPareceres/salvaParecer') ?>',
				type: 'post',
				data: {
					parecer: document.getElementById('parecerTextareaEdit').value,
					codAtendimento: codAtendimentoTmp,
					codAtendimentoParecer: codAtendimentoParecer,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
				dataType: 'json',
				success: function(parecerTextareaEdit) {

					if (parecerTextareaEdit.success === true) {

						var Toast = Swal.mixin({
							toast: true,
							position: 'top-end',
							showConfirmButton: false,
							timer: 3000
						});
						Toast.fire({
							icon: 'success',
							title: parecerTextareaEdit.messages
						})


					} else {
						Swal.fire({
							position: 'bottom-end',
							icon: 'error',
							title: parecerTextareaEdit.messages,
							showConfirmButton: false,
							timer: 4000
						})
					}
					$('#data_tableatendimentosPareceres').DataTable().ajax.reload(null, false).draw(false);

				}
			})

		}
	}

	function salvarPrescricao() {

		$.ajax({
			url: '<?php echo base_url('atendimentosPrescricoes/salvaPrescricao') ?>',
			type: 'post',
			data: {
				prescricao: document.getElementById('prescricaoTextareaAdd').value,
				dataInicio: document.getElementById('dataInicioPrescricaoAdd').value,
				dataEncerramento: document.getElementById('dataEncerramentoPrescricaoAdd').value,
				codAtendimento: codAtendimentoTmp,

				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(prescricaoTextareaAdd) {

				if (prescricaoTextareaAdd.success === true) {

					$('#atendimentosPrescricoesAddModal').modal('hide');


					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: prescricaoTextareaAdd.messages
					})
					document.getElementById("codAtendimentoPrescricaoEdit").value = prescricaoTextareaAdd.codAtendimentoPrescricao;

					editatendimentosPrescricoes(prescricaoTextareaAdd.codAtendimentoPrescricao);

				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: prescricaoTextareaAdd.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}
				$('#data_tableatendimentosPrescricoes').DataTable().ajax.reload(null, false).draw(false);

			}
		})

	}

	function salvarParecer() {

		$.ajax({
			url: '<?php echo base_url('atendimentosPareceres/salvaParecer') ?>',
			type: 'post',
			data: {
				codEspecialidade: document.getElementById('codEspecialidadeAtendimentoParecerAdd').value,
				parecer: document.getElementById('parecerTextareaAdd').value,
				codAtendimento: codAtendimentoTmp,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(resultParecerTextareaAdd) {

				if (resultParecerTextareaAdd.success === true) {

					$('#atendimentosPareceresAddModal').modal('hide');


					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 3000
					});
					Toast.fire({
						icon: 'success',
						title: resultParecerTextareaAdd.messages
					})
					$('#data_tableatendimentosPareceres').DataTable().ajax.reload(null, false).draw(false);

					document.getElementById("codAtendimentoParecerEdit").value = resultParecerTextareaAdd.codAtendimentoParecer;

					editatendimentosPareceres(resultParecerTextareaAdd.codAtendimentoParecer);

				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: resultParecerTextareaAdd.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}

			}
		})

	}

	function addAtendimentosEvolucoes() {
		document.getElementById("codAtendimentosEvolucoesAdd").value = null;

		// reset the form 
		$('#atendimentosEvolucoesAddModal').modal('show');
		document.getElementById("atendimentosEvolucoesAddModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;




		$(function() {

			var salvarBtn = function(context) {
				var uiSalvar = $.summernote.ui;

				// create button
				var buttonSalvar = uiSalvar.button({
					contents: '<i class="fas fa-save"></i> SALVAR',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						addEvolucoes();
					}
				});

				return buttonSalvar.render(); // return button as jquery object 
			}



			var modeloBtn = function(context) {
				var uiModelo = $.summernote.ui;

				// create button
				var buttonModelo = uiModelo.button({
					contents: '<i class="fas fa-save"></i> MODELOS',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						listaModelosEvolucao();
					}
				});

				return buttonModelo.render(); // return button as jquery object 
			}


			var fecharBtn = function(context) {
				var uiFechar = $.summernote.ui;

				// create button
				var buttonFechar = uiFechar.button({
					contents: '<i class="fas fa-window-close"></i> FECHAR',
					tooltip: 'fechar',
					click: function() {
						// Chama uma função
						$('#atendimentosEvolucoesAddModal').modal('hide');
					}
				});

				return buttonFechar.render(); // return button as jquery object 
			}




			//ADD text editor
			$('#evolucoesTextareaAdd').summernote({
				height: 200,
				maximumImageFileSize: 1024 * 1024, // 1Mb
				fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
				lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
				toolbar: [
					['mybutton1', ['salvar']],
					['mybutton3', ['modelo']],
					['style', ['style']],
					['fontname', ['fontname']],
					['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
					['fontsize', ['fontsize']],
					['height', ['height']],
					['para', ['ul', 'ol', 'paragraph']],
					['table', ['table']],
					['insert', ['link', 'hr']],
					['view', ['fullscreen', 'codeview', 'help']],
					['redo'],
					['undo'],
					['mybutton2', ['fechar']],
				],
				buttons: {
					salvar: salvarBtn,
					fechar: fecharBtn,
					modelo: modeloBtn,
				},
				callbacks: {
					onImageUploadError: function(msg) {
						var Toast = Swal.mixin({
							toast: true,
							position: 'top-end',
							showConfirmButton: false,
							timer: 5000
						});
						Toast.fire({
							icon: 'error',
							title: 'Tamanho máximo de imagens é 1Mb'
						})
					}
				}
			})


			$('#evolucoesTextareaAdd').summernote('reset');

		})



	}

	function addAtendimentosCondutas() {
		document.getElementById("codAtendimentoCondutasAdd").value = null;

		// reset the form 
		$('#atendimentosCondutasAddModal').modal('show');
		document.getElementById("atendimentosCondutasAddModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;




		$(function() {

			var salvarBtn = function(context) {
				var uiSalvar = $.summernote.ui;

				// create button
				var buttonSalvar = uiSalvar.button({
					contents: '<i class="fas fa-save"></i> SALVAR',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						addConduta();
					}
				});

				return buttonSalvar.render(); // return button as jquery object 
			}



			var modeloBtn = function(context) {
				var uiModelo = $.summernote.ui;

				// create button
				var buttonModelo = uiModelo.button({
					contents: '<i class="fas fa-save"></i> MODELOS',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						listaModelosConduta();
					}
				});

				return buttonModelo.render(); // return button as jquery object 
			}



			var fecharBtn = function(context) {
				var uiFechar = $.summernote.ui;

				// create button
				var buttonFechar = uiFechar.button({
					contents: '<i class="fas fa-window-close"></i> FECHAR',
					tooltip: 'fechar',
					click: function() {
						// Chama uma função
						$('#atendimentosCondutasAddModal').modal('hide');
					}
				});

				return buttonFechar.render(); // return button as jquery object 
			}




			//ADD text editor
			$('#condutasTextareaAdd').summernote({
				height: 200,
				maximumImageFileSize: 1024 * 1024, // 1Mb
				fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
				lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
				toolbar: [
					['mybutton1', ['salvar']],
					['mybutton2', ['modelo']],
					['style', ['style']],
					['fontname', ['fontname']],
					['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
					['fontsize', ['fontsize']],
					['height', ['height']],
					['para', ['ul', 'ol', 'paragraph']],
					['table', ['table']],
					['insert', ['link', 'hr']],
					['view', ['fullscreen', 'codeview', 'help']],
					['redo'],
					['undo'],
					['mybutton3', ['fechar']],
				],
				buttons: {
					salvar: salvarBtn,
					fechar: fecharBtn,
					modelo: modeloBtn,
				},
			})


			$('#condutasTextareaAdd').summernote('reset');

		})



	}

	function salvarModeloConduta() {
		Swal.fire({
			title: 'Você tem certeza que deseja salvar o documento atual como Modelo?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {


				Swal.fire({
					title: 'Nome do Modelo',
					input: 'text',
					showCancelButton: true,
					inputValidator: (value) => {
						if (!value) {
							return 'É necessário informar o nome do Modelo'
						} else {


							//SALVA DOCUMENTO
							codAtendimentoConduta = document.getElementById("codAtendimentoCondutasEdit").value;
							editConduta(codAtendimentoConduta);

							//SALVA MODELO
							$.ajax({
								url: '<?php echo base_url('modelosCondutas/salvarModelo') ?>',
								type: 'post',
								data: {
									titulo: value,
									conteudo: document.getElementById("condutasTextareaEdit").value,
									csrf_sandra: $("#csrf_sandraPrincipal").val(),
								},
								dataType: 'json',
								success: function(resultSalvarModelo) {
									if (resultSalvarModelo.success == true) {

										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'success',
											title: resultSalvarModelo.messages
										})


									} else {

										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: resultSalvarModelo.messages
										})
									}
								}

							})


						}
					}
				})


			}
		})







	}

	function removeModelosCondutas(codModelo) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('modelosCondutas/remove') ?>',
					type: 'post',
					data: {
						codModelo: codModelo,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablemeusmodeloscondutas').DataTable().ajax.reload(null, false).draw(false);
								$('#data_tableoutrosmodeloscondutas').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function usarModeloConduta(codModelo) {

		$.ajax({
			url: '<?php echo base_url('modelosCondutas/getOne') ?>',
			type: 'post',
			data: {
				codModelo: codModelo,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(resultModelo) {


				$('#listaModelosCondutasModal').modal('hide');

				$("#condutasTextareaAdd").summernote("code", resultModelo.conteudo);
				$("#condutasTextareaEdit").summernote("code", resultModelo.conteudo);

			}
		})
	}

	function listaModelosConduta() {

		// reset the form 
		$('#listaModelosCondutasModal').modal('show');


		$('#data_tablemeusmodeloscondutas').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('modelosCondutas/meusModelos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});


		$('#data_tableoutrosmodeloscondutas').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('modelosCondutas/outrosModelos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});



	}

	function removemodeloConduta(codModelo) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover este modelo?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('modelosCondutas/remove') ?>',
					type: 'post',
					data: {
						codModelo: codModelo,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablemeusmodelos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}





	function salvarModeloEvolucao() {
		Swal.fire({
			title: 'Você tem certeza que deseja salvar o documento atual como Modelo?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {


				Swal.fire({
					title: 'Nome do Modelo',
					input: 'text',
					showCancelButton: true,
					inputValidator: (value) => {
						if (!value) {
							return 'É necessário informar o nome do Modelo'
						} else {


							//SALVA DOCUMENTO
							codAtendimentoEvolucao = document.getElementById("codAtendimentoEvolucoesEdit").value;
							editEvolucao(codAtendimentoEvolucao);

							//SALVA MODELO 
							$.ajax({
								url: '<?php echo base_url('modelosEvolucoes/salvarModelo') ?>',
								type: 'post',
								data: {
									titulo: value,
									conteudo: document.getElementById("evolucoesTextareaEdit").value,
									csrf_sandra: $("#csrf_sandraPrincipal").val(),
								},
								dataType: 'json',
								success: function(resultSalvarModelo) {
									if (resultSalvarModelo.success == true) {

										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'success',
											title: resultSalvarModelo.messages
										})


									} else {

										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: resultSalvarModelo.messages
										})
									}
								}

							})


						}
					}
				})


			}
		})







	}

	function removeModelosEvolucoes(codModelo) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover este Modelo?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('modelosEvolucoes/remove') ?>',
					type: 'post',
					data: {
						codModelo: codModelo,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablemeusmodelosevolucoes').DataTable().ajax.reload(null, false).draw(false);
								$('#data_tableoutrosmodelosevolucoes').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function usarModeloEvolucao(codModelo) {

		$.ajax({
			url: '<?php echo base_url('modelosEvolucoes/getOne') ?>',
			type: 'post',
			data: {
				codModelo: codModelo,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(resultModelo) {


				$('#listaModelosEvolucoesModal').modal('hide');

				$("#evolucoesTextareaAdd").summernote("code", resultModelo.conteudo);
				$("#evolucoesTextareaEdit").summernote("code", resultModelo.conteudo);

			}
		})
	}

	function listaModelosEvolucao() {

		// reset the form 
		$('#listaModelosEvolucoesModal').modal('show');


		$('#data_tablemeusmodelosevolucoes').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('modelosEvolucoes/meusModelos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});


		$('#data_tableoutrosmodelosevolucoes').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('modelosEvolucoes/outrosModelos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});



	}

	function removemodeloEvolucao(codModelo) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover este modelo?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('modelosEvolucoes/remove') ?>',
					type: 'post',
					data: {
						codModelo: codModelo,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablemeusmodelos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}




	function editAtendimentosConduta(codAtendimentoConduta) {
		document.getElementById("codAtendimentoCondutasEdit").value = codAtendimentoConduta;

		// reset the form 
		$('#atendimentosCondutasEditModal').modal('show');
		document.getElementById("atendimentosCondutasEditModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;


		$.ajax({
			url: '<?php echo base_url('AtendimentosCondutas/getOne') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAtendimentoConduta: codAtendimentoConduta,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(condutaEdit) {

				$("#condutasTextareaEdit").summernote('destroy');
				$("#condutasTextareaEdit").val(condutaEdit.conteudoConduta);

				document.getElementById("dataCriacaoAtendimentosCondutasEdit").innerHTML = condutaEdit.dataCriacao;
				document.getElementById("nomePacienteAtendimentosCondutasEdit").innerHTML = condutaEdit.nomePaciente;
				document.getElementById("cpfPacienteAtendimentosCondutasEdit").innerHTML = condutaEdit.cpfPaciente;
				document.getElementById("nomeEspecialistaAtendimentosCondutasEdit").innerHTML = condutaEdit.nomeEspecialista;
				document.getElementById("numeroConselhoAtendimentosCondutasEdit").innerHTML = condutaEdit.numeroConselho;


				document.getElementById("dataCriacaoAtendimentosCondutasImpressao").innerHTML = condutaEdit.dataCriacao;
				document.getElementById("nomePacienteAtendimentosCondutasImpressao").innerHTML = condutaEdit.nomePaciente;
				document.getElementById("cpfPacienteAtendimentosCondutasImpressao").innerHTML = condutaEdit.cpfPaciente;
				document.getElementById("nomeEspecialistaAtendimentosCondutasImpressao").innerHTML = condutaEdit.nomeEspecialista;
				document.getElementById("numeroConselhoAtendimentosCondutasImpressao").innerHTML = condutaEdit.numeroConselho;


				$(function() {

					var salvarBtn = function(context) {
						var uiSalvar = $.summernote.ui;

						// create button
						var buttonSalvar = uiSalvar.button({
							contents: '<i class="fas fa-save"></i> SALVAR',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								editConduta(codAtendimentoConduta);
							}
						});

						return buttonSalvar.render(); // return button as jquery object 
					}


					var modeloBtn = function(context) {
						var uiModelo = $.summernote.ui;

						// create button
						var buttonModelo = uiModelo.button({
							contents: '<i class="fas fa-save"></i> MODELOS',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								listaModelosConduta();
							}
						});

						return buttonModelo.render(); // return button as jquery object 
					}


					var salvarModeloBtn = function(context) {
						var uiSalvarModelo = $.summernote.ui;

						// create button
						var buttonSalvarModelo = uiSalvarModelo.button({
							contents: '<i class="fas fa-save"></i> SALVAR COMO MODELO',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								salvarModeloConduta();
							}
						});

						return buttonSalvarModelo.render(); // return button as jquery object 
					}


					var fecharBtn = function(context) {
						var uiFechar = $.summernote.ui;

						// create button
						var buttonFechar = uiFechar.button({
							contents: '<i class="fas fa-window-close"></i> FECHAR',
							tooltip: 'fechar',
							click: function() {
								// Chama uma função
								$('#atendimentosCondutasEditModal').modal('hide');
							}
						});

						return buttonFechar.render(); // return button as jquery object 
					}

					var imprimirBtn = function(context) {
						var uiImprimir = $.summernote.ui;

						// create button
						var buttonImprimir = uiImprimir.button({
							contents: '<i class="fas fa-print"></i> IMPRIMIR',
							tooltip: 'imprimir',
							click: function() {
								// Chama uma função

								//$('#atendimentosCondutasImpressaoModal').modal('show');

								document.getElementById("condutaImpressao").innerHTML = document.getElementById("condutasTextareaEdit").value;

								printElement(document.getElementById("areaImpressaoConduta"));


								window.print();

							}
						});

						return buttonImprimir.render(); // return button as jquery object 
					}


					//ADD text editor
					$('#condutasTextareaEdit').summernote({
						height: 200,
						maximumImageFileSize: 1024 * 1024, // 1Mb
						fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
						lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
						toolbar: [
							['mybutton1', ['salvar']],
							['mybutton2', ['imprimir']],
							['style', ['style']],
							['fontname', ['fontname']],
							['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
							['fontsize', ['fontsize']],
							['height', ['height']],
							['para', ['ul', 'ol', 'paragraph']],
							['table', ['table']],
							['insert', ['link', 'hr']],
							['view', ['fullscreen', 'codeview', 'help']],
							['redo'],
							['undo'],
							['mybutton3', ['fechar']],
							['mybutton4', ['modelo']],
							['mybutton5', ['salvarModelo']],
						],
						buttons: {
							salvar: salvarBtn,
							fechar: fecharBtn,
							imprimir: imprimirBtn,
							modelo: modeloBtn,
							salvarModelo: salvarModeloBtn,
						},
						callbacks: {
							onImageUploadError: function(msg) {
								var Toast = Swal.mixin({
									toast: true,
									position: 'top-end',
									showConfirmButton: false,
									timer: 5000
								});
								Toast.fire({
									icon: 'error',
									title: 'Tamanho máximo de imagens é 1Mb'
								})
							}
						}
					})

					if (condutaEdit.editavel == 0 || condutaEdit.codStatus == 2) {
						$("#condutasTextareaEdit").summernote("disable");
					}

					document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
						'#printSection {' +
						'display: none;' +

						'}' +
						'}' +

						'@media print {' +
						'@page {' +
						'size: A4;' +
						'margin: 5px;' +
						'}' +

						'body>*:not(#printSection) {' +
						'display: none;' +
						'}' +

						'#printSection,' +
						'#printSection * {' +
						'visibility: visible;' +

						'}' +
						'#printSection {' +
						'position: absolute;' +
						'left: 0;' +
						'top: 0;' +
						'width: 210mm;' +
						'height: 297mm;' +

						'}' +
						'}</style>';
				})



			}
		})





	}



	function editAtendimentosEvolucao(codAtendimentoEvolucao) {
		document.getElementById("codAtendimentoEvolucoesEdit").value = codAtendimentoEvolucao;

		// reset the form 
		$('#atendimentosEvolucoesEditModal').modal('show');
		document.getElementById("atendimentosEvolucoesEditModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;


		$.ajax({
			url: '<?php echo base_url('AtendimentosEvolucoes/getOne') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAtendimentoEvolucao: codAtendimentoEvolucao,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(evolucaoEdit) {

				$("#evolucoesTextareaEdit").summernote('destroy');
				$("#evolucoesTextareaEdit").val(evolucaoEdit.conteudoEvolucao);

				document.getElementById("dataCriacaoAtendimentosEvolucoesEdit").innerHTML = evolucaoEdit.dataCriacao;
				document.getElementById("nomePacienteAtendimentosEvolucoesEdit").innerHTML = evolucaoEdit.nomePaciente;
				document.getElementById("cpfPacienteAtendimentosEvolucoesEdit").innerHTML = evolucaoEdit.cpfPaciente;
				document.getElementById("nomeEspecialistaAtendimentosEvolucoesEdit").innerHTML = evolucaoEdit.nomeEspecialista;
				document.getElementById("numeroConselhoAtendimentosEvolucoesEdit").innerHTML = evolucaoEdit.numeroConselho;


				document.getElementById("dataCriacaoAtendimentosEvolucoesImpressao").innerHTML = evolucaoEdit.dataCriacao;
				document.getElementById("nomePacienteAtendimentosEvolucoesImpressao").innerHTML = evolucaoEdit.nomePaciente;
				document.getElementById("cpfPacienteAtendimentosEvolucoesImpressao").innerHTML = evolucaoEdit.cpfPaciente;
				document.getElementById("nomeEspecialistaAtendimentosEvolucoesImpressao").innerHTML = evolucaoEdit.nomeEspecialista;
				document.getElementById("numeroConselhoAtendimentosEvolucoesImpressao").innerHTML = evolucaoEdit.numeroConselho;


				$(function() {

					var salvarBtn = function(context) {
						var uiSalvar = $.summernote.ui;

						// create button
						var buttonSalvar = uiSalvar.button({
							contents: '<i class="fas fa-save"></i> SALVAR',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								editEvolucao(codAtendimentoEvolucao);
							}
						});

						return buttonSalvar.render(); // return button as jquery object 
					}

					var modeloBtn = function(context) {
						var uiModelo = $.summernote.ui;

						// create button
						var buttonModelo = uiModelo.button({
							contents: '<i class="fas fa-save"></i> MODELOS',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								listaModelosEvolucao();
							}
						});

						return buttonModelo.render(); // return button as jquery object 
					}


					var salvarModeloBtn = function(context) {
						var uiSalvarModelo = $.summernote.ui;

						// create button
						var buttonSalvarModelo = uiSalvarModelo.button({
							contents: '<i class="fas fa-save"></i> SALVAR COMO MODELO',
							tooltip: 'salvar',
							click: function() {
								// Chama uma função
								salvarModeloEvolucao();
							}
						});

						return buttonSalvarModelo.render(); // return button as jquery object 
					}

					var fecharBtn = function(context) {
						var uiFechar = $.summernote.ui;

						// create button
						var buttonFechar = uiFechar.button({
							contents: '<i class="fas fa-window-close"></i> FECHAR',
							tooltip: 'fechar',
							click: function() {
								// Chama uma função
								$('#atendimentosEvolucoesEditModal').modal('hide');
							}
						});

						return buttonFechar.render(); // return button as jquery object 
					}

					var imprimirBtn = function(context) {
						var uiImprimir = $.summernote.ui;

						// create button
						var buttonImprimir = uiImprimir.button({
							contents: '<i class="fas fa-print"></i> IMPRIMIR',
							tooltip: 'imprimir',
							click: function() {
								// Chama uma função

								//$('#atendimentosEvolucoesImpressaoModal').modal('show');

								document.getElementById("evolucaoImpressao").innerHTML = document.getElementById("evolucoesTextareaEdit").value;

								printElement(document.getElementById("areaImpressaoEvolucao"));


								window.print();

							}
						});

						return buttonImprimir.render(); // return button as jquery object 
					}


					//ADD text editor
					$('#evolucoesTextareaEdit').summernote({
						height: 200,
						maximumImageFileSize: 1024 * 1024, // 1Mb
						fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
						lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
						toolbar: [
							['mybutton1', ['salvar']],
							['mybutton2', ['imprimir']],
							['style', ['style']],
							['fontname', ['fontname']],
							['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
							['fontsize', ['fontsize']],
							['height', ['height']],
							['para', ['ul', 'ol', 'paragraph']],
							['table', ['table']],
							['insert', ['link', 'hr']],
							['view', ['fullscreen', 'codeview', 'help']],
							['redo'],
							['undo'],
							['mybutton3', ['fechar']],
							['mybutton4', ['modelo']],
							['mybutton5', ['salvarModelo']],
						],
						buttons: {
							salvar: salvarBtn,
							fechar: fecharBtn,
							imprimir: imprimirBtn,
							modelo: modeloBtn,
							salvarModelo: salvarModeloBtn,
						},
						callbacks: {
							onImageUploadError: function(msg) {
								var Toast = Swal.mixin({
									toast: true,
									position: 'top-end',
									showConfirmButton: false,
									timer: 5000
								});
								Toast.fire({
									icon: 'error',
									title: 'Tamanho máximo de imagens é 1Mb'
								})
							}
						}
					})


					if (evolucaoEdit.editavel == 0 || evolucaoEdit.codStatus == 2) {
						$("#evolucoesTextareaEdit").summernote("disable");
					}

					document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
						'#printSection {' +
						'display: none;' +

						'}' +
						'}' +

						'@media print {' +
						'@page {' +
						'size: A4;' +
						'margin: 5px;' +
						'}' +

						'body>*:not(#printSection) {' +
						'display: none;' +
						'}' +

						'#printSection,' +
						'#printSection * {' +
						'visibility: visible;' +

						'}' +
						'#printSection {' +
						'position: absolute;' +
						'left: 0;' +
						'top: 0;' +
						'width: 210mm;' +
						'height: 297mm;' +

						'}' +
						'}</style>';
				})



			}
		})





	}





	function salvarModeloParecer() {
		Swal.fire({
			title: 'Você tem certeza que deseja salvar o documento atual como Modelo?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {


				Swal.fire({
					title: 'Nome do Modelo',
					input: 'text',
					showCancelButton: true,
					inputValidator: (value) => {
						if (!value) {
							return 'É necessário informar o nome do Modelo'
						} else {


							//SALVA DOCUMENTO
							codAtendimentoParecer = document.getElementById("codAtendimentoParecerEdit").value;
							editParecer(codAtendimentoParecer);

							//SALVA MODELO
							$.ajax({
								url: '<?php echo base_url('modelosPareceres/salvarModelo') ?>',
								type: 'post',
								data: {
									titulo: value,
									conteudo: document.getElementById("parecerTextareaEdit").value,
									csrf_sandra: $("#csrf_sandraPrincipal").val(),
								},
								dataType: 'json',
								success: function(resultSalvarModelo) {
									if (resultSalvarModelo.success == true) {

										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'success',
											title: resultSalvarModelo.messages
										})


									} else {

										var Toast = Swal.mixin({
											toast: true,
											position: 'bottom-end',
											showConfirmButton: false,
											timer: 2000
										});
										Toast.fire({
											icon: 'error',
											title: resultSalvarModelo.messages
										})
									}
								}

							})


						}
					}
				})


			}
		})







	}

	function removeModelosPareceres(codModelo) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('modelosPareceres/remove') ?>',
					type: 'post',
					data: {
						codModelo: codModelo,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablemeusmodelospareceres').DataTable().ajax.reload(null, false).draw(false);
								$('#data_tableoutrosmodelospareceres').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function usarModeloParecer(codModelo) {

		$.ajax({
			url: '<?php echo base_url('modelosPareceres/getOne') ?>',
			type: 'post',
			data: {
				codModelo: codModelo,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(resultModelo) {


				$('#listaModelosPareceresModal').modal('hide');

				$("#parecerTextareaAdd").summernote("code", resultModelo.conteudo);
				$("#parecerTextareaEdit").summernote("code", resultModelo.conteudo);

			}
		})
	}

	function listaModelosParecer() {

		// reset the form 
		$('#listaModelosPareceresModal').modal('show');


		$('#data_tablemeusmodelospareceres').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('modelosPareceres/meusModelos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});


		$('#data_tableoutrosmodelospareceres').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('modelosPareceres/outrosModelos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});



	}

	function removemodeloParecer(codModelo) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover este modelo?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('modelosPareceres/remove') ?>',
					type: 'post',
					data: {
						codModelo: codModelo,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablemeusmodelos').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}




	function imprimirEvolucao() {
		document.getElementById("evolucaoImpressao").innerHTML = document.getElementById("evolucoesTextareaEdit").value;

		printElement(document.getElementById("areaImpressaoEvolucao"));


		window.print();
	}

	function imprimirConduta() {


		document.getElementById("condutaImpressao").innerHTML = document.getElementById("condutasTextareaEdit").value;

		printElement(document.getElementById("areaImpressaoConduta"));


		window.print();
	}





	function imprimirAtendimentoPrescricao(codAtendimentoPrescricao) {



		$.ajax({
			url: '<?php echo base_url('atendimentosPrescricoes/imprimirPrescricao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAtendimentoPrescricao: codAtendimentoPrescricao,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(impressaoPrescricao) {

				document.getElementById("conteudoImpressaoPrescricao").innerHTML = impressaoPrescricao.html;

				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'@page {' +
					'size: A4 landscape;' +
					'margin-top: 15px;' +
					'margin-bottom: 15px;' +
					'margin-left: 15px;' +
					'margin-right: 15px;' +
					'}' +

					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 297mm;' +
					'height: 210mm;' +

					'}' +
					'}</style>';


				printElement(document.getElementById("areaImpressaoPrescricao"));
				window.print();



			}
		})
	}





	function imprimirParecer() {
		document.getElementById("parecerImpressao").innerHTML = document.getElementById("parecerTextareaEdit").value;

		printElement(document.getElementById("areaImpressaoParecer"));


		window.print();
	}

	function addAtendimentosPrescricoes() {

		// reset the form 

		$('#atendimentosPrescricoesAddModal').modal('show');
		document.getElementById("atendimentosPrescricoesAddModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;

		document.getElementById("dataInicioPrescricaoAdd").value = null;
		document.getElementById("dataEncerramentoPrescricaoAdd").value = null;



		$(function() {

			var salvarBtn = function(context) {
				var uiSalvar = $.summernote.ui;

				// create button
				var buttonSalvar = uiSalvar.button({
					contents: '<i class="fas fa-save"></i> SALVAR',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						salvarPrescricao();
					}
				});

				return buttonSalvar.render(); // return button as jquery object 
			}

			var fecharBtn = function(context) {
				var uiFechar = $.summernote.ui;

				// create button
				var buttonFechar = uiFechar.button({
					contents: '<i class="fas fa-window-close"></i> FECHAR',
					tooltip: 'fechar',
					click: function() {
						// Chama uma função
						$('#atendimentosPrescricoesAddModal').modal('hide');
					}
				});

				return buttonFechar.render(); // return button as jquery object 
			}

			var imprimirBtn = function(context) {
				var uiImprimir = $.summernote.ui;

				// create button
				var buttonImprimir = uiImprimir.button({
					contents: '<i class="fas fa-print"></i> IMPRIMIR',
					tooltip: 'imprimir',
					click: function() {
						// Chama uma função
						window.print();
					}
				});

				return buttonImprimir.render(); // return button as jquery object 
			}


			//ADD text editor
			$('#prescricaoTextareaAdd').summernote({
				height: 150,
				maximumImageFileSize: 1024 * 1024, // 1Mb
				fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
				lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
				toolbar: [
					['mybutton1', ['salvar']],
					['mybutton3', ['imprimir']],
					['style', ['style']],
					['fontname', ['fontname']],
					['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
					['fontsize', ['fontsize']],
					['height', ['height']],
					['para', ['ul', 'ol', 'paragraph']],
					['table', ['table']],
					['insert', ['link', 'hr']],
					['view', ['fullscreen', 'codeview', 'help']],
					['redo'],
					['undo'],
					['mybutton2', ['fechar']],
				],
				buttons: {
					salvar: salvarBtn,
					fechar: fecharBtn,
					imprimir: imprimirBtn
				},
				callbacks: {
					onImageUploadError: function(msg) {
						var Toast = Swal.mixin({
							toast: true,
							position: 'top-end',
							showConfirmButton: false,
							timer: 5000
						});
						Toast.fire({
							icon: 'error',
							title: 'Tamanho máximo de imagens é 1Mb'
						})
					}
				}
			})


			$('#prescricaoTextareaAdd').summernote('reset');

		})



	}

	function addAtendimentosPareceres() {

		// reset the form 

		$('#atendimentosPareceresAddModal').modal('show');
		document.getElementById("atendimentosPareceresAddModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;




		$.ajax({
			url: '<?php echo base_url('especialidades/minhasEspecialidadesnoParecer') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(statusMinhasEspecialidadesParecerAdd) {

				if (statusMinhasEspecialidadesParecerAdd.success === true) {

					document.getElementById('especialidadeParecerAdd').innerHTML = statusMinhasEspecialidadesParecerAdd.selectEspecialidadeAtendimento;


				}
			}
		})




		$(function() {

			var salvarBtn = function(context) {
				var uiSalvar = $.summernote.ui;

				// create button
				var buttonSalvar = uiSalvar.button({
					contents: '<i class="fas fa-save"></i> SALVAR',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						salvarParecer();
					}
				});

				return buttonSalvar.render(); // return button as jquery object 
			}

			var modeloBtn = function(context) {
				var uiModelo = $.summernote.ui;

				// create button
				var buttonModelo = uiModelo.button({
					contents: '<i class="fas fa-save"></i> MODELOS',
					tooltip: 'salvar',
					click: function() {
						// Chama uma função
						listaModelosParecer();
					}
				});

				return buttonModelo.render(); // return button as jquery object 
			}


			var fecharBtn = function(context) {
				var uiFechar = $.summernote.ui;

				// create button
				var buttonFechar = uiFechar.button({
					contents: '<i class="fas fa-window-close"></i> FECHAR',
					tooltip: 'fechar',
					click: function() {
						// Chama uma função
						$('#atendimentosPareceresAddModal').modal('hide');
					}
				});

				return buttonFechar.render(); // return button as jquery object 
			}



			//ADD text editor
			$('#parecerTextareaAdd').summernote({
				height: 150,
				maximumImageFileSize: 1024 * 1024, // 1Mb
				fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
				lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
				toolbar: [
					['mybutton1', ['salvar']],
					['mybutton3', ['modelo']],
					['style', ['style']],
					['fontname', ['fontname']],
					['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
					['fontsize', ['fontsize']],
					['height', ['height']],
					['para', ['ul', 'ol', 'paragraph']],
					['table', ['table']],
					['insert', ['link', 'hr']],
					['view', ['fullscreen', 'codeview', 'help']],
					['redo'],
					['undo'],
					['mybutton2', ['fechar']],
				],
				buttons: {
					salvar: salvarBtn,
					fechar: fecharBtn,
					modelo: modeloBtn
				},
				callbacks: {
					onImageUploadError: function(msg) {
						var Toast = Swal.mixin({
							toast: true,
							position: 'top-end',
							showConfirmButton: false,
							timer: 5000
						});
						Toast.fire({
							icon: 'error',
							title: 'Tamanho máximo de imagens é 1Mb'
						})
					}
				}
			})


			$('#parecerTextareaAdd').summernote('reset');

		})



	}

	function showListaPacientes() {
		// reset the form 
		$('#imprimirListaModal').modal('show');

		var labelEspecialidade = document.getElementById('codEspecialidadeAdd')[document.getElementById('codEspecialidadeAdd').selectedIndex].innerHTML;

		datInicio = document.getElementById('dataInicioAdd').value;
		datEncerramento = document.getElementById('dataEncerramentoAdd').value;
		periodo = "";


		if (datInicio == '') {
			periodo = "";
		} else {

			if (datEncerramento == '') {
				periodo = " de " + dataAtualFormatada(datInicio);
			} else {
				if (datEncerramento == datInicio) {
					periodo = " de " + dataAtualFormatada(datInicio);
				} else {
					inicio = dataAtualFormatada(datInicio);
					fim = dataAtualFormatada(datEncerramento);
					periodo = " de " + inicio + " a " + fim;
				}
			}


		}




		document.getElementById("setEstilo").innerHTML = '@page {' +
			'size: A4;' +
			'margin: 0;' +
			'}' +

			'@media print {' +
			'.page {' +
			'margin: 0;' +
			'border: initial;' +
			'border - radius: initial;' +
			'width: initial;' +
			'min - height: initial;' +
			'box - shadow: initial;' +
			'background: initial;' +
			'page -' +
			'break -after: always;' +
			'}' +
			'}';



		var titulo = "Lista de Pacientes " + periodo;


		$('#data_listaPacientesImprimir').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('agendamentos/marcadosListaImprimir') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			},
			dom: 'Bfrtip',
			buttons: [{


					extend: 'print',
					text: "Imprimir",
					title: titulo,
					messageTop: labelEspecialidade,
					customize: function(win) {
						$(win.document.body)
							.css('font-size', '8pt')
							.prepend(
								'<div>' +
								'</div>' +
								'<img alt="" style="width:60px" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>" style="position:absolute; top:0; left:0;" />'
							);

						$(win.document.body).find('table')
							.addClass('compact')
							.css('font-size', 'inherit');
					},
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5]
					},

				},
				{
					extend: 'csvHtml5',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5]
					}
				},
				{
					extend: 'excelHtml5',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5]
					}
				},

			],
		})

	}



	function showListaPacientesExames() {
		// reset the form 
		$('#imprimirListaModal').modal('show');

		var labelExame = document.getElementById('codExamesAgendadosAdd')[document.getElementById('codExamesAgendadosAdd').selectedIndex].innerHTML;

		datInicio = document.getElementById('dataInicioExameAgendadosAdd').value;
		datEncerramento = document.getElementById('dataEncerramentoExameAgendadosAdd').value;
		periodo = "";

		if (datInicio == '') {
			periodo = "";
		} else {

			if (datEncerramento == '') {
				periodo = " de " + dataAtualFormatada(datInicio);
			} else {
				if (datEncerramento == datInicio) {
					periodo = " de " + dataAtualFormatada(datInicio);
				} else {
					inicio = dataAtualFormatada(datInicio);
					fim = dataAtualFormatada(datEncerramento);
					periodo = " de " + inicio + " a " + fim;
				}
			}


		}




		document.getElementById("setEstilo").innerHTML = '@page {' +
			'size: A4;' +
			'margin: 0;' +
			'}' +

			'@media print {' +
			'.page {' +
			'margin: 0;' +
			'border: initial;' +
			'border - radius: initial;' +
			'width: initial;' +
			'min - height: initial;' +
			'box - shadow: initial;' +
			'background: initial;' +
			'page -' +
			'break -after: always;' +
			'}' +
			'}';



		var titulo = "Lista de Pacientes " + periodo;


		$('#data_listaPacientesImprimir').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('exames/marcadosListaImprimir') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			},
			dom: 'Bfrtip',
			buttons: [{


					extend: 'print',
					text: "Imprimir",
					title: titulo,
					messageTop: labelExame,
					customize: function(win) {
						$(win.document.body)
							.css('font-size', '8pt')
							.prepend(
								'<div>' +
								'</div>' +
								'<img alt="" style="width:60px" src="<?php echo base_url() . "/imagens/organizacoes/" . session()->logo ?>" style="position:absolute; top:0; left:0;" />'
							);

						$(win.document.body).find('table')
							.addClass('compact')
							.css('font-size', 'inherit');
					},
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5]
					},

				},
				{
					extend: 'csvHtml5',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5]
					}
				},
				{
					extend: 'excelHtml5',
					exportOptions: {
						columns: [0, 1, 2, 3, 4, 5]
					}
				},

			],
		})

	}

	function dataAtualFormatada(datInicio) {
		var data = new Date(datInicio),
			somaUmDia = data.setDate(data.getDate() + 1),
			dia = data.getDate().toString(),
			diaF = (dia.length == 1) ? '0' + dia : dia,
			mes = (data.getMonth() + 1).toString(), //+1 pois no getMonth Janeiro começa com zero.
			mesF = (mes.length == 1) ? '0' + mes : mes,
			anoF = data.getFullYear();
		return diaF + "/" + mesF + "/" + anoF;
	}

	function filtrarExames() {



		var form = $('#filtroExameForm');
		$.ajax({
			url: '<?php echo base_url('exames/filtrarVagas') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(filtrar) {

				if (filtrar.success === true) {

					//$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);


					$.ajax({
						url: '<?php echo base_url('exames/examesPorExameLista') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						success: function(responseAgendamentos) {
							swal.close();

							if (responseAgendamentos.success === true) {

								document.getElementById('slotsLivresExames').innerHTML = responseAgendamentos.slotsLivres;



							}
						}
					}).always(
						Swal.fire({
							title: 'Estamos buscando possíveis vagas no sistema',
							html: 'Aguarde....',
							timerProgressBar: true,
							didOpen: () => {
								Swal.showLoading()


							}

						}))

				}
			}
		})
	}

	function filtrar() {



		var form = $('#filtroForm');
		$.ajax({
			url: '<?php echo base_url('agendamentos/filtrarVagas') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(filtrar) {

				if (filtrar.success === true) {

					//$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);


					$.ajax({
						url: '<?php echo base_url('agendamentos/agendamentosPorEspecialidade') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						success: function(responseAgendamentos) {
							swal.close();

							if (responseAgendamentos.success === true) {

								document.getElementById('slotsLivres').innerHTML = responseAgendamentos.slotsLivres;



							}
						}
					}).always(
						Swal.fire({
							title: 'Estamos buscando possíveis vagas no sistema',
							html: 'Aguarde....',
							timerProgressBar: true,
							didOpen: () => {
								Swal.showLoading()


							}

						}))

				}
			}
		})
	}

	function carregaArquivo() {
		$('#tiraFotoModal').modal('hide');
		$('#carregaFotoModal').modal('show');

		document.getElementById("inp").addEventListener("change", readFile);

	}



	function readFile() {

		if (this.files && this.files[0]) {



			var tiposImagens = ['89504e47', '47494638', 'ffd8ffe0', 'ffd8ffe1', 'ffd8ffe2', 'ffd8ffe3', 'ffd8ffe8'];
			var blacklist = ['php', 'alert','script','=','?','audio','object','applet','frame','iframe','body','head','form','input','type','textarea','select','code','css','xmp','listing','shell','alert','onload','xmp'];


			var blob = this.files[0]; // See step 1 above
			var fileReader = new FileReader();


			//VERIFICA NOME

			for (i = 0; i < blacklist.length; i++) {

				text = blob.name;
				result = text.match(blacklist[i]);

				if (result) {
					$('#carregaFotoModal').modal('hide');
					alert('Nome Inválido, não será carregada.');
					location.reload();
					event.preventDefault();
				}

			}



			//VERIFICA CONTEÚDO
			fileReader.onloadend = function(exx) {
				var arr = (new Uint8Array(exx.target.result)).subarray(0, 4);

				var header = "";
				for (var i = 0; i < arr.length; i++) {
					header += arr[i].toString(16);
				}


				if (tiposImagens.includes(header) === false) {
					$('#carregaFotoModal').modal('hide');
					alert('Imagem Inválida, não será carregada.');
					location.reload();
					event.preventDefault();
				}



			}
			fileReader.readAsArrayBuffer(blob);




			var FR = new FileReader();



			FR.addEventListener("load", function(e) {

				fotoPerfilTmp = e.target.result;
				// display fotoPerfilCadastro in page
				document.getElementById('fotoPerfilCadastroAdd').innerHTML =
					'<img alt="" width="160px" height="125px" src="' + e.target.result + '"/>';

				document.getElementById('fotoPerfilCadastroEdit').innerHTML =
					'<img alt="" width="160px" height="125px" src="' + e.target.result + '"/>';

				$('#carregaFotoModal').modal('hide');

			});

			FR.readAsDataURL(this.files[0]);
		}

	}


	function TiraFotoWebcam() {

		$('#tiraFotoModal').modal('hide');

		// take snapshot and get image data
		Webcam.snap(function(data_uri) {

			fotoPerfilTmp = data_uri;
			// display fotoPerfilCadastro in page
			document.getElementById('fotoPerfilCadastroAdd').innerHTML =
				'<img alt="" width="160px" height="auto" src="' + data_uri + '"/>';
			document.getElementById('fotoPerfilCadastroEdit').innerHTML =
				'<img alt="" width="160px" height="auto" src="' + data_uri + '"/>';



			Webcam.reset(); //desligar webcan

		});
	}
</script>


<script>
	function localizarPaciente() {

		var paciente = document.getElementById("pacienteFiltro").value;

		if (paciente !== null && paciente !== '' && paciente !== ' ') {

			$('#data_tablepaciente').DataTable({
				"bDestroy": true,
				"paging": true,
				"deferRender": true,
				"processing": true,
				"language": {
					"processing": '<?php echo '<img style="width:150px; height:150px;"  src="' .   base_url('/imagens/loading2.gif') . '" >' ?>',
				},
				"lengthChange": false,
				"searching": true,
				"ordering": false,
				"info": true,
				"autoWidth": false,
				"responsive": true,
				"ajax": {
					"url": '<?php echo base_url('Pacientes/pegaPaciente') ?>',
					"type": "post",
					"dataType": "json",
					async: "true",
					data: {
						paciente: paciente,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
				}
			});
		}

	}



	function listarTodosPacientes() {

		$('#todosPacientesModal').modal('show');


		$('#data_outrosContatosAdd').DataTable({
			"bDestroy": true,
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": false,
			"info": false,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url($controller . '/getOutrosContatosTmp') ?>',
				"type": "POST",
				"dataType": "json",
				async: "false",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});

	}


	function escolhaPaciente(codAgendamento) {
		// reset the form
		$("#escolhaPacienteForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#showPacientesModal').modal('show');

		$("#escolhaPacienteForm #codAgendamentoMarcacao").val(codAgendamento);
		$("#escolhaPacienteForm #codPacienteMarcacao").val(codPacienteTmp);

		//UPDATE PARA RESERVAR POR 1 MINUTO O SLOT E EVITAR CONFLITOS
		$.ajax({
			url: '<?php echo base_url('agendamentos/reservaUmMinuto') ?>',
			type: 'post',
			data: {
				codAgendamento: codAgendamento,
				nomePaciente: nomePacienteTmp,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(reservaUmMinuto) {

				document.getElementById('dadosConfirmacao').innerHTML = reservaUmMinuto.dadosConfirmacao;





			}
		})


	}



	function escolhaPacienteExame(codExame) {
		// reset the form
		$("#escolhaPacienteExameForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#showPacientesExameModal').modal('show');

		$("#escolhaPacienteExameForm #codExameMarcacao").val(codExame);
		$("#escolhaPacienteExameForm #codPacienteMarcacaoExame").val(codPacienteTmp);

		//UPDATE PARA RESERVAR POR 1 MINUTO O SLOT E EVITAR CONFLITOS
		$.ajax({
			url: '<?php echo base_url('exames/reservaUmMinuto') ?>',
			type: 'post',
			data: {
				codExame: codExame,
				nomePaciente: nomePacienteTmp,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(reservaUmMinuto) {

				document.getElementById('dadosConfirmacaoExame').innerHTML = reservaUmMinuto.dadosConfirmacao;





			}
		})


	}




	function cartao(codPaciente) {
		$('#cartaoModal').modal('show');




		document.getElementById("botaoImprimirCartao").onclick = function() {
			printElement(document.getElementById("areaImpressaoCartao"));

			window.print();
		}




		$.ajax({
			url: '<?php echo base_url('pacientes/emissaoCartao') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codPaciente: codPaciente,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(cartao) {
				document.getElementById("nomeCompletoCartao").innerHTML = cartao.nomeCompleto;
				document.getElementById("fotoPerfilCartao").src = '<?php echo base_url() . "/arquivos/imagens/pacientes/" ?>' + cartao.fotoPerfil;
				document.getElementById("cpfCartao").innerHTML = cartao.cpf;
				document.getElementById("tipoBeneficiarioCartao").innerHTML = cartao.nomeTipoBeneficiario;
				document.getElementById("postoGraduacaoCartao").innerHTML = cartao.descricaoCargo;
				document.getElementById("codProntuarioCartao").innerHTML = cartao.codProntuario;
				document.getElementById("codBenCartao").innerHTML = cartao.codProntuario;
				document.getElementById("validadeCartao").innerHTML = cartao.validadeProntuario;
				document.getElementById("responsavelEmissaoCartao").innerHTML = cartao.responsavel;
				document.getElementById("dataEmissaoCartao").innerHTML = cartao.dataEmissao;
				var URLPacienteLogin = '<?php echo base_url() . "/verificalogin/?codPaciente=" ?>' + cartao.codPaciente + '&chechsum=' + cartao.valorChecksum;

				document.getElementById("qrcodeCartao").innerHTML = "";

				qrcode = new QRCode("qrcodeCartao", {
					text: URLPacienteLogin,
					width: 160,
					height: 160,
					colorDark: "#000000",
					colorLight: "#ffffff",
					correctLevel: QRCode.CorrectLevel.H
				});



				document.getElementById("setEstilo").innerHTML = '<style>@media screen {' +
					'#printSection {' +
					'display: none;' +

					'}' +
					'}' +

					'@media print {' +
					'body>*:not(#printSection) {' +
					'display: none;' +
					'}' +

					'#printSection,' +
					'#printSection * {' +
					'visibility: visible;' +

					'}' +
					'#printSection {' +
					'position: absolute;' +
					'left: 0;' +
					'top: 0;' +
					'width: 210mm;' +
					'height: 297mm;' +

					'}' +
					'}</style>';


			}

		})


	}


	function modalOutrosContatosEdit() {
		$("#editIncluiContatoForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#editOutrosContatosModal').modal('show');




		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownTiposContatos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(tipoContatoEdit) {

				$("#codTipoContatoEdit").select2({
					data: tipoContatoEdit,
				})

				$('#codTipoContatoEdit').val(null); // Select the option with a value of '1'
				$('#codTipoContatoEdit').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownParentesco') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(parentescoEdit) {

				$("#codParentescoEdit").select2({
					data: parentescoEdit,
				})

				$('#codParentescoEdit').val(null); // Select the option with a value of '1'
				$('#codParentescoEdit').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

	}

	function modalOutrosContatos() {
		$("#incluiContatoForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#addOutrosContatosModal').modal('show');




		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownTiposContatos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(tipoContatoAdd) {

				$("#codTipoContatoAdd").select2({
					data: tipoContatoAdd,
				})

				$('#codTipoContatoAdd').val(null); // Select the option with a value of '1'
				$('#codTipoContatoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownParentesco') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(parentescoAdd) {

				$("#codParentescoAdd").select2({
					data: parentescoAdd,
				})

				$('#codParentescoAdd').val(null); // Select the option with a value of '1'
				$('#codParentescoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

	}

	function salvarPaciente() {


		var form = $('#editPacienteForm');

		if (fotoPerfilTmp !== 0) {


			$.ajax({
				url: '<?php echo base_url('pacientes/uploadFoto') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					imagem: fotoPerfilTmp,
					cpf: $("#editPacienteForm #cpfEdit").val(),
					codPaciente: $("#editPacienteForm #codPacienteEdit").val(),
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
				success: function(uploadFoto) {

					if (uploadFoto.success === true) {


					}

				}
			})
		}





		$.ajax({
			url: '<?php echo base_url('pacientes/edit') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(editPaciente) {

				if (editPaciente.success === true) {


					//ADICIONAR FOTO


					$('#editPacienteModal').modal('hide');


					codPaciente = $("#editPacienteForm #codPacienteEdit").val();
					perfilPaciente(codPaciente);

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'success',
						title: editPaciente.messages
					}).then(function() {




					})





				}

				if (editPaciente.success === false) {

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'error',
						title: editPaciente.messages
					})


				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos atualizando as informações do paciente',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))

	}


	function numberOnly(id) {
		// Get element by id which passed as parameter within HTML element event
		var element = document.getElementById(id);
		// This removes any other character but numbers as entered by user
		element.value = element.value.replace(/[^0-9]/gi, "");
	}



	function adicionarPaciente(codOrganizacao) {





		var form = $('#addPacienteForm');

		$.ajax({
			url: '<?php echo base_url('pacientes/add') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(addPaciente) {


				if (addPaciente.existe === true) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						html: addPaciente.messages,
						showConfirmButton: true,
						confirmButtonText: 'Ok',
					})

				}

				if (addPaciente.success === true) {


					//ADICIONAR FOTO

					if (fotoPerfilTmp !== 0) {

						$.ajax({
							url: '<?php echo base_url('pacientes/uploadFoto') ?>',
							type: 'post',
							dataType: 'json',
							data: {
								imagem: fotoPerfilTmp,
								codPacienteCriado: addPaciente.codPacienteCriado,
								cpf: $("#addPacienteForm #cpfAdd").val(),
								csrf_sandra: $("#csrf_sandraPrincipal").val(),
							},
							success: function(uploadFoto) {

								if (uploadFoto.success === true) {


								}

							}
						})
					}

					$('#addPacienteModal').modal('hide');
					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 5000
					});
					Toast.fire({
						icon: 'success',
						title: addPaciente.messages
					}).then(function() {
						$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);
					})



				}

				if (addPaciente.success === false) {

					var Toast = Swal.mixin({
						toast: true,
						position: 'top-end',
						showConfirmButton: false,
						timer: 6000
					});
					Toast.fire({
						icon: 'error',
						title: addPaciente.messages
					})


				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos gerando novo prontuário',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))

	}


	function add(codOrganizacao) {

		fotoPerfilTmp = 0;
		// reset the form 
		$.ajax({
			url: '<?php echo base_url('pacientes/limpaOutrosContatosTmp') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(limpaContatos) {}
		})

		$('#data_outrosContatosAdd').DataTable({
			"bDestroy": true,
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": false,
			"info": false,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url($controller . '/getOutrosContatosTmp') ?>',
				"type": "POST",
				"dataType": "json",
				async: "false",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});


		//ADD text editor
		$('#informacoesComplementaresAdd').summernote({
			height: 150,
			maximumImageFileSize: 1024 * 1024, // 1Mb
			fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
			lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
			toolbar: [
				['style', ['style']],
				['fontname', ['fontname']],
				['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
				['fontsize', ['fontsize']],
				['height', ['height']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'hr']],
				['view', ['fullscreen', 'codeview', 'help']],
				['redo'],
				['undo'],
			],

		})

		$('#informacoesComplementaresAdd').summernote('reset');

		document.getElementById('fotoPerfilCadastroAdd').innerHTML = '';

		$("#addPacienteForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#addPacienteModal').modal('show');

		$("#addPacienteForm #codOrganizacaoAdd").val(codOrganizacao);

		var nomeExibicaoSistema = <?php echo session()->nomeExibicaoSistema; ?>


		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownOm') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(codOmAdd) {

				$("#codOmAdd").select2({
					data: codOmAdd,
				})

				$('#codOmAdd').val(null); // Select the option with a value of '1'
				$('#codOmAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownTipoBeneficiario') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(codTipoBeneficiarioAdd) {

				$("#codTipoBeneficiarioAdd").select2({
					data: codTipoBeneficiarioAdd,
				})

				$('#codTipoBeneficiarioAdd').val(null); // Select the option with a value of '1'
				$('#codTipoBeneficiarioAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})




		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownCargos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(cargosAdd) {

				$("#codCargoAdd").select2({
					data: cargosAdd,
				})

				$('#codCargoAdd').val(null); // Select the option with a value of '1'
				$('#codCargoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownForca') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(forcaAdd) {

				$("#forcaAdd").select2({
					data: forcaAdd,
				})

				$('#forcaAdd').val(2); // Select the option with a value of '1'
				$('#forcaAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownStatusCadastroPaciente') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(codStatusCadastroPacienteAdd) {

				$("#codStatusCadastroPacienteAdd").select2({
					data: codStatusCadastroPacienteAdd,
				})

				$('#codStatusCadastroPacienteAdd').val(1); // Select the option with a value of '1'
				$('#codStatusCadastroPacienteAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})
		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownTipoSanguineo') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(TipoSanguineoAdd) {

				$("#codTipoSanguineoAdd").select2({
					data: TipoSanguineoAdd,
				})

				$('#codTipoSanguineoAdd').val(null); // Select the option with a value of '1'
				$('#codTipoSanguineoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})
		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownRaca') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(racaAdd) {

				$("#codRacaAdd").select2({
					data: racaAdd,
				})

				$('#codRacaAdd').val(null); // Select the option with a value of '1'
				$('#codRacaAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

	}

	function addatendimentoDiagnostico() {
		// reset the form 
		$('#cidPrincipal').html('').select2({
			data: [{
				id: '',
				text: ''
			}]
		});

		$('input[name="tipoDiagnostico"]').prop('checked', false);



		$('#atendimentoDiagnosticoAddModal').modal('show');
		// submit the add from 


		$.ajax({
			url: '<?php echo base_url('Atendimentos/listaDropDownCid10') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(cidAdd) {

				$("#cidPrincipal").select2({
					data: cidAdd,
					minimumInputLength: 3,
				});

				//cid = editarAnamnese.cid;
				$('#cidPrincipal').val(null); // Select the option with a value of '1'
				$('#cidPrincipal').trigger('change');

				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		})


		$.validator.setDefaults({
			highlight: function(element) {
				$(element).addClass('is-invalid').removeClass('is-valid');
			},
			unhighlight: function(element) {
				$(element).removeClass('is-invalid').addClass('is-valid');
			},
			errorElement: 'div ',
			errorClass: 'invalid-feedback',
			errorPlacement: function(error, element) {
				if (element.parent('.input-group').length) {
					error.insertAfter(element.parent());
				} else if ($(element).is('.select')) {
					element.next().after(error);
				} else if (element.hasClass('select2')) {
					//error.insertAfter(element);
					error.insertAfter(element.next());
				} else if (element.hasClass('selectpicker')) {
					error.insertAfter(element.next());
				} else {
					error.insertAfter(element);
				}
			},

			submitHandler: function(form) {

				var form = $('#atendimentoDiagnosticoAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('atendimentoDiagnostico/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						$('#atendimentoDiagnosticoAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#atendimentoDiagnosticoAddModal').modal('hide');

							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentoDiagnostico').DataTable().ajax.reload(null, false).draw(false);
							})

						} else {

							if (response.messages instanceof Object) {
								$.each(response.messages, function(index, value) {
									var id = $("#" + index);

									id.closest('.form-control')
										.removeClass('is-invalid')
										.removeClass('is-valid')
										.addClass(value.length > 0 ? 'is-invalid' : 'is-valid');

									id.after(value);

								});
							} else {

								var Toast = Swal.mixin({
									toast: true,
									position: 'bottom-end',
									showConfirmButton: false,
									timer: 2000
								});
								Toast.fire({
									icon: 'error',
									title: response.messages
								})

							}
						}
						$('#atendimentoDiagnosticoAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#atendimentoDiagnosticoAddForm').validate();
	}

	function perfilPaciente(codPaciente) {


		codPacienteTmp = codPaciente;

		$('#perfilPacienteModal').modal('show');



		$.ajax({
			url: '<?php echo base_url('pacientes/getOne') ?>',
			type: 'post',
			data: {
				codPaciente: codPaciente,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(responsePerfil) {

				if (responsePerfil.acessoNegado === true) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'warning',
						html: responsePerfil.messages,
						showConfirmButton: false,
						timer: 4000
					})
					exit();

				}
				if (responsePerfil.codProntuario !== null) {
					prontuarioTitulo = responsePerfil.codProntuario
				} else {
					prontuarioTitulo = "";
				}

				$('#tituloPerfilModal').text(responsePerfil.nomeCompleto + " (PRONTUÁRIO:" + prontuarioTitulo + ")");


				document.getElementById('fotoPerfilCadastroPerfil').innerHTML =
					'<img style="width:200px;height:auto" class="profile-user-img img-fluid img-circle" alt="" src="arquivos/imagens/pacientes/' + responsePerfil.fotoPerfil + "?" + new Date().getTime() + '"/>';


				document.getElementById('nomeCompletoPerfil').innerHTML = responsePerfil.nomeCompleto;
				nomePacienteTmp = responsePerfil.nomeCompleto;

				document.getElementById('nomeTipoBeneficiarioPerfil').innerHTML = responsePerfil.nomeTipoBeneficiario;



				document.getElementById('descricaoCargoPerfil').innerHTML = responsePerfil.descricaoCargo;

				document.getElementById('cpfPerfil').innerHTML = responsePerfil.cpf;
				document.getElementById('codBenPerfil').innerHTML = responsePerfil.codBen;
				document.getElementById('enderecoPerfil').innerHTML = responsePerfil.endereco;
				document.getElementById('celularPerfil').innerHTML = responsePerfil.celular;
				document.getElementById('emailPessoalPerfil').innerHTML = responsePerfil.emailPessoal;

				document.getElementById('validadePerfil').innerHTML = responsePerfil.validadePerfil;

				document.getElementById('informacoesComplementaresPerfil').innerHTML = responsePerfil.informacoesComplementares;

				nomePacienteTmp = responsePerfil.nomeCompleto;
				cpfPacienteTmp = responsePerfil.cpf;
				codProntuarioTmp = prontuarioTitulo;

				fotoPerfilPacienteTmp = '<img alt="" width="160px" height="125px" src="arquivos/imagens/pacientes/' + responsePerfil.fotoPerfil + '"/>';


				$status = '';
				if (responsePerfil.ativo == 1) {
					status = '<div class="col-md-4">' +
						'<button style="width:220px; height: 80px;" type="button" class="btn btn-lg btn-danger" data-toggle="tooltip" data-placement="top" onclick="confirmacaoDesativacao(' + codPaciente + ',\'' + responsePerfil.nomeCompleto + '\')"><i class="fa fa-user-slash"></i>DESATIVAR PACIENTE</button>' +
						'</div>';
				} else {
					status = '<div class="col-md-4">' +
						'<button style="width:220px; height: 80px;" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="reativarPaciente(' + codPaciente + ')"><i class="fa fa-user-slash"></i>REATIVAR PACIENTE</button>' +
						'</div>';
				}


				document.getElementById('botoesPerfil').innerHTML =
					'<div class="row">' +
					'<div class="col-md-4">' +
					'<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="agendarConsulta(' + codPaciente + ')"><i class="fa fa-edit"></i>MARCAÇÃO DE CONSULTA</button>' +
					'</div>' +
					'<div class="col-md-4">' +
					'<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="agendarExame(' + codPaciente + ')"><i class="fa fa-edit"></i>MARCAÇÃO DE EXAME</button>' +
					'</div>' +
					'<div class="col-md-4">' +
					'<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="prontuario(' + codPaciente + ')"><i class="fa fa-edit"></i>ABRIR PRONTUÁRIO</button>' +
					'</div>' +

					'</div>' +

					'<div style="margin-top:20px" class="row">' +
					'<div class="col-md-4">' +
					'<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="iniciarAtendimento(' + codPaciente + ')"><i class="fa fa-edit"></i>INICIAR ATENDIMENTO</button>' +
					'</div>' +
					'<div class="col-md-4">' +
					'<button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="editPacienteForm(' + codPaciente + ')"><i class="fa fa-edit"></i>MODIFICAR CADASTRO</button>' +
					'</div>' +
					'<div class="col-md-4">' +
					'<button  style="width:220px; height: 80px;" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="trocasenhaPaciente(' + codPaciente + ')"><i class="fa fa-user-lock"></i>TROCAR SENHA</button>' +
					'</div>' +
					'</div>' +
					'<div style="margin-top:20px" class="row">' +
					'<div class="col-md-4">' +
					'<button style="width:220px; height: 80px;" type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="cartao(' + codPaciente + ')"><i class="fa address-card"></i>IMPRIMIR CARTÃO</button>' +
					'</div>' +

					status +

					'</div>';



				if (responsePerfil.codProntuario !== null) {
					document.getElementById('codProntuarioInfo').innerHTML =
						'<span>' + responsePerfil.codProntuario + '</span>';
				}

				nomeStatus = "";
				if (responsePerfil.codStatusCadastroPaciente == 1) {
					nomeStatus = "NOVO";
					document.getElementById("codStatusCadastroPacienteColor").style.backgroundColor = "#ff000091";
					//document.getElementById("codStatusCadastroPacienteColor").style.color = "red";
				}
				if (responsePerfil.codStatusCadastroPaciente == 2) {
					nomeStatus = "LIBERADO";
					document.getElementById("codStatusCadastroPacienteColor").style.backgroundColor = "#28a74580";

				}
				if (responsePerfil.codStatusCadastroPaciente == 3) {
					nomeStatus = "BLOQUEADO";
					document.getElementById("codStatusCadastroPacienteColor").style.backgroundColor = "#ff000091";

				}
				if (responsePerfil.codStatusCadastroPaciente == 4) {
					nomeStatus = "DESBLOQUEADO";
					document.getElementById("codStatusCadastroPacienteColor").style.backgroundColor = "#28a74580";

				}
				if (responsePerfil.codStatusCadastroPaciente == 5) {
					nomeStatus = "ARQUIVADO";
					document.getElementById("codStatusCadastroPacienteColor").style.backgroundColor = "#ff000091";

				}

				document.getElementById('codStatusCadastroPacienteInfo').innerHTML =
					'<span>' + nomeStatus + '</span>';

				if (responsePerfil.idade > 0) {

					document.getElementById('idadeInfo').innerHTML =
						'<span>' + responsePerfil.idade + ' Anos</span>';
					idadePacienteTmp = '<span>' + responsePerfil.idade + ' Anos</span>';
				} else {

					document.getElementById('idadeInfo').innerHTML =
						'<span>' + responsePerfil.idade + ' Ano</span>';
					idadePacienteTmp = '<span>' + responsePerfil.idade + ' Ano</span>';

				}


			}
		})



	}


	function salvarAnamnese() {

		$.ajax({
			url: '<?php echo base_url('AtendimentoAnamnese/salvarAnamnese') ?>',
			type: 'post',
			data: {
				codAtendimento: codAtendimentoTmp,
				queixaPrincipal: document.getElementById('queixaPrincipalTextarea').value,
				hda: document.getElementById('hdaTextarea').value,
				hmp: document.getElementById('hmpTextarea').value,
				historiaAlergias: document.getElementById('historiaAlergiasTextarea').value,
				historiaMedicamentos: document.getElementById('historiaMedicamentosContinuoTextarea').value,
				outrasInformacoes: document.getElementById('outrasInformacoesTextarea').value,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),


				// DADOS DE ANTROPOMETRIA
				peso: document.getElementById('peso').value,
				altura: document.getElementById('altura').value,
				perimetroCefalico: document.getElementById('perimetroCefalico').value,
				parimetroAbdominal: document.getElementById('parimetroAbdominal').value,
				paSistolica: document.getElementById('paSistolica').value,
				paDiastolica: document.getElementById('paDiastolica').value,
				fc: document.getElementById('fc').value,
				fr: document.getElementById('fr').value,
				temperatura: document.getElementById('temperatura').value,
				saturacao: document.getElementById('saturacao').value,
				glicemiaJejum: document.getElementById('glicemiaJejum').value,
				glicemiaPosPrandial: document.getElementById('glicemiaPosPrandial').value,



				//DADOS COMORNIDADES
				diabetesMellitus: document.getElementById('diabetesMellitus').checked,
				pneumopatiaCronicaGrave: document.getElementById('pneumopatiaCronicaGrave').checked,
				har: document.getElementById('har').checked,
				hae3: document.getElementById('hae3').checked,
				hae12: document.getElementById('hae12').checked,
				ic: document.getElementById('ic').checked,
				cphp: document.getElementById('cphp').checked,
				ch: document.getElementById('ch').checked,
				sc: document.getElementById('sc').checked,
				valvopatia: document.getElementById('valvopatia').checked,
				miocarPericar: document.getElementById('miocarPericar').checked,
				aortaVasosFistulas: document.getElementById('aortaVasosFistulas').checked,
				arritimiasCardiacas: document.getElementById('arritimiasCardiacas').checked,
				cardiopatiaCongenitaAdulto: document.getElementById('cardiopatiaCongenitaAdulto').checked,
				protesesValvaresDispCardImplatados: document.getElementById('protesesValvaresDispCardImplatados').checked,
				doencaCerebroVascular: document.getElementById('doencaCerebroVascular').checked,
				doencaRenalCronica: document.getElementById('doencaRenalCronica').checked,
				imuninosuprimido: document.getElementById('imuninosuprimido').checked,
				hemoglobinopatiaGrave: document.getElementById('hemoglobinopatiaGrave').checked,
				obesidadeMorbida: document.getElementById('obesidadeMorbida').checked,
				sindromeDown: document.getElementById('sindromeDown').checked,
				cirroseHepatica: document.getElementById('cirroseHepatica').checked,

			},
			dataType: 'json',
			success: function(salvarAnamnese) {
				if (salvarAnamnese.success === true) {
					$('#data_tableAtendimentos').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						title: salvarAnamnese.messages,
						showConfirmButton: false,
						timer: 4000
					})
				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: salvarAnamnese.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}

			}
		}).always(
			Swal.fire({
				title: 'Estamos salvando as informações',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()
				}

			}));

		/*
				alert(codPacienteTmp);
				alert(document.getElementById('queixaPrincipalTextarea').value);
				alert(document.getElementById('hdaTextarea').value);
				alert(document.getElementById('hmpTextarea').value);
				alert(document.getElementById('historiaAlergiasTextarea').value);
				alert(document.getElementById('historiaMedicamentosContinuoTextarea').value);
		*/
	}


	function addAlergia() {
		var form = $('#addAlergiasForm');

		$.ajax({
			url: '<?php echo base_url('pacientesAlergia/add') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(AddAlergias) {
				if (AddAlergias.success === true) {
					$('#addAlergiasModal').modal('hide');
					$('#data_tablepacientesAlergia').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						title: AddAlergias.messages,
						showConfirmButton: false,
						timer: 4000
					})
					$('#data_tablepacientesAlergia').DataTable().ajax.reload(null, false).draw(false);
				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: AddAlergias.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}
			}
		})

	}

	function adicionarMedicamento() {
		alert(codPacienteTmp);
	}

	function addMedicamentoContinuo() {
		var el = document.getElementById('codMedicamentoAdd');
		var descricaoMedicamento = el.options[el.selectedIndex].innerHTML;

		$.ajax({
			url: '<?php echo base_url('PacientesMedicamentosContinuo/add') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codPaciente: codPacienteTmp,
				descricaoMedicamento: descricaoMedicamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(medicamentoContino) {
				if (medicamentoContino.success === true) {

					$('#data_tablepacientesMedicamentosContinuo').DataTable().ajax.reload(null, false).draw(false);


					$('#codMedicamentoAdd').empty();
					$('#addMedicamentosContinuoModal').modal('hide');

					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						title: medicamentoContino.messages,
						showConfirmButton: false,
						timer: 4000
					})
				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: medicamentoContino.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}
			}
		})



	}

	function addMedicamentoContinuoModal() {
		$('#addMedicamentosContinuoModal').modal('show');

		document.getElementById('codPacienteMedicamentosContinuoAdd').value = codPacienteTmp;
		$.ajax({
			url: '<?php echo base_url('itensFarmacia/listaDropDownMedicamentosAnvisa') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(medicamentos) {

				$("#codMedicamentoAdd").select2({
					minimumInputLength: 3,
					data: medicamentos,
					allowClear: true,
					placeholder: 'Procurar Medicamento',

				})
				$('#codMedicamentoAdd').val(null); // Select the option with a value of '1'
				$('#codMedicamentoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})



	}

	function addAlergiaModal() {
		$('#addAlergiasModal').modal('show');

		document.getElementById('codPacienteAlergiaAdd').value = codPacienteTmp;

		$.ajax({
			url: '<?php echo base_url('PacientesAlergia/listaDropDown') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(TipoAlergenicoAdd) {

				$("#codTipoAlergenicoAdd").select2({
					data: TipoAlergenicoAdd,
				})

				$('#codTipoAlergenicoAdd').val(null); // Select the option with a value of '1'
				$('#codTipoAlergenicoAdd').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		})



	}





	function modificarStatusAgora() {


		$.ajax({
			url: '<?php echo base_url('atendimentos/modificarStatusAgora') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAtendimento: codAtendimentoTmp,
				codStatus: document.getElementById('codStatusAtendimentoAlter').value,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(StatusAtendimentos) {

				if (StatusAtendimentos.success === true) {
					$('#modificarStatusAtendimentoModal').modal('hide');
					$codStatusTmp = document.getElementById('codStatusAtendimentoAlter').value;

					document.getElementById('AtendimentoStatusInfo').innerHTML = StatusAtendimentos.descricaoStatusAtendimento;

					$('#data_tableAtendimentos').DataTable().ajax.reload(null, false).draw(false);


					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						html: StatusAtendimentos.messages,
						showConfirmButton: false,
						timer: 3000
					})
				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						html: StatusAtendimentos.messages,
						showConfirmButton: false,
						timer: 3000
					})

				}


			}
		})

	}


	function modificarStatus() {

		$('#modificarStatusAtendimentoModal').modal('show');




		$.ajax({
			url: '<?php echo base_url('atendimentos/listaDropDownStatusAtendimento') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(StatusAtendimentos) {

				$("#codStatusAtendimentoAlter").select2({
					data: StatusAtendimentos,
				})

				$('#codStatusAtendimentoAlter').val(null); // Select the option with a value of '1'
				$('#codStatusAtendimentoAlter').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});



			}
		});



	}


	function editarAtendimento(codAtendimento) {


		codAtendimentoTmp = codAtendimento;


		document.getElementById('codAtendimentoAnamnese').value = codAtendimento;
		document.getElementById('codAtendimentosPrescricoesAdd').value = codAtendimento;
		document.getElementById('codAtendimentoDiagnosticoAdd').value = codAtendimento;
		document.getElementById("editarAtendimentoModalHeader").innerHTML = nomePacienteTmp + ' | IDADE:' + idadePacienteTmp + ' | PRONTUÁRIO: ' + codProntuarioTmp;



		$.ajax({
			url: '<?php echo base_url('AtendimentoAnamnese/getOnePorCodAtendimento') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				codAtendimento: codAtendimento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(editarAnamnese) {


				$('#editarAtendimentoModal').modal('show');


				document.getElementById('AtendimentoStatusInfo').innerHTML = editarAnamnese.descricaoStatusAtendimento;

				codStatusTmp = editarAnamnese.codStatusAtendimento;


				swal.close();





				//PARAMETROS CLINICOS
				document.getElementById('peso').value = editarAnamnese.peso;
				document.getElementById('altura').value = editarAnamnese.altura;
				document.getElementById('perimetroCefalico').value = editarAnamnese.perimetroCefalico;
				document.getElementById('parimetroAbdominal').value = editarAnamnese.parimetroAbdominal;
				document.getElementById('paSistolica').value = editarAnamnese.paSistolica;
				document.getElementById('paDiastolica').value = editarAnamnese.paDiastolica;
				document.getElementById('fc').value = editarAnamnese.fc;
				document.getElementById('fr').value = editarAnamnese.fr;
				document.getElementById('temperatura').value = editarAnamnese.temperatura;
				document.getElementById('saturacao').value = editarAnamnese.saturacao;
				document.getElementById('glicemiaJejum').value = editarAnamnese.glicemiaJejum;
				document.getElementById('glicemiaPosPrandial').value = editarAnamnese.glicemiaPosPrandial;


				//COMORBIDADES
				if (editarAnamnese.diabetesMellitus == 1) {
					document.getElementById("diabetesMellitus").checked = true;
				}
				if (editarAnamnese.pneumopatiaCronicaGrave == 1) {
					document.getElementById("pneumopatiaCronicaGrave").checked = true;
				}

				if (editarAnamnese.har == 1) {
					document.getElementById("har").checked = true;
				}

				if (editarAnamnese.hae3 == 1) {
					document.getElementById("hae3").checked = true;
				}

				if (editarAnamnese.hae12 == 1) {
					document.getElementById("hae12").checked = true;
				}

				if (editarAnamnese.miocarPericar == 1) {
					document.getElementById("miocarPericar").checked = true;
				}

				if (editarAnamnese.ic == 1) {
					document.getElementById("ic").checked = true;
				}
				if (editarAnamnese.cphp == 1) {
					document.getElementById("cphp").checked = true;
				}
				if (editarAnamnese.ch == 1) {
					document.getElementById("ch").checked = true;
				}


				if (editarAnamnese.sc == 1) {
					document.getElementById("sc").checked = true;
				}

				if (editarAnamnese.valvopatia == 1) {
					document.getElementById("valvopatia").checked = true;
				}

				if (editarAnamnese.aortaVasosFistulas == 1) {
					document.getElementById("aortaVasosFistulas").checked = true;
				}

				if (editarAnamnese.arritimiasCardiacas == 1) {
					document.getElementById("arritimiasCardiacas").checked = true;
				}
				if (editarAnamnese.arritimiasCardiacas == 1) {
					document.getElementById("arritimiasCardiacas").checked = true;
				}

				if (editarAnamnese.cardiopatiaCongenitaAdulto == 1) {
					document.getElementById("cardiopatiaCongenitaAdulto").checked = true;
				}
				if (editarAnamnese.protesesValvaresDispCardImplatados == 1) {
					document.getElementById("protesesValvaresDispCardImplatados").checked = true;
				}
				if (editarAnamnese.doencaCerebroVascular == 1) {
					document.getElementById("doencaCerebroVascular").checked = true;
				}
				if (editarAnamnese.doencaRenalCronica == 1) {
					document.getElementById("doencaRenalCronica").checked = true;
				}

				if (editarAnamnese.imuninosuprimido == 1) {
					document.getElementById("imuninosuprimido").checked = true;
				}

				if (editarAnamnese.hemoglobinopatiaGrave == 1) {
					document.getElementById("hemoglobinopatiaGrave").checked = true;
				}

				if (editarAnamnese.obesidadeMorbida == 1) {
					document.getElementById("obesidadeMorbida").checked = true;
				}
				if (editarAnamnese.sindromeDown == 1) {
					document.getElementById("sindromeDown").checked = true;
				}

				if (editarAnamnese.cirroseHepatica == 1) {
					document.getElementById("cirroseHepatica").checked = true;
				}

				//PEGA TEMPO ATENDIMENTO
				$.ajax({
					url: '<?php echo base_url('Atendimentos/pegaTempoAtendimento') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						codAtendimento: codAtendimento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(resultado) {



						if (resultado.dataEncerramento !== null) {
							document.getElementById('tempoAtendimentoInfoContador').style.display = 'none';
							document.getElementById('tempoAtendimentoInfo').style.display = 'inline';
							document.getElementById('tempoAtendimentoInfo').innerHTML = resultado.tempoAtendimento;

						} else {

							document.getElementById('tempoAtendimentoInfoContador').style.display = 'inline';
							document.getElementById('tempoAtendimentoInfo').style.display = 'none';
							ano = 0;
							mes = 0;
							dia = 0;
							hora = 0;
							minuto = 0;

							if (resultado.ano !== null && resultado.ano !== '' && resultado.ano !== undefined) {
								ano = parseInt(resultado.ano);
							}
							if (resultado.ano !== null && resultado.mes !== '' && resultado.mes !== undefined) {
								mes = parseInt(resultado.mes);
							}
							if (resultado.ano !== null && resultado.dia !== '' && resultado.dia !== undefined) {
								dia = parseInt(resultado.dia);
							}
							if (resultado.ano !== null && resultado.hora !== '' && resultado.hora !== undefined) {
								hora = parseInt(resultado.hora);
							}
							if (resultado.ano !== null && resultado.minuto !== '' && resultado.minuto !== undefined) {
								minuto = parseInt(resultado.minuto);
							}


							var input = {
								year: ano,
								month: mes,
								day: dia,
								hours: hora,
								minutes: minuto,
								seconds: 1
							};

							var timestamp = new Date(input.year, input.month, input.day,
								input.hours, input.minutes, input.seconds);

							var interval = 1;
							document.getElementById('tempoAtendimentoInfoContador').innerHTML = timestamp.getDay() + 'd:' + timestamp.getHours() + 'h:' + timestamp.getMinutes() + 'm';

							setInterval(function() {
								timestamp = new Date(timestamp.getTime() + interval * 60000);

								document.getElementById('tempoAtendimentoInfoContador').innerHTML = timestamp.getDay() + 'd:' + timestamp.getHours() + 'h:' + timestamp.getMinutes() + 'm';


							}, Math.abs(interval) * 60000);

						}

					}
				})





				if (editarAnamnese.codTipoAtendimento == 2) {
					//CONSULTA AMBULATÓRIO
					$("#abaPrescricoes").show();
					$("#abaConduta").show();
				}
				$("#queixaPrincipalTextarea").summernote("code", editarAnamnese.queixaPrincipal);
				$("#hdaTextarea").summernote("code", editarAnamnese.hda);
				$("#hmpTextarea").summernote("code", editarAnamnese.hmp);
				$("#historiaAlergiasTextarea").summernote("code", editarAnamnese.historiaAlergias);
				$("#historiaMedicamentosContinuoTextarea").summernote("code", editarAnamnese.historiaMedicamentos);
				$("#outrasInformacoesTextarea").summernote("code", editarAnamnese.outrasInformacoes);


			}
		}).always(
			Swal.fire({
				title: 'Estamos buscando todas as informações do atendimento',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()
				}

			}));









		//DIAGNÓSTICO

		$('#data_tableatendimentoDiagnostico').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('atendimentoDiagnostico/getAllPorAtendimento') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					codAtendimento: codAtendimento,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});

		//CONDUTAS

		$('#data_tableatendimentosCondutas').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('atendimentosCondutas/getAllCondutas') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					codAtendimento: codAtendimento,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});



		$('#data_tableatendimentosEvolucoes').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('atendimentosEvolucoes/getAllEvolucoes') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					codAtendimento: codAtendimento,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});

		$('#data_tableatendimentosPareceres').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('atendimentosPareceres/getAllPareceres') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					codAtendimento: codAtendimento,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});


		$('#data_tableatendimentosPrescricoes').DataTable({
			"bDestroy": true,
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": false,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('atendimentosPrescricoes/getAllPrescricoes') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					codAtendimento: codAtendimento,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});



		$('#data_tablepacientesAlergia').DataTable({


			bDestroy: true,
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": false,
			"info": false,
			"autoWidth": false,
			"responsive": false,
			"ajax": {
				"url": '<?php echo base_url('pacientes/pacientesAlergia') ?>',
				"type": "POST",
				data: {
					codPaciente: codPacienteTmp,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
				"dataType": "json",
				async: "true",
			}
		});

		$('#data_tablepacientesMedicamentosContinuo').DataTable({


			"bDestroy": true,
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": false,
			"info": false,
			"autoWidth": false,
			"responsive": false,
			"ajax": {
				"url": '<?php echo base_url('pacientesMedicamentosContinuo/getAllcodPaciente') ?>',
				"type": "POST",
				data: {
					codPaciente: codPacienteTmp,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
				"dataType": "json",
				async: "true",
			}
		});



	}

	function prontuario(codPaciente) {

		statusMinhasEspecialidades = '<?php echo $statusMinhasEspecialidades ?>';
		perfilAdmin = '<?php echo session()->perfilAdmin ?>';

		if (statusMinhasEspecialidades == 0 || perfilAdmin == 0) {
			Swal.fire({
				position: 'bottom-end',
				icon: 'warning',
				title: 'Apenas profissionais de saúde tem acesso a este recurso',
				showConfirmButton: false,
				timer: 4000
			});
			exit();


		}
		if (statusMinhasEspecialidades == 1 || perfilAdmin == 1) {
			$('#prontuarioModal').modal('show');


			document.getElementById("tituloProntuarioModal").innerHTML = nomePacienteTmp + " (PRONTUÁRIO:" + codProntuarioTmp + ")";
			document.getElementById("botaoIniciaAtendimentoProntuario").innerHTML = '<div class="col-md-12"><button type="button" class="btn btn-lg btn-primary" data-toggle="tooltip" data-placement="top" onclick="iniciarAtendimento(' + codPaciente + ')"><i class="fa fa-edit"></i>NOVO ATENDIMENTO/CASO</button></div>';


			$('#data_tableAtendimentos').DataTable({
				"bDestroy": true,
				"paging": true,
				"deferRender": true,
				"lengthChange": false,
				"searching": true,
				"ordering": false,
				"info": true,
				"autoWidth": false,
				"responsive": true,
				"ajax": ({
					"url": '<?php echo base_url('atendimentos/todosAtendimentos') ?>',
					"type": "POST",
					"dataType": "json",
					async: "true",
					data: {
						codPaciente: codPaciente,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
				})
			})


		}



	}

	function iniciarAtendimentoAgendado(codAgendamento) {


		//marcar que chegou

		$.ajax({
			url: '<?php echo base_url('agendamentos/chegou') ?>',
			type: 'post',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {
				$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);

			}
		})



		statusMinhasEspecialidades = '<?php echo $statusMinhasEspecialidades ?>';

		if (statusMinhasEspecialidades == 0) {
			Swal.fire({
				position: 'bottom-end',
				icon: 'warning',
				title: 'Apenas profissionais de saúde tem acesso a este recurso',
				showConfirmButton: false,
				timer: 4000
			})

		}


		$.ajax({
			url: '<?php echo base_url('atendimentos/iniciarAtendimentoAgendado') ?>',
			type: 'post',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(iniciarAtendimentoAgendado) {
				nomePacienteTmp = iniciarAtendimentoAgendado.nomeCompleto;
				codProntuarioTmp = iniciarAtendimentoAgendado.codProntuario;
				idadePacienteTmp = iniciarAtendimentoAgendado.idade;
				Swal.close();

				if (iniciarAtendimentoAgendado.success === true) {
					perfilPaciente(iniciarAtendimentoAgendado.codPaciente);
					prontuario(iniciarAtendimentoAgendado.codPaciente);
					editarAtendimento(iniciarAtendimentoAgendado.codAtendimento);
				}

				if (iniciarAtendimentoAgendado.success === false) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: iniciarAtendimentoAgendado.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}

				if (iniciarAtendimentoAgendado.success === 'info') {
					Swal.fire({
						position: 'bottom-end',
						icon: 'info',
						title: iniciarAtendimentoAgendado.messages,
						showConfirmButton: true,
						confirmButtonText: 'Ok',

					}).then(function() {

						perfilPaciente(iniciarAtendimentoAgendado.codPaciente);
						prontuario(iniciarAtendimentoAgendado.codPaciente);
						editarAtendimento(iniciarAtendimentoAgendado.codAtendimento);
					})

				}

			}
		}).always(
			Swal.fire({
				title: 'Estamos iniciando o atendimento',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()
				}

			}))


	}



	function irParaProntuario(codAgendamento) {


		//marcar que chegou

		$.ajax({
			url: '<?php echo base_url('agendamentos/chegou') ?>',
			type: 'post',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {
				$('#data_tableagendamentos').DataTable().ajax.reload(null, false).draw(false);

			}
		})



		statusMinhasEspecialidades = '<?php echo $statusMinhasEspecialidades ?>';

		if (statusMinhasEspecialidades == 0) {
			Swal.fire({
				position: 'bottom-end',
				icon: 'warning',
				title: 'Apenas profissionais de saúde tem acesso a este recurso',
				showConfirmButton: false,
				timer: 4000
			})

		}


		$.ajax({
			url: '<?php echo base_url('atendimentos/irParaProntuario') ?>',
			type: 'post',
			data: {
				codAgendamento: codAgendamento,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(iniciarAtendimentoAgendado) {
				nomePacienteTmp = iniciarAtendimentoAgendado.nomeCompleto;
				codProntuarioTmp = iniciarAtendimentoAgendado.codProntuario;
				idadePacienteTmp = iniciarAtendimentoAgendado.idade;
				Swal.close();

				if (iniciarAtendimentoAgendado.success === true) {
					perfilPaciente(iniciarAtendimentoAgendado.codPaciente);
					prontuario(iniciarAtendimentoAgendado.codPaciente);

				}

				if (iniciarAtendimentoAgendado.success === false) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: iniciarAtendimentoAgendado.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}

			}
		}).always(
			Swal.fire({
				title: 'Estamos buscando o prontuário do Paciente',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()
				}

			}))


	}

	function iniciarAtendimentoUrgenciaEmergenciaAgora() {







		$('#iniciarAtendimentoUrgenciaEmergenciaModal').modal('hide');
		$('#iniciarAtendimentoModal').modal('hide');

		$.ajax({
			url: '<?php echo base_url('atendimentos/addAtendimentoUrgenciaEmergenciaManual') ?>',
			type: 'post',
			data: {
				codPaciente: codPacienteTmp,
				codEspecialidade: 29, // 29 = CLÍNICA MÉDICA
				codLocalAtendimento: 0,
				codTipoAtendimento: 1,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(iniciarAtendimentoAmbulatorioAgora) {
				if (iniciarAtendimentoAmbulatorioAgora.success === true) {


					prontuario(codPacienteTmp);

					//$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						html: iniciarAtendimentoAmbulatorioAgora.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}


				if (iniciarAtendimentoAmbulatorioAgora.success === false) {

					//$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						html: iniciarAtendimentoAmbulatorioAgora.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}


				if (iniciarAtendimentoAmbulatorioAgora.success === 'info') {
					Swal.fire({
						position: 'bottom-end',
						icon: 'info',
						title: iniciarAtendimentoAmbulatorioAgora.messages,
						showConfirmButton: false,
						timer: 4000

					})
					prontuario(iniciarAtendimentoAmbulatorioAgora.codPaciente);
				}



			}
		}).always(
			Swal.fire({
				title: 'Estamos iniciando o atendimento',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))

	}

	function iniciarAtendimentoAmbulatorioAgora() {



		if (document.getElementById('codEspecialidadeAtendimento').value == null || document.getElementById('codEspecialidadeAtendimento').value == '' || document.getElementById('codEspecialidadeAtendimento').value == undefined) {
			Swal.fire({
				position: 'bottom-end',
				icon: 'error',
				title: 'Não é possível prosseguir sem a especialidade do atendimento. Defina-a!',
				showConfirmButton: false,
				timer: 4000
			})
			exit();
		}

		if (document.getElementById('codLocalAtendimentoAdd').value > 0) {

		} else {
			Swal.fire({
				position: 'bottom-end',
				icon: 'error',
				title: 'Não é possível prosseguir sem o local do atendimento. Defina-o!',
				showConfirmButton: false,
				timer: 4000
			})
			exit();
		}


		$('#iniciarAtendimentoAmbulatorioModal').modal('hide');
		$('#iniciarAtendimentoModal').modal('hide');

		$.ajax({
			url: '<?php echo base_url('atendimentos/addAtendimentoAmbulatorioManual') ?>',
			type: 'post',
			data: {
				codPaciente: codPacienteTmp,
				codEspecialidade: document.getElementById('codEspecialidadeAtendimento').value,
				codLocalAtendimento: document.getElementById('codLocalAtendimentoAdd').value,
				codTipoAtendimento: 2,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(iniciarAtendimentoAmbulatorioAgora) {
				if (iniciarAtendimentoAmbulatorioAgora.success === true) {


					prontuario(codPacienteTmp);

					//$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						html: iniciarAtendimentoAmbulatorioAgora.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}


				if (iniciarAtendimentoAmbulatorioAgora.success === false) {

					//$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);

					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						html: iniciarAtendimentoAmbulatorioAgora.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}


				if (iniciarAtendimentoAmbulatorioAgora.success === 'info') {
					Swal.fire({
						position: 'bottom-end',
						icon: 'info',
						title: iniciarAtendimentoAmbulatorioAgora.messages,
						showConfirmButton: false,
						timer: 4000

					})
					prontuario(iniciarAtendimentoAmbulatorioAgora.codPaciente);
				}



			}
		}).always(
			Swal.fire({
				title: 'Estamos iniciando o atendimento',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))

	}

	function iniciarAtendimentoAmbulatorio(codPaciente) {


		document.getElementById('dadosPaciente').innerHTML =

			'<div style="font-size:18px;font-weight: bold;" class="row  align-items-center h-100">' +
			'<div class="col-md-3">' +
			fotoPerfilPacienteTmp +
			'</div>' +
			'<div class="col-md-6">' +
			'<div class="row">' + nomePacienteTmp + ' (' + idadePacienteTmp + ')</div>' +
			'<div class="row">CPF: ' + cpfPacienteTmp + '</div>' +
			'</div>' +
			'</div>';



		$.ajax({
			url: '<?php echo base_url('especialidades/statusMinhasEspecialidades') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(statusMinhasEspecialidades) {

				if (statusMinhasEspecialidades.success === true) {


					if (statusMinhasEspecialidades.statusMinhasEspecialidades == 0) {
						Swal.fire({
							position: 'bottom-end',
							icon: 'warning',
							title: 'Apenas profissionais de saúde tem acesso a este recurso',
							showConfirmButton: false,
							timer: 4000
						})


					}



					if (statusMinhasEspecialidades.statusMinhasEspecialidades == 1) {

						$('#iniciarAtendimentoAmbulatorioModal').modal('show');



						if (statusMinhasEspecialidades.codEspecialidadeAtendimento == null || statusMinhasEspecialidades.codEspecialidadeAtendimento == 'undefined' || statusMinhasEspecialidades.codEspecialidadeAtendimento == '') {

							document.getElementById('definirEspecialidade').innerHTML = statusMinhasEspecialidades.selectEspecialidadeAtendimento;

						} else {

							document.getElementById('definirEspecialidade').innerHTML =
								'<input required type="hidden" id="codEspecialidadeAtendimento" name="codEspecialidadeAtendimento" value="' + statusMinhasEspecialidades.codEspecialidadeAtendimento + '">' +
								'<div  style="font-size:18px;font-weight: bold;">' +
								statusMinhasEspecialidades.nomeEspecialidadeAtendimento +
								'</div>';



						}



						if (statusMinhasEspecialidades.codLocalAtendimento !== 0) {

							document.getElementById('definirLocalAtendimento').innerHTML =
								'<div style="font-size:18px;font-weight: bold;" class="row">' +
								'<input required type="hidden" id="codLocalAtendimentoAdd" name="codLocalAtendimento" value="' + statusMinhasEspecialidades.codLocalAtendimento + '">' +
								'<div class="col-md-6">' +
								statusMinhasEspecialidades.nomeLocalAtendimento +
								'</div>' +
								'</div>';

						}
						if (statusMinhasEspecialidades.codLocalAtendimento == 0) {


							document.getElementById('definirLocalAtendimento').innerHTML =
								'<div class="row">' +
								'<div class="col-md-6">' +
								'<div class="form-group">' +
								'<label for="codDepartamentoAtendimentoAdd"> Departamento: <span class="text-danger">*</span> </label>' +
								'<select required id="codDepartamentoAtendimentoAdd" name="codDepartamento" class="custom-select" required>' +
								'</select>' +
								'</div>' +
								'</div>' +
								'<div class="col-md-6">' +
								'<div class="form-group">' +
								'<label for="codLocalAtendimento"> Local: <span class="text-danger">*</span> </label>' +
								'<select required id="codLocalAtendimentoAdd" name="codLocalAtendimento" class="custom-select" required>' +
								'</select>' +
								'</div>' +
								'</div>' +
								'</div>';



							$.ajax({
								url: '<?php echo base_url('departamentos/listaDropDown') ?>',
								type: 'post',
								dataType: 'json',
								data: {
									csrf_sandra: $("#csrf_sandraPrincipal").val(),
								},
								success: function(codDepartamentoAtendimentoAdd) {

									$("#codDepartamentoAtendimentoAdd").select2({
										data: codDepartamentoAtendimentoAdd,
									})

									$('#codDepartamentoAtendimentoAdd').val('<?php echo session()->codDepartamento ?>'); // Select the option with a value of '1'
									$('#codDepartamentoAtendimentoAdd').trigger('change');
									$(document).on('select2:open', () => {
										document.querySelector('.select2-search__field').focus();
									});



								}
							})


							$("#codDepartamentoAtendimentoAdd").on("change", function() {


								$('#codLocalAtendimentoAdd').html('').select2({
									data: [{
										id: null,
										text: ''
									}]
								});

								if ($(this).val() !== '') {
									codDepartamento = $(this).val();
								} else {
									codDepartamento = 0;
								}

								$.ajax({
									url: '<?php echo base_url('atendimentosLocais/listaDropDownAtivos') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										codDepartamento: codDepartamento,
										csrf_sandra: $("#csrf_sandraPrincipal").val(),
									},

									success: function(codLocalAtendimentoAdd) {

										$("#codLocalAtendimentoAdd").select2({
											data: codLocalAtendimentoAdd,
										})



									}
								})


							});




						}

					}



				}
			}
		})







	}


	function iniciarAtendimentoUrgenciaEmergencia(codPaciente) {


		document.getElementById('dadosPacienteUrgenciaEmergencia').innerHTML =

			'<div style="font-size:18px;font-weight: bold;" class="row  align-items-center h-100">' +
			'<div class="col-md-3">' +
			fotoPerfilPacienteTmp +
			'</div>' +
			'<div class="col-md-6">' +
			'<div class="row">' + nomePacienteTmp + ' (' + idadePacienteTmp + ')</div>' +
			'<div class="row">CPF: ' + cpfPacienteTmp + '</div>' +
			'</div>' +
			'</div>';



		$('#iniciarAtendimentoUrgenciaEmergenciaModal').modal('show');


		$("#queixaPrincipalUrgenciaEmergenciaTextarea").summernote('destroy');





		$('#queixaPrincipalUrgenciaEmergenciaTextarea').summernote({
			height: 200,
			maximumImageFileSize: 1024 * 1024, // 1Mb
			fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
			lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
			toolbar: [
				['style', ['style']],
				['fontname', ['fontname']],
				['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
				['fontsize', ['fontsize']],
				['height', ['height']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'hr']],
				['view', ['fullscreen', 'codeview', 'help']],
				['redo'],
				['undo'],
			],
		})




	}

	function iniciarAtendimento(codPaciente) {

		$('#iniciarAtendimentoModal').modal('show');

		/*
				statusMinhasEspecialidades = '<?php echo $statusMinhasEspecialidades ?>';

				if (statusMinhasEspecialidades == 0) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'warning',
						title: 'Apenas profissionais de saúde tem acesso a este recurso',
						showConfirmButton: false,
						timer: 4000
					})

				}


				if (statusMinhasEspecialidades == 1) {
					$('#iniciarAtendimentoModal').modal('show');

				}

				*/

	}


	function removeprescricoesKit(codPrescricaoKit) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('prescricoesKit/remove') ?>',
					type: 'post',
					data: {
						codPrescricaoKit: codPrescricaoKit,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableprescricoesKit').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function editPacienteForm(codPaciente) {




		$("#editPacienteForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#editPacienteModal').modal('show');



		fotoPerfilTmp = 0;
		// reset the form 
		$.ajax({
			url: '<?php echo base_url('pacientes/limpaOutrosContatosTmp') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(limpaContatos) {}
		})





		$.ajax({
			url: '<?php echo base_url('pacientes/getOne') ?>',
			type: 'post',
			data: {
				codPaciente: codPaciente,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(responseEdit) {

				if (responseEdit.acessoNegado === true) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'warning',
						html: responseEdit.messages,
						showConfirmButton: false,
						timer: 4000
					})
					exit();

				}
				if (responseEdit.codProntuario !== null) {
					prontuarioTitulo = responseEdit.codProntuario
				} else {
					prontuarioTitulo = "";
				}
				$("#editPacienteForm #codPacienteEdit").val(codPaciente);
				$("#editPacienteForm #codOrganizacaoEdit").val(responseEdit.codOrganizacao);
				$("#editPacienteForm #sexoEdit").val(responseEdit.sexo);
				$("#editPacienteForm #dataInicioEmpresaEdit").val(responseEdit.dataInicioEmpresa);
				$("#editPacienteForm #dataNascimentoEdit").val(responseEdit.dataNascimento);
				$("#editPacienteForm #validadeEdit").val(responseEdit.validade);
				$("#editPacienteForm #nomeCompletoEdit").val(responseEdit.nomeCompleto);
				$("#editPacienteForm #codBenEdit").val(responseEdit.codBen);
				$("#editPacienteForm #cpfEdit").val(responseEdit.cpf);
				$("#editPacienteForm #identidadeEdit").val(responseEdit.identidade);
				$("#editPacienteForm #nomePaiEdit").val(responseEdit.nomePai);
				$("#editPacienteForm #nomeMaeEdit").val(responseEdit.nomeMae);
				$("#editPacienteForm #emailPessoalEdit").val(responseEdit.emailPessoal);
				$("#editPacienteForm #celularEdit").val(responseEdit.celular);
				$("#editPacienteForm #enderecoEdit").val(responseEdit.endereco);
				$("#editPacienteForm #cepEdit").val(responseEdit.cep);
				$("#editPacienteForm #informacoesComplementaresEdit").val(responseEdit.informacoesComplementares);

				$("#editIncluiContatoForm #codPacienteOutrosContatosEdit").val(codPaciente);


				document.getElementById('fotoPerfilCadastroEdit').innerHTML =
					'<img alt="" width="160px" height="125px" src="arquivos/imagens/pacientes/' + responseEdit.fotoPerfil + "?" + new Date().getTime() + '"/>';





				//SELECTS
				autor = "";
				ultimaAlteracao = "";
				if (responseEdit.autorUltimaAtualizacao !== null) {
					autor = responseEdit.autorUltimaAtualizacao;
				}
				if (responseEdit.dataUltimaAtualizacao !== null) {
					ultimaAlteracao = responseEdit.dataUltimaAtualizacao;
				}
				document.getElementById('ultimaAuteracaoEdit').innerHTML =
					'<span>' + autor + ' em ' + ultimaAlteracao + '.</span>'


				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownForca') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(forcaEdit) {

						$("#forcaEdit").select2({
							data: forcaEdit,
						})

						$('#forcaEdit').val(responseEdit.codForca); // Select the option with a value of '1'
						$('#forcaEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})



				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownCargos') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(cargosEdit) {

						$("#codCargoEdit").select2({
							data: cargosEdit,
						})

						$('#codCargoEdit').val(responseEdit.codCargo); // Select the option with a value of '1'
						$('#codCargoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})



				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownOm') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(codOmEdit) {

						$("#codOmEdit").select2({
							data: codOmEdit,
						})

						$('#codOmEdit').val(responseEdit.codOm); // Select the option with a value of '1'
						$('#codOmEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})




				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownTipoBeneficiario') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(codTipoBeneficiarioEdit) {

						$("#codTipoBeneficiarioEdit").select2({
							data: codTipoBeneficiarioEdit,
						})

						$('#codTipoBeneficiarioEdit').val(responseEdit.codTipoBeneficiario); // Select the option with a value of '1'
						$('#codTipoBeneficiarioEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})



				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownStatusCadastroPaciente') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(codStatusCadastroPacienteEdit) {

						$("#codStatusCadastroPacienteEdit").select2({
							data: codStatusCadastroPacienteEdit,
						})

						$('#codStatusCadastroPacienteEdit').val(responseEdit.codStatusCadastroPaciente); // Select the option with a value of '1'
						$('#codStatusCadastroPacienteEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})



				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownTipoSanguineo') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(TipoSanguineoEdit) {

						$("#codTipoSanguineoEdit").select2({
							data: TipoSanguineoEdit,
						})

						$('#codTipoSanguineoEdit').val(responseEdit.codTipoSanguineo); // Select the option with a value of '1'
						$('#codTipoSanguineoEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})

				$.ajax({
					url: '<?php echo base_url('pacientes/listaDropDownRaca') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(racaEdit) {

						$("#codRacaEdit").select2({
							data: racaEdit,
						})

						$('#codRacaEdit').val(responseEdit.codRaca); // Select the option with a value of '1'
						$('#codRacaEdit').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})

			}
		})






		$('#data_outrosContatosEdit').DataTable({
			"bDestroy": true,
			"paging": false,
			"lengthChange": false,
			"searching": false,
			"ordering": false,
			"info": false,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url($controller . '/getOutrosContatos') ?>',
				"type": "POST",
				"dataType": "json",
				async: "false",
				data: {
					codPaciente: codPaciente,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				}
			}
		});


		//ADD text editor
		$('#informacoesComplementaresEdit').summernote({
			height: 150,
			maximumImageFileSize: 1024 * 1024, // 1Mb
			fontSizes: ['8', '9', '10', '11', '12', '14', '18', '20', '36', '72'],
			lineHeights: ['0.2', '0.3', '0.4', '0.5', '0.6', '0.8', '1.0', '1.2', '1.4', '1.5', '2.0', '3.0'],
			toolbar: [
				['style', ['style']],
				['fontname', ['fontname']],
				['font', ['color', 'strikethrough', 'superscript', 'subscript', 'bold', 'underline', 'clear']],
				['fontsize', ['fontsize']],
				['height', ['height']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'hr']],
				['view', ['fullscreen', 'codeview', 'help']],
				['redo'],
				['undo'],
			],

		})

		$('#informacoesComplementaresEdit').summernote('reset');

	}



	function mostraLogs() {

		swal.close();
		$('#logs-modal').modal('show');

		$('#data_logs').DataTable({
			"order": [
				[0, "desc"]
			],
			"bDestroy": true,
			"paging": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('pacientes/pegalogs') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});





	}



	function removeContatoTmp(codContato) {
		var form = $('#incluiContatoForm');
		$.ajax({
			url: '<?php echo base_url('pacientes/removeContatoTmp') ?>',
			type: 'post',
			//data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			data: {
				codContato: codContato,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(incluirContatosAdd) {

				if (incluirContatosAdd.success === true) {

					$('#data_outrosContatosAdd').DataTable().ajax.reload(null, false).draw(false);
				}
			}
		})
	}



	function removeContato(codOutroContato) {
		Swal.fire({
			title: 'Você tem certeza que deseja este contato?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {


				$.ajax({
					url: '<?php echo base_url('pacientes/removeContato') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						codOutroContato: codOutroContato
					},
					success: function(incluirContatosAdd) {

						if (incluirContatosAdd.success === true) {

							$('#data_outrosContatosEdit').DataTable().ajax.reload(null, false).draw(false);
						}
					}
				})




			}
		})
	}




	function incluiContatoEdit() {



		var form = $('#editIncluiContatoForm');
		$.ajax({
			url: '<?php echo base_url('pacientes/incluirContatoEdit') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(incluirContatosEdit) {


				if (incluirContatosEdit.success === true) {


					$('#editOutrosContatosModal').modal('hide');

					$('#data_outrosContatosEdit').DataTable().ajax.reload(null, false).draw(false);

				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						html: incluirContatosEdit.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}
			}
		})
	}


	function incluiContatoTmp() {




		var form = $('#incluiContatoForm');
		$.ajax({
			url: '<?php echo base_url('pacientes/incluirContatoTmp') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(incluirContatosAdd) {

				if (incluirContatosAdd.success === true) {

					$('#addOutrosContatosModal').modal('hide');
					$('#data_outrosContatosAdd').DataTable().ajax.reload(null, false).draw(false);

				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						html: incluirContatosAdd.messages,
						showConfirmButton: false,
						timer: 4000
					})
				}
			}
		})
	}


	function incluiContato() {



		var form = $('#incluiContatoForm');
		$.ajax({
			url: '<?php echo base_url('pacientes/incluirContato') ?>',
			type: 'post',
			data: form.serialize(), // /converting the form data into array and sending it to server
			dataType: 'json',
			success: function(incluirContatosAdd) {

				if (incluirContatosAdd.success === true) {

					alert(incluirContatosAdd.messages);
					//$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);

				} else {
					alert(incluirContatosAdd.messages);

				}
			}
		})
	}



	function saveVCARD() {




		$.ajax({
			url: '<?php echo base_url('/pacientes/gerarVCARD') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(response) {

				if (response.success === true) {

					$('#modalPacientesVCARD').modal('show');

					document.getElementById("listaVCARD").innerHTML = response.contatos;




					/*
					
										var pom = document.createElement('a');
					pom.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(response.contatos));
					pom.setAttribute('download', "test.vcf");

					if (document.createEvent) {
						var event = document.createEvent('MouseEvents');
						event.initEvent('click', true, true);
						pom.dispatchEvent(event);
					} else {
						pom.click();
					}


					*/


				}

				if (response.success === false) {
					alert('nenhum contato');
				}


			}
		})





	}




	function removeatendimentoDiagnostico(codAtendimentoDiagnostico) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentoDiagnostico/remove') ?>',
					type: 'post',
					data: {
						codAtendimentoDiagnostico: codAtendimentoDiagnostico,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentoDiagnostico').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}


	function removeatendimentosEvolucao(codAtendimentoEvolucao) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosEvolucoes/remove') ?>',
					type: 'post',
					data: {
						codAtendimentoEvolucao: codAtendimentoEvolucao,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosEvolucoes').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}

	function remove(codPaciente) {


		Swal.fire({
			position: 'bottom-end',
			icon: 'warning',
			title: 'Funcionalidade desativada',
			html: 'Não é possível remover pacientes do sistema.',
			showConfirmButton: false,
			timer: 4000
		})



		/*
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url($controller . '/remove') ?>',
					type: 'post',
					data: {
						codPaciente: codPaciente,
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							Swal.fire({
								position: 'bottom-end',
								icon: 'success',
								title: response.messages,
								showConfirmButton: false,
								timer: 3000
							}).then(function() {
								$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							Swal.fire({
								position: 'bottom-end',
								icon: 'error',
								title: response.messages,
								showConfirmButton: false,
								timer: 1500
							})


						}
					}
				});
			}
		})
		*/
	}

	function removepacientesMedicamentosContinuo(codPacienteMedicamento) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após a confirmação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('pacientesMedicamentosContinuo/remove') ?>',
					type: 'post',
					data: {
						codPacienteMedicamento: codPacienteMedicamento,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tablepacientesMedicamentosContinuo').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}




	function removeatendimentosConduta(codAtendimentoConduta) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			text: "Você não poderá reverter após ação",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('atendimentosCondutas/remove') ?>',
					type: 'post',
					data: {
						codAtendimentoConduta: codAtendimentoConduta,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'success',
								title: response.messages
							}).then(function() {
								$('#data_tableatendimentosCondutas').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							var Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 2000
							});
							Toast.fire({
								icon: 'error',
								title: response.messages
							})


						}
					}
				});
			}
		})
	}

	function confirmacaoDesativacao(codPaciente, nomeExibicao) {
		$("#confirmacaoDesativacaoForm")[0].reset();
		$('#confirmacaoDesativacaoModal').modal('show');
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');

		$("#confirmacaoDesativacaoForm #codPacienteConfirmacaoDesativacao").val(codPaciente);


		document.getElementById('nomeExibicaoConfirmacaoDesativacao').innerHTML = '<span>"' + nomeExibicao + '"</span>';



		$.ajax({
			url: '<?php echo base_url('pacientes/listaDropDownMotivosInativacaoPaciente') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(motivosInativacaoPaciente) {

				$("#codMotivoInativo").select2({
					data: motivosInativacaoPaciente,
				})

				$('#codMotivoInativo').val(null); // Select the option with a value of '1'
				$('#codMotivoInativo').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


	}


	function desativarPacienteAgora() {
		$('#confirmacaoDesativacaoModal').modal('hide');
		codPaciente = $("#confirmacaoDesativacaoForm #codPacienteConfirmacaoDesativacao").val();
		codMotivoInativo = $("#confirmacaoDesativacaoForm #codMotivoInativo").val();


		$.ajax({
			url: '<?php echo base_url('/pacientes/desativarpaciente') ?>',
			type: 'post',
			data: {
				codPaciente: codPaciente,
				codMotivoInativo: codMotivoInativo,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {

				if (response.success === true) {
					Swal.fire({
						position: 'bottom-end',
						icon: 'success',
						title: response.messages,
						showConfirmButton: false,
						timer: 3000
					}).then(function() {
						$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);
					})
				} else {
					Swal.fire({
						position: 'bottom-end',
						icon: 'error',
						title: response.messages,
						showConfirmButton: false,
						timer: 3000
					})


				}
			}
		}).always(
			Swal.fire({
				title: 'Estamos processando sua requisição',
				html: 'Aguarde....',
				timerProgressBar: true,
				didOpen: () => {
					Swal.showLoading()


				}

			}))

	}

	function reativarPaciente(codPaciente) {
		Swal.fire({
			title: 'Você deseja reativar esta paciente do sistema?',
			text: "Ao reativar está paciente no sistema ela voltará a ter os mesmo acessos concedidos previamente.",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {


			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('pacientes/reativarpaciente') ?>',
					type: 'post',
					data: {
						codPaciente: codPaciente,
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					dataType: 'json',
					success: function(response) {

						if (response.success === true) {
							Swal.fire({
								position: 'bottom-end',
								icon: 'success',
								title: response.messages,
								showConfirmButton: false,
								timer: 1500
							}).then(function() {
								$('#data_tablepaciente').DataTable().ajax.reload(null, false).draw(false);
							})
						} else {
							Swal.fire({
								position: 'bottom-end',
								icon: 'error',
								title: response.messages,
								showConfirmButton: false,
								timer: 1500
							})


						}
					}
				});
			}
		})
	}
</script>