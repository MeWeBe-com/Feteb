<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class listing extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
         $this->load->library('paypal_lib');
        // $this->data can be accessed from anywhere in the controller.
    } 

    public function index()
	{
        redirect(base_url());
	}

	public function web($id)
	{
        $Senddata['sidebar']  	 =  $this->data;

		$Senddata['listingDetails']  = $this->listing_model->GetListingById($id);

		$this->load->view('listing/web',$Senddata);

	}

	public function offerweb($id)
	{
        $Senddata['sidebar']  	 =  $this->data;

		$Senddata['listingoffer']  = $this->listing_model->GetListingOfferByOfferId($id);

		$this->load->view('listing/offerweb',$Senddata);

	}

	public function Addlisting($package_id = NULL, $id = NULL)
	{

	    if(empty($this->session->userdata('user_id'))) redirect( base_url());

	    if(!empty($this->session->userdata('user_id'))) {
            if ($this->session->userdata('status') == "0") {
                redirect('user/dashboard');
            }
        }

		$Senddata['sidebar']  	 =  $this->data;
		
		$Senddata['Categories']  = $this->listing_model->GetAllCategory();
		$Senddata['PaymentMethods']  = $this->listing_model->GetAllPaymentMethod();

		if(!empty($this->session->userdata('role') == 1)){
			$Senddata['users']  = $this->user_model->GetAllUser();
		}
		
		if(!empty($id)){
			$Senddata['ListingDetails']  = $this->listing_model->GetListingById($id);
            $Senddata['branches'] = $this->listing_model->GetListingBranchesById($id);
		}

		if(!empty($package_id)){
			$Senddata['package_id']  = $package_id;
		}

		$this->load->view('listing/Addlisting',$Senddata);

	}

	public function Details($id)
	{
		
		$Senddata['sidebar']  	 =  $this->data;

		$this->listing_model->UpdateListingViews($id);

		$Senddata['listingDetails']  = $this->listing_model->GetListingById($id);
		$Senddata['listingGallery']  = $this->listing_model->GetListingGalleryById($id);
		$Senddata['listingAwards']   = $this->listing_model->GetListingAwardsById($id);
		$Senddata['listingOffers']   = $this->listing_model->GetListingOffersById($id);
		$Senddata['PaymentMethods']  = $this->listing_model->GetAllPaymentMethod();

		$user_id =  $this->session->userdata('user_id');

		$already =  $this->listing_model->CheckAlreadyFavourite($id,$user_id);

		if(empty($already)){
			$Senddata['already']   = 'No';
		}else{
			$Senddata['already']   = 'Yes';
		}

        $user_id = $this->listing_model->getIPAddress();

        $Senddata['userLikes']  = $this->user_model->GetAllUserLikes($user_id);

        if(empty($Senddata['userLikes'])){
            $Senddata['userLikes']  =  array('a' => 'a' );
        }

        $Senddata['AllLikes']  = $this->listing_model->GetAllLikesGroup();

		$Senddata['comments'] = $this->listing_model->GetAllCommentsByListingID($id);

		$this->listing_model->GetListingOffersById($id);

        $Senddata['branches'] = $this->listing_model->GetListingBranchesById($id);

        if(empty($Senddata['listingDetails']))  redirect(base_url());

		$this->load->view('listing/viewlisting',$Senddata);

	}

	public function AddNewListing()
	{
		
		$data = $this->input->post();

		if(!empty($data['listing_id'])){

			$listing_id = $data['listing_id'];

			$Posteddata['title']  = $data['title'];
			$Posteddata['category_id']  = $data['category_id'];
			$Posteddata['user_id']  = $data['user_id'];
			$Posteddata['description']  = $data['description'];
			$Posteddata['number']  = $data['number'];
			$Posteddata['number_two'] = $data['number_two'];
			$Posteddata['website'] = $data['website'];

			if(!empty($data['youtube'])){
                $Posteddata['youtube'] = $data['youtube'];
            }

            if(!empty($data['pageoption'])){
                $Posteddata['pageoption']  = $data['pageoption'];
            }else{
                $Posteddata['pageoption']  = '0';
            }

			$Posteddata['street']  = $data['street'];
            $Posteddata['state']   = $data['state'];

			$Posteddata['zip_code']  = $data['zip_code'];
			$Posteddata['city']  = $data['city'];

			if(!empty($_FILES['listing_img']['name'])){
			
				$file_name = $_FILES['listing_img']['name'];
				$file_tmp 	 = $_FILES['listing_img']['tmp_name'];

				$ext = pathinfo($file_name, PATHINFO_EXTENSION);
				$allowed = array('jpg','png','gif','jpeg','bmp','svg','JPEG');
				
				if(!in_array( $ext, $allowed ) ) {
					$data['error'] = "yes";
				}else{
					if(!empty($file_name)){
						move_uploaded_file($file_tmp,"uploads/listing/".$file_name);
					}else{

					}
				}

				$Posteddata['listing_image']  = $file_name;
			}

			$Posteddata['long']  = $data['long'];
			$Posteddata['lat']  = $data['lat'];

			$opening = new stdClass();
			foreach($data['opening'] as $key => $days){
				$alldatas->$key->start_time = $days['start_time'];
				$alldatas->$key->end_time   = $days['end_time'];
			}

			$opening_hours = json_encode($alldatas);
			$Posteddata['opening_hours']  = $opening_hours;

			$payment = new stdClass();
			foreach($data['payment'] as $key => $payment){
				$alldata->$key = $payment;
			}

			$payment = json_encode($alldata);
			$Posteddata['payment_method']  = $payment;

			$this->listing_model->UpdateNewListing($Posteddata,$listing_id);

            foreach($data['branch'] as $address){
                if(empty($address['id'])){
                    $Branch['listing_id'] = $listing_id;
                    $Branch['lat'] = $address['lat'];
                    $Branch['lng'] = $address['lng'];
                    $Branch['number'] = $address['number'];
                    $Branch['number_two'] = $address['number_two'];

                    $Branch['street'] = $address['street'];
                    $Branch['city'] = $address['city'];
                    $Branch['zipcode'] = $address['zipcode'];
                    $this->listing_model->AddNewBusiness($Branch);
                }else{
                    $Branch['listing_id'] = $listing_id;
                    $Branch['lat'] = $address['lat'];
                    $Branch['lng'] = $address['lng'];
                    $Branch['number'] = $address['number'];
                    $Branch['number_two'] = $address['number_two'];

                    $Branch['street'] = $address['street'];
                    $Branch['city'] = $address['city'];
                    $Branch['zipcode'] = $address['zipcode'];
                    $this->listing_model->UpdateBusinessBranch($Branch,$address['id']);

                }


            }
		
		}else{

			$Posteddata['title']  = $data['title'];
			$Posteddata['category_id']  = $data['category_id'];
			$Posteddata['user_id']  = $data['user_id'];
			$Posteddata['description']  = $data['description'];
			$Posteddata['number']  = $data['number'];
			$Posteddata['number_two']  = $data['number_two'];
			$Posteddata['website']  = $data['website'];
			$Posteddata['street']  = $data['street'];
            $Posteddata['state']   = $data['state'];

            if(!empty($data['youtube'])){
                $Posteddata['youtube']  = $data['youtube'];
            }


            if(!empty($data['pageoption'])){
                $Posteddata['pageoption']  = $data['pageoption'];
            }else{
                $Posteddata['pageoption']  = '0';
            }


			$Posteddata['zip_code']  = $data['zip_code'];
			$Posteddata['city']  = $data['city'];

            if(!empty($_FILES['listing_img']['name'])){

                $file_name = $_FILES['listing_img']['name'];
                $file_tmp 	 = $_FILES['listing_img']['tmp_name'];

                $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                $allowed = array('jpg','png','gif','jpeg','bmp','svg','JPEG');

                if(!in_array( $ext, $allowed ) ) {
                    $data['error'] = "yes";
                }else{
                    if(!empty($file_name)){
                     move_uploaded_file($file_tmp,"uploads/listing/".$file_name);
                    }
                }

                $Posteddata['listing_image']  = $file_name;
            }

			$Posteddata['long']  = $data['long'];
			$Posteddata['lat']  = $data['lat'];

			$opening = new stdClass();

			if(!empty($data['opening'] )){
				foreach($data['opening'] as $key => $days){
					$alldatas->$key->start_time = $days['start_time'];
					$alldatas->$key->end_time   = $days['end_time'];
				}

				$opening_hours = json_encode($alldatas);
			}else{
				$opening_hours = '';
			}

			$Posteddata['opening_hours']  = $opening_hours;

			$payment = new stdClass();
			foreach($data['payment'] as $key => $payment){
				$alldata->$key = $payment;
			}

			$payment = json_encode($alldata);
			$Posteddata['payment_method']  = $payment;

			$listing_id =  $this->listing_model->AddNewListing($Posteddata);

			foreach($data['branch'] as $address){
			    $Branch['listing_id'] = $listing_id;
                $Branch['lat'] = $address['lat'];
                $Branch['lng'] = $address['lng'];

                $Branch['number'] = $address['number'];
                $Branch['number_two'] = $address['number_two'];

                $Branch['street'] = $address['street'];
                $Branch['city'] = $address['city'];
                $Branch['zipcode'] = $address['zipcode'];

                $this->listing_model->AddNewBusiness($Branch);

            }

			// c4ca4238a0b923820dcc509a6f75849b package _ 1
			// c81e728d9d4c2f636f067f89cc14862c package _ 2
			// eccbc87e4b5ce2fe28308fd9f2a7baf3 package _ 3

			if($data['package_id'] == 'c81e728d9d4c2f636f067f89cc14862c'){
				redirect('payment/buyListing/2/'.$listing_id);
			}

			if($data['package_id'] == 'eccbc87e4b5ce2fe28308fd9f2a7baf3'){
				redirect('payment/buyListing/3/'.$listing_id);
			}

		}

		redirect('listing/Details/'.$listing_id);

	}

	public function AddlistingOffers($listing_id = NULL,$offer_id = NULL)
	{

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$Senddata['sidebar']  	 =  $this->data;
		
		$Senddata['Listing_id']  = $listing_id;

		if(!empty($offer_id)){
			$Senddata['ListingDetails']  = $this->listing_model->GetListingOfferByOfferId($offer_id);
		}

        if(!empty($listing_id)){
            $Senddata['Listing_Details']  = $this->listing_model->GetListingById($listing_id);

        }

		$this->load->view('listing/Addoffer',$Senddata);

	}

	public function AddNewListingOffer()
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

      	$data = $this->input->post();


		if(!empty($data['offer_id'])){
			$Posteddata['offer_title']  = $data['offer_title'];
			$Posteddata['listing_id']  = $data['listing_id'];
			$Posteddata['offer_description']  = $data['offer_description'];

            if(!empty($_FILES['offer_image']['name'])){

                $file_name = $_FILES['offer_image']['name'];
                $file_tmp 	 = $_FILES['offer_image']['tmp_name'];

                $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                $allowed = array('jpg','png','gif','jpeg','bmp','svg','JPEG');

                if(!in_array( $ext, $allowed ) ) {
                    $data['error'] = "yes";
                }else{
                    if(!empty($file_name)){
                        move_uploaded_file($file_tmp,"uploads/offers/".$file_name);
                    }
                }

                $Posteddata['offer_image']  = $file_name;
            }

            $Posteddata['offer_link']  = $data['offer_link'];
			
			$listing_id =  $this->listing_model->UpdateListingOffer($Posteddata,$data['offer_id']);

			redirect('listing/ManageOffers/'.$data['listing_id']);

		}else{
			$Posteddata['offer_title']  = $data['offer_title'];
            $Posteddata['listing_id']  = $data['listing_id'];


            $Posteddata['offer_description']  = $data['offer_description'];

            if(!empty($_FILES['offer_image']['name'])){

                $file_name = $_FILES['offer_image']['name'];
                $file_tmp 	 = $_FILES['offer_image']['tmp_name'];

                $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                $allowed = array('jpg','png','gif','jpeg','bmp','svg','JPEG');

                if(!in_array( $ext, $allowed ) ) {
                    $data['error'] = "yes";
                }else{
                    if(!empty($file_name)){
                        move_uploaded_file($file_tmp,"uploads/offers/".$file_name);
                    }
                }

                $Posteddata['offer_image']  = $file_name;
            }else{
                $Posteddata['offer_image']  = '';
            }

            $Posteddata['offer_link']  = $data['offer_link'];
            $listing_id =  $this->listing_model->AddNewListingOffer($Posteddata);

		redirect('listing/ManageOffers/'.$data['listing_id']);

		}


	}

	public function UploadGalleryImages($id)
	{
		
		$file_name = $_FILES['file']['name'];
	    $file_tmp 	 = $_FILES['file']['tmp_name'];

	    if(!empty($file_name)){
	        move_uploaded_file($file_tmp,"uploads/listing/".$file_name);
	    }

	    $Posteddata['listing_id'] = $id;
	    $Posteddata['gallery'] = $file_name;

	    $this->listing_model->UploadGalleryImages($Posteddata);

	    echo "Done";
	}

	public function UploadAwardsImages($id)
	{
		
		$file_name = $_FILES['file']['name'];
	    $file_tmp 	 = $_FILES['file']['tmp_name'];

	    if(!empty($file_name)){
	        move_uploaded_file($file_tmp,"uploads/listing/".$file_name);
	    }

	    $Posteddata['listing_id'] = $id;
	    $Posteddata['awards'] = $file_name;

	    $this->listing_model->UploadAwardImages($Posteddata);

	    echo "Done";
	}

	public function ManageGallery($id)
	{

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$Senddata['sidebar']  	 =  $this->data;
	    $Senddata['Images'] = $this->listing_model->GetGalleryPhotosById($id);
	    $Senddata['listing_id'] = $id;

		if(empty($Senddata['Images'])){
			redirect( base_url('listing/AddGallery/'.$id));
		}

        if(!empty($id)){
            $Senddata['ListingDetails']  = $this->listing_model->GetListingById($id);
        }

	    $this->load->view('listing/managegallery',$Senddata);
	}

	public function ManageAwards($id)
	{

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$Senddata['sidebar']  	 =  $this->data;
	    $Senddata['Awards'] = $this->listing_model->GetListingAwardsById($id);
	    $Senddata['listing_id'] = $id;

		if(empty($Senddata['Awards'])){
			redirect( base_url('listing/AddAwards/'.$id));
		}

        if(!empty($id)){
            $Senddata['ListingDetails']  = $this->listing_model->GetListingById($id);
        }

	    $this->load->view('listing/manageawards',$Senddata);
	}

	public function AddGallery($id = NULL)
	{

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$Senddata['sidebar']  	 =  $this->data;
		$Senddata['listing_id']  	 =  $id;

        if(!empty($id)){
            $Senddata['ListingDetails']  = $this->listing_model->GetListingById($id);
        }

		$Senddata['listing_gallery']  	 =   $this->listing_model->GetListingGalleryById($id);

		$this->load->view('listing/Addgallery',$Senddata);

	}

	public function AddAwards($id = NULL)
	{

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$Senddata['sidebar']  	 =  $this->data;
		$Senddata['listing_id']  	 =  $id;

        if(!empty($id)){
            $Senddata['ListingDetails']  = $this->listing_model->GetListingById($id);
        }

		$Senddata['listing_gallery']  	 =   $this->listing_model->GetListingAwardsById($id);

		$this->load->view('listing/Addawards',$Senddata);

	}

	public function AddgalleryForm($id = NULL)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		redirect('listing/ManageGallery/'.$id);

	}

	public function AddAwardsForm($id = NULL)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		redirect('listing/ManageAwards/'.$id);

	}

	public function DeleteListingGalleryById($id = NULL)
	{

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$this->listing_model->DeleteGalleryById($id);
		echo "Done";

	}

    public function DeleteListingBranch($id = NULL)
    {

        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

        $this->listing_model->DeleteListingBranchById($id);
        echo "AddNewListing";

    }



	public function DeleteListingAwardsById($id = NULL)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$this->listing_model->DeleteAwardById($id);
		echo "Done";

	}

	public function DeleteListingOfferById($id = NULL)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$this->listing_model->DeleteOfferById($id);
		echo "Done";

	}

	public function DeleteListingById($id = NULL)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$this->listing_model->DeleteListingById($id);
		echo "Done";

	}

	public function ManageOffers($id)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$Senddata['sidebar']  	=  $this->data;
	    $Senddata['offers'] 	= $this->listing_model->GetListingOffersById($id);
	    $Senddata['listing_id'] = $id;

		if(empty($Senddata['offers'])){
			redirect( base_url('listing/AddlistingOffers/'.$id));
		}

        if(!empty($id)){
            $Senddata['ListingDetails']  = $this->listing_model->GetListingById($id);
        }

	    $this->load->view('listing/manageoffers',$Senddata);
	}

	public function AddtoFavourite($listing_id,$user_id)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$already =  $this->listing_model->CheckAlreadyFavourite($listing_id,$user_id);

		if(empty($already)){

			$Posteddata['listing_id'] = $listing_id;
			$Posteddata['user_id'] = $user_id;

			$this->listing_model->AddToUserFavourite($Posteddata);
			echo "Done";
		}else{
			echo "Already Added";
		}
	}

	public function RemoveFavourite($listing_id,$user_id)
	{
        if(empty($this->session->userdata('user_id'))){
            redirect( base_url());
        };

		$this->listing_model->DeleteFavourites($listing_id,$user_id);
		echo "Done";
	}

    public function AddLike($listing_id)
	{
        $user_id = $this->listing_model->getIPAddress();
		$already =  $this->listing_model->CheckAlreadyLike($listing_id,$user_id);

		if(empty($already)){

			$Posteddata['listing_id'] = $listing_id;
			$Posteddata['user_id'] = $user_id;

			$this->listing_model->AddUserLike($Posteddata);
			
			echo "Done";
		}else{

            echo "Already";
		}
	}

	public function RemoveLike($listing_id)
	{
        $user_id = $this->listing_model->getIPAddress();

		$this->listing_model->DeleteLike($listing_id,$user_id);
        echo "Done";
	}

	public function AddComments()
	{

		$AdminDetails = $this->user_model->GetUserDetails('1');

		
		$data = $this->input->post();

		$Posteddata['listing_id'] 	= $data['listing_id'];

		$Posteddata['user_name'] 	= $data['user_name'];
		$Posteddata['user_email'] 	= $data['user_email'];
		$Posteddata['review_title'] = $data['review_title'];
		$Posteddata['review_text'] 	= $data['review_text'];

		$comments =  $this->listing_model->AddListingComments($Posteddata);


		$Html  = "<div>Dear Admin,</div> <br /> ";
	    $Html .= "<div>".$data['user_name']." has been added a comment on the listing</div><br />";
	    
	    $Html .= "<div>Email: ".$data['user_email']."</div>";
	    $Html .= "<div>Title: ".$data['review_title']."</div>";
	    $Html .= "<div>Review: ".$data['review_text']."</div> <br />";
	    
	    $Html .= "<div><a href='".base_url()."listing/PublishCommentById/".$comments."/".$data['listing_id']."'>Click Here </a> to Publish this comment please click on the below link, otherwise ignore this.</div> ";

		 $this->load->library('email');
	     $this->email->from('yaze.live@gmail.com', 'Feteb.com NoReply');
	     $this->email->set_mailtype("html");
	     $this->email->to($AdminDetails[0]->user_email);
        //$this->email->to('haseeb.idevation@gmail.com');
	     $this->email->subject("Comment Notification");
	     $this->email->message($Html);
	     $sent = $this->email->send();


		if(!empty($comments)){
			redirect('listing/Details/'.$data['listing_id'].'?Done');
		}
	}

	public function GetAllComments($id)
	{
		
		$comments =  $this->listing_model->GetAllCommentsByListingID($id);
	}

	public function AddNewComments()
	{
		
		$data = $this->input->post();

		if(!empty($data['review_id'])){
		
			$review_id = $data['review_id'];

			$Posteddata['listing_id']   = $data['listing_id'];
			$Posteddata['user_name']  	= $data['user_name'];
			$Posteddata['user_email']  	= $data['user_email'];

			$Posteddata['review_title'] = $data['review_title'];
			$Posteddata['review_text']  = $data['review_text'];

			$Posteddata['review_status']  = $data['review_status'];

			
			
			$this->listing_model->UpdateNewReview($Posteddata,$review_id);
		
		}else{
			
			$Posteddata['listing_id']   = $data['listing_id'];
			$Posteddata['user_name']  	= $data['user_name'];
			$Posteddata['user_email']  	= $data['user_email'];

			$Posteddata['review_title'] = $data['review_title'];
			$Posteddata['review_text']  = $data['review_text'];
			$Posteddata['review_status']  = $data['review_status'];

			$listing_id =  $this->listing_model->AddListingComments($Posteddata);
		}

		redirect('admin/Comments/');

	}

	public function Pricing()
	{

		$Senddata['sidebar']  	=  $this->data;
		$this->load->view('listing/pricing',$Senddata);

	}

	    function buyListing($id){

        //Set variables for paypal form

        $returnURL = base_url().'paypal/success'; //payment success url

        $failURL = base_url().'paypal/fail'; //payment fail url

        $notifyURL = base_url().'paypal/ipn'; //ipn url

        //get particular product data

       // $product = $this->product->getProducts($id);

        $userID = 1; //current user id

        $logo = base_url().'Your_logo_url';

        $this->paypal_lib->add_field('return', $returnURL);

        $this->paypal_lib->add_field('fail_return', $failURL);

        $this->paypal_lib->add_field('notify_url', $notifyURL);

        $this->paypal_lib->add_field('item_name', 'Standard');

        $this->paypal_lib->add_field('custom', $userID);

        $this->paypal_lib->add_field('item_number', '2');

        $this->paypal_lib->add_field('amount',  '2');        

        $this->paypal_lib->image($logo);

        $this->paypal_lib->paypal_auto_form();

    }

    public function PublishCommentById($review_id,$listing_id)
	{
		
		$comments =  $this->listing_model->PublishCommentById($review_id);

		redirect('listing/Details/'.$listing_id);
	}

    public function AddLocation()
    {
          $lat = $this->input->get('lat');
         $long = $this->input->get('long');

        $this->session->set_userdata('lat',$lat);
        $this->session->set_userdata('long',$long);

    }

    function getLatLong($code){
        //$mapsApiKey = 'AIzaSyCwKnW3AgK8oabnHVDU9CuNqU1O-AknGS8';
        $mapsApiKey = 'AIzaSyBtGPJeKV8bZQuM73Yr97Q_FNKBqEnkDJ4';
        $query = "http://maps.google.co.uk/maps/geo?q=".urlencode($code).'&output=json&key='.$mapsApiKey;

        $data = file_get_contents($query);
        // if data returned
        if($data){
            // convert into readable format
            $data = json_decode($data);
            $long = $data->Placemark[0]->Point->coordinates[0];
            $lat = $data->Placemark[0]->Point->coordinates[1];
            return array('Latitude'=>$lat,'Longitude'=>$long);
        }else{
            return false;
        }
    }

	##Crawlers

	function GetAllCategoriesLink(){
        $url = 'https://www.muslimbusinesses.co.uk/muslim-directory';
		
		$html = new DOMDocument();
		@$html->loadHTMLFile($url);
		$xpath = new DOMXPath($html);
		$nodelist = $xpath->query("//div[@class='category span6']/h2/a/@href");

		foreach ($nodelist as $n) {
			$link[] = "https://www.muslimbusinesses.co.uk".$n->nodeValue . "\n";
		} 

		$nodelist = $xpath->query("//div[@class='category span6']/h2/a");

		foreach ($nodelist as $n) {
			$titles[] = $n->nodeValue;
		}

		foreach($titles as $key => $title){
			$Posteddata['title'] = $title;
			$Posteddata['link'] = $link[$key];

			$this->listing_model->crawler_category($Posteddata);
		}
    }

	function GetInnerLinks(){

		$datas = $this->listing_model->GetCrawlerCategory();

		foreach($datas as $data){ 

			$url = $data->link;
		
			$html = new DOMDocument();
			@$html->loadHTMLFile($url);
			$xpath = new DOMXPath($html);
			$nodelist = $xpath->query("//div[@class='span6']/a/@href");

			foreach ($nodelist as $n) {
				$link[] = "https://www.muslimbusinesses.co.uk".$n->nodeValue;
			} 

			$nodelist = $xpath->query("//div[@class='span6']/a");

			foreach ($nodelist as $n) {
				$titles[] = $n->nodeValue;
			}

			foreach($titles as $key => $title){
				$Posteddata['category_id'] = $data->category_id;
				$Posteddata['title'] = $title;
				$Posteddata['link'] = $link[$key];
				$id = $this->listing_model->inner_crawler_category($Posteddata);

			}

		}
        
    }

	function PostedData(){

		$method = $this->input->server('REQUEST_METHOD');
        if ($method == 'POST') {
            $datas = json_decode(trim(file_get_contents('php://input')), true);
		}

		foreach($datas as $key => $data){
			$category_exist = $this->listing_model->category_exist($data['category_id']);
			if(empty($category_exist)){
				$Posteddata['category_id'] = $data['category_id'];
				$Posteddata['title'] = $data['title'];
				$Posteddata['link'] = urldecode($data['link']);
				echo $id = $this->listing_model->inner_crawler_category($Posteddata);
			}
		}
    }

	function PostedDatalink(){

		$method = $this->input->server('REQUEST_METHOD');
        if ($method == 'POST') {
            $datas = json_decode(trim(file_get_contents('php://input')), true);
		}
		foreach($datas as $key => $data){
			$link_exist = $this->listing_model->link_exist($data['link']);
				if(empty($link_exist)){
					$Posteddata['category_id'] = $data['category_id'];
					$Posteddata['link'] = urldecode($data['link']);
					echo $id = $this->listing_model->addpage_link($Posteddata);

					

				}
		}

		$this->listing_model->UpdateInnerCrawler($data['id']);
    }

	function GetAllLinks($id = Null){

		 $datas = $this->listing_model->GetInnerCrawlerCategoryOnly($id);

		 foreach($datas as $key => $data){
			$Posteddata[$key]['id'] = $data->id;
			$Posteddata[$key]['category_id'] = $data->category_id;
			$Posteddata[$key]['links'] = $data->link;
		 }

		 print_r(json_encode($Posteddata));
				
    }

	
	function GetListingLink(){

		$datas = $this->listing_model->GetInnerCrawlerCategory();

		foreach($datas as $data){

			$url = $data->link;
		
			$html = new DOMDocument();
			@$html->loadHTMLFile($url);
			$xpath = new DOMXPath($html);
			$nodelist = $xpath->query("//div[@class='listing-summary span12']/div[@class='header']/h3/a/@href");

			print_r($nodelist);
			foreach ($nodelist as $n) {
				$links[] = "https://www.muslimbusinesses.co.uk".$n->nodeValue;
			} 

			foreach($links as $key => $link){
				$link_exist = $this->listing_model->link_exist($link);
				if(empty($link_exist)){
					$Posteddata['category_id'] = $data->category_id;
					$Posteddata['link'] = $link;
	
					$this->listing_model->addpage_link($Posteddata);
				}
			}
		}
    }

	function GetNewListingLink(){

		$loops = file_get_contents('https://www.feteb.com/listing/GetAllLinks');
   	
		$loops = json_decode($loops);
		
		foreach($loops as $loop){
			
			$url = $loop->link;
			$id = $loop->id;
			$category_id = $loop->category_id;
			
			$html = new DOMDocument();
    		@$html->loadHTMLFile($url);
    		$xpath = new DOMXPath($html);
            
			$nodelist = $xpath->query("//div[@class='header']/h3/a/@href");
			
			
			foreach ($nodelist as $n) {
				$links[] = "https://www.muslimbusinesses.co.uk".$n->nodeValue;
			} 

			foreach($links as $key => $link){
			    $Posteddata[$key]['id'] = $id;
				$Posteddata[$key]['category_id'] = $category_id;
				$Posteddata[$key]['link'] = urlencode($link);
			}
			
		
		    $ch = curl_init('https://www.feteb.com/listing/PostedDatalink'); 
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($Posteddata));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $result = curl_exec($ch);
            curl_close($ch);
			
		}
    }




	function GetPageDetails(){
        $url = 'https://www.muslimbusinesses.co.uk/muslim-directory/muslim-business-services/Muslim-Accountancy/222';
		
		$html = new DOMDocument();
		@$html->loadHTMLFile($url);
		$xpath = new DOMXPath($html);
		$titlelist = $xpath->query("//div[@id='listing']/h2[@class='row-fluid']/span");

		foreach ($titlelist as $n) {
			$post['title'] = $n->nodeValue ;
		}

		$desclist = $xpath->query("//div[@class='listing-desc']/span");
		foreach ($desclist as $n) {
			$post['description'] = $n->nodeValue ;
		}

		$imagelist = $xpath->query("//div/img[@id='mainimage']/@src");
		foreach ($imagelist as $n) {
			

			$info = pathinfo($n->nodeValue);
            $contents = @file_get_contents($n->nodeValue);

            $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $newname = substr(str_shuffle($permitted_chars), 0, 16).'.png';

            $file = 'uploads/listing/' .$newname;
            @file_put_contents($file, $contents);

			$post['listing_image'] = $newname;
		}

		$addresslist = $xpath->query("//div[@id='field_4']/div[@class='output']");
		foreach ($addresslist as $n) {
			
			$data = file_get_contents('https://maps.google.com/maps/api/geocode/json?address='.urlencode($n->nodeValue).'&key=AIzaSyBtGPJeKV8bZQuM73Yr97Q_FNKBqEnkDJ4'); 
			$dataarray = json_decode($data);
			
			$address = $dataarray->results[0]->formatted_address;
            $res = explode(",",$address);
             
            $post['street'] = $res[0];
			$post['city']   = $res[count($res) - 3];
			$post['state']  = $dataarray->results[0]->address_components[4]->long_name;
			$post['zipcode'] = $res[count($res) - 2];
			
			$post['full_address'] = $address;

		}

		$phonelist = $xpath->query("//div[@id='field_9']/div[@class='output']");
		foreach ($phonelist as $n) {
			$post['number'] = $n->nodeValue ;
		}

		$weblist = $xpath->query("//div[@id='field_12']/div[@class='output']/a");
		foreach ($weblist as $n) {
			$post['website'] = $n->nodeValue ;
		}

		$post['featured'] = "0" ;
		$post['promoting'] = "0" ;
		$post['payment_type'] = "0" ;
		$post['views'] = "0" ;

		print_r($post);
		exit;
		
    }

	function SavePageDetails(){

		$method = $this->input->server('REQUEST_METHOD');
        if ($method == 'POST') {
            $datas = json_decode(trim(file_get_contents('php://input')), true);
		}
		foreach($datas as $key => $data){
			$link_exist = $this->listing_model->link_exist($data['title']);
				if(empty($link_exist)){
					$Posteddata['category_id'] = $data['category_id'];
					$Posteddata['title'] = $data['title'];
					$Posteddata['description'] = $data['description'];

					$info = pathinfo($data['listing_image']);
					$contents = @file_get_contents($data['listing_image']);

					$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
					$newname = substr(str_shuffle($permitted_chars), 0, 16).'.png';

					$file = 'uploads/listing/' .$newname;
					@file_put_contents($file, $contents);

					$Posteddata['listing_image'] = $newname;
					$Posteddata['street'] = $data['street'];
					$Posteddata['city']   = $data['city'];
					$Posteddata['state']  = $data['state'];
					$Posteddata['zipcode'] = $data['zipcode'];
					$Posteddata['full_address'] = $data['full_address'];

					$Posteddata['lat'] = $data['lat'];
					$Posteddata['long'] = $data['long'];

					$Posteddata['number'] = $data['number'];
					$Posteddata['website'] = $data['website'];

					echo $id = $this->listing_model->addpage_details($Posteddata);
				}
		}

    }
	
}
