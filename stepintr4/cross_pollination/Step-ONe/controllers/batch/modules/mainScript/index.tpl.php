<?php

$aConfigListID =  array( '45700' => '82022' , '33877' => '88203' , '118305' => '82021', '39592'=>'55240' , '44433'=>'128975' ,
'45701'=>'88204', '75376'=>'75375', '34015'=>'39594', '43959'=>'35793', '41814'=>'33921' , '136564' => '45700', '88203'=> '33877' ,
'82021' => '118305', '55240'=>'39592', '128975'=>'44433','88204'=>'45701','75375'=>'75376','39594'=>'34015','35793'=>'43959','33921'=>'41814');

//$aConfigListID =  array('136564'=>'45700');

$aFields = array('reportname'.','.'listid');
$sTableName = 'jobthread';
$condition = 'status = 2004';
$mySql = new  mySql;
$sQueryData = $mySql->selectJob($sTableName,  $aFields , $condition );

$reportName = $sQueryData[0]['reportname'];
$main_list = $sQueryData[0]['listid'];

if (($open = fopen('/home/stepintr4/public_html/cross_pollination/tmp/'.$reportName.'.csv','r')) !== FALSE)
{
    while (($data = fgetcsv($open)) !== FALSE)
    {		
        $array[] = $data;
        
    }
    fclose($open);
    
}
for($i= 1;$i<count($array); $i++)
{
    $iTableName = "activitytbl";
    $insertDetail = array(
        'email' => $array[$i][0],
        'type' => $array[$i][1],
        'sunset_policy_date' => date("m/d/Y H:i:s"),
    );

    $iQueryData = $mySql->insert($iTableName,$insertDetail);
}

$sTableName = 'activitytbl';
$aFields = array('email'.','.'sunset_policy_date');
$condition = " type = 'send' ";
$sQueryData = $mySql->select($sTableName,  $aFields, $condition); 

$delimiter = ",";
$filename = $reportName.'_'.date('Y_m_d') . ".csv"; 

$file = fopen('/home/stepintr4/public_html/cross_pollination/tmp/ImportCSV/'.$filename, 'w+');

$csvFields = array('email','sunset_policy_date'); 
fputcsv($file, $csvFields, $delimiter);

for($i=0 ; $i<count($sQueryData); $i++){ 
    $lineData = array($sQueryData[$i]['email'],$sQueryData[$i]['sunset_policy_date']);
    fputcsv($file, $lineData, $delimiter); 
}   
header('Content-Type: text/csv'); 
header('Content-Disposition: attachment; filename="' . $filename . '";'); 
fpassthru($file);

 //***** update sunset policy *****
 
$iListId= array_search($main_list, $aConfigListID);
var_dump($iListId);

        $request = array(
                "file_url"=>"https://tr4.link//cross_pollination/tmp/ImportCSV/".$filename,
                "csv_delimiter"=> ",",
                "import_type" => "Default",
                "import_action" => "add",
        );
        $ongage = new ongage;
        $responseRaw =  $ongage->CURLMethod('post', '/import', $iListId, $request);
        $responseRaw = json_decode($responseRaw); 
        var_dump($responseRaw);
        exit;
   

// $uStatus = 'status = 002';
// $iTableName = 'list';
// $condition = 'status = 001';
// $updatestatus =$mySql->updatestatus($uStatus ,$iTableName,$condition );

// $dTableName = 'jobthread';
// $dCondition = 'status = 2004';
// $dQuery = $mySql->deletejob($dTableName,$dCondition);

// $dTableName = 'job';
// $dCondition = 'status = 1002';
// $dQuery = $mySql->deletejob($dTableName,$dCondition);


