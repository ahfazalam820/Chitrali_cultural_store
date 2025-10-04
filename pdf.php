<?php

session_start();
require_once './connection.php';

require('./pdf/fpdf.php');

class PDF extends FPDF {

// Page header
    function Header() {

        // Logo
//        $this->Image('logo.png', 10, 6, 20);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Move to the right
        $this->Cell(50);
        // Title
        
        $this->Cell(30, 5, 'All Your Accepted Orders Lists');
//        $this->SetFont('Arial', 'B', 10);
        $this->Ln(5);
        // Move to the right
//        $this->Cell(65);
//
//        $this->Cell(30, 5, "(".$sessionTitle2.")");
//        $this->Ln(20);
    }

// Page footer
    function Footer() {
        // Position at 1.5 cm from bottom
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Page number
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    function studentInfo($s) {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, "Name: $s->student_name");
        $this->Cell(100);
        $this->Cell(10, 10, "Father Name: $s->student_fname");
        $this->Ln(6);
        $this->Cell(10, 10, "Address: $s->student_address");
        $this->Cell(100);
        $this->Cell(10, 10, "Contact: $s->student_mobile");
        $this->Ln(6);

        $this->Ln(10);
    }

    function headerTable() {
        $this->SetFont('Times', 'B', 12);
        $this->Cell(10, 10, "SNO", 1, 0, 'C');
        $this->Cell(40, 10, "Product Name", 1, 0, 'C');
        $this->Cell(30, 10, "Due Amount", 1, 0, 'C');
        $this->Cell(30, 10, "In-Voice Id", 1, 0, 'C');
        $this->Cell(30, 10, "Order_Date", 1, 0, 'C');
        $this->Cell(30, 10, "Quantity", 1, 0, 'C');    
           $this->Cell(30, 10, "Order Status", 1, 0, 'C');    
        $this->Ln();
    }

    function viewTable($k) {
        $this->SetFont('Times', '', 12);
        $sno = 1;
//        $this->Cell(10, 10, $sno++, 1, 0, 'C');
//        $this->Cell(40, 10, $k->user_email, 1, 0, 'C');
//        $this->Cell(30, 10, $k->exam_type, 1, 0, 'C');
//        $this->Cell(30, 10, $k->total_question, 1, 0, 'C');
//        $this->Cell(30, 10, $k->wrong_answer, 1, 0, 'C');
//        $this->Cell(20, 10, $k->correct_answer, 1, 0, 'C');
//        $this->Cell(30, 10, $k->exam_time, 1, 0, 'C');
        
        
        
        $this->Cell(10, 10, $sno++, 1, 0, 'C');
        $this->Cell(40, 10, $k->product_id, 1, 0, 'C');
        $this->Cell(30, 10, $k->product_id, 1, 0, 'C');
        $this->Cell(30, 10, $k->invoice_no, 1, 0, 'C');
        $this->Cell(30, 10, $k->invoice_no, 1, 0, 'C');
        $this->Cell(40, 10, $k->qty, 1, 0, 'C');
        $this->Cell(40, 10, $k->order_status, 1, 0, 'C');
        
        $this->Ln();
    }

}

// Instanciation of inherited class
$pdf = new PDF();
$pdf->AliasNbPages();


//$id = $_SESSION["user_email"];
 $em_email = $_SESSION["employee_email"];
 $pas_password = $_SESSION["employee_password"];
$rs = mysqli_query($link, "select * from employees where email = '$em_email' and password = '$pas_password'");
 $fatch_query_for_id = mysqli_fetch_array($rs);
 $customer_unique_id = $fatch_query_for_id["id"];
 
 
// $pending_order_request = "select * from pending_orders where customer_id = '$customer_unique_id' and order_status = 'Accepted' and INNER JOIN ON new_products.p_id = pending_orders.product_id ";
// $pending_order_request = "select pending_orders.invoice_no,pending_orders.qty,pending_orders.order_status,new_products.p_title,new_products.p_price from pending_orders"
//         . "INNER JOIN new_products"
//         . "ON pending_orders.product_id = new_products.p_id"
//         . "where customer_id = '$customer_unique_id' and order_status = 'Accepted' ";
 
 $pending_order_request =  "SELECT * FROM pending_orders INNER JOIN new_products ON pending_orders.product_id = new_products.p_id WHERE order_status = 'Accepted' and customer_id = '$customer_unique_id'";
 $run_order_query_users = mysqli_query($link, $pending_order_request);
 
$pdf->AddPage();

