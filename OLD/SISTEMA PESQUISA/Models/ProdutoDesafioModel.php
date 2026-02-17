<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class ProdutoDesafioModel extends Model
{

	protected $table = 'pesq_produtosdesafio';
	protected $primaryKey = 'codProdutoDesafio';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigoDesafio', 'codProduto'];
	protected $useTimestamps = false;
	protected $createdField  = 'created_at';
	protected $updatedField  = 'updated_at';
	protected $deletedField  = 'deleted_at';
	protected $validationRules    = [];
	protected $validationMessages = [];
	protected $skipValidation     = true;


	public function pegaTudo($codArtigoDesafio = null)
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select fd.*,descricao as descricaoProduto 
		from pesq_produtosdesafio fd
		left join pesq_produtos f on f.codProduto= fd.codProduto
		where fd.codArtigoDesafio="'.$codArtigoDesafio.'"');
		return $query->getResult();
	}

	public function pegaPorCodigo($codProdutoDesafio)
	{
		$query = $this->db->query('select * from ' . $this->table . ' where codProdutoDesafio = "' . $codProdutoDesafio . '"');
		return $query->getRow();
	}
}
