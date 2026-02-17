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
?>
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

<!-- Main content -->
<section class="content">
	<div class="row">
		<div class="col-12">
			<div class="card">
				<div class="card-header">
					<div class="row">
						<div class="col-md-8 mt-2">
							<h3 style="font-size:30px;font-weight: bold;" class="card-title">Artigos</h3>
						</div>
						<div class="col-md-2 mt-2">
							<button onclick="addartigos()" class="btn btn-primary">Novo Artigo</button>
						</div>
					</div>
				</div>
				<!-- /.card-header -->
				<div class="card-body">
					<table id="data_tableartigos" class="table table-striped table-hover table-sm">
						<thead>
							<tr>
								<th>Código</th>
								<th>Título</th>
								<th>Tipo Método</th>
								<th>Tipo Pesquisa</th>
								<th>Produtos</th>
								<th>Ano</th>
								<th></th>
							</tr>
						</thead>
					</table>
				</div>
				<!-- /.card-body -->
			</div>
			<!-- /.card -->
		</div>
		<!-- /.col -->
	</div>
	<!-- /.row -->
</section>
<!-- Add modal content -->
<div id="artigosAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Artigos</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="artigosAddForm" method="POST" enctype="multipart/form-data" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>artigosAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="Código" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="titulo"> Título: </label>
								<input type="text" id="titulo" name="titulo" class="form-control" placeholder="Título" maxlength="300">
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="bibtex"> Bibtex: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="bibtex" name="bibtex" class="form-control" placeholder="bibtex" required></textarea>
							</div>
						</div>
					</div>


					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<label for="identificador"> Identificador: </label>
								<input required type="text" id="identificador" name="identificador" class="form-control" placeholder="identificador" maxlength="50">
							</div>
						</div>
					</div>


					<div class="row">
						<div class="col-md-3">
							<div class="form-group">
								<label for="file"> Arquivo: </label>
								<input type="file" id="file" name="file" class="form-control">
							</div>
						</div>
					</div>
					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="artigosAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!-- Add modal content -->

