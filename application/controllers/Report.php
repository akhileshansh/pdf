<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Dompdf Library को include करें
require_once APPPATH . '../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // base_url() function को enable करने के लिए URL helper load करें
        $this->load->helper('url'); 
        // NOTE: सुनिश्चित करें कि आपने composer install से Dompdf को सेटअप किया है।
    }

    public function generate_full_progress_card()
    {
        // Sample Data (आप इसे Database से Fetch कर सकते हैं)
        $data['student_data'] = [
            'name' => 'Akhilesh kumar',
            'class' => 'KG', // KG के लिए डेटा अपडेट किया
            'roll_no' => '05',
            'father_name' => 'Mr. Rakesh Kumar',
            'mother_name' => 'Mrs. Sunita Devi',
            'dob' => '2019-08-15',
            'adm_no' => 'AWS/1001'
        ];
        
        // 1. Output Buffering शुरू करें
        ob_start();

        // 2. सभी View Parts को Load करें (HTML content buffer में जमा होता जाएगा)
        
        // A. HTML Header, CSS, और <html> tag को load करें
        $this->load->view('report_header', $data);
        
        // B. Page 1 Content (Front Page)
        $this->load->view('page_1_content', $data);
        
        // C. Pages 2-10 Content (सभी Page Break के साथ)
        // हम सभी बाकी pages को एक ही view file में रखेंगे और CSS page break का उपयोग करेंगे
        $this->load->view('all_other_pages', $data); 
        
        // 3. Buffer से पूरा HTML content प्राप्त करें
        $html = ob_get_clean();

        // 4. Dompdf Setup करें
        $options = new Options();
        // isRemoteEnabled images और fonts को लोड करने के लिए ज़रूरी है
        $options->set('isRemoteEnabled', TRUE); 
        $options->set('isHtml5ParserEnabled', TRUE);
        $dompdf = new Dompdf($options);
        
        // 5. HTML load करें
        $dompdf->loadHtml($html);

        // 6. Paper Size set करें
        $dompdf->setPaper('A4', 'portrait');

        // 7. PDF Render करें
        $dompdf->render();
        
        // 8. Output करें
        $filename = "Holistic_Progress_Card_" . $data['student_data']['name'] . ".pdf";
        $dompdf->stream($filename, array("Attachment" => 0));
    }
}