<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class AbordagemArtigoModel extends Model
{

	protected $table = 'pesq_abordagensartigos';
	protected $primaryKey = 'codAbordagemArtigo';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigo', 'codAbordagem'];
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
		$query = $this->db->query('select ad.*, a.descricao as descricaoAbordagem from 
		pesq_abordagensartigos ad 
		left join pesq_abordagem a on a.codAbordagem=ad.codAbordagem
		where ad.codArtigo="' . $codArtigo . '"');
		return $query->getResult();
	}

	public function pegaPorCodigo($codAbordagemArtigo)
	{
		$query = $this->db->query('select * from ' . $this->table . ' where codAbordagemArtigo = "' . $codAbordagemArtigo . '"');
		return $query->getRow();
	}
}
