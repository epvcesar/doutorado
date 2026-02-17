<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class ArtigoColetasModel extends Model
{

	protected $table = 'pesq_artigocoletas';
	protected $primaryKey = 'codArtigoColeta';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigo', 'codTipoColeta','citacao'];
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
		$query = $this->db->query('select ac.* ,tc.descricao	
		from pesq_artigocoletas ac
		left join pesq_tipocoleta tc on tc.codTipoColeta=ac.codTipoColeta  where ac.codArtigo="' . $codArtigo . '"');
		return $query->getResult();
	}
}
