<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// require_once(dirname(__FILE__) . '/dompdf/autoload.inc.php');
//require_once(dirname(__FILE__) . '/dompdf/vendor/autoload.php');

require 'vendor/autoload.php';

class Pdf
{
    function createPDF($html, $filename='', $download=FALSE, $paper='A4', $orientation='portrait'){
        $dompdf = new Dompdf\Dompdf(array('enable_remote' => true));

        //print_r($html); portrait landscape
        $dompdf->load_html($html);
        $dompdf->set_paper($paper, $orientation);
        $dompdf->render();
        if($download)
            $dompdf->stream($filename.'.pdf', array('Attachment' => 1));
        else
            $dompdf->stream($filename.'.pdf', array('Attachment' => 0));
        // $output = $dompdf->output();    
        // file_put_contents('assets/pdf/ptaxbill/'.$filename.'.pdf', $output);
    }
}
?>