<div id="artigosEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="artigosEditModalLabel">Atualizar Artigos</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="col-12 col-sm-12">
					<div class="card card-primary card-tabs">
						<div class="card-header p-0 pt-1">
							<ul class="nav nav-tabs" id="abas-artigos-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="abas-artigos-geral-tab" data-toggle="pill" href="#abas-artigos-geral" role="tab" aria-controls="abas-artigos-geral" aria-selected="true">Geral</a>
								</li>
								<li class="nav-item">
									<a onclick="salvarAbaGeral()" class="nav-link" id="abas-artigos-coletas-tab" data-toggle="pill" href="#abas-artigos-coletas" role="tab" aria-controls="abas-artigos-coletas" aria-selected="false">Colatas <span style="margin-left: 10px;" id="qtdEmColetas" class="right badge badge-warning"></span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="abas-artigos-desafios-tab" data-toggle="pill" href="#abas-artigos-desafios" role="tab" aria-controls="abas-artigos-desafios" aria-selected="false">Desafios <span style="margin-left: 10px;" id="qtdEmDesafios" class="right badge badge-warning"></span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="abas-artigos-abordagem-tab" data-toggle="pill" href="#abas-artigos-abordagem" role="tab" aria-controls="abas-artigos-abordagem" aria-selected="false">Abordagem <span style="margin-left: 10px;" id="qtdEmAbordagem" class="right badge badge-warning"></span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="abas-artigos-produto-tab" data-toggle="pill" href="#abas-artigos-produto" role="tab" aria-controls="abas-artigos-produto" aria-selected="false">Produto <span style="margin-left: 10px;" id="qtdEmProduto" class="right badge badge-warning"></span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="abas-artigos-qualidade-tab" data-toggle="pill" href="#abas-artigos-qualidade" role="tab" aria-controls="abas-artigos-qualidade" aria-selected="false">Qualidade</a>
								</li>
							</ul>
						</div>
						<div class="card-body">
							<div class="tab-content" id="abas-artigos-tabContent">
								<div class="tab-pane fade show active" id="abas-artigos-geral" role="tabpanel" aria-labelledby="abas-artigos-geral-tab">


									<form id="artigosEditForm" method="POST" enctype="multipart/form-data" class="pl-3 pr-3">
										<input type="hidden" id="<?php echo csrf_token() ?>artigosEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

										<div class="row">
											<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="Código" maxlength="11" required>
										</div>
										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label for="titulo"> Título: </label>
													<input type="text" id="titulo" name="titulo" class="form-control" placeholder="Título" maxlength="300">
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="codTipoEstudo">Método Principal: <span class="text-danger">*</span> </label>
													<select id="codTipoEstudo" name="codTipoEstudo" class="custom-select" required>
														<option></option>
													</select>
												</div>
											</div>
											
											<div class="col-md-3">
												<div class="form-group">
													<label for="codTipoEstudo">Método Secundário: <span class="text-danger">*</span> </label>
													<select id="codTipoEstudoSecundario" name="codTipoEstudoSecundario" class="custom-select">
														<option></option>
													</select>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="codTipoPesquisa"> Tipo Pesquisa: <span class="text-danger">*</span> </label>
													<select id="codTipoPesquisa" name="codTipoPesquisa" class="custom-select" required>
														<option></option>
													</select>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="codBase"> Base: <span class="text-danger">*</span> </label>
													<select id="codBase" name="codBase" class="custom-select">
														<option></option>
													</select>
												</div>
											</div>

											<div class="col-md-2">
												<div class="form-group">
													<label for="titulo"> Ano: </label>
													<input required type="text" id="ano" name="ano" class="form-control" placeholder="ano" maxlength="4">
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="codTipoAnalise">Método Analise: <span class="text-danger">*</span> </label>
													<select id="codTipoAnalise" name="codTipoAnalise" class="custom-select">
														<option></option>
													</select>
												</div>
											</div>

											<div class="col-md-3">
												<div class="form-group">
													<label for="codPais">País: <span class="text-danger">*</span> </label>
													<select id="codPais" name="codPais" class="custom-select">
														<option></option>
													</select>
												</div>
											</div>
										</div>


										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label for="bibtex"> Bibtex: <span class="text-danger">*</span> </label>
													<textarea cols="40" rows="5" id="bibtex" name="bibtex" class="form-control" placeholder="bibtex" required></textarea>
												</div>
											</div>
										</div>


										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="identificador"> Identificador: </label>
													<input required type="text" id="identificador" name="identificador" class="form-control" placeholder="identificador" maxlength="50">
												</div>
											</div>
										</div>


										<div class="row">
											<div class="col-md-12">
												<div class="form-group">
													<label for="resumo"> Resumo: <span class="text-danger">*</span> </label>
													<textarea cols="40" rows="10" id="resumo" name="resumo" class="form-control" placeholder="resumo"></textarea>
												</div>
											</div>
										</div>

										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="file"> Arquivo: </label>
													<input type="file" id="file" name="file" class="form-control">
												</div>
											</div>
										</div>

										<div id="statusArquivoArtigo" class="row">
										</div>

										<div class="form-group text-center">
											<div class="btn-group">
												<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="artigosAddForm-btn">Salvar</button>
												<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
											</div>
										</div>
									</form>

								</div>


								<div class="tab-pane fade" id="abas-artigos-coletas" role="tabpanel" aria-labelledby="abas-artigos-coletas-tab">

									<div style="margin-top:15px;margin-bottom:15px" class="row">
										<div class="col-md-2">
											<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addartigoColetas()" title="Adicionar">Adicionar</button>
										</div>
									</div>

									<div class="row">

										<div class="col-md-12">
											<table id="data_tableartigosColetas" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Seq</th>
														<th>Coleta</th>
														<th>Afirmação</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>


								</div>
								<div class="tab-pane fade" id="abas-artigos-desafios" role="tabpanel" aria-labelledby="abas-artigos-desafios-tab">



									<div style="margin-top:15px;margin-bottom:15px" class="row">
										<div class="col-md-2">
											<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addartigosDesafios()" title="Adicionar">Adicionar</button>
										</div>
									</div>

									<div class="row">
										<div class="col-md-12">
											<table id="data_tableartigosDesafios" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Seq</th>
														<th>Descrição</th>
														<th>Grupo Desafio</th>
														<th></th>
													</tr>
												</thead>
											</table>

										</div>
									</div>
								</div>

								<div class="tab-pane fade" id="abas-artigos-abordagem" role="tabpanel" aria-labelledby="abas-artigos-abordagem-tab">

									<div class="row">
										<div class="col-md-2">
											<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addabordagemArtigo()" title="Adicionar">Adicionar Abordagem</button>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<table id="data_tableabordagemArtigo" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Seq</th>
														<th>Abordagem</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>
								</div>

								<div class="tab-pane fade" id="abas-artigos-produto" role="tabpanel" aria-labelledby="abas-artigos-produto-tab">

									<div class="row">
										<div class="col-md-2">
											<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addProdutoArtigo()" title="Adicionar">Adicionar Produto</button>

										</div>
									</div>

									<div style="margin-top:20px" class="row">
										<div class="col-md-12">
											<table id="data_tableprodutoArtigo" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Seq</th>
														<th>Produto</th>
														<th></th>
													</tr>
												</thead>
											</table>
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="abas-artigos-qualidade" role="tabpanel" aria-labelledby="abas-artigos-qualidade-tab">

									<div class="row">
										<div class="col-md-12">
											<table id="data_tableartigosQualidade" class="table table-striped table-hover table-sm">
												<thead>
													<tr>
														<th>Seq</th>
														<th>Descrição</th>
														<th>Resposta</th>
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
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="artigosDesafiosAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Desafios dos Artigo</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="artigosDesafiosAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>artigosDesafiosAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigoDesafio" name="codArtigoDesafio" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" required>
						<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" required>

					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="descricao"> Descrição do desafio: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="descricao" name="descricao" class="form-control" placeholder="Descricao" required></textarea>
							</div>
						</div>

						<div class="col-md-12">
							<div class="form-group">
								<label for="citacao">Citação: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="citacao" name="citacao" class="form-control" placeholder="Citação" required></textarea>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="solucaoProposta">Solução: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="solucaoProposta" name="solucaoProposta" class="form-control" placeholder="Solução Proposta"></textarea>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codDesafio"> Grupo Desafio: <span class="text-danger">*</span> </label>
								<select id="codDesafio" name="codDesafio" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="codFator"> Fator (Causa): </label>
								<select id="codFator" name="codFator" class="custom-select">
									<option></option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="artigosDesafiosAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<div id="artigoColetasAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Coletas</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="artigoColetasAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>artigoColetasAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" required>

					</div>


					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codTipoColeta"> Coleta: <span class="text-danger">*</span> </label>
								<select id="codTipoColeta" name="codTipoColeta" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="citacao">Citação: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="citacao" name="citacao" class="form-control" placeholder="Citação" required></textarea>
							</div>
						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>


