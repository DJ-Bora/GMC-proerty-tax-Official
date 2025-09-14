<?php
class Import_xls_model extends CI_Model
{

    function insert_product_data($data)
    {

        $this->db->insert('products',$data);
        return $this->db->insert_id();

    }
    public function product_multiple_images_insert($multiple_data)
    {
        
        $this->db->insert('product_images',$multiple_data);
            
    }
    public function fetch_products_images($product_id){
     return $this->db->select('*')
               ->from('product_images pi')
               ->join('products p','p.id = pi.product_id')
               ->where('p.id',$product_id)
               ->get()->result_array();

    }
    public function latest_products(){
     return $this->db->select('*')
               ->from('products p')
               ->join('product_images pi','p.id = pi.product_id')
               ->where('date',date("m/d/Y"))
               ->get()->result_array();

    }
    public function price_low(){
     return $this->db->select('*')
               ->from('products p')
               ->join('product_images pi','p.id = pi.product_id')
                ->order_by('price','inc')
               ->get()->result_array();

    }
    public function price_high(){
     return $this->db->select('*')
               ->from('products p')
               ->join('product_images pi','p.id = pi.product_id')
               ->order_by('price','desc')
               ->get()->result_array();

    }

    function insert_batch_data($insert_data)
    {

        return $this->db->insert_batch('product_categories',$insert_data);

    }

    //used in VendorProduct and Product controller

    function fetch_products_record()
    {
      //Fetch user id
      $u_id = $this->session->userdata('vend_id');

      if ($this->session->userdata('role') == 1) 
      {
        return $this->db->get('products')->result_array();
      }

      elseif ($this->session->userdata('role') == 4) 
      {
        $this->db->select('*');
        $this->db->from('products p');
        $this->db->join('vendor_products vp','vp.product_id = p.id');
        $this->db->join('users u','u.id = '.$u_id);
        $this->db->join('vendor_persons vper','vper.user_id = '.$u_id);
        $this->db->where('vp.vendor_id','vper.vend_id');
        
        $query = $this->db->get();
        return $query->result_array();
      }

    }

    function fetch_specific_product($id)
    {

        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('id',$id);

        return $this->db->get()->result_array();

    }

    function get_specific_product_details($id)
    {
        // print_r($id); die();
        $this->db->select('p.*,c.name as cat_name');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('categories c','c.id = pc.cat_id');
        $this->db->where('p.id',$id);
        // $this->db->group_by('p.id');
        $this->db->order_by('p.id','desc');
        //return $this->db->get()->result_array();
        $info = $this->db->get();
        return $info->row();

    }

    function get_specific_product_images($id)
    {
        // print_r($id); die();product_images
        $this->db->select('pi.*');
        //$this->db->select('product_images.*');
        $this->db->from('product_images pi');
        $this->db->where('pi.product_id',$id);        
        $info = $this->db->get();
        return $info->row();

    }


    function delete_product($id)
    {

        $this->db->where('id',$id);
        $this->db->delete('products');
        return 1;

    }
    function delete_images($id)
    {

        $this->db->where('product_id',$id);
        $this->db->delete('product_images');
        return 1;

    }

    function update_product_data($update_data,$record_id)
    {

        return $this->db->where('id',$record_id)->update('products',$update_data);

    }
	
  public function brands($limit= '') 
    //function brands($limit= '')
    {
       $this->db->select('*');
       $this->db->from('brands');

       return $this->db->get()->result();
    }
    function fetch_latest_products_record($limit = '')
    {

      if(empty($limit))
      {
        
        $this->db->select('p.*,pi.*');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('product_images pi','p.id = pi.product_id');
        $this->db->join('categories c','c.id = pc.cat_id');
        $this->db->group_by('p.id');
        $this->db->order_by('p.id','desc');

        return $this->db->get()->result();

      }
      else
      {
        
        $this->db->select('p.*,pi.*');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('product_images pi','p.id = pi.product_id');
        $this->db->join('categories c','c.id = pc.cat_id');
        $this->db->order_by('p.id','desc');
        $this->db->group_by('p.id');
        $this->db->limit($limit);
        
    
        return $this->db->get()->result();

      }


    }

    function fetch_categorywise_products($cat_id)
    {

     $this->db->select('p.*,pi.*');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('product_images pi','p.id = pi.product_id');
        $this->db->join('categories c','c.id = pc.cat_id');
      if($cat_id != 'all')
      {

        $this->db->where('pc.cat_id',$cat_id);

      }

        return $this->db->get()->result();

    }

    function fetch_vendorwise_products($vendor_id)
    {

     $this->db->select('p.*,`vp.id` as vp_id ');
        $this->db->from('products p');
        $this->db->join('vendor_products vp','vp.product_id = p.id');
      if($vendor_id != 'all')
      {

        $this->db->where('vp.vendor_id',$vendor_id);

      }

        return $this->db->get()->result();

    }


    function getProductCats($pro_id)
    {

        $this->db->select('c.*');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('categories c','c.id = pc.cat_id');
        $this->db->where('pc.product_id',$pro_id);

        return $this->db->get()->result();


    }


    function deleteProductCats($pro_id)
    {

        $this->db->where('product_id',$pro_id);
        return $this->db->delete('product_categories');

    }

