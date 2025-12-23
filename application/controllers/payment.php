<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class payment extends CI_Controller {

	var $data;

    function __construct(){
        parent::__construct(); // needed when adding a constructor to a controller
        $this->data = $this->listing_model->GetAllCategory();
        $this->load->library('paypal_lib');
        
        //$this->data can be accessed from anywhere in the controller for adding sidebar on the view page.
    } 

	public function index()
	{
	}

	function buyListing($package_id,$id){

        if($package_id == 1){
            $package_name = "Standard";
            $package_amount = "2";
        }elseif($package_id == 2){
            $package_name = "Premium";
            $package_amount = "5";
        }

        $returnURL = base_url().'payment/success/'.$id; //payment success url

        $failURL = base_url().'payment/fail'; //payment fail url

        $notifyURL = base_url().'payment/ipn/'.$id; //ipn url

        $userID = $this->session->userdata('user_id'); //current user id

        $logo = base_url().'Your_logo_url';

        $this->paypal_lib->add_field('cmd', '_xclick-subscriptions');

        $this->paypal_lib->add_field('return', $returnURL);

        $this->paypal_lib->add_field('fail_return', $failURL);

        $this->paypal_lib->add_field('notify_url', $notifyURL);

        $this->paypal_lib->add_field('item_name', $package_name);

        $this->paypal_lib->add_field('listing_id', $id);

        $this->paypal_lib->add_field('item_number', $package_id);

        $this->paypal_lib->add_field('amount',  $package_amount); 

        // Monthly Payment to charge
        $this->paypal_lib->add_field('quantity_1', 1);
        
        $this->paypal_lib->add_field('a3', $package_amount);
        // Charge amount on which date ?
        $this->paypal_lib->add_field('p3', 1);
        // Charge on monthly or weekly or daily
        $this->paypal_lib->add_field('t3', "M");

        $this->paypal_lib->add_field('subscr_id', $package_id);
        $this->paypal_lib->add_field('subscr_u_id', $this->session->userdata('user_id'));

        // Extra
        $this->paypal_lib->add_field('src', 1);
        $this->paypal_lib->add_field('sra', 1);
        $this->paypal_lib->add_field('first_name', $this->session->userdata('user_name'));
        $this->paypal_lib->add_field('email', $this->session->userdata('user_email'));

        //$this->paypal_lib->image($logo);
        $this->paypal_lib->paypal_auto_form();

    }

    function success($id){

      $Senddata['sidebar']     =  $this->data;

      $this->load->view('listing/payment_success',$Senddata);

    }

    public function ipn($id){

        $PostedData = $this->input->get();

        $this->payment_model->DeletePaymentDetails($id);

        $requestedData = $_REQUEST;

        $PostedData['listing_id'] = $id;
        $PostedData['package_id'] = $_REQUEST['item_number'];
        $PostedData['amount']     = $_REQUEST['mc_amount3'];
        $PostedData['log']        = json_encode($_REQUEST);

        $this->payment_model->AddPaymentDetails($PostedData);

        if($_REQUEST['item_number'] == 1){
            $package_name = 'Standard';
        }else{
            $package_name = 'Premium';
        }

        if(!empty($_REQUEST['mc_amount3'])){


            $Content = array();

            $Content['heading'] = "Dear Sir / Madam";
            $Content['secondHeading'] = "Thanks for subscription for package ".$package_name;

            if($package_name == 'Premium'){
                $Content['TextLineOne'] = "Now your listing is show on the Homepage for the whole month.";
                $Content['TextLineTwo'] = "And you can add offers and gallery from the dashboard";
                $Content['TextLineThree'] = "Please log in to : ".base_url();
                $Content['TextLineFourth'] = "If you have any queries please don't hesitate to contact us.";
            }else{
                $Content['TextLineOne'] = "Please log in to : ".base_url();
                $Content['TextLineTwo'] = "If you have any queries please don't hesitate to contact us.";
            }

            $data['to'] = $this->session->userdata('user_email');
            $data['subject'] = 'Payment Notification - Received Payment Success - Feteb.com';
            $data['body'] = $this->load->view('emails/generalEmail',$Content, true);
            $this->event->email($data);

//            $Html .= "<div>Please log in to : ".base_url().'</div> <br />';
//
//            $Html .= "<div>If you have any queries please don't hesitate to contact us. </div> <br />";
//
//            $Html .= "<div>Regards,</div> ";
//            $Html .= "<div>FeteB.com</div> <br />";
//
//            $this->load->library('email');
//            $this->email->from('yaze.live@gmail.com', 'Feteb.com NoReply');
//             $this->email->set_mailtype("html");
//             $this->email->to($email);
//             //$this->email->to('haseeb.idevation@gmail.com');
//             $this->email->subject('Payment Notification - Received Payment Success');
//             $this->email->message($Html);
//             $sent = $this->email->send();
        }

        $currenttime = date_create()->format('Y-m-d H:i:s');

        if($_REQUEST['item_number'] == 1){

            $UpdatedData['payment_type']     = "1";
            $UpdatedData['updated_at']       = $currenttime;
        
            $this->payment_model->UpdateListingDetails($UpdatedData,$id);
        }

        if($_REQUEST['item_number'] == 2){
            
            $UpdatedData['payment_type']    = "1";
            $UpdatedData['featured']        = "1";
            $UpdatedData['updated_at']      = $currenttime;

            $this->payment_model->UpdateListingDetails($UpdatedData,$id);
        }

    }

    public function PaymentComplete(){

        $Senddata['sidebar']     =  $this->data;

      $this->load->view('listing/payment_success',$Senddata);

    }


}
