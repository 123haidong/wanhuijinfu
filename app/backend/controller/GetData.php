<?php

namespace app\backend\controller;

use app\BaseController;
use think\facade\Db;
use think\facade\Log;
use app\backend\Business\GetData as GetDataBusiness;
use app\backend\controller\Finance;
use app\backend\Lib\GetData as GetDataLib;
use app\backend\service\Crypt3Des;
use think\validate\ValidateRule;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class GetData extends Finance
{

//    /**
//     * 接收畅捷数据
//     * @return false|string
//     */
//    public function getChangjie()
//    {
//        //获取三方的数据
//        $data = file_get_contents('php://input');
//        $business = new GetDataBusiness();
//        $data = json_decode($data, true);
//        try {
//            $sign = $data['sign'];
//            $encryption = $data;
//            unset($encryption['dataList']);
//            $data_key = $business->sign($encryption);
//        } catch (\Exception $e) {
//            //这里需要加控制，
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "01";
//            $re['responseDesc'] = "通知失败";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
////                $re = $this->array_ic($re);
//            $result = json_encode($re);
//            $result = iconv("UTF-8", "GBK//IGNORE", $result);
//            return $result;
//        }
//        //验签操作
////        header("content-type:text/html;charset=gbk");
//        if ($sign == $data_key) {//验签成功
//            //这里处理用户逻辑
//            try {
//                //1.0走公用方法进行数据转换
//                //2.0处理核心逻辑
////                $this->uploadflashdata($data);
//            } catch (\Exception $e) {
//                //这里需要加控制，
//                $re['configAgentId'] = $data['configAgentId'];
//                $re['dataType'] = $data['dataType'];
//                $re['revTime'] = $data['sendTime'];
//                $re['responseCode'] = "01";
//                $re['responseDesc'] = "通知失败";
//                $re['sendBatchNo'] = $data['sendBatchNo'];
//                $re['sign'] = $business->sign($re);
//                $result = json_encode($re);
//                $result = iconv("UTF-8", "GBK//IGNORE", $result);
//                return $result;
//            }
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "00";
//            $re['responseDesc'] = "通知成功";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
//        } else {
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "01";
//            $re['responseDesc'] = "通知失败";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
//        }
//        $result = json_encode($re);
//        $result = iconv("UTF-8", "GBK//IGNORE", $result);
//        return $result;
//    }
//
//
//    /**
//     * 接收快钱数据
//     * @return false|string
//     */
//    public function getQuick()
//    {
//        //获取三方的数据
//        $data = file_get_contents('php://input');
//        $business = new GetDataBusiness();
//        $data = json_decode($data, true);
//        try {
//            $sign = $data['sign'];
//            $encryption = $data;
//            unset($encryption['dataList']);
//            $data_key = $business->sign($encryption);
//        } catch (\Exception $e) {
//            //这里需要加控制，
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "01";
//            $re['responseDesc'] = "通知失败";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
//            $result = json_encode($re);
//            $result = iconv("UTF-8", "GBK//IGNORE", $result);
//            return $result;
//        }
//        //验签操作
//        if ($sign == $data_key) {//验签成功
//            //这里处理用户逻辑
//            try {
//                //1.0走公用方法进行数据转换
//                //2.0处理核心逻辑
////                $this->uploadflashdata($data);
//            } catch (\Exception $e) {
//                //这里需要加控制，
//                $re['configAgentId'] = $data['configAgentId'];
//                $re['dataType'] = $data['dataType'];
//                $re['revTime'] = $data['sendTime'];
//                $re['responseCode'] = "01";
//                $re['responseDesc'] = "通知失败";
//                $re['sendBatchNo'] = $data['sendBatchNo'];
//                $re['sign'] = $business->sign($re);
//                $result = json_encode($re);
//                $result = iconv("UTF-8", "GBK//IGNORE", $result);
//                return $result;
//            }
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "00";
//            $re['responseDesc'] = "通知成功";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
//        } else {
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "01";
//            $re['responseDesc'] = "通知失败";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
//        }
//        $result = json_encode($re);
//        $result = iconv("UTF-8", "GBK//IGNORE", $result);
//        return $result;
//    }

//
//    /**
//     * 接收电银数据
//     * @return bool|\think\response\Json
//     */
//    public function getElectricSilverData()
//    {
//        //获取三方的数据
//        $data = file_get_contents('php://input');
//        $data = explode("&", $data);
//        $sign = array_pop($data);
//        $data_sign = implode('&', $data);
//        $business = new GetDataBusiness();
//        $datas = array();
//        foreach ($data as $key => $value) {
//            $data_ary = explode("=", $value);
//            $datas[$data_ary[0]] = $data_ary[1];
//        }
//        try {
//            $data_key = $business->getElectricSilversign($data_sign);
//        } catch (\Exception $e) {
//            //这里需要加控制，
//            $result = "000001";
//            return $result;
//        }
//        $signs = explode("=", $sign);
//        if (!isset($signs[1])) {
//            $result = "000004";
//            return $result;
//        }
//        //验签操作
//        if ($signs[1] == $data_key) {//验签成功
//
//            if ($datas['OrderStatus'] != 1 || !isset($datas['TradeHandlingCharge']) || !isset($datas['TerminalSN']) || !isset($datas['CardType']) || !isset($datas['ProductType']) || !isset($datas['OrderMoney'])) {
//                // 这里需要加控制，
//                $result = "000004";
//                return $result;
//            }
////            //这里处理用户逻辑
//            try {
//                if ($datas['IsCutCard'] == '1' || $datas['IsCutCard'] == 1) {
//                    //1.4.操作流量卡分成
//                    $traffics = array(
//                        "posSn" => $datas['TerminalSN'],
//                        "guaranteeCash" => $datas['CutCardMoney'],
//                        "actTime" => date("Y-m-d H:i:s", time()),
//                        "customerNo" => $datas['MemberCode'],
//                        "brandNo" => "8362899668",
//                        "brandNoRelation" => "8360822033,8362899668"
//                    );
//                    $traffics = json_encode($traffics);
////                    $res = $this->operating_split($traffics);
//                }
//            } catch (\Exception $e) {
//                $result = "000003";
//                return $result;
//            }
//            $result = "success";
//        } else {
//            $result = "000002";
//        }
//        return $result;
//    }


//    /**
//     * 接收乐榕付数据
//     * @return bool|\think\response\Json
//     */
//    public function getHappyPayData()
//    {
//        //获取三方的数据
//        $data = $_POST['data'];
//        $business = new GetDataBusiness();
//        $datas = Log::record($data);
//        $sign = $business->signbrush($data, "happy_curl");
//        $data = json_decode($data, true);
//        $datas = $data['data'][0];
//        $result = "000000";
//        //验签操作
//        if ($sign == $_POST['sign']) {//验签成功
//            if (!isset($datas['commission']) || !isset($datas['posCode']) || !isset($datas['orderAmount']) || !isset($datas['cardType']) || !isset($datas['payType'])) {
//                // 这里需要加控制，
//                $result = "000004";
//            }
//            //这里处理用户逻辑
//            try {
//                if (isset($datas['feeType'])) {
//                    //1.4.操作流量卡分成
//                    if ($datas['feeType'] == '800') {
//                        $traffics = array(
//                            "posSn" => $datas['posCode'],
//                            "guaranteeCash" => 0,
//                            "actTime" => date("Y-m-d H:i:s", time()),
//                            "customerNo" => " ",
//                            "brandNo" => "8362899668",
//                            "brandNoRelation" => "8360822033,8362899668"
//                        );
//                        $traffics = json_encode($traffics);
//                        //执行流量卡分成
//                        $res = $this->operating_split($traffics);
//                    }
//
//                } else {
//                    $lib = new GetDataLib();
//                    $wait_data = $lib->dataHappyPay($datas);
//                    if ($wait_data) {
//                        $res = $this->uploadbrushdata(json_encode($wait_data));
//                    } else {
//                        $result = "000003";
//                    }
//                }
//            } catch (\Exception $e) {
//                // 这里需要加控制，
//                $result = "000003";
//            }
//        } else {
//            $result = "000002";
//        }
//        return $result;
//    }
//

    /**
     * Epay
     * 乐刷数据接收
     * @return string
     */
    public function getDataEpay()
    {
        $datas = file_get_contents('php://input');
        Log::record($datas);
        $business = new GetDataBusiness();
        //获取三方的数据
//        $data = $_POST['data'];
//        $data = '{"agentName":"管理中心","agentNo":"62391038527","amount":8180.00,"cardNo":"622602DJAMKF0385","cardType":"2","createTime":"2020-12-07 14:08:50","customerName":"宋玉杰","customerNo":"87291966645","flowId":"20120714085126718249","orderHandFee":44.99,"payType":"3","posSn":"7360041887","posTusn":"7360041887","relationOrderId":"2012071408507709","settleAmount":8135.01,"settleCycle":"0","settleStatus":"1","topAgentNo":"62391038527","transStatus":"5"}';
//        $datas = '{"sign":"HxsBNLzgsgMdxucGDOVeeR92UPr1sC2fJROcSYLf5xmnpXzifIEbUPwuhQ+xK0rYwfXaHf2HsGSTpccZ6wmNoA==","agentNo":"62391038527","requestId":"26d8f4f12fdb47a0abecb7c1e920d5ad1628148780043","content":"YYehCHAbK7dhbmP7IvPLjUNnQAkAx4kMGCTyuh6J8keHTEXuOszrzy48e2HNEvA8TrJr5hei21keAoAal8nw+G/0nt72RLEqIToJ/ZmzLKgDNiBW8xOW0aOEJhBs+Bsc2XVCCF6iUz6fKhTqq4IZyeefF85emGRXRBVOwliaz2BUeWGzpCnMEbUUJrcIvRxkJrgeAH43UNMzPTgM7w2gc/XJkYu1yVyXLwa+yzjIYdlzaWy5s1c8E9S+GmWrfjxilsQAr43LFmIKYmoXjx3m9aVswR9wOfrClbGiaanUXeBSu2nLB436z0oiwqORgnqyuuJIg2htoRnY5fK/roBokIaJ0FLQiQRo8k9ca7KGqDJnQrkM/sQH5mDNhODi8jBpYJ48f62jolXc/PzTkmnGuLCanD97ZOY0puKjN7Ai6TUKOKluVqWykCfnFPH4k8H6FIuqIqBfNCKX8jIfDSZdJ4paQXe3xQGdHESgQy+saRe4uboNJrojzoyda8uRLKNrWxvfv00kdpuzNokESaXEPUWEztnyR4Fz+0rlcdGhMj8J7yfbxrzU+BvntfKYtQWs5kynxveKQ7bI7t7ZIt0kEzCoAXITagsR5JXjr5nkI5eB3XuUXspI8ftG/Oxs1DhiDl0bThRwrtht5JU4o0E6lZGS4te/64A1ZPx57YwvWm5SEKhkQbnG2/v0vuhcHub5/xAeej7nC3I7YwRxFR8p/rshjvVpBwcMsjrrGMKvkJ+ga2fEPcp34kULjMegFniL"}';
        $datas = json_decode(@$datas, true);
        $encryptData = $datas['content'];
        $sigh_epay = $business->sign_epay($datas);
        $result = $business->checkSign($datas['sign'], $sigh_epay);
        if ($result) {
            $rsa = [];
            try {
                $rsa = $business->superLongPrivateKeyDecrypt($encryptData);
            } catch (\Exception $e) {
                //这里需要加控制，
                $result = "解密失败";
                return $result;
            }
            $data = json_decode($rsa, true);

            //这里处理用户逻辑
            try {
                $lib = new GetDataLib();
                $datas = $lib->getEpayData($data);
                $res = $this->uploadflashdata($datas);
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "交易异常";
                return $result;
            }
            $result = "00";
        } else {
            $result = "验证签名失败";
        }
        return $result;

    }

    /**
     * 汇付密钥
     * @var string
     */
    private $key = "29059603D2EC8613";
    private $vi = "0123456789";

    /**
     *汇付接收数据
     * @return bool|\think\response\Json
     */
    public function getGenTongData()
    {
        //获取三方的数据
        $data = $_POST['data'];
        Log::record($data);
        $des = new Crypt3Des($this->key);
        $business = new GetDataBusiness();
        try {
            $data = str_ireplace("-", "+", $data);
            $data = str_ireplace("_", "/", $data);


            $datas = $business->decrypt($this->key, base64_decode($data));
//            var_dump($datas);
//            die;
//            $datas = rtrim($datas, "");
            $datas = json_decode($datas, true);
//            var_dump($datas);
//            die;
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['code'] = "0001";
            $result['msg'] = false;
            return json_encode($result);
        }
        try {
//            if ($datas['isSim'] == '1' || $datas['isSim'] == '2') {
//                //1.4.操作流量卡分成
//                $traffics = array(
//                    "posSn" => $datas['devId'],
//                    "guaranteeCash" => 0,
//                    "actTime" => date("Y-m-d H:i:s", time()),
//                    "customerNo" => $datas['merchId'],
//                    "brandNo" => "8362899668",
//                    "brandNoRelation" => "8360822033,8362899668"
//                );
//                $traffics = json_encode($traffics);
//                //执行流量卡分成
////                $res = $finance->operating_split($traffics);
//            } else {

            if ($datas['transStat'] == 'S') {
                //这里处理用户逻辑
                $lib = new GetDataLib();
                $datas = $lib->dataGenTong($datas);

                $res = $this->uploadflashdata($datas);
            }

//            }
            $result['code'] = "0000";
            $result['msg'] = true;
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0002";
            $result['msg'] = false;
        }
        return json_encode($result);
    }


    /**
     *杉德接收数据
     * @return bool|\think\response\Json
     */
    public function getChineseFirData()
    {
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        $business = new GetDataBusiness();
        try {
            $datas = json_decode($data, true);
            $datas = $business->chineseFirDecrypt($datas['acctData']);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['code'] = "0001";
            $result['msg'] = false;
            return json_encode($result);
        }
//        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->ChineseFirData($datas);
            $res = $this->uploadflashdata($datas);
            $result['code'] = "0000";
//            $result['msg'] = true;
//        } catch (\Exception $e) {
//            //抓取到错误信息，直接返回
//            // 这里需要加控制，
//            $result['code'] = "0002";
//            $result['msg'] = false;
//        }
        return json_encode($result);
    }


}
