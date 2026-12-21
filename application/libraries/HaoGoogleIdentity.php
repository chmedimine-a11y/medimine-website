<?php
/** Only Google-verified ID-token payloads reach the HAO identity store. */
class HaoGoogleIdentity {
 public static function verify($token,$clientId,$nonce){
  if(strlen($token)>12000||substr_count($token,'.')!==2||!preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/D',$token))throw new RuntimeException('Google sign-in could not be verified. Please reload and try again.');
  require_once APPPATH.'third_party/omnipay/vendor/autoload.php';
  try{$client=new Google_Client(['client_id'=>$clientId]);$claims=$client->verifyIdToken($token);}catch(Throwable $e){throw new RuntimeException('Google sign-in could not be verified. Please reload and try again.');}
  return self::validateClaims($claims,$clientId,$nonce);
 }
 public static function validateClaims($claims,$clientId,$nonce){
  if(!is_array($claims)||!$nonce||!isset($claims['nonce'])||!hash_equals($nonce,(string)$claims['nonce'])||($claims['aud']??null)!==$clientId||!in_array($claims['iss']??'',['accounts.google.com','https://accounts.google.com'],true)||($claims['exp']??0)<=time()||($claims['iat']??0)>time()+60||($claims['email_verified']??false)!==true||(isset($claims['azp'])&&$claims['azp']!==$clientId))throw new RuntimeException('Google sign-in expired or did not match this session. Reload and try again.');
  return $claims;
 }
}
