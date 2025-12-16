<?php

$aFields = array('listid');
$sTableName = 'jobthread';
$condition = '1';
 $mySql = new  mySql;
$result = $mySql->selectJob($sTableName,  $aFields , $condition );

$main_list = $result[0]['listid'];
//  var_dump($main_list);exit; 

$sTodayDate = date("m/d/Y H:i:s");

$OngageResponse = array();

     $aPostArrayData = array(
         "title" => "test_activity_".$main_list."_demo9", // Use Campaign ID for which you want to generate report
         "selected_fields"=> [ "email", "ocx_status", "opens", "clicks" ],
         "filters" => array(
         "criteria" => [
             array(
                 "type" => "email",
                 "field_name"=> "email",
                 "operator" => "notempty",
                 "operand"=> [
                     "",
                 ],
                 
                 "case_sensitive" => 0,
                 "condition" => "and" ,
                 
                 ),
         ],
         "user_type" => "all",
         "from_date"=>1639300165,   // Use Date/Timestamp i.e. 1 month prior to current date. Date has to be in MM/DD/YYYY format included as "MM/DD/YYYY".
         "to_date"=> 1639472965  
         )
     );
     $ongage = new ongage;
     
     $GetResponse = $ongage->CURLMethod('post', '/contact_activity', $main_list , $aPostArrayData);
     // var_dump($GetResponse);exit;  
         $GetResponseArray = json_decode($GetResponse, true);
         
         if($GetResponseArray['metadata']['error'] == true)
         {
             echo $GetResponseArray['payload']['message'];
             exit;
         }
         else
         {
             $OngageResponse = $GetResponseArray;
         }
         
$reportID = $OngageResponse['payload']['id'];
$reportName = $OngageResponse['payload']['title'];
$aPostArrayData = '';

$uStatus = "reportid =". $reportID .",". "status = 2002" .",". " reportname = '".$reportName."' ";
$condition = "listid = ". $main_list ;

$uQueryData = $mySql->updatestatus($uStatus ,$sTableName,$condition );
while(1)
{
    $GetStatusResponse = $ongage->CURLMethod('get',  '/contact_activity'.'/'.$reportID , $main_list, $aPostArrayData);
    $GetStatusResponseArray = json_decode($GetStatusResponse, true);
    //var_dump($GetStatusResponseArray);exit;
    if($GetStatusResponseArray['payload']['status'] == 1 )
    {
        echo " list id = ".$main_list." your file is in process wait !!!";
    }
    else
    {
        echo "list id = ".$main_list." your file exported comelete ";
        $uStatus = "status = 2003";
        $condition = "listid = ". $main_list ;
        //var_dump($condition);exit;
        $result1 = $mySql->updatestatus($uStatus ,$sTableName,$condition );
        break;
    }   
}       