<?php


class user_model extends CI_Model
{

    public function AddNewUser($PostedData)
    {

      	$this->db->insert("users",$PostedData);

    		if($this->db->affected_rows()>0 )
    		{
    			return $this->db->insert_id();;
    		}
    		else
    		{
    			return "Fail";
    		}
    }

    public function userLogin($email = NULL,$pass = NULL)
    {
      $this->db->select('*');
      $this->db->from('users');
      $this->db->where('user_email',$email);
      $this->db->where('user_password',$pass);
      
      $query = $this->db->get();
      return $query->result();     
    }

    public function userLoginWithGoogle($email = NULL,$google_id = NULL)
    {
      $this->db->select('*');
      $this->db->from('users');
      $this->db->where('user_email',$email);
      $this->db->where('google_id',$google_id);
      
      $query = $this->db->get();
      return $query->result();     
    }

    public function GetUserDetails($id = NULL)
    {
      $this->db->select('user_id,user_name,user_email,postcode,phone,profile_pic,created_at,theme_mode');
      $this->db->from('users');
      $this->db->where('user_id',$id);
      
      $query = $this->db->get();
      return $query->result();     
    }

     public function GetAllUser()
    {
      $this->db->select('user_id,user_name,user_email,postcode,phone,profile_pic,created_at,theme_mode');
      $this->db->from('users');
      $this->db->where('role','0');
      
      $query = $this->db->get();
      return $query->result();     
    }

     public function GetAllUserListings()
    {
      $this->db->select('listing.*,cat.category_name');
      $this->db->from('listing');
     $this->db->join('categories as cat','cat.category_id = listing.category_id');
      
      $query = $this->db->get();
      return $query->result();     
    }

     public function GetUserById($id)
    {
        $this->db->select('user_id,user_name,user_email,postcode,phone,profile_pic,created_at,theme_mode');
        $this->db->from('users');
        $this->db->where('user_id',$id);
        

     $query = $this->db->get();

     return $query->result();     
    }

      public function UpdateUser($PostedData,$id)
    {

        $this->db->set($PostedData);
        $this->db->where('user_id', $id);
        $this->db->update('users'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }


      public function UpdateUserWithToken($token)
    {

        $this->db->set('status','1');
        $this->db->where('user_token', $token);
        $this->db->update('users'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function CheckUserExistByEmail($email)
    {
      $this->db->select('*');
      $this->db->from('users');
      $this->db->where('user_email',$email);
      
      
      $query = $this->db->get();
      return $query->result();     
    }

     public function GetAllUserLikes($user_id)
    {
      $this->db->select('*');
      $this->db->from('listing_like');
      $this->db->where('user_id',$user_id);
      
      $query = $this->db->get();
      return $query->result();     
    }

      public function GetAllUserFavourites($user_id)
    {
      $this->db->select('*');
      $this->db->from('favourite_business as fav');
      $this->db->join('listing as list','list.listing_id = fav.listing_id');
      $this->db->where('fav.user_id',$user_id);
      
      $query = $this->db->get();
      return $query->result();     
    }

      public function ThemeModeChange($user_id,$mode)
    {

        $this->db->set('theme_mode',$mode);
        $this->db->where('user_id', $user_id);
        $this->db->update('users'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function DeleteListingById($listing_id)
    {

        $this->db->where('listing_id', $listing_id);
        $this->db->delete('listing');
        //DELETE FROM listing WHERE listing_id = $listing_id;

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function DeleteUserById($user_id)
    {

        $this->db->where('user_id', $user_id);
        $this->db->delete('users');
        //DELETE FROM listing WHERE listing_id = $listing_id;

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function checkEmail($email = NULL)
    {
      $this->db->select('*');
      $this->db->from('users');
      $this->db->where('user_email',$email);
     
      
      $query = $this->db->get();
      return $query->result();     
    }

     public function updateEmailWithToken($email,$token)
    {

        $this->db->set('verification_key',$token);
        $this->db->where('user_email', $email);
        $this->db->update('users'); 

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function updateEmailWithUserToken($email,$token)
    {

        $this->db->set('user_token',$token);
        $this->db->where('user_email', $email);
        $this->db->update('users');

        if($this->db->affected_rows()>0 )
        {
            return true;
        }
        else
        {
            return "Fail";
        }
    }

    public function GetUserDetailsByToken($token = NULL)
    {
      $this->db->select('*');
      $this->db->from('users');
      $this->db->where('verification_key',$token);
     
      
      $query = $this->db->get();
      return $query->result();     
    }

     public function ChangePasswordById($posteddata,$user_id)
    {

        $this->db->set($posteddata);
        $this->db->where('user_id', $user_id);
        $this->db->update('users'); 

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