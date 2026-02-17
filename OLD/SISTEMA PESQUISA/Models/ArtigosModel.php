<?php
// Desenvolvido por TellMeeting Sistemas

namespace App\Models;
use CodeIgniter\Model;

class ArtigosModel extends Model {
    
	protected $table = 'pesq_artigos';
	protected $primaryKey = 'codArtigo';
	protected $returnType = 'object';
	protected $useSoftDeletes = false;
	protected $allowedFields = ['titulo', 'codTipoEstudo', 'codTipoPesquisa'];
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
		where a.codArtigo = "'.$codArtigo.'"
		');
        return $query->getRow();
    }



}