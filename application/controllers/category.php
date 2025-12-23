<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class category extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
        // $this->data can be accessed from anywhere in the controller.
    } 

	public function ViewCategory($id)
	{
	    $PostedData = $this->input->post();

	   if(!empty($PostedData)){
           $senddata['searchlat'] = $lat = $PostedData['search_lat'];
           $senddata['searchlong'] = $long = $PostedData['search_long'];
           $senddata['miles'] =  $miles = $PostedData['distance'];
           $senddata['zipcode'] =  $zipcode = $PostedData['zipcode'];
           $senddata['country_code'] =  $country = $PostedData['country'];
        }else{
            $lat = "0";
            $long = "0";
            $miles = null;
       };

		$senddata['sidebar']  	 =  $this->data;
        $senddata['countries']  	 =  $this->listing_model->GetAllCountries();

        $this->listing_model->UpdateCategoryViews($id);
		$config['base_url'] = base_url('category/ViewCategory/'.$id);

        $counts = $this->listing_model->GetCountListingByCategoryId($id);
        
        $config['total_rows'] = $counts[0]->total;
        $config['per_page'] = 15;
        $config['uri_segment'] = 4;

        $config['full_tag_open'] = '<div>';
        $config['full_tag_close'] = '</div>';

        $config['first_tag_open'] = '<button class="btn btn-falcon-default btn-sm mr-1 mr-sm-2">';
        $config['first_tag_close'] = '</button>';

        $config['prev_tag_open'] = '<li class="btn btn-sm btn-falcon-default text-primary mr-2">';
        $config['prev_tag_close'] = '</li>';

        $config['num_tag_open'] = '<li class="btn btn-sm btn-falcon-default text-primary mr-2">';
        $config['num_tag_close'] = '</li>';

        $config['next_tag_open'] = '<li class="btn btn-sm btn-falcon-default text-primary mr-2">';
        $config['next_tag_close'] = '</li>';

        $config['last_tag_open'] = '<button class="btn btn-falcon-default btn-sm mr-1 mr-sm-2">';
        $config['last_tag_close'] = '</button>';

        $config['cur_tag_open'] = '<li class="btn btn-falcon-default btn-sm mr-1 mr-sm-2 active"><a href="javascript:;">';
        $config['cur_tag_close'] = '</li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $senddata['pagination'] = $this->pagination->create_links();

		$senddata['category']  = $this->listing_model->GetCategoryNameById($id);
		$senddata['Listings']  = $this->listing_model->GetListingByCategoryId($id,$lat,$long,$zipcode,$config['per_page'],$page);

		$TopListing  = $this->listing_model->GetFeaturedListingOfTheMonth();

		$senddata['PromotingLsiting']  = $this->listing_model->GetPromotingListingOfCategories($id);
		
	    foreach($senddata['Listings'] as $listing){ 
			$key = array_search($listing->listing_id, array_column($TopListing, 'listing_id'));

			if(!empty($key)){
				$listing->priority = '1';
			}else{
				$listing->priority = '0';
			}
  
        }

       	$priority = array_column($senddata['Listings'], 'priority');
		array_multisort($priority, SORT_DESC, $senddata['Listings']);

		$senddata['reviews'] 	 = $this->listing_model->GetAllListingVoted();

        $user_id = $this->listing_model->getIPAddress();

        $senddata['userLikes']  = $this->user_model->GetAllUserLikes($user_id);

        if(empty($senddata['userLikes'])){
            $senddata['userLikes']  =  array('a' => 'a' );
        }

        $senddata['AllLikes']  = $this->listing_model->GetAllLikesGroup();

  		//$senddata['category'] =  usort($senddata['category'], "cmp");

		
		$this->load->view('listing/categorylisting',$senddata);
	}

	public function GetAllCategory()
	{

		$senddata['Categories']  = $this->listing_model->GetAllCategory();
	}


}
