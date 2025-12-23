<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class admin extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
        // $this->data can be accessed from anywhere in the controller.
    } 
	 
	 
	public function index()
	{
	    if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        if($this->session->userdata('role') != 1){
            redirect('home');
        }
		
		$Senddata['sidebar'] = $this->data;

		$Senddata['Users']  = $this->user_model->GetAllUser();
		
		$this->load->view('admin/adminHome',$Senddata);
	}


	public function Listing()
		{
			$Senddata['sidebar'] = $this->data;

			$Senddata['Listing']  = $this->user_model->GetAllUserListings();
			
			$this->load->view('admin/adminListing',$Senddata);
		}

	public function Comments()
		{
			$Senddata['sidebar'] = $this->data;

			$Senddata['ListingReviews']  = $this->listing_model->GetAllListingReviews();
			
			
			$this->load->view('listing/managereview',$Senddata);
		}

	public function AddComments($id = NULL)
		{
			$Senddata['sidebar'] = $this->data;

			if(!empty($id)){
				$Senddata['Comments']  = $this->listing_model->GetCommentById($id);
			}
			
			$Senddata['Listings']  = $this->listing_model->GetAllListing();
			
			$this->load->view('listing/Addreview',$Senddata);
		}

    public function BulKUser()
    {
        if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        $listings = $this->input->post('users');

        foreach($listings as $listing){
            $this->user_model->DeleteUserById($listing);
        }

        redirect('admin/');
    }

    public function Packages()
    {
        if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        $Senddata['Packages']  = $this->listing_model->GetAllPackages();

        $this->load->view('packages/packagelist',$Senddata);
    }

    public function AddPackage($id = NULL)
    {
        if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        $Senddata['PackageId']  = $id;

        $Senddata['PackageDetails']  = $this->listing_model->GetPackageById($id);

        $this->load->view('packages/Addpackage',$Senddata);
    }

    public function AddPackageForm()
    {
        if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        $GetData = $this->input->post();

        $saved['package_amount']      = $GetData['package_amount'];
        $saved['package_title']       = $GetData['package_title'];
        $saved['package_duration']    = $GetData['package_duration'];
        $saved['package_description'] = $GetData['package_description'];

        $saved['business_listing'] = isset($GetData['business_listing']) ? $GetData['business_listing']  :  0;
        $saved['business_offers']  = isset($GetData['business_offers'])  ? $GetData['business_offers']   :  0;
        $saved['business_awards']  = isset($GetData['business_awards'])  ? $GetData['business_awards']   :  0;
        $saved['business_gallery'] = isset($GetData['business_gallery']) ? $GetData['business_gallery']  :  0;
        $saved['business_profile'] = isset($GetData['business_profile']) ? $GetData['business_profile']  :  0;
        $saved['top_of_category']  = isset($GetData['top_of_category'])  ? $GetData['top_of_category']   :  0;
        $saved['homepage_feature'] = isset($GetData['homepage_feature']) ? $GetData['homepage_feature']  :  0;

        if(empty($GetData['package_id'])){
            $this->listing_model->AddNewPackage($saved);
            redirect('admin/Packages'.'?Inserted');
        }else{
            $this->listing_model->UpdatePackage($saved,$GetData['package_id']);
            redirect('admin/Packages'.'?Updated');
        }

    }





}
