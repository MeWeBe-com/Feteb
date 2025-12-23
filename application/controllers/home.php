<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class home extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
        // $this->data can be accessed from anywhere in the controller.
    }


	public function index()
	{
		$Senddata['sidebar'] = $this->data;

		$Senddata['listings']  	 = $this->listing_model->GetAllListingFeatured();
		$Senddata['Promotings']  = $this->listing_model->GetAllListingPromoting();
		$Senddata['reviews'] 	 = $this->listing_model->GetAllListingVoted();

        $user_id = $this->listing_model->getIPAddress();

        $Senddata['userLikes']  = $this->user_model->GetAllUserLikes($user_id);

        if(empty($Senddata['userLikes'])){
            $Senddata['userLikes']  =  array('a' => 'a' );
        }

        $Senddata['AllLikes']  = $this->listing_model->GetAllLikesGroup();

        $Senddata['PopularCategories'] 	 = $this->listing_model->GetAllPopularCategories();

		$this->load->view('user/home',$Senddata);
	}



}
