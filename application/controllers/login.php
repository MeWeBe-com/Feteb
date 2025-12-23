<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class login extends CI_Controller {

	public function index()
	{

		$this->load->view('login.php');
	}

	public function register()
	{
		$this->load->view('signup');
	}

	public function registeruser()
	{
		$data = $this->input->post();

		$PostedData['user_name'] = $data['user_name'];
		$PostedData['user_email'] = $data['user_email'];
		$PostedData['user_password'] = md5($data['user_password']); 

		$token = $this->getToken(14);

		$PostedData['user_token'] = $token;

		$user = $this->user_model->AddNewUser($PostedData);

		$config = Array(
			        'protocol' => 'smtp',
			        'smtp_host' => 'mail.yaze.live',
			        'smtp_port' => 587,
			        'smtp_user' => 'yaze.live@gmail.com',    //email id
			        'smtp_pass' => 'xltkurtimtwtyqxi',       // password
			        'mailtype'  => 'html', 
			        'charset'   => 'iso-8859-1'
			    );
			    $this->load->library('email', $config);
			    $this->email->set_newline("\r\n");

			    $this->email->from('yaze.live@gmail.com','Feteb.com NoReply');
			    //$this->email->to("haseeb.idevation@gmail.com");
			    $this->email->to($data['user_email']);
			    
			    $this->email->subject('Please confirm your email address');   

			      $Html  = "<div>Thanks for creating a Bizdirectory.live account!</div> <br /> ";
			      $Html .= "<div>You can now login in with the email address: ".$data['user_email'].".";
			      $Html .= "<div>To finish the registration process, you just need to verify your email address.</div> ";

			      $Html .= "<a href='".base_url()."/user/VerifyUserEmail/".$token."'>Verify Email Address</a>";

			    $this->email->message($Html);

			    $result = $this->email->send();

		if($user != 'Fail'){
			redirect('user/login?Success');
		}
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

	public function Verify()
	{
		$data = $this->input->post();

		$PostedData['user_email'] = $data['user_email'];
		$PostedData['user_password'] = md5($data['user_password']);

		$user = $this->user_model->userLogin($PostedData);

		if(!empty($user)){

	        $UserDetails = array();
			$UserDetails["id"] = $user[0]->id;
			$UserDetails["user_detail_id"] = $user[0]->user_detail_id;
			$UserDetails["admin_id"] = $data[0]->admin_id;
			$UserDetails["username"] = ucfirst($data[0]->username);
			$UserDetails["first_name"] = $data[0]->first_name;
			$UserDetails["middle_name"] = $data[0]->middle_name;
			$UserDetails["last_name"] = $data[0]->last_name;
			$UserDetails["email"] = $data[0]->email;
			$UserDetails["phone"] = $data[0]->phone;
			$UserDetails["type"] = $data[0]->type;

			$UserDetails["status"] = $data[0]->status;

			$this->session->set_userdata($UserDetails);

			redirect('users/home');

        }else{

			redirect('user/login'."?usernotfound");

        }
		
	}

	// public function EmailCheck(){
    //     $Html  = "<div>Dear Sir /Madam,</div> <br /> ";
    //     $Html  .= "<div>Thanks for subscription for package</div> <br /> ";

    //     $Html .= "<div>Please log in to : ".base_url().'</div> <br />';

    //     $Html .= "<div>If you have any queries please don't hesitate to contact us. </div> <br />";

    //     $Html .= "<div>Regards,</div> ";
    //     $Html .= "<div>FeteB.com</div> <br />";


    //     $this->load->library('email');
    //     $this->email->from('yaze.live@gmail.com', 'Feteb.com NoReply');
    //     $this->email->set_mailtype("html");
    //     //$this->email->to($email);
    //     $this->email->to('haseeb.idevation@gmail.com');
    //     $this->email->subject('Payment Notification - Received Payment Success');
    //     $this->email->message($Html);
    //     $this->email->send();
    // }

	public function ResendVerification($id){

		$userdetails = $this->user_model->GetUserDetails($id);

		$token = $this->getToken(14);

		$PostedData['user_token'] = $token;

		$this->user_model->UpdateUser($PostedData,$id);

		$config = Array(
			        'protocol' => 'smtp',
			        'smtp_host' => 'mail.yaze.live',
			        'smtp_port' => 587,
			        'smtp_user' => 'yaze.live@gmail.com',    //email id
			        'smtp_pass' => 'xltkurtimtwtyqxi',       // password
			        'mailtype'  => 'html', 
			        'charset'   => 'iso-8859-1'
			    );
			    $this->load->library('email', $config);
			    $this->email->set_newline("\r\n");

			    $this->email->from('yaze.live@gmail.com','Feteb.com NoReply');
			    //$this->email->to("haseeb.idevation@gmail.com");
			    $this->email->to($userdetails[0]->user_email);
			    
			    $this->email->subject('Please confirm your email address');   

			    $Html = "<div>To finish the verification process, you just need to verify your email address.</div> ";
			    $Html .= "<a href='".base_url()."/user/VerifyUserEmail/".$token."'>Verify Email Address</a>";

			    $this->email->message($Html);

			    $result = $this->email->send();

				redirect('home');

	}

}