    function getProductsByCatId($cat_id,$pro_id)
    {

      if(empty($cat_id))
      {

        return [];

      }
      else
      {

        $this->db->select('p.*');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('categories c','c.id = pc.cat_id');
        $this->db->join('product_images pi','p.id = pi.product_id');
        $this->db->where_in('pc.cat_id',$cat_id);
        $this->db->where('pc.product_id !=',$pro_id);

        return $this->db->get()->result();

      }


    }

  function insertSubscribe($arr)
  {

      $this->db->insert('subscribers',$arr);
      return $this->db->insert_id();

  }

  function getProductsByFilter($p)
  {

    $cat_id = $p['category_id'];

    $budget = $p['budget'];

    $product_id = $p['product_id'];

    $this->db->select('*');
    $this->db->from('products p');
    $this->db->join('product_categories pc','pc.product_id = p.id');
    $this->db->join('product_images pi','p.id = pi.product_id');
    $this->db->join('categories c','c.id = pc.cat_id');

    if ($product_id != '' && $product_id != 'all')
    {

      $this->db->where('p.id',$product_id);

    }
    else if($product_id != '' && $product_id == 'all')
    {

      if ($cat_id != '' && $cat_id != 'all')
      {

        $this->db->where('pc.cat_id',$cat_id);

      }


    }

    if ($budget != '' && $budget != 'all')
    {

      if($budget == '20')
      {

        	$this->db->where('p.price <',$budget);

      }

      elseif ($budget == '1000')
      {

          $this->db->where('p.price >',$budget);

      }

      else
      {

        $price = explode('-',$budget);

        $from_price = $price[0];

        $to_price = 0;

        if (isset($price[1]))
        {

           $to_price = $price[1];

        }

        $this->db->where('p.price >=',$from_price);
        $this->db->where('p.price <=',$to_price);

      }

    }

    return $this->db->get()->result();


  }

  
  public function filterByPrice($min , $max)
  {
    $this->db->select("*")->from("products");
    $this->db->join("product_images","product_images.product_id=products.id");
    $this->db->where('price >=', $min);
    $this->db->where('price <=', $max);
     return  $data =  $this->db->get()->result();
     
  }


  function update_product_images($update_data,$record_id)
  {

      return $this->db->where('product_id',$record_id)->update('product_images',$update_data);

  }


  //get all product color

      function fetch_prod_colors($cat_id)
    {
        $cond = array('status' => '1', 'cat_id' => $cat_id);//
        $this->db->distinct();
        $this->db->select('color,products.id');
        $this->db->from('products');
        $this->db->join("product_categories","product_categories.product_id=products.id");
        $this->db->where($cond);
        $this->db->order_by('color', 'DESC');
        return $this->db->get()->result_array();;
    }

    function insertProductXls($data)
    {


            $this->db->insert('products', $data);
            $product_id = $this->db->insert_id();
            return $product_id;

    } 

    function insertProductCatXls($cat_name,$product_id)
    {
            //get cat id by name
            $cat_id='';
            $cat=$this->db->select('id')->from('categories')->where('name',$cat_name)->get()->row();

            //print_r($cat->id);
           // exit;

            if($cat==''){

              $categories = [
                        'name' => $cat_name,
                        'more_link'      => 0,
                    ];
             $this->db->insert('categories', $categories);
             $cat_id = $this->db->insert_id();


             $product_categories = [
                         'product_id' => $product_id,
                         'cat_id'      => $cat_id,
                     ];

             $this->db->insert('product_categories', $product_categories);

            }
            else{
              $product_categories = [
                        'product_id' => $product_id,
                        'cat_id'      => $cat->id,
                    ];

            $this->db->insert('product_categories', $product_categories);
            }

            
    } 

    function insertProductImageXls($img_name,$product_id)
    {
              $product_images = [
                        'product_id' => $product_id,
                        'product_images'      => './uploads/products/'.$img_name,
                    ];

            $this->db->insert('product_images', $product_images);
    }
   function fetch_budgetwise_products($budget)
   {

    

    $this->db->select('p.*,pi.*');
       $this->db->from('products p');
       $this->db->join('product_categories pc','pc.product_id = p.id');
       $this->db->join('product_images pi','p.id = pi.product_id');
       $this->db->join('categories c','c.id = pc.cat_id');
     
      $this->db->group_start();

      
        if($budget == '20')
        {

            $this->db->where('p.price <',$budget);

        }

        elseif ($budget == '1000')
        {

            $this->db->where('p.price >',$budget);

        }

        else
        {

          $price = explode('-',$budget);

          $from_price = $price[0];

          $to_price = 0;

          if (isset($price[1]))
          {

             $to_price = $price[1];

          }

          $this->db->where('p.price >=',$from_price);
          $this->db->where('p.price <=',$to_price);

        }


      

      $this->db->group_end();

      //print_r($this->db->get_compiled_select());

      return $this->db->get()->result();

   }

  function fetch_best_seller($limit = '')
    {

      
        
        $this->db->select('p.*,pi.*');
        $this->db->from('products p');
        $this->db->join('product_categories pc','pc.product_id = p.id');
        $this->db->join('product_images pi','p.id = pi.product_id');
        $this->db->join('categories c','c.id = pc.cat_id');
        
        $this->db->order_by('p.id', 'RANDOM');
        $this->db->group_by('p.id');
        $this->db->limit($limit);
        $this->db->where('p.price >=',100);

        return $this->db->get()->result();

    }   

}
