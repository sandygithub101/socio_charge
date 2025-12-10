<?php
//phpinfo();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$uID = '9625';
$key = 'encryptkey1943'; // this can be any key value you want

//$uIDcrypted = crypt_md5($uID, $key);
//$salt = mcrypt_create_iv(16, MCRYPT_DEV_URANDOM);
$uIDcrypted = crypt($uID, $key);
//$uIDuncrypted = decrypt($uIDcrypted, $key);
$uIDuncrypted = mcrypt_decrypt($uIDcrypted, $key);

echo "key encrypted = " . $uIDcrypted . '<br>';
echo "key uncrypted = " . $uIDuncrypted . '<br>';


$key = 'SuperSecretKey';
$id=520;
$val=base64_encode($key.'-'.$id);
echo $val.'<br />';
echo base64_decode($val)

echo '@@@@';

$key = 'SuperSecretKey';

//To Encrypt:
$encrypted = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $key, '9625', MCRYPT_MODE_ECB);

//To Decrypt:
$decrypted = mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $key, $encrypted, MCRYPT_MODE_ECB);

echo $encrypted.'<br>'.$decrypted.'@';
?>
