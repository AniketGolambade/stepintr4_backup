<?php
 /**
  * StepIn Solutions venture
  * 
  *
  * @package stepOne 
  */
  class homeController
  {
  	public $aLayout = array('index'=>'');
        public $aLoginRequired = array('index'=>true);
        
        public function __construct() 
        {
            global $sAction;
            global $oUser;
 
            //Login Is Required
            if ($this->aLoginRequired[$sAction]) 
            {                
                if (!$oUser->isLoggedin()) {
                    redirect(getConfig('siteUrl') . '/users/login');
                }
            }
        }
	
        public function callIndex()
	{
        echo "sai";
	}
       
  }
