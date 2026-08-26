public function index() {
    $search = $this->input->get('search');

    if ($search) {
        $data['products'] = $this->db
            ->like('name', $search)
            ->get('products')
            ->result();
    } else {
        $data['products'] = $this->db->get('products')->result();
    }

    $this->load->view('products/index', $data);
}