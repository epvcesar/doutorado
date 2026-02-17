<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class FatorDesafioModel extends Model
{

	protected $table = 'pesq_fatoresdesafio';
	protected $primaryKey = 'codFatorDesafio';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigoDesafio', 'codFator'];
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
		$query = $this->db->query('select fd.*,descricao as descricaoFator 
		from pesq_fatoresdesafio fd
		left join pesq_fatores f on f.codFator= fd.codFator
		where fd.codArtigoDesafio="'.$codArtigoDesafio.'"');
		return $query->getResult();
	}

	public function pegaPorCodigo($codFatorDesafio)
	{
		$query = $this->db->query('select * from ' . $this->table . ' where codFatorDesafio = "' . $codFatorDesafio . '"');
		return $query->getRow();
	}
}
