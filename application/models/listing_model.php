<?php

/**
 * Created by  IDEA.
 * User: Hussy
 * Date: 15/01/2020
 * Time: 21:49
 */

class listing_model extends CI_Model
{

   public function GetAllCategory()
    {
        $this->db->select('*,(select count(*) as total from listing where category_id = categories.category_id ) as total');
        $this->db->from('categories');
        
        $query = $this->db->get();
        return $query->result();     
    }

    public function GetAllListing()
    {
        $this->db->select('*');
        $this->db->from('listing');
        
        $query = $this->db->get();
        return $query->result();     
    }

    public function GetAllListingFeatured()
    {
        $this->db->select('*');
        $this->db->from('listing as list');
        $this->db->join('payment_details as pay','pay.listing_id = list.listing_id');
        $this->db->where('list.featured','1');
        $this->db->where('pay.package_id','2');
        $this->db->where('pay.payment_date >= DATE_ADD(NOW(), INTERVAL -30 DAY)'); 
        $this->db->limit('9');
        $this->db->order_by('pay.payment_date','desc');
        $this->db->group_by('list.listing_id');
        
        $query = $this->db->get();
        return $query->result();     
    }

     public function GetAllListingPromoting()
    {
        $this->db->select('*');
        $this->db->from('listing');
        $this->db->where('promoting','1');
        
        $query = $this->db->get();
        return $query->result();      
    }

    public function GetListingById($id)
    {

        if(!empty($this->session->userdata('lat'))){
             $lat = $this->session->userdata('lat');
             $long = $this->session->userdata('long');
        }else{
             $lat = '24.860152';
             $long = '67.057255';
        }
        //SELECT *, ( 3959 * acos( cos( radians( 0 ) ) * cos( radians( `lat` ) ) * cos( radians( `long` ) - radians( 0 ) ) + sin(radians(0)) * sin(radians(`lat`)) ) ) `distance` FROM `listing`  ORDER BY `distance`
        $this->db->select('*, `listing_id`, ( 3959 * acos( cos( radians( "'.$lat.'"  ) ) * cos( radians( `lat` ) ) * cos( radians( `long` ) - radians( "'.$long.'" ) ) + sin(radians( "'.$lat.'" )) * sin(radians(`lat`)) ) ) `distance`,categories.category_name');
        $this->db->from('listing');

        $this->db->join('categories','categories.category_id = listing.category_id');

        $this->db->where('listing.listing_id',$id);
        
        $query = $this->db->get();


        return $query->result();     
    }


    public function GetListingGalleryById($id)
    {
        $this->db->select('*');
        $this->db->from('listing_gallery');
        $this->db->where('listing_id',$id);
        $this->db->order_by('id','desc');
        
        $query = $this->db->get();
        return $query->result();     
    }

    public function GetListingAwardsById($id)
    {
        $this->db->select('*');
        $this->db->from('awards');
        $this->db->where('listing_id',$id);
         $this->db->order_by('id','desc');
         
        $query = $this->db->get();
        return $query->result();    
    }

     public function GetListingOffersById($id)
    {
        $this->db->select('*');
        $this->db->from('listing_offers');
        $this->db->where('listing_id',$id);
        $this->db->order_by('id','desc');
        
        $query = $this->db->get();
        return $query->result();     
    }

    public function GetListingBranchesById($id)
    {
        $this->db->select('*');
        $this->db->from('business_braches');
        $this->db->where('listing_id',$id);

        $query = $this->db->get();
        return $query->result();
    }

     public function GetListingOfferByOfferId($id)
    {
        $this->db->select('*');
        $this->db->from('listing_offers');
        $this->db->where('id',$id);
        
        $query = $this->db->get();
        return $query->result();     
    }

