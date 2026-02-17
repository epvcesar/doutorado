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
					</div>
				</div>
				<!-- /.card-header -->
				<div class="card-body">
					<table id="data_tableartigos" class="table table-striped table-hover table-sm">
						<thead>
							<tr>
								<th>Código</th>
								<th>Título</th>
								<th>Tipo Estudo</th>
								<th>Tipo Pesquisa</th>
								<th>Produtos</th>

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
				<form id="artigosAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>artigosAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="Código" maxlength="11" required>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label for="titulo"> Título: </label>
								<input type="text" id="titulo" name="titulo" class="form-control" placeholder="Título" maxlength="150">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="codTipoEstudo"> Tipo Estudo: <span class="text-danger">*</span> </label>
								<select id="codTipoEstudo" name="codTipoEstudo" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label for="codTipoPesquisa"> Tipo Pesquisa: <span class="text-danger">*</span> </label>
								<select id="codTipoPesquisa" name="codTipoPesquisa" class="custom-select" required>
									<option></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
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
				<h4 class="modal-title text-white" id="info-header-modalLabel">Atualizar Artigos</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="artigosEditForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>artigosEditForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigo" name="codArtigo" class="form-control" placeholder="Código" maxlength="11" required>
					</div>

					<div style="font-size:20px" class="row">
						<div class="row">
							<span><b>Título:</b> </span>
							<div id="tituloPesquisa" class="col-md-12">

							</div>
						</div>
						<div class="row">
							<span><b>Tipo de Estudo: </b> </span>
							<span id="tipoEstudo"></span>
							<span style="margin-left:15px"><b>Tipo de Pesquisa: </b> </span>
							<span id="tipoPesquisa">
							</span>
						</div>
					</div>


					<div style="margin-top:15px;margin-bottom:15px" class="row">


						<div class="col-md-2">
							<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addartigosDesafios()" title="Adicionar">Adicionar</button>
						</div>

					</div>



					<div class="row">


						<div class="col-md-12">


						</div>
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

					<div class="form-group text-center">
						<div class="btn-group">
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>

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
						<div class="col-md-4">
							<div class="form-group">
								<label for="codAbordagem"> Abordagem (Solução): </label>
								<select id="codAbordagem" name="codAbordagem" class="custom-select">
									<option></option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">

						<div class="col-md-4">
							<div class="form-group">
								<label for="codProduto"> Produto (System aim): </label>
								<select id="codProduto" name="codProduto" class="custom-select">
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
</div><!-- /.modal -->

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
						<div class="col-md-6">

							<div class="col-md-4">
								<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addabordagemDesafio()" title="Adicionar">Adicionar Abordagem</button>
							</div>
							<table id="data_tableabordagemDesafio" class="table table-striped table-hover table-sm">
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

					<div style="margin-top:20px" class="row">
						<div class="col-md-6">

							<div class="col-md-4">
								<button type="button" class="btn btn-block btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" onclick="addProdutoDesafio()" title="Adicionar">Adicionar Produto</button>
							</div>
							<table id="data_tableprodutoDesafio" class="table table-striped table-hover table-sm">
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

<div id="produtoDesafioAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Fator Desafio</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="produtoDesafioAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>produtoDesafioAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">

					<div class="row">
						<input type="hidden" id="codArtigoDesafio" name="codArtigoDesafio" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" number="true" required>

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
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="produtoDesafioAddForm-btn">Adicionar</button>
							<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Fechar" data-dismiss="modal">Fechar</button>
						</div>
					</div>
				</form>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>

