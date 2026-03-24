<?php

class Cleaner_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->get('cleaners')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('cleaners', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('cleaners', ['id' => $id]);
    }

    public function get_available_by_skill($skill)
    {
        return $this->db->where('skill_type', $skill)
                        ->where('status', 'Available')
                        ->get('cleaners')->result();
    }
}