     public function GetSearchData($keyword,$location)
    {
        $this->db->select('*');
        $this->db->from('listing');
        $this->db->join('categories', 'categories.category_id = listing.category_id');

        if(!empty($keyword)){
        $this->db->like('listing.title',$keyword);
        }
        if(!empty($location)){
        $this->db->like('listing.city',trim($location));
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function GetSearchDataAgain($keyword,$location)
    {
        $this->db->select('*');
        $this->db->from('listing');
        $this->db->join('categories', 'categories.category_id = listing.category_id');
        if(!empty($keyword)) {
            $this->db->like('categories.category_name', $keyword);
        }
        if(!empty($location)) {
            $this->db->like('listing.city', trim($location));
        }

        $query = $this->db->get();
        return $query->result();
    }


     public function GetListingByCategoryId($id,$lat = NUll,$long = NUll,$zipcode = NUll,$limit = Null,$start = Null)
    {
        $this->db->select('*,payment_details.package_id, listing.listing_id, ( 3959 * acos( cos( radians( "'.$lat.'"  ) ) * cos( radians( `lat` ) ) * cos( radians( `long` ) - radians( "'.$long.'" ) ) + sin(radians( "'.$lat.'" )) * sin(radians(`lat`)) ) ) `distance`');
        $this->db->from('listing as listing');
        $this->db->join('payment_details','listing.listing_id = payment_details.listing_id','left');
        $this->db->where('listing.category_id',$id);

        if(!empty($zipcode)){
            $this->db->like('listing.zip_code',$zipcode);
       }

//        if(!empty($miles)){
//            $this->db->having('distance <',$miles);
//        }
        $this->db->order_by('listing.listing_id','desc');

        $this->db->limit($limit, $start);
 
        $query = $this->db->get();
        return $query->result();      
    }

     public function GetCountListingByCategoryId($id)
    {
        $this->db->select('count(*) as total');
        $this->db->from('listing');

        $this->db->where('category_id',$id);
       
        $this->db->order_by('listing_id','desc'); 
 
        $query = $this->db->get();
        return $query->result();      
    }

      public function GetListingByUserId($id)
    {
        $this->db->select('list.*,cat.category_name');
        $this->db->from('listing as list');
        $this->db->join('categories as cat',"cat.category_id = list.category_id");
        $this->db->where('list.user_id',$id);
        $this->db->order_by('list.listing_id','desc');
        
        $query = $this->db->get();


        return $query->result();      
    }

    public function GetListingByUserIdForUpgrade($id)
    {
        $this->db->select('list.listing_id,cat.category_id as category_id,list.title,list.payment_type,cat.category_name,pay.package_id');
        $this->db->from('listing as list');
        $this->db->join('categories as cat',"cat.category_id = list.category_id");
        $this->db->join('payment_details as pay',"pay.listing_id = list.listing_id",'left');

        $this->db->where('list.user_id',$id);
        $this->db->order_by('list.listing_id','desc');
        $this->db->group_by('list.listing_id');

        $query = $this->db->get();

        return $query->result();
    }

     public function GetCategoryNameById($id)
    {
        $this->db->select('category_name');
        $this->db->from('categories');
        $this->db->where('category_id',$id);
       
        $query = $this->db->get();

        return $query->result();     
    }

     public function AddNewListing($PostedData)
    {

        $this->db->insert("listing",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();;
            }
            else
            {
                return "Fail";
            }
    }

    public function AddNewBusiness($PostedData)
    {

        $this->db->insert("business_braches",$PostedData);

        if($this->db->affected_rows()>0 )
        {
            return $this->db->insert_id();;
        }
        else
        {
            return "Fail";
        }
    }

     public function UploadGalleryImages($PostedData)
    {

        $this->db->insert("listing_gallery",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

     public function UploadAwardImages($PostedData)
    {

        $this->db->insert("awards",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

      public function UpdateNewListing($PostedData,$id)
    {

        $this->db->set($PostedData);
        $this->db->where('listing_id', $id);
        $this->db->update('listing'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function UpdateBusinessBranch($PostedData,$id)
    {

        $this->db->set($PostedData);
        $this->db->where('id', $id);
        $this->db->update('business_braches');

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

      public function UpdateListingOffer($PostedData,$id)
    {

        $this->db->set($PostedData);
        $this->db->where('id', $id);
        $this->db->update('listing_offers'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

      public function AddNewListingOffer($PostedData)
    {

        $this->db->insert("listing_offers",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();;
            }
            else
            {
                return "Fail";
            }
    }


     public function GetGalleryPhotosById($id)
    {
        $this->db->select('*');
        $this->db->from('listing_gallery');
        $this->db->where('listing_id',$id);
       
        $query = $this->db->get();

        return $query->result();     
    }

       public function DeleteGalleryById($id)
    {
        $this->db->delete('listing_gallery', array('id' => $id));
       
        return true;     
    }

    public function DeleteListingBranchById($id)
    {
        $this->db->delete('business_braches', array('id' => $id));

        return true;
    }

      public function DeleteAwardById($id)
    {
        $this->db->delete('awards', array('id' => $id));
       
        return true;     
    }

      public function DeleteOfferById($id)
    {
        $this->db->delete('listing_offers', array('id' => $id));
       
        return true;     
    }

      public function DeleteListingById($id)
    {
        $this->db->delete('listing', array('listing_id' => $id));
       
        return true;     
    }

     public function CheckAlreadyFavourite($listing_id,$user_id)
    {
        $this->db->select('*');
        $this->db->from('favourite_business');
        $this->db->where('listing_id',$listing_id);
        $this->db->where('user_id',$user_id);
        
        
        $query = $this->db->get();

        return $query->result();     
    }

      public function AddToUserFavourite($PostedData)
    {
        $this->db->insert("favourite_business",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();;
            }
            else
            {
                return "Fail";
            }
    }

     public function DeleteFavourites($listing_id,$user_id)
    {
        $this->db->delete('favourite_business', array('listing_id' => $listing_id,'user_id' => $user_id));
       
        return true;     
    }

     public function CheckAlreadyLike($listing_id,$user_id)
    {
        $this->db->select('*');
        $this->db->from('listing_like');
        $this->db->where('listing_id',$listing_id);
        $this->db->where('user_id',$user_id);
        
        $query = $this->db->get();

        return $query->result();     
    }

     public function GetAllPaymentMethod()
    {
        $this->db->select('*');
        $this->db->from('payment_methods');
       
        
        $query = $this->db->get();

        return $query->result();     
    }

     public function AddUserLike($PostedData)
    {
        $this->db->insert("listing_like",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();;
            }
            else
            {
                return "Fail";
            }
    }

     public function DeleteLike($listing_id,$user_id)
    {
        $this->db->delete('listing_like', array('listing_id' => $listing_id,'user_id' => $user_id));
       
        return true;     
    }

     public function UpdateListingViews($id)
    {

        $this->db->set('views', '`views`+ 1', FALSE);
        $this->db->where('listing_id', $id);
        $this->db->update('listing'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function UpdateCategoryViews($id)
    {

        $this->db->set('category_views', '`category_views`+ 1', FALSE);
        $this->db->where('category_id', $id);
        $this->db->update('categories');

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function AddListingComments($PostedData)
    {

        $this->db->insert("listing_reviews",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

    public function GetAllCommentsByListingID($id)
    {
        $this->db->select('*');
        $this->db->from('listing_reviews');
        $this->db->where('listing_id',$id);
        $this->db->where('review_status','1');
        
        $query = $this->db->get();

        return $query->result();     
    }

    public function GetAllListingReviews()
    {
        $this->db->select('*');
        $this->db->from('listing_reviews');
        $this->db->join('listing','listing_reviews.listing_id = listing.listing_id');

        $query = $this->db->get();

        return $query->result();     
    }

    public function GetCommentById($id)
    {
        $this->db->select('*');
        $this->db->from('listing_reviews');
        $this->db->where('review_id',$id);

        $query = $this->db->get();

        return $query->result();     
    }

      public function UpdateNewReview($PostedData,$id)
    {

        $this->db->set($PostedData);
        $this->db->where('review_id', $id);
        $this->db->update('listing_reviews'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

     public function GetAllListingVoted()
    {

        //SELECT listed.listing_id,review.score FROM `listing` as listed inner join listing_reviews as review on listed.listing_id = review.listing_id 

        $this->db->select("listed.listing_id, AVG(review.score) as score");
        $this->db->from('listing as listed');
        $this->db->join('listing_reviews as review','review.listing_id = listed.listing_id','LEFT');
        $this->db->group_by('listed.listing_id');
        
        $query = $this->db->get();

      

        return $query->result();     
    }

    public function GetListingByFilter($PostedData)
    {

        $this->db->select("*");
        $this->db->from('listing');
        $this->db->where_in('category_id',$PostedData['category']);
        
        $query = $this->db->get();
        return $query->result();     
    }

     public function GetFeaturedListingOfTheMonth()
    {

        $this->db->select("listing_id");
        $this->db->from('payment_details');
        //$this->db->where('amount','5.00');
        $this->db->where('payment_date >= DATE_ADD(NOW(), INTERVAL -30 DAY)');
        
        $query = $this->db->get();
        return $query->result();     
    }


     public function GetPromotingListingOfCategories($id)
    {

        $this->db->select("*");
        $this->db->from('listing');
        $this->db->where('category_id',$id);
        $this->db->where('promoting','1');
        $this->db->order_by('listing_id','desc');
        
        $query = $this->db->get();
        return $query->result();     
    }

     public function PublishCommentById($id)
    {

        $this->db->set('review_status', '1');
        $this->db->where('review_id', $id);
        $this->db->update('listing_reviews'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function GetAllPopularCategories()
    {
        $this->db->select('(select count(*) as total from listing where category_id = categories.category_id ) as total,categories.category_name,categories.category_id');
        $this->db->from('categories');
        $this->db->limit('12');
        $this->db->order_by('total','desc');

        $query = $this->db->get();
        return $query->result();
    }

    public function GetAllLikesGroup()
    {
        $this->db->select('count(listing_id) as likes,listing_id');
        $this->db->from('listing_like');
        $this->db->group_by('listing_id');

        $query = $this->db->get();

        return $query->result();
    }

    function getIPAddress()
    {
        //whether ip is from the share internet
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } //whether ip is from the proxy
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } //whether ip is from the remote address
        else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    public function GetAllCountries()
    {
        $this->db->select('*');
        $this->db->from('countries');

        $query = $this->db->get();
        return $query->result();
    }

    public function GetAllPackages()
    {
        $this->db->select('*');
        $this->db->from('packages');

        $query = $this->db->get();
        return $query->result();
    }

    public function GetPackageById($id)
    {
        $this->db->select('*');
        $this->db->from('packages');
        $this->db->where('package_id',$id);

        $query = $this->db->get();
        return $query->result();
    }

    public function AddNewPackage($data)
    {
        $this->db->insert("packages",$data);

        if($this->db->affected_rows()>0){
            return $this->db->insert_id();
        }else{
            return "Fail";
        }
    }

    public function UpdatePackage($PostedData,$id)
    {
        $this->db->set($PostedData);
        $this->db->where('package_id', $id);
        $this->db->update('packages');

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function crawler_category($PostedData)
    {

        $this->db->insert("crawler_category",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

    

    public function GetCrawlerCategory()
    {
        $this->db->select('*');
        $this->db->from('crawler_category');

        $query = $this->db->get();
        return $query->result();
    }

    public function inner_crawler_category($PostedData)
    {

        $this->db->insert("craler_inner_category",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

    public function GetInnerCrawlerCategory()
    {
        $this->db->select('*');
        $this->db->from('craler_inner_category');

        $query = $this->db->get();
        return $query->result();
    }

    public function GetInnerCrawlerCategoryOnly($id)
    {
        $this->db->select('*');
        $this->db->from('craler_inner_category');
        $this->db->where('status','0');

        if(!empty($id)){
        $this->db->limit('1');
        }

        $query = $this->db->get();
        return $query->result();
    }

    public function category_exist($id)
    {
        $this->db->select('*');
        $this->db->from('craler_inner_category');
        $this->db->where('category_id',$id);

        $query = $this->db->get();
        return $query->result();
    }

    public function addpage_link($PostedData)
    {

        $this->db->insert("page_links",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

    public function addpage_details($PostedData)
    {

        $this->db->insert("listing",$PostedData);

            if($this->db->affected_rows()>0 )
            {
                return $this->db->insert_id();
            }
            else
            {
                return "Fail";
            }
    }

    public function link_exist($id)
    {
        $this->db->select('*');
        $this->db->from('page_links');
        $this->db->where('link',$id);

        $query = $this->db->get();
        return $query->result();
    }

    public function listing_exist($id)
    {
        $this->db->select('*');
        $this->db->from('listing');
        $this->db->where('title',$id);

        $query = $this->db->get();
        return $query->result();
    }

    public function UpdateInnerCrawler($id)
    {
        $this->db->set('status','1');
        $this->db->where('id', $id);
        $this->db->update('craler_inner_category');

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }


}