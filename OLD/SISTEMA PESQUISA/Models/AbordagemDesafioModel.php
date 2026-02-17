<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class AbordagemDesafioModel extends Model
{

	protected $table = 'pesq_abordagensdesafios';
	protected $primaryKey = 'codAbordagensdesafios';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigoDesafio', 'codAbordagem'];
	protected $useTimestamps = false;
	protected $createdField  = 'created_at';
	protected $updatedField  = 'updated_at';
	protected $deletedField  = 'deleted_at';
	protected $validationRules    = [];
	protected $validationMessages = [];
	protected $skipValidation     = true;


	public function pegaTudo($codArtigoDesafio = NULL)
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select ad.*, a.descricao as descricaoAbordagem from 
		pesq_abordagensdesafios ad 
		left join pesq_abordagem a on a.codAbordagem=ad.codAbordagem
		where ad.codArtigoDesafio="' . $codArtigoDesafio . '"');
		return $query->getResult();
	}

	public function pegaPorCodigo($codAbordagensdesafios)
	{
		$query = $this->db->query('select * from ' . $this->table . ' where codAbordagensdesafios = "' . $codAbordagensdesafios . '"');
		return $query->getRow();
	}
}
