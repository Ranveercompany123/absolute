<?php
class CpfSetting_model extends CI_Model
{
    protected $table = 'cpf_settings';

    public function exists($year): bool
    {
        return $this->db
            ->where('cpf_year', $year)
            ->count_all_results($this->table) > 0;
    }

    public function insert($year, $ow, $aw): bool
    {
        return $this->db->insert($this->table, [
            'cpf_year' => $year,
            'ow_ceiling' => $ow,
            'aw_annual_ceiling' => $aw
        ]);
    }

    public function update($year, $ow, $aw): bool
    {
        return $this->db
            ->where('cpf_year', $year)
            ->update($this->table, [
                'ow_ceiling' => $ow,
                'aw_annual_ceiling' => $aw
            ]);
    }

    public function getByYear($year)
    {
        return $this->db
            ->where('cpf_year', $year)
            ->get($this->table)
            ->row();
    }
}
