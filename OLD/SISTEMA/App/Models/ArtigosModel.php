<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class ArtigosModel extends Model
{

	protected $table = 'pesq_artigos';
	protected $primaryKey = 'codArtigo';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codTipoEstudoSecundario','codPais','resumo','codTipoAnalise','dataAtualizacao', 'arquivo', 'codBase', 'identificador', 'bibtex', 'ano', 'titulo', 'codTipoEstudo', 'codTipoPesquisa'];
	protected $useTimestamps = false;
	protected $createdField  = 'created_at';
	protected $updatedField  = 'updated_at';
	protected $deletedField  = 'deleted_at';
	protected $validationRules    = [];
	protected $validationMessages = [];
	protected $skipValidation     = true;


	public function pegaTudo()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select a.*, e.descricao as descricaoEstudo, p.descricao as descricaoPesquisa 
		from pesq_artigos a
		left join pesq_tipoestudo e on a.codTipoEstudo=e.codTipoEstudo
		left join pesq_tipopesquisa p on a.codTipoPesquisa=p.codTipoPesquisa
		');
		return $query->getResult();
	}
	public function listaDesafios()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct d.descricao, COUNT(*) AS TotalDesafios FROM pesq_artigosdesafios ad 
		join pesq_desafios d on d.codDesafio=ad.codDesafio
		group by d.descricao 
		order by TotalDesafios desc
		');
		return $query->getResult();
	}

		public function listaDropDownTipoEstudos()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct codTipoEstudo as id, descricao text
		FROM pesq_tipoestudo order by descricao asc
		');
		return $query->getResult();
	}
	
		public function listaDropDownAnalise()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct codTipoAnalise as id, descricao text
		FROM pesq_tipoanalise order by descricao asc
		');
		return $query->getResult();
	}

	
	public function listaDropDownTiposColeta()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct codTipoColeta as id, descricao text
		FROM pesq_tipocoleta  order by descricao asc
		');
		return $query->getResult();
	}
	public function listaDropDownPais()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct codPais as id, descricao text
		FROM pesq_paises  order by descricao asc
		');
		return $query->getResult();
	}
	public function listaDropDownBases()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct codBase as id, descricao text
		FROM pesq_base order by descricao asc
		');
		return $query->getResult();
	}
	public function listaDropDownTipoPesquisas()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct codTipoPesquisa as id, descricao text
		FROM pesq_tipopesquisa order by descricao asc
		');
		return $query->getResult();
	}



	public function listaDetalhadaDesafios()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select grupos.descricao as categoria,desafio, identificador,citacao from
		(select descricao, count(titulo)/25*100 ,count(titulo) as totalArtigos from 
		(SELECT distinct d.descricao,a.titulo as titulo
		FROM pesq_artigosdesafios ad 
		join pesq_desafios d on d.codDesafio=ad.codDesafio
		join pesq_artigos a on a.codArtigo=ad.codArtigo
		ORDER BY d.descricao  asc)x
		group by descricao
		order by totalArtigos desc) grupos
		join 
		(SELECT d.descricao,ad.descricao as desafio,a.identificador,ad.citacao
		FROM pesq_artigosdesafios ad 
		join pesq_desafios d on d.codDesafio=ad.codDesafio
		join pesq_artigos a on a.codArtigo=ad.codArtigo
		ORDER BY d.descricao  DESC
		)x on x.descricao=grupos.descricao  
		ORDER BY `grupos`.`totalArtigos`  DESC');
		return $query->getResult();
	}
	public function listaDetalhadaFatores()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('SELECT distinct d.descricao,f.descricao as descricaoFator
		FROM pesq_artigosdesafios ad 
		join pesq_desafios d on d.codDesafio=ad.codDesafio
        join pesq_fatoresdesafio fd on fd.codArtigo=ad.codArtigo
		join pesq_fatores f on f.codFator=fd.codFator
		ORDER BY d.descricao  DESC');
		return $query->getResult();
	}
	public function listaArtigosDesafios()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct d.descricao, a.titulo,a.identificador  FROM pesq_artigosdesafios ad 
		join pesq_artigos a on a.codArtigo=ad.codArtigo
		join pesq_desafios d on d.codDesafio=ad.codDesafio
		order by d.descricao asc
		');
		return $query->getResult();
	}
	public function pegaPorCodigo($codArtigo)
	{
		$query = $this->db->query('
		select a.*, e.descricao as descricaoEstudo, p.descricao as descricaoPesquisa 
		from pesq_artigos a
		left join pesq_tipoestudo e on a.codTipoEstudo=e.codTipoEstudo
		left join pesq_tipopesquisa p on a.codTipoPesquisa=p.codTipoPesquisa
		where a.codArtigo = "' . $codArtigo . '"
		');
		return $query->getRow();
	}
}
