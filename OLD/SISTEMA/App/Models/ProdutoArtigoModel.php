<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class ProdutoArtigoModel extends Model
{

	protected $table = 'pesq_produtosartigo';
	protected $primaryKey = 'codProdutoArtigo';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigo', 'codProduto'];
	protected $useTimestamps = false;
	protected $createdField  = 'created_at';
	protected $updatedField  = 'updated_at';
	protected $deletedField  = 'deleted_at';
	protected $validationRules    = [];
	protected $validationMessages = [];
	protected $skipValidation     = true;


	public function pegaTudo($codArtigo = null)
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select fd.*,descricao as descricaoProduto 
		from pesq_produtosartigo fd
		left join pesq_produtos f on f.codProduto= fd.codProduto
		where fd.codArtigo="'.$codArtigo.'"');
		return $query->getResult();
	}

	public function pegaPorCodigo($codProdutoArtigo)
	{
		$query = $this->db->query('select * from ' . $this->table . ' where codProdutoArtigo = "' . $codProdutoArtigo . '"');
		return $query->getRow();
	}
}