$pdf->Ln();
$pdf->Ln();
$pdf->headerTable();
$sno = 1;
while ($k = mysqli_fetch_object($run_order_query_users)) {
      $pdf->SetFont('Times', '', 12);
        $pdf->Cell(10, 10, $sno++, 1, 0, 'C');
        $pdf->Cell(40, 10,  $product_id = $k->p_title
                
                , 1, 0, 'C');
        $pdf->Cell(30, 10, ($k->qty * $k->p_price) , 1, 0, 'C');
        $pdf->Cell(30, 10, $k->invoice_no, 1, 0, 'C');
        $pdf->Cell(30, 10, $k->invoice_no, 1, 0, 'C'); // sd
        $pdf->Cell(30, 10, $k->qty, 1, 0, 'C');
         $pdf->Cell(30, 10, $k->order_status, 1, 0, 'C');
        $pdf->Ln();
}


//
//$rs = $db->fetch_multi_row('student_info', array('student_id', 'student_name', 'student_fname', 'student_address', 'student_mobile'), array('session_id' => $sessionId));
//foreach ($rs as $key) {
//    $pdf->AddPage();
//    $pdf->studentInfo($key);
//    $dmc = $db->fetch_multi_row('dmc_tbl', array('status', 'recived_ref_name', 'nic', 'issue_date'), array('student_id' => $key->student_id));
//
//    $countStudent = $db->countRow("SELECT COUNT(*) FROM dmc_tbl where student_id = '$key->student_id'");
//    if ($countStudent > 0) {
//        $pdf->Cell(50, 10, "Accadamic Record:");
//        $pdf->Ln(10);
//        $pdf->dmcDiplomaHeaderTable();
//    }
//    $pdf->SetFont('Times', '', 12);
//    $sno = 1;
//    foreach ($dmc as $k) {
//        $pdf->Cell(10, 10, $sno++, 1, 0, 'C');
//        $pdf->Cell(30, 10, "DMC", 1, 0, 'C');
//        if ($k->status == 1) {
//            $pdf->Cell(50, 10, $k->recived_ref_name, 1, 0, 'C');
//            $pdf->Cell(50, 10, $k->nic, 1, 0, 'C');
//            $pdf->Cell(30, 10, $k->issue_date, 1, 0, 'C');
//            $pdf->SetFont('Times', 'B', 12);
//            $pdf->Cell(20, 10, "ISSUED", 1, 0, 'C');
//        } else {
//            $pdf->Cell(50, 10, "NULL", 1, 0, 'C');
//            $pdf->Cell(50, 10, "NULL", 1, 0, 'C');
//            $pdf->Cell(30, 10, "NULL", 1, 0, 'C');
//            $pdf->SetFont('Times', 'B', 12);
//            $pdf->Cell(20, 10, "Not Issued", 1, 0, 'C');
//        }
//        $pdf->Ln();
//    }
//
//    $diploma = $db->fetch_multi_row('diploma_tbl', array('status', 'recived_ref_name', 'nic', 'issue_date'), array('student_id' => $key->student_id));
//
//    $pdf->SetFont('Times', '', 12);
//    foreach ($diploma as $k) {
//        $pdf->Cell(10, 10, $sno++, 1, 0, 'C');
//        $pdf->Cell(30, 10, "Diploma", 1, 0, 'C');
//        if ($k->status == 1) {
//            $pdf->Cell(50, 10, $k->recived_ref_name, 1, 0, 'C');
//            $pdf->Cell(50, 10, $k->nic, 1, 0, 'C');
//            $pdf->Cell(30, 10, $k->issue_date, 1, 0, 'C');
//            $pdf->SetFont('Times', 'B', 12);
//            $pdf->Cell(20, 10, "ISSUED", 1, 0, 'C');
//        } else {
//            $pdf->Cell(50, 10, "NULL", 1, 0, 'C');
//            $pdf->Cell(50, 10, "NULL", 1, 0, 'C');
//            $pdf->Cell(30, 10, "NULL", 1, 0, 'C');
//            $pdf->SetFont('Times', 'B', 12);
//            $pdf->Cell(20, 10, "Not Issued", 1, 0, 'C');
//        }
//        $pdf->Ln();
//    }
//    $pdf->Ln(10);
//
//
//    $pdf->Cell(50, 10, "Fee Record:");
//    $pdf->Ln(10);
//    $pdf->headerTable();
//    $fee = $db->fetch_multi_row('fee_tbl', array('status', 'fee_amount', 'month', 'fee_date', 'fee_sumit_date'), array('student_id' => $key->student_id));
//    $pdf->viewTable($fee);
//}
$pdf->Output();
?>

