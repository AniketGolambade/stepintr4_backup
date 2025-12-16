<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
  class createContactActivityController
  {
  	public $aLayout = array('index'=>'');
        public $aLoginRequired = array('index'=>true);
        
        public function __construct() 
        {
            global $sAction;
            global $oUser;
 
        }

        public function callIndex()
	{
        require("index.tpl.php");
	}
       
  }
