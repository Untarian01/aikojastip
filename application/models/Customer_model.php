<?php
class Customer_model extends CI_Model {

    public function get_orders_by_user($user_id)
    {
        $this->db->where('id_user', $user_id);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('jastip_orders')->result_array();
    }
}
