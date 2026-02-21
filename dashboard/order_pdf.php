<?php
   require('fpdf.php');
   $con = mysqli_connect("localhost","root","","shop_db"); 
   $sql = "SELECT * FROM bill";
   $res = mysqli_query($con,$sql);


    $pdf =new FPDF('P','mm',"A4");

    $pdf->AddPage();
    $pdf->SetFont('Arial','B',20);

    $pdf ->cell(71,10,'',0,0);
    $pdf ->cell(59,5,'Order Details',0,0);
    $pdf ->cell(59,10,'',0,0);

    $pdf->cell(500,10,'',0,1);

    $pdf->SetFont('Arial','',12);

    $pdf ->cell(10,10,'Id',1,0,'c');
    $pdf ->cell(40,10,' Name',1,0,'c');
    $pdf ->cell(50,10,' Email',1,0,'c');
    $pdf ->cell(27,10,'phone',1,0,'c');
    
    $pdf ->cell(35,10,'bill',1,0,'c');
    $pdf ->cell(35,10,'date',1,0,'c');
    
   
    while($rw=mysqli_fetch_row($res))
    {
    $pdf->cell(50,10,'',0,1);
    
    $pdf ->cell(10,10,$rw[0],1,0,'c');
    $pdf ->cell(40,10,$rw[1],1,0,'c');
    $pdf ->cell(50,10,$rw[2],1,0,'c');
    $pdf ->cell(27,10,$rw[3],1,0,'c');
    
    $pdf ->cell(35,10,$rw[7],1,0,'c');
    $pdf ->cell(35,10,$rw[9],1,0,'c');
   
    }
    
    
    $pdf->Output();
?>