<?php


class WardApiModel extends CI_Model {


    function __consturct(){
    parent::__construct();
    
    }

     function wardDetails($ward)
   {
       $this->db->select('t1.Name_Old as ward_name,t2.ZoneId,t2.Name zone_name');
       $this->db->from('master_wards_new t1');
       $this->db->join('master_zones t2','t1.ZoneId = t2.ZoneId');
       $this->db->where('t1.Name_Old', $ward);      
       $this->db->order_by('t1.WardId', 'DESC');
       $this->db->limit('1');
      // print_r($this->db->get_compiled_select());exit; 
       $query = $this->db->get();
       
       $result = $query->result();

       $i=0;
      foreach($result as $res){

          $result[$i]->new_ward_info = $this->getNewWardData($res->ward_name);
          $result[$i]->road_info = $this->getRoadNames($res->ward_name,$res->zone_name);

          $i++;
      }

       
       //var_dump($result);exit;  
    
       return $result;
   }


     function allWardDetails()
   {
       $this->db->select('t1.WardId,t1.Name_Old as ward_name,t2.ZoneId,t2.Name zone_name');
       $this->db->from('master_wards_new t1');
       $this->db->join('master_zones t2','t1.ZoneId = t2.ZoneId');
       $this->db->order_by('t1.WardId', 'DESC');
      // print_r($this->db->get_compiled_select());exit; 
       $query = $this->db->get();
       
       $result = $query->result();

       $i=0;
      foreach($result as $res){

          $result[$i]->new_ward_info = $this->getNewWardData($res->ward_name);
          $result[$i]->road_info = $this->getRoadNames($res->ward_name,$res->zone_name);
          $i++;
      }

       
       //var_dump($result);exit;  
    
       return $result;
   }


     function getNewWardData($old_ward)
   {
       $this->db->select('t1.WardId,t1.Name as ward_name');
       $this->db->from('master_wards_new t1');
       $this->db->where('t1.Name_Old', $old_ward);      
       $this->db->order_by('t1.WardId', 'ASC');
      // print_r($this->db->get_compiled_select());exit; 
       $query = $this->db->get();
       
       $result = $query->result();
    
       return $result;
   }


  function getRoadNames($ward,$zone_name)
   {
       $this->db->select('t1.RoadName,t1.ConfigurationName as RoadNumber');
       $this->db->from('master_configuration t1');
       $this->db->where('t1.Description', $zone_name);      
       $this->db->where('t1.WardName', $ward);      
       $this->db->order_by('t1.RoadName', 'ASC');
     //  print_r($this->db->get_compiled_select());exit; 
       $query = $this->db->get();
       
       $result = $query->result();
    
       return $result;
   }
   

}
?>    