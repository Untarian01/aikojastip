<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{
    private $table = 'jastip_orders';

    public function getAllOrders()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function getOrderById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function getOrdersByUser($userId)
    {
        return $this->db->get_where($this->table, ['id_user' => $userId])->result_array();
    }

    public function insertOrder($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function updateOrder($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function deleteOrder($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function getOrdersWithStatus($status)
    {
        return $this->db->get_where($this->table, ['status' => $status])->result_array();
    }

    public function getTotalIncome()
    {
        return $this->db->select_sum('total_harga')->get($this->table)->row()->total_harga;
    }

    public function countByStatus($status)
    {
        return $this->db->where('status', $status)->from($this->table)->count_all_results();
    }

    public function getRecentOrders($limit = 5)
    {
        return $this->db->order_by('created_at', 'DESC')->limit($limit)->get($this->table)->result_array();
    }
}
