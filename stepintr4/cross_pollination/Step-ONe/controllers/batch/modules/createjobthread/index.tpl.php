<?php
ob_start();  


$aFields =array('*');
$sTableName = 'job';
$condition = "status = 1001";

$mySql = new  mySql;
$sQueryData = $mySql->selectJob($sTableName,  $aFields ,$condition );

// insert query
$iTableName = 'jobthread';
$insertDetail = array(
            'id'=>0,
            'jobid'=>$sQueryData[0]['id'],
            'listid'=>$sQueryData[0]['listid'],
            'status'=>"2001",
            'reportID'=>'0',
            'reportName'=>'NULL'
);
$iQueryData = $mySql->insert($iTableName,$insertDetail);

if($iQueryData == NULL)
{
// update query
$uStatus = "status = '1002'";
$condition = "listid = ". $sQueryData[0]['listid'];
$uQueryData = $mySql->updatestatus($uStatus ,$sTableName,$condition );
}

  