<!-- Add modal content -->
<div id="artigosDesafiosEditModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Atualizar Desafios dos Artigo</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="artigosDesafiosEditForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>artigosDesafiosEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigoDesafio" name="codArtigoDesafio" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label for="descricao"> Descrição do desafio: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="descricao" name="descricao" class="form-control" placeholder="Descricao" required></textarea>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="citacao">Citação: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="citacao" name="citacao" class="form-control" placeholder="Citação" required></textarea>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group">
								<label for="solucaoProposta">Solução: <span class="text-danger">*</span> </label>
								<textarea cols="40" rows="5" id="solucaoProposta" name="solucaoProposta" class="form-control" placeholder="Solução Proposta"></textarea>
							</div>
						</div>
					</div>


					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codDesafio"> Grupo Desafio: <span class="text-danger">*</span> </label>
								<select id="codDesafio" name="codDesafio" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>

					</div>

					<div style="margin-top:20px" class="row">
						<div class="col-md-6">

							<div class="col-md-4">
								<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addfatorDesafio()" title="Adicionar">Adicionar Fator</button>
							</div>
							<table id="data_tablefatorDesafio" class="table table-striped table-hover table-sm">
								<thead>
									<tr>
										<th>Seq</th>
										<th>Fator</th>
										<th></th>
									</tr>
								</thead>
							</table>
						</div>

					</div>



					<div style="margin-top:20px" class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Salvar" id="artigosDesafiosEditForm-btn">Salvar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>

			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="fatorDesafioAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Fator Desafio</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="fatorDesafioAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>fatorDesafioAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigoDesafio" name="codArtigoDesafio" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" number="true" required>

					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codFator"> Fator: <span class="text-danger">*</span> </label>
								<select id="codFator" name="codFator" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="fatorDesafioAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>

<div id="produtoArtigoAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Fator Desafio</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="produtoArtigoAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>produtoArtigoAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="codArtigo" maxlength="11" number="true" required>

					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codProduto"> Produto: <span class="text-danger">*</span> </label>
								<select id="codProduto" name="codProduto" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="produtoArtigoAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>

<div id="abordagemArtigoAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Abordagem Desafio</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="abordagemArtigoAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>abordagemArtigoAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">
					<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" number="true" required>

					<div class="row">
						<input type="hidden" id="codAbordagensdesafios" name="codAbordagensdesafios" class="form-control" placeholder="Seq" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="codAbordagem">Abordagem: <span class="text-danger">*</span> </label>
								<select id="codAbordagem" name="codAbordagem" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
					</div>

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="abordagemArtigoAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>

<?php
echo view('tema/rodape');
?>

<script src="<?php echo base_url() ?>/assets/adminlte/plugins/summernote/summernote-bs4.min.js"></script>


