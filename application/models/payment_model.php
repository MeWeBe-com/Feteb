<?php


class payment_model extends CI_Model
{

    public function AddPaymentDetails($PostedData)
    {

      	$this->db->insert("payment_details",$PostedData);

    		if($this->db->affected_rows()>0 )
    		{
    			return $this->db->insert_id();;
    		}
    		else
    		{
    			return "Fail";
    		}
    }

     public function UpdateListingDetails($PostedData,$id)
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

    public function DeletePaymentDetails($id)
    {

        $this->db->where('listing_id', $id);
        $this->db->delete('payment_details');

        return true;

    }

}