<?php
define("MAIN_CLI_DIR","/var/www/html-new/socio-new/"); 
$strSiteAbsPath = MAIN_CLI_DIR;
require_once $strSiteAbsPath."conf.php";
require_once $strSiteAbsPath."classes/common/database.php";
require_once $strSiteAbsPath."classes/common/functions.php";

$objDbCon = new Database();	
$objFunctions = new Functions();

$doc = new DOMDocument();
//var_dump($argv);

$argv_val = json_decode(base64_decode($argv[1]), true);
$post_content_cli = unserialize(base64_decode($argv_val['post_content']));
$post_id = $argv_val['post_id'];
$post_owner_id = $argv_val['post_owner_id'];
$post_type = $argv_val['post_type'];

$doc->loadHTML($post_content_cli);
$anchors = $doc->getElementsByTagName('a');
$mention_info = array();
$count =0;
foreach($anchors as $node) {
    //echo $node->textContent;
    if ($node->hasAttributes()) {
        foreach($node->attributes as $a) {
        	//echo $a->name."<br>";
            $temp = explode("/",$a->value);
            if($a->name == "href"){
            	$mention_info[$count]['profile_type'] = $temp[1];
            }
            else if($a->name == "data-item-id"){
            	$mention_info[$count]['profile_unique_id'] = $temp[0];
            }

         }
//                     $myfile = fopen(MAIN_CLI_DIR."newfile.txt", "a+");
// $txt = "Jane Doe\n";
// fwrite($myfile, serialize($node->attributes));
// fclose($myfile);
    }
    $count++;
}

if(sizeof($mention_info ) > 0){
	foreach($mention_info as $mentions){

// $myfile = fopen(MAIN_CLI_DIR."newfile-mentions.txt", "a+");
// $txt = "Jane Doe\n";
// fwrite($myfile, serialize($mentions));
// fclose($myfile);
        if(!empty($mentions['profile_type']) && !empty($mentions['profile_unique_id'])){
            if($mentions['profile_type']=='brand' || $mentions['profile_type']=='cause' || $mentions['profile_type']=='profile' || $mentions['profile_type']=='customer'){
                $objFunctions->insertNotification($post_owner_id,$mentions['profile_unique_id'],'mentioned you in a '.$post_type,'mention',$post_id);
        $objFunctions->notificationAlert($mentions['profile_unique_id'],'mention','',$mentions['profile_type']);
            }
        }
	}
}

// $myfile = fopen(MAIN_CLI_DIR."newfile-full.txt", "a+");
// $txt = "Jane Doe\n";
// fwrite($myfile, serialize($mention_info));
// fclose($myfile);
//var_dump($mention_info);
?>