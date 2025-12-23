<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class terms extends CI_Controller {

    var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
        // $this->data can be accessed from anywhere in the controller.
    }

    public function index()
	{
        $senddata['sidebar']  	 =  $this->data;
		$this->load->view('terms',$senddata);
	}
}
