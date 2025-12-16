<?php

$aFields = array('list_id');
$sTableName = 'list';
$condition = 'status = 001';
$mySql = new  mySql;
$result = $mySql->selectJob($sTableName,  $aFields, $condition );

$iTableName = 'job';
for($i = 0 ; $i<count($result); $i++)
{
$insertDetail = array('listid'=>$result[$i]['list_id'] , 'status' => '1001');
$iQueryData = $mySql->insert($iTableName,$insertDetail);

if($iQueryData == NULL)
{
$uStatus = 'status = 002';
$iTableName = 'list';
$condition = ' list_id = '. $result[$i]['list_id'];

$updatestatus =$mySql->updatestatus($uStatus ,$iTableName,$condition );
}
}