<?php

/**
 * Created by Hussy IDEA.
 * User: Hussy
 * Date: 21/03/2022
 * Time: 16:17
 */

class crawler_model extends CI_Model
{

    public function Globalcrawler_category($PostedData)
    {

        $this->db->insert("global_category",$PostedData);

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
        $this->db->from('global_category');

        $query = $this->db->get();
        return $query->result();
    }

    public function inner_crawler_category($PostedData)
    {

        $this->db->insert("global_pagelink",$PostedData);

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