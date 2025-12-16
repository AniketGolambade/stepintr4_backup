<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
  class errorController
  {
  	public $aLayout = array('page'=>'main');
        public $aLoginRequired = array('page'=>false);
       
	public function callPage()
	{
            require("page.tpl.php");
	}
       
  }
