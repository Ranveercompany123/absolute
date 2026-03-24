<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CpfRate_model extends CI_Model
{
    protected $table = 'cpf_rates';


    /**
     * Insert or update a rate row (admin UI will call this)
     */
    public function save(array $data)
    {
        if (!empty($data['id'])) {
            $id = $data['id'];
            unset($data['id']);
            return $this->db->where('id', $id)->update($this->table, $data);
        } else {
            return $this->db->insert($this->table, $data);
        }
    }

    public function updateRate(int $id, array $data): bool
    {
        // Allowed DB fields
        $allowed = [
            'cpf_year',
            'table_type',
            'age_from',
            'age_to',
            'wage_from',
            'wage_to',
            'total_formula',
            'employee_formula',
            'ow_cap',
            'max_total',
            'max_employee'
        ];

        // Only pick allowed fields
        $updateData = [];
        foreach ($data as $key => $value) {
            if (in_array($key, $allowed)) {
                $updateData[$key] = $value;
            }
        }

        if (empty($updateData)) {
            return false;
        }

        return $this->db->where('id', $id)->update('cpf_rates', $updateData);
    }


    public function listAll($year = null, $type = null)
    {
        $this->db->from($this->table);

        if ($year) {
            $this->db->where('cpf_year', $year);
        }
        if ($type) {
            $this->db->where('table_type', $type);
        }
        return $this->db->order_by('age_from')->get()->result();
    }



    /**
     * Find CPF rate row based on:
     *  - cpf_year (example: 2025)
     *  - scheme (FULL, GG, FG)
     *  - pr_code (0 = Full, 1 = Year1, 2 = Year2)
     *  - age_from/age_to (band)
     *  - TW amount
     */
    public function findRate($year, $scheme, $pr_code, $age_from, $age_to, $tw)
    {
        $table_type = $this->resolveTableType($scheme, $pr_code);

        return $this->db
            ->where('cpf_year', $year)
            ->where('table_type', $table_type)
            ->where('age_from <=', $age_from)
            ->where('age_to >=', $age_to)
            ->where('wage_from <=', $tw)
            ->where('wage_to >=', $tw)
            ->get('cpf_rates')
            ->row();
    }

    /**
     * PR Classification Mapping:
     *
     * SC → always FULL
     * PR Year 1: GG1 or FG1
     * PR Year 2: GG2 or FG2
     * PR Year 3+: FULL
     */
    private function resolveTableType($scheme, $pr_code)
    {
        // FULL always FULL
        if ($scheme === 'FULL') {
            return 'FULL';
        }

        // Graduated schemes GG or FG
        if ($scheme === 'GG') {
            return ($pr_code === 1) ? 'GG1' : (($pr_code === 2) ? 'GG2' : 'FULL');
        }

        if ($scheme === 'FG') {
            return ($pr_code === 1) ? 'FG1' : (($pr_code === 2) ? 'FG2' : 'FULL');
        }

        // Fallback
        return 'FULL';
    }


    public function yearExists($year): bool
    {
        return $this->db
            ->where('cpf_year', $year)
            ->count_all_results('cpf_rates') > 0;
    }

    public function cloneYear($fromYear, $toYear): bool
    {
        $sql = "
        INSERT INTO cpf_rates (
            cpf_year,
            table_type,
            age_from, age_to,
            wage_from, wage_to,
            total_formula,
            employee_formula,
            ow_cap,
            max_total,
            max_employee
        )
        SELECT
            ?, table_type,
            age_from, age_to,
            wage_from, wage_to,
            total_formula,
            employee_formula,
            ow_cap,
            max_total,
            max_employee
        FROM cpf_rates
        WHERE cpf_year = ?
    ";

        return $this->db->query($sql, [$toYear, $fromYear]);
    }
}