<div id="abordagemDesafioAddModal" class="modal fade" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary text-center p-3">
				<h4 class="modal-title text-white" id="info-header-modalLabel">Adicionar Abordagem Desafio</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">
				<form id="abordagemDesafioAddForm" class="pl-3 pr-3">
					<input type="hidden" id="<?php echo csrf_token() ?>abordagemDesafioAddForm" name="<?php echo csrf_token() ?>" value="<?php echo csrf_hash() ?>">
					<input type="hidden" id="codArtigoDesafio" name="codArtigoDesafio" class="form-control" placeholder="CodArtigoDesafio" maxlength="11" number="true" required>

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
							<button type="submit" class="btn btn-primary" data-toggle="tooltip" data-placement="top" title="Adicionar" id="abordagemDesafioAddForm-btn">Adicionar</button>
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
<script>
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



								if ($('#produtoDesafioAddModal').is(':visible')) {

									$("#produtoDesafioAddForm #codProduto").html('').select2({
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


											$("#produtoDesafioAddForm #codProduto").select2({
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

											$('#produtoDesafioAddForm #codProduto').val(result.codProduto);
											$('#produtoDesafioAddForm #codProduto').trigger('change');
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



								if ($('#abordagemDesafioAddModal').is(':visible')) {

									$("#abordagemDesafioAddForm #codAbordagem").html('').select2({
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


											$("#abordagemDesafioAddForm #codAbordagem").select2({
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

											$('#abordagemDesafioAddForm #codAbordagem').val(result.codAbordagem);
											$('#abordagemDesafioAddForm #codAbordagem').trigger('change');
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

				$('#data_tableprodutoDesafio').DataTable({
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
						"url": '<?php echo base_url('produtoDesafio/getAll') ?>',
						"type": "POST",
						"dataType": "json",
						async: "true",
						data: {
							codArtigoDesafio: codArtigoDesafio,
							csrf_sandra: $("#csrf_sandraPrincipal").val(),
						},
					}
				});


				$('#data_tableabordagemDesafio').DataTable({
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
						"url": '<?php echo base_url('abordagemDesafio/getAll') ?>',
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
							$('#artigosAddModal').modal('hide');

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


	function addabordagemDesafio() {
		// reset the form 
		$("#abordagemDesafioAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#abordagemDesafioAddModal').modal('show');

		$("#abordagemDesafioAddForm #codArtigoDesafio").val($("#artigosDesafiosEditForm #codArtigoDesafio").val());




		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownAbordagens') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaAbordagens) {

				$("#abordagemDesafioAddForm #codAbordagem").select2({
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

				$('#abordagemDesafioAddForm #codAbordagem').val(null);
				$('#abordagemDesafioAddForm #codAbordagem').trigger('change');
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

				var form = $('#abordagemDesafioAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('abordagemDesafio/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#abordagemDesafioAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#abordagemDesafioAddModal').modal('hide');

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
								$('#data_tableabordagemDesafio').DataTable().ajax.reload(null, false).draw(false);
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
						$('#abordagemDesafioAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#abordagemDesafioAddForm').validate();
	}

	function editabordagemDesafio(codAbordagensdesafios) {
		$.ajax({
			url: '<?php echo base_url('abordagemDesafio/getOne') ?>',
			type: 'post',
			data: {
				codAbordagensdesafios: codAbordagensdesafios,
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			dataType: 'json',
			success: function(response) {
				// reset the form 
				$("#abordagemDesafioEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#abordagemDesafioEditModal').modal('show');

				$("#abordagemDesafioEditForm #codAbordagensdesafios").val(response.codAbordagensdesafios);
				$("#abordagemDesafioEditForm #codArtigoDesafio").val(response.codArtigoDesafio);
				$("#abordagemDesafioEditForm #codAbordagem").val(response.codAbordagem);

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
						var form = $('#abordagemDesafioEditForm');
						$(".text-danger").remove();
						$.ajax({
							url: '<?php echo base_url('abordagemDesafio/edit') ?>',
							type: 'post',
							data: form.serialize(),
							dataType: 'json',
							beforeSend: function() {
								//$('#abordagemDesafioEditForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response) {

								if (response.success === true) {

									$('#abordagemDesafioEditModal').modal('hide');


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
										$('#data_tableabordagemDesafio').DataTable().ajax.reload(null, false).draw(false);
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
								$('#abordagemDesafioEditForm-btn').html('Salvar');
							}
						});

						return false;
					}
				});
				$('#abordagemDesafioEditForm').validate();

			}
		});
	}

	function removeabordagemDesafio(codAbordagensdesafios) {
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
					url: '<?php echo base_url('abordagemDesafio/remove') ?>',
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
								$('#data_tableabordagemDesafio').DataTable().ajax.reload(null, false).draw(false);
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

	function addProdutoDesafio() {
		// reset the form 
		$("#produtoDesafioAddForm")[0].reset();
		$(".form-control").removeClass('is-invalid').removeClass('is-valid');
		$('#produtoDesafioAddModal').modal('show');



		$("#produtoDesafioAddForm #codArtigoDesafio").val($("#artigosDesafiosEditForm #codArtigoDesafio").val());


		$.ajax({
			url: '<?php echo base_url('artigosDesafios/listaDropDownProdutos') ?>',
			type: 'post',
			dataType: 'json',
			data: {
				csrf_sandra: $("#csrf_sandraPrincipal").val(),
			},
			success: function(listaProdutos) {

				$("#produtoDesafioAddForm #codProduto").select2({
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

				$('#produtoDesafioAddForm #codProduto').val(null);
				$('#produtoDesafioAddForm #codProduto').trigger('change');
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

				var form = $('#produtoDesafioAddForm');
				// remove the text-danger
				$(".text-danger").remove();

				$.ajax({
					url: '<?php echo base_url('produtoDesafio/add') ?>',
					type: 'post',
					data: form.serialize(), // /converting the form data into array and sending it to server
					dataType: 'json',
					beforeSend: function() {
						//$('#produtoDesafioAddForm-btn').html('<i class="fa fa-spinner fa-spin"></i>');
					},
					success: function(response) {

						if (response.success === true) {
							$('#produtoDesafioAddModal').modal('hide');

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
								$('#data_tableprodutoDesafio').DataTable().ajax.reload(null, false).draw(false);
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
						$('#produtoDesafioAddForm-btn').html('Adicionar');
					}
				});

				return false;
			}
		});
		$('#produtoDesafioAddForm').validate();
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
	
	
	function removeProdutoDesafio(codProdutoDesafio) {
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
					url: '<?php echo base_url('artigosDesafios/removerProdutoDesafio') ?>',
					type: 'post',
					data: {
						codProdutoDesafio: codProdutoDesafio,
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
								$('#data_tableprodutoDesafio').DataTable().ajax.reload(null, false).draw(false);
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
			success: function(response) {
				// reset the form 
				$("#artigosEditForm")[0].reset();
				$(".form-control").removeClass('is-invalid').removeClass('is-valid');
				$('#artigosEditModal').modal('show');

				$("#artigosEditForm #codArtigo").val(response.codArtigo);
				$("#tituloPesquisa").html(response.titulo);
				$("#tipoEstudo").html(response.descricaoEstudo);
				$("#tipoPesquisa").html(response.descricaoPesquisa);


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

								if (response.success === true) {

									$('#artigosEditModal').modal('hide');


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