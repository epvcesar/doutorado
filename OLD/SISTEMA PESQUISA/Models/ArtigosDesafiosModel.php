<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class ArtigosDesafiosModel extends Model
{

	protected $table = 'pesq_artigosdesafios';
	protected $primaryKey = 'codArtigoDesafio';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['solucaoProposta','citacao','descricao', 'codDesafio', 'codArtigo', 'codFator', 'codAbordagem'];
	protected $useTimestamps = false;
	protected $createdField  = 'created_at';
	protected $updatedField  = 'updated_at';
	protected $deletedField  = 'deleted_at';
	protected $validationRules    = [];
	protected $validationMessages = [];
	protected $skipValidation     = true;


	public function pegaTudo($codArtigo = NULL)
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select ad.*,d.descricao as grupoDescricao from 
		pesq_artigosdesafios ad
		left join pesq_desafios d on d.codDesafio=ad.codDesafio
		where codArtigo="' . $codArtigo . '" order by ad.codArtigoDesafio desc');
		return $query->getResult();
	}
	public function produtos($codArtigo = NULL)
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select distinct pp.descricao from 
		pesq_artigosdesafios ad
		left join pesq_produtosdesafio p on p.codArtigoDesafio=ad.codArtigoDesafio
		join pesq_produtos pp on pp.codProduto=p.codProduto
		where codArtigo="' . $codArtigo . '" order by ad.codArtigoDesafio desc');
		return $query->getResult();
	}
	public function listaDropDownGrupoDesafios()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select codDesafio as id, descricao as text from pesq_desafios order by descricao asc');
		return $query->getResult();
	}
	public function listaDropDownFatores()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select codFator as id, descricao as text from pesq_fatores order by descricao asc');
		return $query->getResult();
	}
	public function listaDropDownProdutos()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select codProduto as id, descricao as text from pesq_produtos order by descricao asc');
		return $query->getResult();
	}
	
	public function listaDropDownAbordagens()
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select codAbordagem as id, descricao as text from pesq_abordagem order by descricao asc');
		return $query->getResult();
	}
	public function pegaPorCodigo($codArtigoDesafio)
	{
		$query = $this->db->query('select * from ' . $this->table . ' where codArtigoDesafio = "' . $codArtigoDesafio . '"');
		return $query->getRow();
	}

	public function removerFilhos($codArtigoDesafio = NULL)
	{
		if ($codArtigoDesafio !== NULL) {

			$queryFatores = $this->db->query('delete from pesq_fatoresdesafio where codArtigoDesafio = "' . $codArtigoDesafio . '"');
			$queryAbordagens = $this->db->query('delete from pesq_abordagensdesafios where codArtigoDesafio = "' . $codArtigoDesafio . '"');
		}
		return true;
	}
	public function removerProdutoDesafio($codProdutoDesafio = NULL)
	{
		if ($codProdutoDesafio !== NULL) {

			$queryProdutoDesafio = $this->db->query('delete from pesq_produtosdesafio where codProdutoDesafio = "' . $codProdutoDesafio . '"');
		}
		return true;
	}
	public function addNovoDesafio($desafio = NULL)
	{
		if ($desafio !== NULL) {
			$queryDesafio = $this->db->query('insert into `pesq_desafios` (`codDesafio`, `descricao`) values (NULL, "' . $desafio . '");');
		}

		$query = $this->db->query('select max(codDesafio) as maxCodDesafio from pesq_desafios');
		return $query->getRow()->maxCodDesafio;
	}
	public function addNovoFator($fator = NULL)
	{
		if ($fator !== NULL) {
			$queryFator = $this->db->query('insert into `pesq_fatores` (`codFator`, `descricao`) values (NULL, "' . $fator . '");');
		}

		$query = $this->db->query('select max(codFator) as max from pesq_fatores');
		return $query->getRow()->max;
	}

	public function addNovoProduto($produto = NULL)
	{
		if ($produto !== NULL) {
			$queryFator = $this->db->query('insert into `pesq_produtos` (`codProduto`, `descricao`) values (NULL, "' . $produto . '");');
		}

		$query = $this->db->query('select max(codProduto) as max from pesq_produtos');
		return $query->getRow()->max;
	}
	
	public function addNovoAbordagem($abordagem = NULL)
	{
		if ($abordagem !== NULL) {
			$queryAbrodagem = $this->db->query('insert into `pesq_abordagem` (`codAbordagem`, `descricao`) values (NULL, "' . $abordagem . '");');
		}
		$query = $this->db->query('select max(codAbordagem) as max from pesq_abordagem');
		return $query->getRow()->max;
	}
}
