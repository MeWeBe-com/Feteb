<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class search extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
        // $this->data can be accessed from anywhere in the controller.
    } 

	public function index()
	{
		$keyword = $this->input->post('keyword');
		$location = $this->input->post('location');
		$city = $this->input->post('city');

		if(!empty($city)){
			$location = $city;
		}else{
            $location = explode(  ',',$location);
			$location = $location[0];
		}

		$Senddata['sidebar']  	 =  $this->data;

		$Senddata['Results'] = $this->listing_model->GetSearchData($keyword,$location);

		if(empty($Senddata['Results'])){
            $Senddata['Results'] = $this->listing_model->GetSearchDataAgain($keyword,$location);
        }

        $TopListing  = $this->listing_model->GetFeaturedListingOfTheMonth();

        foreach($Senddata['Results'] as $listing){
            $key = array_search($listing->listing_id, array_column($TopListing, 'listing_id'));

            if(!empty($key)){
                $listing->priority = '1';
            }else{
                $listing->priority = '0';
            }
        }

        foreach($Senddata['sidebar'] as $keys => $category){
            $key = in_array($category->category_id, array_column($Senddata['Results'], 'category_id'));

            if(!empty($key)){

            }else{
                unset($Senddata['sidebar'][$keys]);
            }
        }

        $priority = array_column($Senddata['Results'], 'priority');
        array_multisort($priority, SORT_DESC, $Senddata['Results']);

		$Senddata['keyword'] = $keyword;
		$Senddata['location'] = $location;

		$Senddata['reviews'] 	 = $this->listing_model->GetAllListingVoted();

        $user_id = $this->listing_model->getIPAddress();

        $Senddata['userLikes']  = $this->user_model->GetAllUserLikes($user_id);

        if(empty($Senddata['userLikes'])){
            $Senddata['userLikes']  =  array('a' => 'a' );
        }

        $Senddata['AllLikes']  = $this->listing_model->GetAllLikesGroup();

		$this->load->view('search/searchresults',$Senddata);
	}

	public function SearchByFilter()
	{

		$data = $this->input->post();

		$Senddata['sidebar']  	 =  $this->data;

		$PostedData['category'] = $data['Category'];

		$Senddata['category'] 	= $data['Category'];
		$Senddata['reviews'] 	= $this->listing_model->GetAllListingVoted();
		$Senddata['Results'] 	= $this->listing_model->GetListingByFilter($PostedData);

		$TopListing  = $this->listing_model->GetFeaturedListingOfTheMonth();

	    foreach($Senddata['Results'] as $listing){ 
			$key = array_search($listing->listing_id, array_column($TopListing, 'listing_id'));

			if(!empty($key)){
				$listing->priority = '1';
			}else{
				$listing->priority = '0';
			}
  
        }

       	$priority = array_column($Senddata['Results'], 'priority');
		array_multisort($priority, SORT_DESC, $Senddata['Results']);

        if(!empty($_SERVER['REMOTE_ADDR'])){
			$Senddata['userLikes']  = $this->user_model->GetAllUserLikes($this->session->userdata('user_id'));
		}else{
			$Senddata['userLikes']  =  array('a' => 'a' );
		}

        $Senddata['AllLikes']  = $this->listing_model->GetAllLikesGroup();

		$this->load->view('search/searchresults',$Senddata);
	}

	

}
