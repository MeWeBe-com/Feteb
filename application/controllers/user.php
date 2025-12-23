<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class user extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
		$this->load->library('form_validation');
        // $this->data can be accessed from anywhere in the controller.
    } 
	 
	public function index()
	{
		
	}

	public function register()
	{

	    if(!empty($this->session->userdata('user_id'))){
	        redirect('user/dashboard');
        }

        $Senddata['sidebar'] = $this->data;
		$this->load->view('user/signup',$Senddata);
	}

	public function login()
	{
	    redirect('home');
	}

	function getToken($length){
		$token = "";
		$codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$codeAlphabet.= "abcdefghijklmnopqrstuvwxyz";
		$codeAlphabet.= "0123456789";
		$max = strlen($codeAlphabet);

		for ($i=0; $i < $length; $i++) {
			$token .= $codeAlphabet[random_int(0, $max-1)];
		}

		return $token;
	}


	public function mail()
	{
        $Content = array();

        $Content['heading'] = "Dear Sir / Madam";
        $Content['secondHeading'] = "Thanks for creating a Feteb live account!";

        $Content['TextLineOne'] = "You can now login in with the email address: haseeb.idevation@gmail.com.";
        $Content['TextLineTwo'] = "To finish the registration process, you just need to verify your email address.";

        $Content['TextLineThree'] = "<a href='".base_url()."user/VerifyUserEmail/asdfasdfasdfasdfasdf'>Verify Email Address</a>";

        $data['to'] = "haseeb.idevation@gmail.com";
        $data['subject'] = 'Verify Email Address - Feteb.com';
        $data['body'] = $this->load->view('emails/generalEmail',$Content, true);
        $this->event->email($data);

	}

	public function registeruser()
	{
		$data = $this->input->post();

		$this->form_validation->set_rules('user_name', 'Username', array('required', 'min_length[3]'));
		$this->form_validation->set_rules('user_email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('phone', 'phone', 'numeric');

		if ($this->form_validation->run() == FALSE) {
			
			$Senddata['sidebar'] = $this->data;
			$this->load->view('user/signup',$Senddata);
		} else {
			$PostedData['user_name'] = $data['user_name'];
		$PostedData['phone'] = $data['phone'];
		$PostedData['user_email'] = $data['user_email'];
		$PostedData['user_password'] = md5($data['user_password']); 

		$token = $this->getToken(14);

		$PostedData['user_token'] = $token;

        $Content = array();

        $Content['heading'] = "Dear Sir / Madam";
        $Content['secondHeading'] = "Thanks for creating a Feteb live account!";

        $Content['TextLineOne'] = "You can now login in with the email address: ".$data['user_email'];
        $Content['TextLineTwo'] = "To finish the registration process, you just need to verify your email address.";

        $Content['TextLineThree'] = "<a href='".base_url()."user/VerifyUserEmail/".$token."'>Verify Email Address</a>";

        $data['to'] = $data['user_email'];
        $data['subject'] = 'Verify Email Address - Feteb.com';
        $data['body'] = $this->load->view('emails/generalEmail',$Content, true);
        $this->event->email($data);


	     $user = $this->user_model->AddNewUser($PostedData);
			
		if($user != 'Fail'){
			redirect('home?Success');
		}else{
			redirect('home?Fail');
		}
		}

		
	}

	public function VerifyUserEmail($token)
	{

			$user = $this->user_model->UpdateUserWithToken($token);
            $this->session->set_userdata('status','1');

			redirect('home'."?active");
	}


	public function Verify()
	{
		$data = $this->input->post();

		$email = $data['user_email'];
		$password = md5($data['user_password']);

		$user = $this->user_model->userLogin($email,$password);

		if(!empty($user)){

	        $UserDetails = array();
			$UserDetails["user_id"] = $user[0]->user_id;
			$UserDetails["user_name"] 	= $user[0]->user_name;
			$UserDetails["user_email"] 	= $user[0]->user_email;

			if(!empty($user[0]->profile_pic)){
                $UserDetails["profile_pic"] = $user[0]->profile_pic;
            }else{
                $UserDetails["profile_pic"] = 'avatar.png';
            }

			$UserDetails["phone"] 		= $user[0]->phone;
			$UserDetails["status"] 		= $user[0]->status;
			$UserDetails["role"] 		= $user[0]->role;
			$UserDetails["theme_mode"]  = $user[0]->theme_mode;

			$this->session->set_userdata($UserDetails);

			redirect('home');

        }else{
			redirect('home'."?usernotfound");
        }
	
	}

	public function VerifyWithGoogle($email,$google_id)
	{
		$user = $this->user_model->userLoginWithGoogle($email,$google_id);

		if(!empty($user)){

	        $UserDetails = array();
			$UserDetails["user_id"]     = $user[0]->user_id;
			$UserDetails["user_name"] 	= $user[0]->user_name;
			$UserDetails["user_email"] 	= $user[0]->user_email;
			$UserDetails["profile_pic"] = $user[0]->profile_pic;
			$UserDetails["status"] 		= $user[0]->status;
			$UserDetails["role"] 		= $user[0]->role;

			$this->session->set_userdata($UserDetails);

			redirect('home');

        }else{
			redirect('home'."?usernotfound");
        }
	
	}

	public function logout()
	{
		$this->session->sess_destroy();
		
		redirect('home');
	}

	public function profile()
	{

		if(empty($this->session->userdata('user_id'))){
			redirect('home');
		}

		$Senddata['sidebar'] = $this->data;

		$Senddata['userdetails'] = $this->user_model->GetUserDetails($this->session->userdata('user_id'));

		
		$this->load->view('user/profile',$Senddata);
	}

	public function AddUser($id = NULL)
	{

		if(empty($this->session->userdata('user_id'))){
			redirect('home');
		}

        if($this->session->userdata('role') == '0'){
            if($id != $this->session->userdata('user_id')){
                redirect('home');
            }
        }

		$Senddata['sidebar'] = $this->data;

		if(!empty($id)){
			$Senddata['UserDetails']  = $this->user_model->GetUserById($id);
		}

		
		$this->load->view('user/Adduser',$Senddata);
	}

	public function AddNewUser()
	{
		$data = $this->input->post();

		if(!empty($data['user_id'])){

			$Posteddata['user_name']  = $data['user_name'];
			$Posteddata['user_email']  = $data['user_email'];

			if(!empty($data['user_password'])){
				$Posteddata['user_password']  = md5($data['user_password']);
			}

			$Posteddata['postcode']  = $data['postcode'];
			$Posteddata['phone']  = $data['phone'];

			if(!empty($_FILES['profile_pic']['name'])){
				$file_name = $_FILES['profile_pic']['name'];
		        $file_tmp 	 = $_FILES['profile_pic']['tmp_name'];

				$ext = pathinfo($file_name, PATHINFO_EXTENSION);
				$allowed = array('jpg','png','gif','jpeg','bmp','svg','JPEG');
				
		      
				if(!in_array( $ext, $allowed ) ) {
					$data['error'] = "yes";
				}else{
					if(!empty($file_name)){
		        	 move_uploaded_file($file_tmp,"uploads/profile/".$file_name);
		        	}
				}

				$Posteddata['profile_pic']  = $file_name;
                $this->session->set_userdata('profile_pic',$file_name);
			}

			
			$user_id =  $this->user_model->UpdateUser($Posteddata,$data['user_id']);

		}else{
			$Posteddata['user_name']  = $data['user_name'];
			$Posteddata['user_email']  = $data['user_email'];
			$Posteddata['user_password']  = md5($data['user_password']);
			$Posteddata['postcode']  = $data['postcode'];
			$Posteddata['phone']  = $data['phone'];

			$file_name = $_FILES['profile_pic']['name'];
	        $file_tmp 	 = $_FILES['profile_pic']['tmp_name'];

			$ext = pathinfo($file_name, PATHINFO_EXTENSION);
			$allowed = array('jpg','png','gif','jpeg','bmp','svg','JPEG');
			
	      
			if(!in_array( $ext, $allowed ) ) {
				$data['error'] = "yes";
			}else{
				if(!empty($file_name)){
	        	 move_uploaded_file($file_tmp,"uploads/profile/".$file_name);
	        	}
			}

			$Posteddata['profile_pic']  = $file_name;
            $this->session->set_userdata('profile_pic',$file_name);
			
			$user_id =  $this->user_model->AddNewUser($Posteddata);
		}

		if($this->session->userdata('role') == 1){
            redirect('admin/');
        }else{
            redirect('user/profile');
        }


	}

	public function Dashboard()
	{

		if(empty($this->session->userdata('user_id'))){
			redirect('home');
		}

		$Senddata['sidebar'] = $this->data;

		$Senddata['listings'] = $this->listing_model->GetListingByUserIdForUpgrade($this->session->userdata('user_id'));
		$Senddata['reviews'] = $this->listing_model->GetAllListingVoted();

		$this->load->view('user/dashboard',$Senddata);
	}

    public function upgrade()
    {

        if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        $Senddata['sidebar'] = $this->data;

        $Senddata['listings'] = $this->listing_model->GetListingByUserIdForUpgrade($this->session->userdata('user_id'));
        $Senddata['reviews'] = $this->listing_model->GetAllListingVoted();

        $this->load->view('user/upgrade',$Senddata);
    }

    public function BulK()
    {

        if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }

        $listings = $this->input->post('listing');

        foreach($listings as $listing){
            $this->user_model->DeleteListingById($listing);
        }

        if($this->session->userdata('role') == 1){
            redirect('admin/listing');
        }else{
            redirect('user/dashboard');
        }

    }

	public function CheckUserByEmail($email)
	{

		$users =  $this->user_model->CheckUserExistByEmail($email);

		if(!empty($users)){
			echo  "Exist";
		}else{
			echo "Not Exist";
		}

	}

	public function AddUserAndLogin($google_id,$name,$email)
	{

		$Posteddata['user_name']  = $name;
		$Posteddata['user_email']  = $email;
		$Posteddata['google_id']  = $google_id;

		$token = $this->getToken(14);

		$Posteddata['user_token'] = $token; 
	
		$user_id =  $this->user_model->AddNewUser($Posteddata);

		$user = $this->user_model->userLoginWithGoogle($email,$google_id);

		if(!empty($user)){

	        $UserDetails = array();
			$UserDetails["user_id"]     = $user[0]->user_id;
			$UserDetails["user_name"] 	= $user[0]->user_name;
			$UserDetails["user_email"] 	= $user[0]->user_email;
			$UserDetails["profile_pic"] = $user[0]->profile_pic;
			$UserDetails["status"] 		= $user[0]->status;
			$UserDetails["role"] 		= $user[0]->role;

			$this->session->set_userdata($UserDetails);

			redirect('home');

        }else{
			redirect('home'."?usernotfound");
        }

	}

	public function MyFavourites()
	{


		if(empty($this->session->userdata('user_id'))){
			redirect('home');
		}

		$Senddata['sidebar'] = $this->data;

		$userid = $this->session->userdata('user_id');

		$Senddata['Favourites'] = $this->user_model->GetAllUserFavourites($userid);

		$this->load->view('user/viewfavourites',$Senddata);

	}

	public function ThemeModeDark($mode)
	{

		/*if(empty($this->session->userdata('user_id'))){
			redirect('home');
		}

		$userid = $this->session->userdata('user_id');

		 $this->session->set_userdata('theme_mode',$mode);

		$this->user_model->ThemeModeChange($userid,$mode);*/

        $this->input->set_cookie('theme_mode',$mode,time()+60*60*24*30 );

		if($mode == 2){
			echo "Dark Mode Start";
		}else{
			echo "Light Mode Start";
		}
	}

	public function ThemeModeLight($mode)
	{

		/*if(empty($this->session->userdata('user_id'))){
            redirect('home');
        }*/

/*
		$userid = $this->session->userdata('user_id');
		 $this->session->set_userdata('theme_mode',$mode);
		$this->user_model->ThemeModeChange($userid,$mode);*/

        $this->input->set_cookie('theme_mode',$mode,time()+60*60*24*30 );


		if($mode == 2){
			echo "Dark Mode Start";
		}else{
			echo "Light Mode Start";
		}
	}

    public function ForgetPassword()
    {

        $Senddata['sidebar'] = $this->data;
        $this->load->view('user/forgetpassword',$Senddata);
    }



 public function ForgetValidation()
 {
    $dataemail = $this->input->post('user_email');
    $token = $this->getToken(16);

    $result = $this->user_model->checkEmail($dataemail);

    if(!empty($result)){


        $Content = array();

        $Content['heading'] = "Dear Sir / Madam";
        $Content['secondHeading'] = "Click the button below to reset your password.";

        $Content['TextLineOne'] = "<a href='".base_url()."user/VerifyUserEmailForPassword/".$token."'>Reset Password</a>";
        $Content['TextLineTwo'] = "If you did not request this password change, please ignore this email - your password will remain unaffected.";

        $data['to'] = $dataemail;
        $data['subject'] = 'Password Reset - Feteb.com';
        $data['body'] = $this->load->view('emails/generalEmail',$Content, true);
        $this->event->email($data);

//      $Html  = "<div>Dear Sir / Madam</div> <br /> ";
//      $Html .= "<div>Click the button below to reset your password.";
//
//      $Html .= "<a href='".base_url()."user/VerifyUserEmailForPassword/".$token."'>Verify Email Address</a>";
//
//      $Html .= " If you did not request this password change, please ignore this email - your password will remain unaffected. ";
//
//		 $this->load->library('email');
//	     $this->email->from('yaze.live@gmail.com', 'Feteb.com NoReply');
//	     $this->email->set_mailtype("html");
//	     $this->email->to($data['user_email']);
//        //$this->email->to('haseeb.idevation@gmail.com');
//	     $this->email->subject('Account Password Reset');
//	     $this->email->message($Html);
//	     $sent = $this->email->send();


      //update token to the email 
      $this->user_model->updateEmailWithToken($dataemail,$token);

      //redirect to the page
      redirect('user/ForgetPassword?CheckEmail');

    }else{
      //redirect to the page if not found
      //redirect to the page
      redirect('user/ForgetPassword?EmailError=Notfound');
    }

 }

  public function VerifyUserEmailForPassword($token)
  {
    $Senddata['sidebar'] = $this->data;
    $Senddata['userdata'] = $this->user_model->GetUserDetailsByToken($token);

    if(empty($Senddata['userdata'])){
      redirect('user/ForgetPassword?EmailError');
    }

    $this->load->view('user/changepassword',$Senddata);
  }

  public function ChangePassword($user_id)
  {
    $password = md5($this->input->post('Password'));

    $posteddata['user_password'] = $password;
    $posteddata['verification_key'] = NULL;

    $this->user_model->ChangePasswordById($posteddata,$user_id);

     redirect('home?PasswordChanged');
  }

    public function ResendVerificationLink()
    {
        $email = $this->session->userdata('user_email');

        $token = $this->getToken(14);

        $PostedData['user_token'] = $token;

        $Content = array();

        $Content['heading'] = "Dear Sir / Madam";
        $Content['secondHeading'] = "Here is your verification link. Please verify";

        $Content['TextLineOne'] = "<a href='".base_url()."user/VerifyUserEmail/".$token."'>Verify Email Address</a>";

        $data['to'] = $email;
        $data['subject'] = 'Verify Email Address - Feteb.com';
        $data['body'] = $this->load->view('emails/generalEmail',$Content, true);
        $this->event->email($data);

        $this->user_model->updateEmailWithUserToken($email,$token);

        redirect('user/dashboard');
    }

}
