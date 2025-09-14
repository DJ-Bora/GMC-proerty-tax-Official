    <?php

    class Self_assesment extends CI_Model
    {

 //// insert

            function saverecords($data)
            {

            // $query="insert into feedbacks values('', 'ska')";    $this->db->insert('feedbacks',"name" ) values(data);

            $this->db->insert( 'self_assesment',$data);


            // $this->db->query($query);

            }
            function saverecords1($data)
            {

            // $query="insert into feedbacks values('', 'ska')";    $this->db->insert('feedbacks',"name" ) values(data);

            $this->db->insert( 'self_assesment1',$data);


            // $this->db->query($query);

            }

    function getMasterZones()
    {
    
       $query = $this->db->query('SELECT * FROM master_zones');

       $result=$query->result_array();

      return $result;

    }

      function getWardZones($postData)
      {
          $query = $this->db->query('SELECT * FROM  tbl_ward_zone');

          return $query->result_array();

      }

      function displayWardZones($postData)
      {

        $zoneid=implode($postData);  

/*
        $query = $this->db->query("SELECT id,ward_no,zone_id FROM  tbl_ward_zone where zone_id=$zoneid");

      return $query->result_array();*/

        $this->db->where('ZoneId', $zoneid);
        $this->db->order_by('Name', 'ASC');
        $query = $this->db->get('master_wards');

        return $query->result_array();



      }


      function getLandType()
      {

        $this->db->where('TypeOfConfiguration', 'TypeOfLand');
        $this->db->order_by('ConfigurationName', 'ASC');
        $query = $this->db->get('master_configuration');


        //$query = $this->db->query('SELECT * FROM land_type');

        return $query->result_array();




      }




      function getbuildingtype()
      {

       


        $this->db->where('TypeOfConfiguration', 'BuildingType');
        $this->db->order_by('ConfigurationName', 'ASC');
        $query = $this->db->get('master_configuration');


        //$query = $this->db->query('SELECT * FROM land_type');

        return $query->result_array();

      }

      function getbuildingusage()
      {

     

        $this->db->where('TypeOfConfiguration', 'BuildingUsage');
        $this->db->order_by('ConfigurationName', 'ASC');
        $query = $this->db->get('master_configuration');


        //$query = $this->db->query('SELECT * FROM land_type');

        return $query->result_array();

      }
      
    }