<script>
	var qtdEmDesafios = 0;
	var qtdEmColetas = 0;
	var qtdEmAbordagem = 0;
	var qtdEmProduto = 0;
	$(document).on('show.bs.modal', '.modal', function() {
		var zIndex = 1040 + (10 * $('.modal:visible').length);
		$(this).css('z-index', zIndex);
		setTimeout(function() {
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});

	$(function() {
		$('#data_tableartigos').DataTable({
			"paging": true,
			"deferRender": true,
			"lengthChange": false,
			"searching": true,
			"ordering": true,
			"pageLength": 50,
			"info": true,
			"autoWidth": false,
			"responsive": true,
			"ajax": {
				"url": '<?php echo base_url('artigos/getAll') ?>',
				"type": "POST",
				"dataType": "json",
				async: "true",
				data: {
					csrf_sandra: $("#csrf_sandraPrincipal").val(),
				},
			}
		});
	});

	function salvarAbaGeral() {
		$('#artigosEditForm').submit();
	}


	function addartigosDesafios() {
		// reset the form 
		$("#artigosDesafiosAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#artigosDesafiosAddModal').modal('show');
		// submit the add from 

		;
		$("#artigosDesafiosAddForm #codArtigo").val($('#artigosEditForm #codArtigo').val());

		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownGrupoDesafios') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaDesafio) {

				$("#artigosDesafiosAddForm #codDesafio").select2({
					data: listaDesafio,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarDesafio()'>+ Novo Desafio</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#artigosDesafiosAddForm #codDesafio').val(null);
				$('#artigosDesafiosAddForm #codDesafio').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownFatores') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaFatores) {

				$("#artigosDesafiosAddForm #codFator").select2({
					data: listaFatores,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarFator()'>+ Novo Fator</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#artigosDesafiosAddForm #codFator').val(null);
				$('#artigosDesafiosAddForm #codFator').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownProdutos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaProdutos) {

				$("#artigosDesafiosAddForm #codProduto").select2({
					data: listaProdutos,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarProduto()'>+ Novo Produto</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#artigosDesafiosAddForm #codProduto').val(null);
				$('#artigosDesafiosAddForm #codProduto').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})


		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownAbordagens') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaAbordagens) {

				$("#artigosDesafiosAddForm #codAbordagem").select2({
					data: listaAbordagens,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarAbordagem()'>+ Nova Abordagem</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#artigosDesafiosAddForm #codAbordagem').val(null);
				$('#artigosDesafiosAddForm #codAbordagem').trigger('change');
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

				var form = $('#artigosDesafiosAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('artigosDesafios/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#artigosDesafiosAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#artigosDesafiosAddModal').modal('hide');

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
								$('#data_tableartigosDesafios').DataTable().ajax.reload(null, false).draw(false);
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
						$('#artigosDesafiosAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#artigosDesafiosAddForm').validate();
	}

	function addartigoColetas() {
		// reset the form 
		$("#artigoColetasAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#artigoColetasAddModal').modal('show');
		// submit the add from 


		$("#artigoColetasAddForm #codArtigo").val($('#artigosEditForm #codArtigo').val());

		$.ajax({
			url: '<?php echo base_url('artigos/listaDropDownTiposColeta') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(lista) {

				$("#artigoColetasAddForm #codTipoColeta").select2({
					data: lista,
				})

				$('#artigoColetasAddForm #codTipoColeta').val(null);
				$('#artigoColetasAddForm #codTipoColeta').trigger('change');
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

				var form = $('#artigoColetasAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('artigos/addTipoColeta') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#artigosDesafiosAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#artigoColetasAddModal').modal('hide');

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
								$('#data_tableartigosColetas').DataTable().ajax.reload(null, false).draw(false);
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
					}
				});

				return false;
			}
		});
		$('#artigoColetasAddForm').validate();
	}


	function adicionarDesafio() {

		Swal.fire({
			title: 'Informe o novo desafio',
			input: 'text',
			icon: 'info',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar',
			inputValidator: (value) => {
				if (!value) {
					return 'É necessário informar o Desafio'

				} else {



					$.ajax({
						url: '<?php echo base_url('artigosDesafios/novoDesafio') ?>',
						type: 'post',
						data: {
							desafio: value,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						dataType: 'json',
						success: function(result) {
							if (result.success === true) {



								if ($('#artigosDesafiosAddModal').is(':visible')) {

									$("#artigosDesafiosAddForm #codDesafio").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownGrupoDesafios') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaDesafio) {


											$("#artigosDesafiosAddForm #codDesafio").select2({
												data: listaDesafio,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
												class="btn btn-xs btn-primary" 
												onClick='adicionarDesafio()'>+ Adicionar Desafio</button>
												`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#artigosDesafiosAddForm #codDesafio').val(result.codDesafio);
											$('#artigosDesafiosAddForm #codDesafio').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}



								if ($('#artigosDesafiosEditModal').is(':visible')) {

									$("#artigosDesafiosEditForm #codDesafio").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownGrupoDesafios') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaDesafio) {


											$("#artigosDesafiosEditForm #codDesafio").select2({
												data: listaDesafio,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
												class="btn btn-xs btn-primary" 
												onClick='adicionarDesafio()'>+ Adicionar Desafio</button>
												`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#artigosDesafiosEditForm #codDesafio').val(result.codDesafio);
											$('#artigosDesafiosEditForm #codDesafio').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}


							} else {

							}
						}
					})


				}


			}

		})


	}

	function adicionarFator() {

		Swal.fire({
			title: 'Informe o novo Fator',
			input: 'text',
			icon: 'info',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar',
			inputValidator: (value) => {
				if (!value) {
					return 'É necessário informar o Fator'

				} else {



					$.ajax({
						url: '<?php echo base_url('artigosDesafios/novoFator') ?>',
						type: 'post',
						data: {
							fator: value,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						dataType: 'json',
						success: function(result) {
							if (result.success === true) {



								if ($('#artigosDesafiosAddModal').is(':visible')) {

									$("#artigosDesafiosAddForm #codFator").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownFatores') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaFatores) {


											$("#artigosDesafiosAddForm #codFator").select2({
												data: listaFatores,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
												class="btn btn-xs btn-primary" 
												onClick='adicionarFator()'>+ Adicionar Fator</button>
												`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#artigosDesafiosAddForm #codFator').val(result.codFator);
											$('#artigosDesafiosAddForm #codFator').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}



								if ($('#fatorDesafioAddModal').is(':visible')) {

									$("#fatorDesafioAddForm #codFator").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownFatores') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaFatores) {


											$("#fatorDesafioAddForm #codFator").select2({
												data: listaFatores,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
											class="btn btn-xs btn-primary" 
											onClick='adicionarFator()'>+ Adicionar Fator</button>
											`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#fatorDesafioAddForm #codFator').val(result.codFator);
											$('#fatorDesafioAddForm #codFator').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}


							} else {

							}
						}
					})


				}


			}

		})


	}


	function adicionarProduto() {

		Swal.fire({
			title: 'Informe o novo Produto',
			input: 'text',
			icon: 'info',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar',
			inputValidator: (value) => {
				if (!value) {
					return 'É necessário informar o Produto'

				} else {



					$.ajax({
						url: '<?php echo base_url('artigosDesafios/novoProduto') ?>',
						type: 'post',
						data: {
							produto: value,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						dataType: 'json',
						success: function(result) {
							if (result.success === true) {



								if ($('#artigosDesafiosAddModal').is(':visible')) {

									$("#artigosDesafiosAddForm #codProduto").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownProdutos') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaProdutos) {


											$("#artigosDesafiosAddForm #codProduto").select2({
												data: listaProdutos,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
												class="btn btn-xs btn-primary" 
												onClick='adicionarProduto()'>+ Adicionar Produto</button>
												`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#artigosDesafiosAddForm #codProduto').val(result.codProduto);
											$('#artigosDesafiosAddForm #codProduto').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}



								if ($('#produtoArtigoAddModal').is(':visible')) {

									$("#produtoArtigoAddForm #codProduto").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownProdutos') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(ListaProdutos) {


											$("#produtoArtigoAddForm #codProduto").select2({
												data: ListaProdutos,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
											class="btn btn-xs btn-primary" 
											onClick='adicionarProduto()'>+ Adicionar Produto</button>
											`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#produtoArtigoAddForm #codProduto').val(result.codProduto);
											$('#produtoArtigoAddForm #codProduto').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}


							} else {

							}
						}
					})


				}


			}

		})


	}

	function adicionarAbordagem() {

		Swal.fire({
			title: 'Informe o novo Abordagem',
			input: 'text',
			icon: 'info',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar',
			inputValidator: (value) => {
				if (!value) {
					return 'É necessário informar o Abordagem'

				} else {



					$.ajax({
						url: '<?php echo base_url('artigosDesafios/novaAbordagem') ?>',
						type: 'post',
						data: {
							abordagem: value,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
						dataType: 'json',
						success: function(result) {
							if (result.success === true) {



								if ($('#artigosDesafiosAddModal').is(':visible')) {

									$("#artigosDesafiosAddForm #codAbordagem").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownAbordagens') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaAbordagem) {


											$("#artigosDesafiosAddForm #codAbordagem").select2({
												data: listaAbordagem,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
												class="btn btn-xs btn-primary" 
												onClick='adicionarAbordagem()'>+ Adicionar Abordagem</button>
												`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#artigosDesafiosAddForm #codAbordagem').val(result.codAbordagem);
											$('#artigosDesafiosAddForm #codAbordagem').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}



								if ($('#abordagemArtigoAddModal').is(':visible')) {

									$("#abordagemArtigoAddForm #codAbordagem").html('').select2({
										data: [{
											id: null,
											text: ''
										}]
									});
									$.ajax({
										url: '<?php echo base_url('artigosDesafios/listaDropDownAbordagens') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											csrf_sandra: $("#csrf_sandraPrincipal").val(),
										},
										success: function(listaAbordagem) {


											$("#abordagemArtigoAddForm #codAbordagem").select2({
												data: listaAbordagem,
												allowClear: true,
												language: {
													noResults: function() {
														return `<button style="width: 100%" type="button"
											class="btn btn-xs btn-primary" 
											onClick='adicionarAbordagem()'>+ Adicionar Abordagem</button>
											`;
													}
												},

												escapeMarkup: function(markup) {
													return markup;
												}
											})

											$('#abordagemArtigoAddForm #codAbordagem').val(result.codAbordagem);
											$('#abordagemArtigoAddForm #codAbordagem').trigger('change');
											$(document).on('select2:open', () => {
												document.querySelector('.select2-search__field').focus();
											});

										}
									})
								}


							} else {

							}
						}
					})


				}


			}

		})


	}


	function editartigosDesafios(codArtigoDesafio) {
		$.ajax({
			url: '<?php echo base_url('artigosDesafios/getOne') ?>',
			type: 'post',
			data: {
				codArtigoDesafio: codArtigoDesafio,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {
				// reset the form 
				$("#artigosDesafiosEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#artigosDesafiosEditModal').modal('show');

				$("#artigosDesafiosEditForm #codArtigoDesafio").val(response.codArtigoDesafio);
				$("#artigosDesafiosEditForm #descricao").val(response.descricao);
				$("#artigosDesafiosEditForm #citacao").val(response.citacao);
				$("#artigosDesafiosEditForm #solucaoProposta").val(response.solucaoProposta);

				$('#data_tablefatorDesafio').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": false,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('fatorDesafio/getAll') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigoDesafio: codArtigoDesafio,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});


				$.ajax({
					url: '<?php echo base_url('artigosDesafios/listaDropDownGrupoDesafios') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(listaDesafio) {

						$("#artigosDesafiosEditForm #codDesafio").select2({
							data: listaDesafio,
							allowClear: true,
							language: {
								noResults: function() {
									return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarDesafio()'>+ Adicionar Pessoa</button>
						`;
								}
							},
							escapeMarkup: function(markup) {
								return markup;
							}
						})

						$('#artigosDesafiosEditForm #codDesafio').val(response.codDesafio);
						$('#artigosDesafiosEditForm #codDesafio').trigger('change');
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
						var form = $('#artigosDesafiosEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('artigosDesafios/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								//$('#artigosDesafiosEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									//$('#artigosDesafiosEditModal').modal('hide');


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
										$('#data_tableartigosDesafios').DataTable().ajax.reload(null, false).draw(false);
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
								$('#artigosDesafiosEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#artigosDesafiosEditForm').validate();

			}
		});
	}

	function addartigos() {
		// reset the form 
		$("#artigosAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#artigosAddModal').modal('show');




		$.ajax({
			url: '<?php echo base_url('artigos/listaDropDownTipoEstudos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(lista) {

				$("#artigosAddForm #codTipoEstudo").select2({
					data: lista,
				})

				$('#artigosAddForm #codTipoEstudo').val(null);
				$('#artigosAddForm #codTipoEstudo').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})



		$.ajax({
			url: '<?php echo base_url('artigos/listaDropDownTipoPesquisas') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(lista) {

				$("#artigosAddForm #codTipoPesquisa").select2({
					data: lista,
				})

				$('#artigosAddForm #codTipoPesquisa').val(null);
				$('#artigosAddForm #codTipoPesquisa').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('artigos/listaDropDownBases') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(lista) {

				$("#artigosAddForm #codBase").select2({
					data: lista,
				})

				$('#artigosAddForm #codBase').val(null);
				$('#artigosAddForm #codBase').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})

		$.ajax({
			url: '<?php echo base_url('artigos/listaDropDownAnalise') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(lista) {

				$("#artigosAddForm #codTipoAnalise").select2({
					data: lista,
				})

				$('#artigosAddForm #codTipoAnalise').val(null);
				$('#artigosAddForm #codTipoAnalise').trigger('change');
				$(document).on('select2:open', () => {
					document.querySelector('.select2-search__field').focus();
				});

			}
		})



		$('#artigosAddForm #resumo').summernote({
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

				var form = $('#artigosAddForm');
				// remove the text-danger
				$(".text-danger").remove();






				$.ajax({
					url: '<?php echo base_url('artigos/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#artigosAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {

							if ($('#artigosAddForm #file').get(0).files.length !== 0) {

								var formData = new FormData();
								formData.append('file', $('#artigosAddForm #file')[0].files[0]);
								formData.append('identificador', $("#artigosAddForm #identificador").val());
								formData.append('codArtigo', response.codArtigo);
								$.ajax({
									url: '<?php echo base_url('artigos/envia_artigo') ?>',
									type: 'post',
									data: formData,
									processData: false, // tell jQuery not to process the data
									contentType: false, // tell jQuery not to set contentType
									dataType: 'json',
									success: function(responseFile) {

										if (responseFile.success === true) {
											$('#data_tableartigos').DataTable().ajax.reload(null, false).draw(false);

											var Toast = Swal.mixin({
												toast: true,
												position: 'bottom-end',
												showConfirmButton: false,
												timer: 2000
											});
											Toast.fire({
												icon: 'success',
												title: responseFile.messages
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
												title: responseFile.messages
											})


										}
									}
								});
							}

							$('#artigosAddModal').modal('hide');
							editartigos(response.codArtigo);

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
								$('#data_tableartigos').DataTable().ajax.reload(null, false).draw(false);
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
						$('#artigosAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#artigosAddForm').validate();
	}


	function addabordagemArtigo() {
		// reset the form 
		$("#abordagemArtigoAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#abordagemArtigoAddModal').modal('show');

		$("#abordagemArtigoAddForm #codArtigo").val($("#artigosEditForm #codArtigo").val());




		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownAbordagens') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaAbordagens) {

				$("#abordagemArtigoAddForm #codAbordagem").select2({
					data: listaAbordagens,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarAbordagem()'>+ Nova Abordagem</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#abordagemArtigoAddForm #codAbordagem').val(null);
				$('#abordagemArtigoAddForm #codAbordagem').trigger('change');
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

				var form = $('#abordagemArtigoAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('abordagemArtigo/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#abordagemArtigoAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#abordagemArtigoAddModal').modal('hide');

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
								$('#data_tableabordagemArtigo').DataTable().ajax.reload(null, false).draw(false);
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
						$('#abordagemArtigoAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#abordagemArtigoAddForm').validate();
	}

	function editabordagemArtigo(codAbordagensdesafios) {
		$.ajax({
			url: '<?php echo base_url('abordagemArtigo/getOne') ?>',
			type: 'post',
			data: {
				codAbordagensdesafios: codAbordagensdesafios,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {
				// reset the form 
				$("#abordagemArtigoEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#abordagemArtigoEditModal').modal('show');

				$("#abordagemArtigoEditForm #codAbordagensdesafios").val(response.codAbordagensdesafios);
				$("#abordagemArtigoEditForm #codArtigoDesafio").val(response.codArtigoDesafio);
				$("#abordagemArtigoEditForm #codAbordagem").val(response.codAbordagem);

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
						var form = $('#abordagemArtigoEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('abordagemArtigo/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								//$('#abordagemArtigoEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#abordagemArtigoEditModal').modal('hide');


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
										$('#data_tableabordagemArtigo').DataTable().ajax.reload(null, false).draw(false);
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
								$('#abordagemArtigoEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#abordagemArtigoEditForm').validate();

			}
		});
	}



	function atualizaQualidade(codArtigo, codQualidade) {


		$.ajax({
			url: '<?php echo base_url('artigos/salvaQualidade') ?>',
			type: 'post',
			data: {
				codArtigo: codArtigo,
				resposta: $("#qualidade" + codArtigo + codQualidade).val(),
				codQualidade: codQualidade,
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
						$('#data_tableartigosQualidade').DataTable().ajax.reload(null, false).draw(false);
						$('#data_tableartigos').DataTable().ajax.reload(null, false).draw(false);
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

	function removeabordagemArtigo(codAbordagensdesafios) {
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
					url: '<?php echo base_url('abordagemArtigo/remove') ?>',
					type: 'post',
					data: {
						codAbordagensdesafios: codAbordagensdesafios,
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
								$('#data_tableabordagemArtigo').DataTable().ajax.reload(null, false).draw(false);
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

	function addfatorDesafio() {
		// reset the form 
		$("#fatorDesafioAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#fatorDesafioAddModal').modal('show');



		$("#fatorDesafioAddForm #codArtigoDesafio").val($("#artigosDesafiosEditForm #codArtigoDesafio").val());


		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownFatores') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaFatores) {

				$("#fatorDesafioAddForm #codFator").select2({
					data: listaFatores,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarFator()'>+ Novo Fator</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#fatorDesafioAddForm #codFator').val(null);
				$('#fatorDesafioAddForm #codFator').trigger('change');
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

				var form = $('#fatorDesafioAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('fatorDesafio/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#fatorDesafioAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#fatorDesafioAddModal').modal('hide');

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
								$('#data_tablefatorDesafio').DataTable().ajax.reload(null, false).draw(false);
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
						$('#fatorDesafioAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#fatorDesafioAddForm').validate();
	}

	function addProdutoArtigo() {
		// reset the form 
		$("#produtoArtigoAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#produtoArtigoAddModal').modal('show');



		$("#produtoArtigoAddForm #codArtigo").val($("#artigosEditForm #codArtigo").val());


		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownProdutos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaProdutos) {

				$("#produtoArtigoAddForm #codProduto").select2({
					data: listaProdutos,
					allowClear: true,
					language: {
						noResults: function() {
							return `<button style="width: 100%" type="button"
						class="btn btn-xs btn-primary" 
						onClick='adicionarProduto()'>+ Novo Produto</button>
						`;
						}
					},

					escapeMarkup: function(markup) {
						return markup;
					}
				})

				$('#produtoArtigoAddForm #codProduto').val(null);
				$('#produtoArtigoAddForm #codProduto').trigger('change');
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

				var form = $('#produtoArtigoAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('produtoArtigo/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#produtoArtigoAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#produtoArtigoAddModal').modal('hide');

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
								$('#data_tableprodutoArtigo').DataTable().ajax.reload(null, false).draw(false);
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
						$('#produtoArtigoAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#produtoArtigoAddForm').validate();
	}

	function editfatorDesafio(codFatorDesafio) {
		$.ajax({
			url: '<?php echo base_url('fatorDesafio/getOne') ?>',
			type: 'post',
			data: {
				codFatorDesafio: codFatorDesafio,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {
				// reset the form 
				$("#fatorDesafioEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#fatorDesafioEditModal').modal('show');

				$("#fatorDesafioEditForm #codFatorDesafio").val(response.codFatorDesafio);
				$("#fatorDesafioEditForm #codArtigoDesafio").val(response.codArtigoDesafio);
				$("#fatorDesafioEditForm #codFator").val(response.codFator);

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
						var form = $('#fatorDesafioEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('fatorDesafio/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								//$('#fatorDesafioEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#fatorDesafioEditModal').modal('hide');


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
										$('#data_tablefatorDesafio').DataTable().ajax.reload(null, false).draw(false);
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
								$('#fatorDesafioEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#fatorDesafioEditForm').validate();

			}
		});
	}

	function removefatorDesafio(codFatorDesafio) {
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
					url: '<?php echo base_url('fatorDesafio/remove') ?>',
					type: 'post',
					data: {
						codFatorDesafio: codFatorDesafio,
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
								$('#data_tablefatorDesafio').DataTable().ajax.reload(null, false).draw(false);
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


	function removeProdutoArtigo(codProdutoArtigo) {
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
					url: '<?php echo base_url('artigosDesafios/removerProdutoArtigo') ?>',
					type: 'post',
					data: {
						codProdutoArtigo: codProdutoArtigo,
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
								$('#data_tableprodutoArtigo').DataTable().ajax.reload(null, false).draw(false);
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

	function editartigos(codArtigo) {
		$.ajax({
			url: '<?php echo base_url('artigos/getOne') ?>',
			type: 'post',
			data: {
				codArtigo: codArtigo,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(dados) {

				response = dados.metadado;


				// reset the form 
				$("#artigosEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#artigosEditModal').modal('show');




				$("#artigosEditForm #codArtigo").val(response.codArtigo);
				$("#artigosEditForm #titulo").val(response.titulo);
				$("#artigosEditForm #ano").val(response.ano);
				$("#artigosEditForm #bibtex").val(response.bibtex);
				$("#artigosEditForm #identificador").val(response.identificador);

				$('#artigosEditForm #statusArquivoArtigo').html(dados.html);

				$('#artigosEditModalLabel').html(dados.titulo);

				$.ajax({
					url: '<?php echo base_url('artigos/listaDropDownTipoEstudos') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(lista) {

						$("#artigosEditForm #codTipoEstudo").select2({
							data: lista,
						})

						$('#artigosEditForm #codTipoEstudo').val(response.codTipoEstudo);
						$('#artigosEditForm #codTipoEstudo').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})

				$.ajax({
					url: '<?php echo base_url('artigos/listaDropDownTipoEstudos') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(lista) {

						$("#artigosEditForm #codTipoEstudoSecundario").select2({
							data: lista,
						})

						$('#artigosEditForm #codTipoEstudoSecundario').val(response.codTipoEstudoSecundario);
						$('#artigosEditForm #codTipoEstudoSecundario').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				$.ajax({
					url: '<?php echo base_url('artigos/listaDropDownTipoPesquisas') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(lista) {

						$("#artigosEditForm #codTipoPesquisa").select2({
							data: lista,
						})

						$('#artigosEditForm #codTipoPesquisa').val(response.codTipoPesquisa);
						$('#artigosEditForm #codTipoPesquisa').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})

				$.ajax({
					url: '<?php echo base_url('artigos/listaDropDownBases') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(lista) {

						$("#artigosEditForm #codBase").select2({
							data: lista,
						})

						$('#artigosEditForm #codBase').val(response.codBase);
						$('#artigosEditForm #codBase').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				$.ajax({
					url: '<?php echo base_url('artigos/listaDropDownAnalise') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(lista) {

						$("#artigosEditForm #codTipoAnalise").select2({
							data: lista,
						})

						$('#artigosEditForm #codTipoAnalise').val(response.codTipoAnalise);
						$('#artigosEditForm #codTipoAnalise').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				$.ajax({
					url: '<?php echo base_url('artigos/listaDropDownPais') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						csrf_sandra: $("#csrf_sandraPrincipal").val(),
					},
					success: function(lista) {

						$("#artigosEditForm #codPais").select2({
							data: lista,
						})

						$('#artigosEditForm #codPais').val(response.codPais);
						$('#artigosEditForm #codPais').trigger('change');
						$(document).on('select2:open', () => {
							document.querySelector('.select2-search__field').focus();
						});

					}
				})


				$("#artigosEditForm #resumo").summernote('destroy');
				$("#artigosEditForm #resumo").val(response.resumo);


				$('#artigosEditForm #resumo').summernote({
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



				$('#data_tableartigosDesafios').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"pageLength": 50,
					"searching": false,
					"ordering": false,
					"info": false,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('artigosDesafios/getAll') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigo: response.codArtigo,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					},
					"drawCallback": function(settings, json) {
						var api = this.api();
						qtdEmDesafios = api.rows().count();

						document.getElementById("qtdEmDesafios").innerHTML = qtdEmDesafios
					}
				});

				$('#data_tableprodutoArtigo').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": false,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('produtoArtigo/getAll') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigo: response.codArtigo,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					},
					"drawCallback": function(settings, json) {
						var api = this.api();
						qtdEmProduto = api.rows().count();

						document.getElementById("qtdEmProduto").innerHTML = qtdEmProduto
					}
				});


				$('#data_tableabordagemArtigo').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"searching": false,
					"ordering": false,
					"info": true,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('abordagemArtigo/getAll') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigo: response.codArtigo,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					},
					"drawCallback": function(settings, json) {
						var api = this.api();
						qtdEmAbordagem = api.rows().count();

						document.getElementById("qtdEmAbordagem").innerHTML = qtdEmAbordagem
					}
				});

				$('#data_tableartigosQualidade').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"pageLength": 50,
					"searching": false,
					"ordering": false,
					"info": false,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('artigos/getAllQualidade') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigo: response.codArtigo,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					},
				});


				$('#data_tableartigosColetas').DataTable({
					"bDestroy": true,
					"paging": true,
					"deferRender": true,
					"lengthChange": false,
					"pageLength": 50,
					"searching": false,
					"ordering": false,
					"info": false,
					"autoWidth": false,
					"responsive": true,
					"ajax": {
						"url": '<?php echo base_url('artigos/getAllColetas') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigo: response.codArtigo,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					},
					"drawCallback": function(settings, json) {
						var api = this.api();
						qtdEmColetas = api.rows().count();

						document.getElementById("qtdEmColetas").innerHTML = qtdEmColetas
					}
				});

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
						var form = $('#artigosEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('artigos/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								//$('#artigosEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {


								if ($('#artigosEditForm #file').get(0).files.length !== 0) {

									var formData = new FormData();
									formData.append('file', $('#artigosEditForm #file')[0].files[0]);
									formData.append('identificador', $("#artigosEditForm #identificador").val());
									formData.append('codArtigo', $("#artigosEditForm #codArtigo").val());
									$.ajax({
										url: '<?php echo base_url('artigos/envia_artigo') ?>',
										type: 'post',
										data: formData,
										processData: false, // tell jQuery not to process the data
										contentType: false, // tell jQuery not to set contentType
										dataType: 'json',
										success: function(responseFile) {

											if (responseFile.success === true) {

												$('#data_tableartigos').DataTable().ajax.reload(null, false).draw(false);

												var Toast = Swal.mixin({
													toast: true,
													position: 'bottom-end',
													showConfirmButton: false,
													timer: 2000
												});
												Toast.fire({
													icon: 'success',
													title: responseFile.messages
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
													title: responseFile.messages
												})


											}
										}
									});

								}



								if (response.success === true) {


									$('#artigosEditForm #statusArquivoArtigo').html(response.html);
									$('#artigosEditModalLabel').html(response.titulo);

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
										$('#data_tableartigos').DataTable().ajax.reload(null, false).draw(false);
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
								$('#artigosEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#artigosEditForm').validate();

			}
		});
	}

	function removeartigos(codArtigo) {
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
					url: '<?php echo base_url('artigos/remove') ?>',
					type: 'post',
					data: {
						codArtigo: codArtigo,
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
								$('#data_tableartigos').DataTable().ajax.reload(null, false).draw(false);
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

	function removeArtigoColeta(codArtigoColeta) {
		Swal.fire({
			title: 'Você tem certeza que deseja remover?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Confirmar',
			cancelButtonText: 'Cancelar'
		}).then((result) => {

			if (result.value) {
				$.ajax({
					url: '<?php echo base_url('artigos/removeArtigoColeta') ?>',
					type: 'post',
					data: {
						codArtigoColeta: codArtigoColeta,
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
								$('#data_tableartigosColetas').DataTable().ajax.reload(null, false).draw(false);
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

	function removeartigosDesafios(codArtigoDesafio) {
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
					url: '<?php echo base_url('artigosDesafios/remove') ?>',
					type: 'post',
					data: {
						codArtigoDesafio: codArtigoDesafio,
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
								$('#data_tableartigosDesafios').DataTable().ajax.reload(null, false).draw(false);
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
</script>