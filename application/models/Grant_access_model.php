<?php
class Grant_access_model extends CI_Model
{
    protected $table = 'posts';


    public function add($data)
    {
        return $this->db->insert($this->table, $data);
    }


    public function rows()
    {
        $this->db->where('is_deleted', 0);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }


    public function row($id)
    {
        $this->db->where(['id' => $id, 'is_deleted' => 0]);
        return $this->db->get($this->table)->row();
    }


    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }


    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['is_deleted' => 1]);
    }


    public function count_by_status($status)
    {
        $this->db->where(['status' => strtolower($status), 'is_deleted' => 0]);
        return $this->db->count_all_results($this->table);
    }


    public function get_recent_reports($limit = 5)
    {
        $this->db->where('is_deleted', 0);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result();
    }


    public function get_reports_by_category($category)
    {
        $this->db->where('LOWER(status)', strtolower($category));
        $this->db->where('is_deleted', 0);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }


    public function search_reports($keyword)
    {
        $this->db->group_start();
        $this->db->like('title', $keyword);
        $this->db->or_like('description', $keyword);
        $this->db->or_like('location', $keyword);
        $this->db->group_end();
        $this->db->where('is_deleted', 0);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }


    public function get_reports_by_category_and_search($category, $keyword)
    {
        $this->db->where('LOWER(status)', strtolower($category));
        $this->db->group_start();
        $this->db->like('title', $keyword);
        $this->db->or_like('description', $keyword);
        $this->db->or_like('location', $keyword);
        $this->db->group_end();
        $this->db->where('is_deleted', 0);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->table)->result();
    }
}
