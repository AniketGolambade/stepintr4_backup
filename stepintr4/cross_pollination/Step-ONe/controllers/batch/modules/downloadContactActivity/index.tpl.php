<?php

$aFields = array('reportid'.','.'reportname'.','.'listid');
$sTableName = 'jobthread';
$condition = 'status = 2003';
$mySql = new  mySql;
$sQueryData = $mySql->selectJob($sTableName,  $aFields , $condition );


$reportID = $sQueryData[0]['reportid'];
$reportName = $sQueryData[0]['reportname'];
$main_list = $sQueryData[0]['listid'];

$ongage = new ongage;
$dContactActivity = $ongage->download_request($main_list , $reportID , $reportName);
echo "list id = ".$main_list." your file exported and downloaded comelete ";

if($dContactActivity == true)
{
    $uStatus = "status = 2004";
    $condition = "listid = ". $main_list ;
    //var_dump($condition);exit;
    $uQueryData = $mySql->updatestatus($uStatus ,$sTableName,$condition );
}