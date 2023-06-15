<?php
namespace app\backend\business;
define("TOKEN", "6ea0677efdd4c888d7916a8004997610");

define("MESS","输入点啥吧");

$wechatObj = new wechatCallbackapi();

//$wechatObj->valid();

$wechatObj->responseMsg();

class wechatCallbackapi

{
    /**
     * @return void
     */
    public function valid()

    {

        $echoStr = $_GET["echostr"];

        if($this->checkSignature()){

            echo $echoStr;

            exit;

        }

    }

    public function responseMsg()

    {

        $postStr = file_get_contents("php://input");

        if (!empty($postStr)){

            $postObj = simplexml_load_string($postStr, 'SimpleXMLElement', LIBXML_NOCDATA);
            var_dump($postObj);
            die;

            $fromUsername = $postObj->FromUserName;

            $toUsername = $postObj->ToUserName;

            $keyword = trim($postObj->Content);

            $time = time();

            $textTpl = "%s0";

            if(!empty( $keyword ))

            {

                $msgType = "text";

                $contentStr = MESS;

                $resultStr = sprintf($textTpl, $fromUsername, $toUsername, $time, $msgType, $contentStr);

                echo $resultStr;

            }else{

                return MESS;

            }

        }else {
            return MESS;

        }

    }

    private function checkSignature()

    {

        $signature = $_GET["signature"];

        $timestamp = $_GET["timestamp"];

        $nonce = $_GET["nonce"];

        $token =TOKEN;

        $tmpArr = array($token, $timestamp, $nonce);

        sort($tmpArr);

        $tmpStr = implode( $tmpArr );

        $tmpStr = sha1( $tmpStr );

        if( $tmpStr == $signature ){

            return true;

        }else{

            return false;

        }

    }

}

?>