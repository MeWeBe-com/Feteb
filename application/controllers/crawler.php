<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class crawler extends CI_Controller {

	
    public function GetGlobalCategories()
	{
       
		$url = 'https://globalmuslimdirectory.com/categories/';
		
		$html = new DOMDocument();
		@$html->loadHTMLFile($url);
		$xpath = new DOMXPath($html);
		$nodelist = $xpath->query("//figure[@class='wpb_wrapper vc_figure']/a/@href");

		foreach ($nodelist as $n) {
			$external_link = explode('/',$n->nodeValue);
			$link[] = "https://globalmuslimdirectory.com/listing-category/".$external_link[4] ;
		} 

		$nodelist = $xpath->query("//span/span/strong");

		foreach ($nodelist as $n) {
			$titles[] = $n->nodeValue;
		}

		foreach($titles as $key => $title){
			$Posteddata['title'] = $title;
			$Posteddata['link'] = $link[$key];

			$this->crawler_model->Globalcrawler_category($Posteddata);
		}

	}


	##Crawlers


	function GetInnerLinks(){

		$datas = $this->crawler_model->GetCrawlerCategory();

		foreach($datas as $data){ 

			$url = $data->link;
		
			$html = new DOMDocument();
			@$html->loadHTMLFile($url);
			$xpath = new DOMXPath($html);
			$nodelist = $xpath->query("//article[@class='card  card--listing  is--featured']/a/@href");

			foreach ($nodelist as $n) {
				$links[] = $n->nodeValue;
			} 
			
			foreach($links as $key => $title){
				$Posteddata['category_id'] = $data->category_id;
				$Posteddata['link'] = $title;
				$id = $this->crawler_model->inner_crawler_category($Posteddata);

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
