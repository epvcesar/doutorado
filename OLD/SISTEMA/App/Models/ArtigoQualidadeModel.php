<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;

use CodeIgniter\Model;

class ArtigoQualidadeModel extends Model
{

	protected $table = 'pesq_artigoQualidade';
	protected $primaryKey = 'codArtigoQualidade';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['codArtigo', 'codQualidade', 'resposta'];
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
		$query = $this->db->query('select aq.* ,q.pergunta, q.codQualidade
		from pesq_qualidade  q
		left join pesq_artigoQualidade aq on q.codQualidade=aq.codQualidade and aq.codArtigo="' . $codArtigo . '" order by q.codQualidade asc');
		return $query->getResult();
	}

	public function verificaSeFaltaQualidade($codArtigo = NULL)
	{

		$codOrganizacao = session()->codOrganizacao;
		$query = $this->db->query('select aq.* ,q.pergunta, q.codQualidade
		from pesq_qualidade  q
		left join pesq_artigoQualidade aq on q.codQualidade=aq.codQualidade and aq.codArtigo="' . $codArtigo . '" 
		where aq. codArtigoQualidade is null or aq.resposta="" order by q.codQualidade asc');
		return $query->getResult();
	}


	public function verificaExistencia($codArtigo = NULL, $codQualidade = NULL)
	{

		$query = $this->db->query('select * from pesq_artigoQualidade
		where codArtigo="' . $codArtigo . '" and codQualidade = "'.$codQualidade.'"');
		return $query->getRow();
	}
}
