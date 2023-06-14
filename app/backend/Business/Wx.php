<?php

namespace app\backend\business;

use app\backend\business\Wx as WxBusiness;
use DOMDocument;
use Monolog\Handler\IFTTTHandler;
use think\facade\Config;
use think\facade\Db;
use app\backend\Model\Finance as FinanceModel;
use util\Filter;
use app\backend\Business\FinanceBase;
use function Composer\Autoload\includeFile;

class Wx extends XiaohuiBase
{

    private $url = "https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&";
    private $url_send = "https://api.weixin.qq.com/cgi-bin/message/template/send?";
    private $url_getuid = "https://api.weixin.qq.com/cgi-bin/user/info?";
    public function send($send)
    {
        $appid = Config::get('app.wx_appid');
        $wx = $this->getAccessToken();

        $url = $this->url_send . 'access_token=' . $wx['access_token'];
//        $data['touser'] = $send['openid'];
        $data['touser'] = "o26sz6ax42WUNJ58V1_934LK08Yk";

//        $data['url']    = '/pagesA/transactionDetails/transactionDetails';
        $data['template_id'] = "RbexN_lxzh7BzaFMegjzvq-BE5jdVDi0hpWGy_SHzAA";
//        $data['miniprogram']['appid'] = $appid;
//        $data['miniprogram']['pagepath'] = "/pagesA/transactionDetails/transactionDetails";

        $data['data']['keyword1']['value'] = "2023-06-06 13:28:30";
        $data['data']['keyword2']['value'] = "红包";
        $data['data']['keyword3']['value'] = 10.00;

//        $data['data']['keyword1']['value'] = $send['send_time'];
//        $data['data']['keyword2']['value'] = $send['type_title'];
//        $data['data']['keyword3']['value'] = $send['price'];
        $data['client_msg_id'] = $this->make_businessnumber(10);
        $data_encode = json_encode($data);
        $wx_return = $this->curl_post($url,$data_encode);
        var_dump($wx_return);
        $wx_return = json_decode($wx_return, true);
        return $wx;
    }

    public function getAccessToken()
    {
        $appid = Config::get('app.wx_appid');
        $secret = Config::get('app.wx_secret');
        var_dump($appid);

        $url = $this->url . 'appid=' . $appid . '&secret=' . $secret;
        $wx = $this->curl_get($url);
        $wx = json_decode($wx, true);
        return $wx;
    }


    /**
     * 微信推送的绑定公众号信息
     * @param $data
     * @return array|string
     */
    public function getPublicOpenid($data)
    {
        include_once "wxBizMsgCrypt.php";
//        $secret = Config::get('app.wx_secret');
// 第三方发送消息给公众平台
        $encodingAesKey = "fnQZfPwOWg73RtnGzxPYF5FCIwAHiXntxmw6k3FWDyx";
        $token = "6ea0677efdd4c888d7916a8004997610";
        $timeStamp = "1409304348";
        $nonce = "xxxxxx";
        $appId = Config::get('app.wx_appid');
        $text = "<xml><ToUserName><![CDATA[oia2Tj我是中文jewbmiOUlr6X-1crbLOvLw]]></ToUserName><FromUserName><![CDATA[gh_7f083739789a]]></FromUserName><CreateTime>1407743423</CreateTime><MsgType><![CDATA[video]]></MsgType><Video><MediaId><![CDATA[eYJ1MbwPRJtOvIEabaxHs7TX2D-HV71s79GUxqdUkjm6Gs2Ed1KF3ulAOA9H1xG0]]></MediaId><Title><![CDATA[testCallBackReplyVideo]]></Title><Description><![CDATA[testCallBackReplyVideo]]></Description></Video></xml>";

        $pc = new WXBizMsgCrypt($token, $encodingAesKey, $appId);
        $encryptMsg = '';
        $errCode = $pc->encryptMsg($text, $timeStamp, $nonce, $encryptMsg);
        if ($errCode == 0) {
            print("加密后: " . $encryptMsg . "\n");
        } else {
            print($errCode . "\n");
        }

        $xml_tree = new DOMDocument();
        $xml_tree->loadXML($encryptMsg);
        $array_e = $xml_tree->getElementsByTagName('Encrypt');
        $array_s = $xml_tree->getElementsByTagName('MsgSignature');
        $encrypt = $array_e->item(0)->nodeValue;
        $msg_sign = $array_s->item(0)->nodeValue;

        $format = "<xml><ToUserName><![CDATA[toUser]]></ToUserName><Encrypt><![CDATA[%s]]></Encrypt></xml>";
        $from_xml = sprintf($format, $encrypt);
//        $pc = new wxBizMsgCrypt($token, $encodingAesKey, $appId);
        // 第三方收到公众号平台发送的消息
        $msg = '';
        $errCode = $pc->decryptMsg($msg_sign, $timeStamp, $nonce, $from_xml, $msg);
        if ($errCode == 0) {
            return $msg;
        } else {
            $return['code'] = "000001";
            $return['returndata']['message'] = $errCode;
            return $return;
        }

    }



    /**
     * 通过openid 获取 UnionID
     * @return mixed
     */
    public function getUnionIDByOpenid()
    {
        $wx = $this->getAccessToken();
        $data['openid'] = "o26sz6ax42WUNJ58V1_934LK08Yk";
        $url = $this->url_getuid . 'access_token=' . $wx['access_token'].'&openid='.$data['openid'].'&lang=zh_CN';
        $wx_return = $this->curl_get($url);
        $wx = json_decode($wx_return, true);
        return $wx;
    }

    /**
     * curl GET 请求+
     * @param $url
     * @return bool|string
     */
    public function curl_get($url)
    {

        $info = curl_init();
        curl_setopt($info, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($info, CURLOPT_HEADER, 0);
        curl_setopt($info, CURLOPT_NOBODY, 0);
        curl_setopt($info, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($info, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($info, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($info, CURLOPT_URL, $url);
        $output = curl_exec($info);
        curl_close($info);

        return $output;
    }

//    public function curl_post($url, $data = array())
//    {
//
//        $ch = curl_init();
//
//        curl_setopt($ch, CURLOPT_URL, $url);
//
//        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//
//        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
//
//        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
//
//        // POST数据
//
//        curl_setopt($ch, CURLOPT_POST, 1);
//
//        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
//                'Content-Type: application/json; charset=utf-8',
//                'Content-Length: ' . strlen($data))
//        );
//
//        // 把post的变量加上
//
//        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//
//        $output = curl_exec($ch);
//
//        curl_close($ch);
//
//        return $output;
//
//    }


}
