<?php
require('libs/library_fnc.php');
$search_term = $_POST['search_term'];

    $output = 'Name,Email,Mobile,Territory,Address,';
    $seperator = ', ';
    $inclosed = '"';
	$line_end = "\r\n";
    $sql = "select * from doctor where territory like '%".$search_term."%' order by territory ASC";
	$query = mysql_query($sql);

	while($row = mysql_fetch_assoc($query))
	{
		$output .= $line_end;
		$output .= $inclosed.$row['name'].$inclosed.$seperator ;
		$output .= $row['email'].$seperator;
		$output .= $row['mobile'].$seperator;
		$output .= $row['territory'].$seperator;
		$output .= $inclosed.str_replace(',', ';', $row['address']).$inclosed;
	}
	
	$filename = "doctor_list.csv";
	header('Content-type: application/xls');
	header('Content-Disposition: attachment; filename='.$filename);
	echo $output;
	exit;

?>