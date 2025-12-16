<?php
class ongage
{
    function CURLMethod($sMethod , $aURL ,$list_id ,$aPostArrayData )
    {
        $cURLConnection = curl_init();
        $cURLConnectionTimeout = 5;

        $list_id_url = '';

        if($list_id > 0)
        {
            $list_id_url = $list_id;
        }

        $aURLLink = 'https://api.ongage.net/'.$list_id_url.'/api'.$aURL;

        if($aPostArrayData && !empty($aPostArrayData))
        {
            $aPostJsonData = json_encode($aPostArrayData);
        }

        $aHeadersCredentials = array(
            'X_USERNAME:'.'Pratik',
            'X_PASSWORD:' . 'Support123!@#',
            'X_ACCOUNT_CODE:' .'lop_solutions',
        );
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));

        switch($sMethod)
        {
            case "get":
                curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
                break;
            case "post":
                curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink );
                curl_setopt($cURLConnection, CURLOPT_POST, 1 );
                curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $aPostJsonData);
                curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
                break;
            case "put":
                curl_setopt($cURLConnection, CURLOPT_URL, $aURLLink);
                curl_setopt($cURLConnection, CURLOPT_PUT, 1);
                $fCurlTempFile = tmpfile();
                fwrite($fCurlTempFile, $aPostJsonData);
                fseek($fCurlTempFile, 0);
                curl_setopt($cURLConnection, CURLOPT_INFILE, $fCurlTempFile);
                curl_setopt($cURLConnection, CURLOPT_INFILESIZE, strlen($aPostJsonData));
                break;
        }

        
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($cURLConnection, CURLOPT_CONNECTTIMEOUT, $cURLConnectionTimeout);

        $aDataDisplay = curl_exec($cURLConnection);
        curl_close($cURLConnection);
        return $aDataDisplay;

    }
    
    function download_request($list_id, $reportID , $reportName )
    {
        $cURLConnectionTimeout = 5;

        $aHeadersCredentials = array(
        'X_USERNAME:'.'Pratik',
        'X_PASSWORD:' . 'Support123!@#',
        'X_ACCOUNT_CODE:' .'lop_solutions',
        );
        
        $aURLForGetReport  = 'http://api.ongage.net/'.$list_id .'/api/contact_activity/'.$reportID.'/export_detailed' ;
        
        $aDownloadPath = '/home/stepintr4/public_html/cross_pollination/tmp/'.$reportName.'.csv';
        $fp = fopen($aDownloadPath, 'w+');

        $cURLConnection = curl_init(str_replace(" ","%20", $aURLForGetReport));
        curl_setopt($cURLConnection, CURLOPT_TIMEOUT, $cURLConnectionTimeout);
        
        curl_setopt($cURLConnection, CURLOPT_HTTPHEADER, array_merge(array('Expect:'), $aHeadersCredentials));
        curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($cURLConnection, CURLOPT_TIMEOUT, 10);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($cURLConnection, CURLOPT_SSL_VERIFYPEER, 0);

        // Content Load
        curl_setopt($cURLConnection, CURLOPT_FILE, $fp);
        curl_setopt($cURLConnection, CURLOPT_FOLLOWLOCATION, true);
        $page = curl_exec($cURLConnection);
        if(!$page) {
        echo "Error :- ".curl_error($cURLConnection);
        }
        curl_close($cURLConnection);
        return $page;
    }


}