<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class supplier extends CI_Controller {

	public function index()
	{

		$Senddata['Supplier'] = $this->supplier_model->GetAllSupplier();

		$this->load->view('supplier/supplier_list',$Senddata);
	}

	public function CreateNewSupplier($id = Null)
	{

		$Senddata['SupplierType'] = $this->supplier_model->GetSupplierType();
		$Senddata['SupplierDepartment'] = $this->supplier_model->GetSupplierDepartment();
		

		$this->load->view('supplier/createsupplier',$Senddata);
	}

	public function AddNewSupplier()
	{

		$data =  $this->input->post();

		$PostedData['freelance_type_id'] = $data['freelance_type_id'];
		$PostedData['accounts_code'] = $data['accounts_code'];
		$PostedData['name'] = $data['name'];
		$PostedData['email'] = $data['email'];
		$PostedData['password'] = $data['password'];
		$PostedData['department_type'] = $data['department_type'];


		$PostedData['start_date'] = $data['start_date'];
		$PostedData['unit_payment_rate'] = $data['unit_payment_rate'];
		$PostedData['notes'] = $data['notes'];
		$PostedData['skills'] = $data['skills'];
		$PostedData['quality'] = $data['quality'];

		$PostedData['teamwork'] = $data['teamwork'];
		$PostedData['speed'] = $data['speed'];
		
		$id =  $this->supplier_model->AddNewsupplier($PostedData);

		redirect('supplier');

	}

}
