<?php
function getimg($url) {         
    $headers[] = 'Accept: image/gif, image/x-bitmap, image/jpeg, image/pjpeg';              
    $headers[] = 'Connection: Keep-Alive';         
    $headers[] = 'Content-type: application/x-www-form-urlencoded;charset=UTF-8';         
    $user_agent = 'php';         
    $process = curl_init($url);         
    curl_setopt($process, CURLOPT_HTTPHEADER, $headers);         
    curl_setopt($process, CURLOPT_HEADER, 0);         
    curl_setopt($process, CURLOPT_USERAGENT, $user_agent); //check here         
    curl_setopt($process, CURLOPT_TIMEOUT, 30);         
    curl_setopt($process, CURLOPT_RETURNTRANSFER, 1);         
    curl_setopt($process, CURLOPT_FOLLOWLOCATION, 1);         
    $return = curl_exec($process);         
    curl_close($process);         
    return $return;     
} 

$imgurl = 'https://platform-lookaside.fbsbx.com/platform/profilepic/?asid=1934824453229682&height=50&width=50&ext=1537170988&hash=AeR1p9Wg8VqaNQaY'; 
$imagename= "abc.jpg";
if(file_exists('./fbuser/'.$imagename)){continue;} 
$image = getimg($imgurl); 
file_put_contents('fbuser/'.$imagename,$image); 

?>