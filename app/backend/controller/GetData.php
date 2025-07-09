<?php

namespace app\backend\controller;

use app\backend\Business\HeLiBao;
use app\BaseController;
use app\backend\Business\Base64Fixer;
use think\facade\Db;
use think\facade\Log;
use app\backend\Business\GetData as GetDataBusiness;
use app\backend\controller\Finance;
use app\backend\Lib\GetData as GetDataLib;
use app\backend\service\Crypt3Des;
use think\validate\ValidateRule;
use app\backend\Business\Finance as FinanceBusiness;
use app\backend\Business\SM4;
use think\facade\Config;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class GetData extends Finance
{

    /**
     * 接收畅捷数据
     * @return \think\response\Json
     */
    public function getChangjie()
    {

        Log::record("getChangjie");
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        $business = new GetDataBusiness();
        $data = json_decode($data, true);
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
        //验签操作
//        header("content-type:text/html;charset=gbk");
//        if ($sign == $data_key) {//验签成功
        //这里处理用户逻辑
        try {
            //1.0走公用方法进行数据转换
            //2.0处理核心逻辑
            $lib = new GetDataLib();
            $wait_data = $lib->dataChangjie($data);
            $this->uploadflashdata($wait_data);
            $re['configAgentId'] = $data['configAgentId'];
            $re['dataType'] = $data['dataType'];
            $re['revTime'] = $data['sendTime'];
            $re['responseCode'] = "00";
            $re['responseDesc'] = "通知成功";
            $re['sendBatchNo'] = $data['sendBatchNo'];
            $re['sign'] = $business->sign($re);
        } catch (\Exception $e) {
            //这里需要加控制，
            $re['configAgentId'] = $data['configAgentId'];
            $re['dataType'] = $data['dataType'];
            $re['revTime'] = $data['sendTime'];
            $re['responseCode'] = "01";
            $re['responseDesc'] = "通知失败";
            $re['sendBatchNo'] = $data['sendBatchNo'];
            $re['sign'] = $business->sign($re);
        }

//        } else {
//            $re['configAgentId'] = $data['configAgentId'];
//            $re['dataType'] = $data['dataType'];
//            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "01";
//            $re['responseDesc'] = "通知失败";
//            $re['sendBatchNo'] = $data['sendBatchNo'];
//            $re['sign'] = $business->sign($re);
//        }

        $result = iconv("UTF-8", "GBK//IGNORE", json_encode($re));
        return json(json_decode($result));
    }


    /**
     * 接收快钱数据
     * @return \think\response\Json
     */
    public function getQuick()
    {
        Log::record("getQuick");
        //获取三方的数据
        $data = file_get_contents('php://input');
        $business = new GetDataBusiness();
        Log::record($data);
        $data = json_decode($data, true);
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
        //验签操作
        //这里处理用户逻辑
        try {
            //1.0走公用方法进行数据转换
            //2.0处理核心逻辑
            $lib = new GetDataLib();
            $wait_data = $lib->dataChangjie($data);
            $this->uploadflashdata($wait_data);
            $re['configAgentId'] = $data['configAgentId'];
            $re['dataType'] = $data['dataType'];
            $re['revTime'] = $data['sendTime'];
            $re['responseCode'] = "00";
            $re['responseDesc'] = "通知成功";
            $re['sendBatchNo'] = $data['sendBatchNo'];
            $re['sign'] = $business->sign($re);
        } catch (\Exception $e) {
            //这里需要加控制，
            $re['configAgentId'] = $data['configAgentId'];
            $re['dataType'] = $data['dataType'];
            $re['revTime'] = $data['sendTime'];
//            $re['responseCode'] = "01";
//            $re['responseDesc'] = "通知失败";
            $re['responseCode'] = "00";
            $re['responseDesc'] = "通知成功";
            $re['sendBatchNo'] = $data['sendBatchNo'];
            $re['sign'] = $business->sign($re);
        }


        $result = iconv("UTF-8", "GBK//IGNORE", json_encode($re));
        return json(json_decode($result));
    }


    /**
     * 接收电银数据
     * @return bool|\think\response\Json
     */
    public function getElectricSilverData()
    {
        Log::record("getElectricSilverData");
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        $data = explode("&", $data);
        $sign = array_pop($data);
        $data_sign = implode('&', $data);
        $business = new GetDataBusiness();
        $datas = array();
        foreach ($data as $key => $value) {
            $data_ary = explode("=", $value);
            $datas[$data_ary[0]] = $data_ary[1];
        }
        try {
            $data_key = $business->getElectricSilversign($data_sign);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "000001";
            return $result;
        }
        $signs = explode("=", $sign);

        if (!isset($signs[1])) {
            $result = "000004";
            return $result;
        }
        //验签操作

        if ($datas['OrderStatus'] != 1 || !isset($datas['TradeHandlingCharge']) || !isset($datas['TerminalSN']) || !isset($datas['CardType']) || !isset($datas['ProductType']) || !isset($datas['OrderMoney'])) {
            // 这里需要加控制，
            $result = "000004";
            return $result;
        }
        //这里处理用户逻辑
        try {
            if ($datas['IsCutCard'] == '1' || $datas['IsCutCard'] == 1) {
                //1.4.操作流量卡分成
                $traffics = array(
                    "posSn" => $datas['TerminalSN'],
                    "guaranteeCash" => $datas['CutCardMoney'],
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $datas['MemberCode'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668"
                );
                $traffics = json_encode($traffics);
//                    $res = $this->operating_split($traffics);
            }

            $lib = new GetDataLib();
            $wait_data = $lib->dataElectricSilver($datas);
            $this->uploadflashdata($wait_data);
            $result = "success";
        } catch (\Exception $e) {
            $result = "success";
//            $result = "000003";
            return $result;
        }
        return json($result);
    }

    public function arrayToJson()
    {
        $data = array(
            'AliFee' => '0.0038',
            'CloudCreditFee' => '0.0038',
            'CloudDebitFee' => '0.0038',
            'CreditFee' => '0.006',
            'D0FeeQuota' => '0',
            'DebitFee' => '0.005',
            'DebitFeeLimit' => '35',
            'LimitCreditFee' => '0.006',
            'LimitDebitFee' => '0.005',
            'MemberCode' => '711407134801296',
            'MemberType' => '1',
            'MobileNumber' => '15818393424',
            'PushID' => 'BB55488B3C0B4C7189143A606BB977A2',
            'RegisterTime' => '2022-07-17 21:05:34',
            'TerminalCode' => '10495498',
            'TerminalSN' => '00005002682130010251',
            'UnionCreditFee' => '0.006',
            'UnionDebitFee' => '0.005',
            'WxFee' => '0.0038',
            'Sign' => '5236EF41A1804F29525F3F5782361F9E',
        );
        $data = json_encode($data);
        print_r($data);
        die;
    }


    /**
     *用户绑定终端通知（电银）
     * @return bool|\think\response\Json
     */
    public function terminalBinding()
    {
        Log::record("terminalBinding");
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
//        $data = urldecode($data);
        $data = explode("&", $data);
        $sign = array_pop($data);
        $data_sign = implode('&', $data);
        $business = new GetDataBusiness();
        $datas = array();
        foreach ($data as $key => $value) {
            $data_ary = explode("=", $value);
            $datas[$data_ary[0]] = $data_ary[1];
        }
        try {
            $data_key = $business->getElectricSilversign($data_sign);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "000001";
            return $result;
        }
        $signs = explode("=", $sign);
        if (!isset($signs[1])) {
            $result = "000004";
            return $result;
        }

        //验签操作
        if ($signs[1] == $data_key) {//验签成功
//            //这里处理用户逻辑
            try {
                //1.SN表记录商户名和商户编号
                Db::name('pos')->where(['pos_sn' => $datas['TerminalSN']])->update(['telephone' => $datas['MobileNumber'], 'customer_no' => $datas['MemberCode'], 'merchants_name' => urldecode($datas['MemberName']), 'update_time' => time()]);
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "success";
//                $result = "000003";
                return $result;
            }
            $result = "success";
        } else {
            $result = "success";
//            $result = "000002";
        }
        return $result;
    }


    /**
     * 接收乐榕付数据
     * @return void
     */
    public function getHappyPayData()
    {
        Log::record("getHappyPayData");
        //获取三方的数据
        $data = $_POST['data'];
        Log::record($data);
        $business = new GetDataBusiness();
        $datas = Log::record($data);
        $sign = $business->signbrush($data, "happy_curl");
        $data = json_decode($data, true);
        $datas = $data['data'][0];
        //验签操作
//        if ($sign == $_POST['sign']) {//验签成功
        if (!isset($datas['commission']) || !isset($datas['orderAmount']) || !isset($datas['cardType']) || !isset($datas['payType'])) {
            // 这里需要加控制，
            $result = '000000';
            return json($result);
        }
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataHappyPay($datas);
            if ($wait_data) {
                $this->uploadflashdata($wait_data);
                $result = '000000';
            } else {
                $result = '000000';
            }

        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = '000000';
        }
//        } else {
//            $result = "000002";
//        }
        return $result;
    }


    /**
     * 乐榕付绑定通知
     * @return string
     */
    public function bindingHappyPay()
    {
//        $data = $_POST['data'];
//        Log::record($data);
//        $datas = $data['data'];
        Log::record("bindingHappyPay");
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $datas = json_decode($datas['data'], true);

        Log::record($datas);
        $business = new GetDataBusiness();
        Log::record($datas);
        if (!isset($datas['machineSn']) || !isset($datas['merchantId']) || !isset($datas['bindTime'])) {
            // 这里需要加控制，
            $return = "000004";
        } else {
            //1.SN表记录商户编号
            Db::name('pos')->where(['pos_sn' => $datas['machineSn']])->update(['customer_no' => $datas['merchantId'], 'update_time' => $datas['bindTime']]);

            $datas['busiType'] = 31;
            $pos = Db::name('pos')->where(['pos_sn' => $datas['machineSn']])->field('investment,affiliation,goods_id,partner_id,pos_sn,investment,affiliation,act_code,traffic_code')->find();
            $datas['pos_sn'] = $pos['pos_sn'];
            if ($pos['act_code'] != 0) {
                $datas['traffic_code'] = $pos['act_code'];
                $result = $this->applyHappyPay($datas);
                $apply['investment'] = $pos['investment'];
                $apply['affiliation'] = $pos['affiliation'];
                $apply['partner_id'] = $pos['partner_id'];
                $apply['receive_type'] = 18;
                $apply['type'] = 2;
                $apply['act_time'] = date("Y-m-d H:i:s");
                $apply['add_time'] = date("Y-m-d H:i:s");
                $apply['withholding_cash'] = $pos['act_code'];
                $apply['pos_sn'] = $pos['pos_sn'];
                if ($result['error_code'] == 0) {
                    $apply['rrn'] = $result['data']['reqId'];
                    $apply['error_msg'] = "申请成功";
                    $apply['state_id'] = 1;
                } else {
                    $apply['error_msg'] = $result['error_msg'];
                    $apply['state_id'] = 2;
                }
                Db::name('traffic_withholding_water')->insert($apply);
                $return = "000000";
            }

            if ($pos['traffic_code'] == "Y09" || $pos['traffic_code'] == "Y10" || $pos['traffic_code'] == "Y11") {//走流量卡代扣
                $array_traffic = array(
                    "Y09" => ['money' => 60],
                    "Y10" => ['money' => 68],
                    "Y11" => ['money' => 48],
                );
                $data = [];
                $data['busiType'] = 32;
                $data['traffic_code'] = $array_traffic[$pos['traffic_code']]['money'];
                $data['merchantId'] = $datas['merchantId'];
                $result = $this->applyHappyPay($data);
                $insert['rrn'] = $result['data']['reqId'];
                if ($result['error_code'] == 0) {
                    $insert['investment'] = $pos['investment'];
                    $insert['affiliation'] = $pos['affiliation'];
                    $insert['partner_id'] = $pos['partner_id'];
                    $insert['act_time'] = date("Y-m-d H:i:s");
                    $insert['add_time'] = date("Y-m-d H:i:s");
                    $insert['pos_sn'] = $pos['pos_sn'];
                    $insert['goods_id'] = $pos['goods_id'];

                    $insert['withholding_cash'] = $data['traffic_code'];
                    $insert['receive_type'] = 18;
                    $insert['type'] = 1;
                    $insert['error_msg'] = "申请成功";
                    $insert['state_id'] = 1;
                    Db::name('traffic_withholding_water')->insert($insert);
                    Db::name('pos')->where(['customer_no' => $datas['merchantId']])->update(['traffic_code' => $array_traffic[$pos['traffic_code']]['money']]);
                }
            }
            /**
             * 查询并修改商户信息
             */
            $res = $this->getMerchants($datas['merchantId']);
            if ($res['error_code'] == 0) {
                Db::name('pos')->where(['pos_sn' => $datas['machineSn']])->update(['merchants_name' => $res['data']['merchantInfo']['merchantName']]);
            }
//            3、receive_type为18时：（乐榕付）
//    01、查询cj_pos_untie_water表：对应pos_sn、customer_no的数据是否存在
//    02、不存在时：
//      a、查询cj_pos表：取出对应SN数据的affiliation、receive_type、merchants_name、pos_sn、customer_no、merchants_id
//      b、添加cj_pos_untie_water表：affiliation、merchants_id、receive_type、pos_sn、customer_no、merchants_name为对应值，add_time当前时间
            $count = Db::name('pos_untie_water')->where(['pos_sn' => $datas['machineSn'], 'customer_no' => $datas['merchantId']])->count();
            if ($count == 0) {
                $pos_one = Db::name('pos')->where(['pos_sn' => $datas['machineSn']])->field('affiliation,receive_type,merchants_name,pos_sn,customer_no,merchants_id')->find();
                $pos_one['bind_state'] = 1;
                $pos_one['add_time'] = date("Y-m-d H:i:s");
                Db::name('pos_untie_water')->insert($pos_one);
            }
            $this->happyPayModifyRate($datas['merchantId'], 38, 0);

            $return = "000000";
        }
        return $return;

    }


    /**
     * Epay
     * 乐刷数据接收
     * @return string
     */
    public function getDataEpay()
    {
        $datas = file_get_contents('php://input');
        Log::record("getDataEpay");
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
                $result = "00";
//                $result = "交易异常";
                return $result;
            }
            $result = "00";
        } else {
            $result = "验证签名失败";
        }
        return $result;

    }


    /**
     * 海科刘建聪
     * @return string
     */
    public function getDataOpenPay()
    {
        $datas = file_get_contents('php://input');
        Log::record("getDataOpenPay");
        Log::record($datas);
//        Log::record(base64_decode($datas));
//        $business = new GetDataBusiness();
//        //获取三方的数据
////        $data = $_POST['data'];
////        $data = '{"agentName":"管理中心","agentNo":"62391038527","amount":8180.00,"cardNo":"622602DJAMKF0385","cardType":"2","createTime":"2020-12-07 14:08:50","customerName":"宋玉杰","customerNo":"87291966645","flowId":"20120714085126718249","orderHandFee":44.99,"payType":"3","posSn":"7360041887","posTusn":"7360041887","relationOrderId":"2012071408507709","settleAmount":8135.01,"settleCycle":"0","settleStatus":"1","topAgentNo":"62391038527","transStatus":"5"}';
////        $datas = '{"sign":"HxsBNLzgsgMdxucGDOVeeR92UPr1sC2fJROcSYLf5xmnpXzifIEbUPwuhQ+xK0rYwfXaHf2HsGSTpccZ6wmNoA==","agentNo":"62391038527","requestId":"26d8f4f12fdb47a0abecb7c1e920d5ad1628148780043","content":"YYehCHAbK7dhbmP7IvPLjUNnQAkAx4kMGCTyuh6J8keHTEXuOszrzy48e2HNEvA8TrJr5hei21keAoAal8nw+G/0nt72RLEqIToJ/ZmzLKgDNiBW8xOW0aOEJhBs+Bsc2XVCCF6iUz6fKhTqq4IZyeefF85emGRXRBVOwliaz2BUeWGzpCnMEbUUJrcIvRxkJrgeAH43UNMzPTgM7w2gc/XJkYu1yVyXLwa+yzjIYdlzaWy5s1c8E9S+GmWrfjxilsQAr43LFmIKYmoXjx3m9aVswR9wOfrClbGiaanUXeBSu2nLB436z0oiwqORgnqyuuJIg2htoRnY5fK/roBokIaJ0FLQiQRo8k9ca7KGqDJnQrkM/sQH5mDNhODi8jBpYJ48f62jolXc/PzTkmnGuLCanD97ZOY0puKjN7Ai6TUKOKluVqWykCfnFPH4k8H6FIuqIqBfNCKX8jIfDSZdJ4paQXe3xQGdHESgQy+saRe4uboNJrojzoyda8uRLKNrWxvfv00kdpuzNokESaXEPUWEztnyR4Fz+0rlcdGhMj8J7yfbxrzU+BvntfKYtQWs5kynxveKQ7bI7t7ZIt0kEzCoAXITagsR5JXjr5nkI5eB3XuUXspI8ftG/Oxs1DhiDl0bThRwrtht5JU4o0E6lZGS4te/64A1ZPx57YwvWm5SEKhkQbnG2/v0vuhcHub5/xAeej7nC3I7YwRxFR8p/rshjvVpBwcMsjrrGMKvkJ+ga2fEPcp34kULjMegFniL"}';
        $datas = json_decode(@$datas, true);
//        $sigh_epay = $business->sign_epay($datas);
//        $result = $business->checkSign($datas['sign'], $sigh_epay);
//        if ($result) {
        $rsa = [];
        try {
            $rsa = base64_decode($datas['bizContent'], true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }
        $data = json_decode($rsa, true);
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->dataOpenPay($data);
            $res = $this->uploadflashdata($datas);
            $result = "SUCCESS";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "FALSE";
//                $result = "交易异常";
        }

//        } else {
//            $result = "验证签名失败";
//        }
        return $result;

    }



        /**
     * 杉德刘建聪
     * @return string
     */
    public function getSdPay()
    {
        $datas = file_get_contents('php://input');
        Log::record("getSdPay");
        Log::record($datas);
//        Log::record(base64_decode($datas));
//        $business = new GetDataBusiness();
//        //获取三方的数据
////        $data = $_POST['data'];
////        $data = '{"agentName":"管理中心","agentNo":"62391038527","amount":8180.00,"cardNo":"622602DJAMKF0385","cardType":"2","createTime":"2020-12-07 14:08:50","customerName":"宋玉杰","customerNo":"87291966645","flowId":"20120714085126718249","orderHandFee":44.99,"payType":"3","posSn":"7360041887","posTusn":"7360041887","relationOrderId":"2012071408507709","settleAmount":8135.01,"settleCycle":"0","settleStatus":"1","topAgentNo":"62391038527","transStatus":"5"}';
////        $datas = '{"sign":"HxsBNLzgsgMdxucGDOVeeR92UPr1sC2fJROcSYLf5xmnpXzifIEbUPwuhQ+xK0rYwfXaHf2HsGSTpccZ6wmNoA==","agentNo":"62391038527","requestId":"26d8f4f12fdb47a0abecb7c1e920d5ad1628148780043","content":"YYehCHAbK7dhbmP7IvPLjUNnQAkAx4kMGCTyuh6J8keHTEXuOszrzy48e2HNEvA8TrJr5hei21keAoAal8nw+G/0nt72RLEqIToJ/ZmzLKgDNiBW8xOW0aOEJhBs+Bsc2XVCCF6iUz6fKhTqq4IZyeefF85emGRXRBVOwliaz2BUeWGzpCnMEbUUJrcIvRxkJrgeAH43UNMzPTgM7w2gc/XJkYu1yVyXLwa+yzjIYdlzaWy5s1c8E9S+GmWrfjxilsQAr43LFmIKYmoXjx3m9aVswR9wOfrClbGiaanUXeBSu2nLB436z0oiwqORgnqyuuJIg2htoRnY5fK/roBokIaJ0FLQiQRo8k9ca7KGqDJnQrkM/sQH5mDNhODi8jBpYJ48f62jolXc/PzTkmnGuLCanD97ZOY0puKjN7Ai6TUKOKluVqWykCfnFPH4k8H6FIuqIqBfNCKX8jIfDSZdJ4paQXe3xQGdHESgQy+saRe4uboNJrojzoyda8uRLKNrWxvfv00kdpuzNokESaXEPUWEztnyR4Fz+0rlcdGhMj8J7yfbxrzU+BvntfKYtQWs5kynxveKQ7bI7t7ZIt0kEzCoAXITagsR5JXjr5nkI5eB3XuUXspI8ftG/Oxs1DhiDl0bThRwrtht5JU4o0E6lZGS4te/64A1ZPx57YwvWm5SEKhkQbnG2/v0vuhcHub5/xAeej7nC3I7YwRxFR8p/rshjvVpBwcMsjrrGMKvkJ+ga2fEPcp34kULjMegFniL"}';
        $datas = json_decode(@$datas, true);
//        $sigh_epay = $business->sign_epay($datas);
//        $result = $business->checkSign($datas['sign'], $sigh_epay);
//        if ($result) {
        $rsa = [];
        try {
            $rsa = base64_decode($datas['bizContent'], true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }
        $data = json_decode($rsa, true);
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->dataOpenPay($data);
            $res = $this->uploadflashdata($datas);
            $result = "SUCCESS";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "FALSE";
//                $result = "交易异常";
        }

//        } else {
//            $result = "验证签名失败";
//        }
        return $result;

    }


        /**
     * 衫德刘建聪
     * @return string
     */
    public function getSdSim()
    {
        $datas = file_get_contents('php://input');
        Log::record("getSdSim");
        Log::record($datas);
        $datas = json_decode(@$datas, true);
        $rsa = [];
        try {
            $rsa = base64_decode($datas['bizContent'], true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }
        $data = json_decode($rsa, true);
        if ($data['serviceOrderType'] == 2) {
            //操作流量卡分成
            try {
                $apply = array(
                    "posSn" => $data['terminalSn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => date('Y-m-d H:i:s', strtotime($data['transTime'])),
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date("Y-m-d H:i:s", time()),
                    "order_id" => $this->make_businessnumber(6)
                );
                $finance = new FinanceBusiness();
                $finance->operating_split($apply);
                $result = "SUCCESS";
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "FALSE";
//                $result = "交易异常";
            }
        } else {
            $result = "FALSE";
        }
//        } else {
//            $result = "验证签名失败";
//        }
        return $result;

    }


    /**
     * 海科刘建聪
     * @return string
     */
    public function getDataWithhold()
    {
        $datas = file_get_contents('php://input');
        Log::record("getDataWithhold");
        Log::record($datas);
        $datas = json_decode(@$datas, true);
        $rsa = [];
        try {
            $rsa = base64_decode($datas['bizContent'], true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }
        $data = json_decode($rsa, true);
        if ($data['serviceOrderType'] == 2) {
            //操作流量卡分成
            try {
                $apply = array(
                    "posSn" => $data['terminalSn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => date('Y-m-d H:i:s', strtotime($data['transTime'])),
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date("Y-m-d H:i:s", time()),
                    "order_id" => $this->make_businessnumber(6)
                );
                $finance = new FinanceBusiness();
                $finance->operating_split($apply);
                $result = "SUCCESS";
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "FALSE";
//                $result = "交易异常";
            }
        } else {
            $result = "FALSE";
        }
//        } else {
//            $result = "验证签名失败";
//        }
        return $result;

    }


    /**
     * 合利宝（多智）
     * @return string
     */
    public function getOpenShopTreasure()
    {
        $datas = file_get_contents('php://input');
        Log::record("getOpenShopTreasure");
        Log::record($datas);
        $business = new GetDataBusiness();
        $rsa = [];
        try {
            $rsa = $business->rsaDecrypt($datas, 'open_shop_config', 128);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "OK";
            return $result;
        }

        $result = "OK";
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->TreasureData($rsa);
            $res = $this->uploadflashdata($datas);
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "OK";
            return $result;
        }


        return $result;

    }


    /**
     * 合利宝（刘建通）
     * @return \think\response\Json
     */
    public function getOpenShop()
    {
        $datas = file_get_contents('php://input');
        Log::record("getOpenShop");
        Log::record($datas);
        $business = new GetDataBusiness();
        $rsa = [];
        $datas = json_decode($datas, true);
        $key = Db::name('receive_key')->where('agent_id', $datas['agentNo'])->field('decryption_key')->find();
        try {
            $rsa = $business->des3DecryptOpen($datas['data'], $key['decryption_key']);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "success";
        }
        $data = json_decode($rsa, true);
        if ($data['orderStatus'] == 'SUCCESS') {
            //这里处理用户逻辑
            try {
                $lib = new GetDataLib();
                $datas = $lib->OpenShop($data);
                $res = $this->uploadflashdata($datas);
                $result = "success";
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "success";
            }
        } else {
            $result = "success";
        }
        return $result;

    }


    /**
     * 合利宝（刘建通）
     * @return \think\response\Json
     */
    public function getOpenShopBind()
    {
        $datas = file_get_contents('php://input');
        Log::record("getOpenShopBind");
        Log::record($datas);
        $business = new GetDataBusiness();
        $rsa = [];
        $datas = json_decode($datas, true);
        $key = Db::name('receive_key')->where('agent_id', $datas['agentNo'])->field('decryption_key')->find();
        try {
            $rsa = $business->des3DecryptOpen($datas['data'], $key['decryption_key']);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "success";
        }
        $data = json_decode($rsa, true);

        //这里处理用户逻辑
        try {
            $brush['customer_no'] = $data['userId'];
            $pos = Db::name('pos')->where('pos_sn', $data['tusn'])->find();
            Db::name('pos')->where('id', $pos['id'])->update($brush);
            if ($pos['traffic_code'] == 'Y01' || $pos['traffic_code'] == 'Y02' || $pos['traffic_code'] == 'Y03' || $pos['traffic_code'] == 'Y04') {
                $array_traffic = array(
                    "Y01" => ['day' => 10, 'money' => 36],
                    "Y02" => ['day' => 10, 'money' => 48],
                    "Y03" => ['day' => 10, 'money' => 60],
                    "Y04" => ['day' => 1, 'money' => 60],
                );
                //扣费时间为当前时间 加设定时间
                $data['traffic_code'] = $array_traffic[$pos['traffic_code']]['money'];
                $data['merchantId'] = $pos['customer_no'];
                $data['date'] = date('Y-m-d H:i:s', strtotime('+' . $array_traffic[$pos['traffic_code']]['day'] . ' day'));
                $result = $this->applyOpenShopPay($data);
                $insert['rrn'] = $result['orderNum'];
                if ($result['retCode'] == "0000") {
                    $insert['withholding_cash'] = $data['traffic_code'];
                    $insert['receive_type'] = 40;
                    $insert['type'] = 1;
                    $insert['error_msg'] = "申请成功";
                    $insert['state_id'] = 1;
                    Db::name('pos')->where(['id' => $pos['id']])->update(['traffic_code' => $data['traffic_code']]);
                    Db::name('traffic_withholding_water')->insert($insert);
                }
            } else {
                $traffic = Db::name('traffic_withholding_water')->where(['pos_sn' => $pos['pos_sn'], 'type' => 1])->where('withholding_cash', '>', 0)->field('withholding_cash,add_time')->order('id desc')->find();
                if ($traffic) {
                    if (time() - strtotime($traffic['add_time']) > 3600 * 24 * 270) {
                        $data['traffic_code'] = $traffic['withholding_cash'];
                        $data['merchantId'] = $pos['customer_no'];
                        $data['date'] = date('Y-m-d H:i:s', strtotime('+1 hour'));
                        $result = $this->applyOpenShopPay($data);
                        $insert['rrn'] = $result['orderNum'];
                        if ($result['retCode'] == "0000") {
                            $insert['withholding_cash'] = $data['traffic_code'];
                            $insert['receive_type'] = 40;
                            $insert['type'] = 1;
                            $insert['error_msg'] = "申请成功";
                            $insert['state_id'] = 1;
                            Db::name('pos')->where(['id' => $pos['id']])->update(['traffic_code' => $data['traffic_code'], 'update_time' => time()]);
                            Db::name('traffic_withholding_water')->insert($insert);
                        }
                    }
                }

            }
            $result = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "success";
        }
        return $result;

    }


    /**
     * 合利宝（刘建通）
     * @return \think\response\Json
     */
    public function getLeYouFuData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getLeYouFuData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $rsa = [];
        $datas = json_decode($datas, true);

        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->LeYouFu($datas);
            $res = $this->uploadflashdata($datas);
            $result = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "success";
        }

        return $result;

    }

//    /**
//     * 合收银（刘建通）
//     * @return string
//     */
//    public function getCashRegister()
//    {
//        $datas = file_get_contents('php://input');
//        Log::record("getCashRegister");
//        Log::record($datas);
//        $business = new GetDataBusiness();
//        $rsa = [];
//        try {
//            $rsa = $business->rsaDecrypt($datas, 'open_shop_config', 128);
//        } catch (\Exception $e) {
//            //这里需要加控制，
//            $result = "OK";
//            return $result;
//        }
//
//        $result = "OK";
//        //这里处理用户逻辑
//        try {
//            $lib = new GetDataLib();
//            $datas = $lib->TreasureData($rsa);
//            $res = $this->uploadflashdata($datas);
//        } catch (\Exception $e) {
//            // 这里需要加控制，
//            $result = "OK";
//            return $result;
//        }
//
//
//        return $result;
//
//    }


    /**
     * 合利宝（扫码）
     * @return string
     */
    public function getOpenShopScan()
    {
        $datas = file_get_contents('php://input');
        Log::record("getOpenShopScan");
        Log::record($datas);
        $business = new GetDataBusiness();
        $rsa = [];
        $datas = json_decode($datas, true);
        $key = Db::name('receive_key')->where('agent_id', $datas['agentNo'])->field('decryption_key')->find();
        try {
            $rsa = $business->des3DecryptOpen($datas['data'], $key['decryption_key']);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "success";
        }

        $data = json_decode($rsa, true);
        //这里处理用户逻辑
//        try {
//            $lib = new GetDataLib();
//            $datas = $lib->OpenShopScan($rsa);
//            $res = $this->uploadflashdata($datas);
//        } catch (\Exception $e) {
//            // 这里需要加控制，
//            $result="success";
//        }

        if ($data['appPayStatus'] == 'SUCCESS') {
            //这里处理用户逻辑
            try {
                $lib = new GetDataLib();
                $datas = $lib->OpenShopScan($data);
                $res = $this->uploadflashdata($datas);
                $result = "success";
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "success";
            }
        } else {
            $result = "success";
        }

        return $result;

    }


    /**
     * 合利宝（扫码）
     * @return string
     */
    public function getCashRegister()
    {
        $datas = file_get_contents('php://input');
        Log::record("getCashRegister");
        Log::record($datas);
        $business = new SM4();
        $datas = json_decode($datas, true);
        $key = hex2bin("6752704f544a644d6f6b326e4731475a");
        try {
            $rsa = $business->decrypt($key, hex2bin($datas['data']));
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "success";
        }
        $data = json_decode($rsa, true);
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->OpenCombinedCash($data);
            $res = $this->uploadflashdata($datas);
            $result = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "success";
        }

        return $result;

    }

    /**
     * 展页云
     * @return string
     */
    public function getSpreadCloud()
    {
        $datas = file_get_contents('php://input');
        Log::record("getSpreadCloud");
        Log::record($datas);
        $business = new SM4();
        $datas = json_decode($datas, true);
        $key = hex2bin("544c676648355757524c45756c737847");
        try {
            $rsa = $business->decrypt($key, hex2bin($datas['data']));
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "success";
        }
        $data = json_decode($rsa, true);
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->OpenCombinedCash($data);
            $res = $this->uploadflashdata($datas);
            $result = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "success";
        }

        return $result;

    }


    /**
     * 鑫鑫收银台
     * @return void
     */
    public function getXinCheckstand()
    {
        $datas = file_get_contents('php://input');
        Log::record("getXinCheckstand");
        Log::record($datas);
        $data = json_decode($datas, true);
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            if ($data['state'] == 2) {
                $datas = $lib->XinCheckstand($data);
                $res = $this->uploadflashdata($datas);
            }
            $result['code'] = "200";
            $result['message'] = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result['code'] = "200";
            $result['message'] = "success";
        }
        return json($result);
    }


    /**
     * 交易通知（胜钱乐）
     * @return string
     */
    public function getChanlac()
    {
        $datas = file_get_contents('php://input');
        Log::record("getChanlac");
        Log::record($datas);
        $data = json_decode($datas, true);
        if (array_key_exists('businessType', $data)) {
            if ($data['businessType'] == 6) {
                $res = json_decode($data['dataJson'], true);
                //操作流量卡分成
                $apply = array(
                    "posSn" => $res['sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $res['merchantId'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date("Y-m-d H:i:s", time()),
                    "order_id" => $this->make_businessnumber(6)
                );
                $finance = new FinanceBusiness();
                $finance->operating_split($apply);
            }
        }
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->Chanlac($data);
            $res = $this->uploadflashdata($datas);
            $result = "SUCCESS";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "SUCCESS";
        }

        return $result;

    }


    /**
     * 交易通知（胜付通）
     * @return string
     */
    public function getShengFuTong()
    {
        $data = $_POST;
//        $datas = file_get_contents('php://input');
//        Log::record($datas);
        Log::record("getShengFuTong");
        Log::record($data);
        if (array_key_exists('businessType', $data)) {
            $res = json_decode($data['dataJson'], true);
            if ($data['businessType'] == 6) {
                //操作流量卡分成
                $apply = array(
                    "posSn" => $res['sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $res['merchantId'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date("Y-m-d H:i:s", time()),
                    "order_id" => $this->make_businessnumber(6)
                );
                $finance = new FinanceBusiness();
                $finance->operating_split($apply);
            } elseif ($data['businessType'] == 4) {
                $data_sheet = Db::name("deal_flow_sft")->where('order_id', $res['orderId'])->find();
                $data_sheet['fee'] = $res['fee'];
                $data_sheet['order_id'] = "sft" . $data_sheet['order_id'] . $res['txnTime'];
                //这里处理用户逻辑
                try {
                    $lib = new GetDataLib();
                    $datas = $lib->ShengFuTong($data_sheet);
                    $res = $this->uploadflashdata($datas);
                    $result = "SUCCESS";
                } catch (\Exception $e) {
                    // 这里需要加控制，
                    $result = "SUCCESS";
                }
            } else {
                $result = "SUCCESS";
            }
        } else {
            //将数据保存到数据表中
            //Epay 数据转为乐刷数据
            $brush['order_id'] = $data['orderId'];
            $brush['merchantid'] = $data['merchantId'];
            $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['txnTime']));
            $brush['amount'] = $data['amt'] / 100;
//            $brush['service_charge_fee'] = $data['fee'];
            $pay_type = json_decode($data['extData'], true);
            $brush['fee_type'] = "B";
            if ($data['txnType'] == "SCP") {
                $brush['fee_type'] = "Q";
            }

            $brush['card_type'] = 1;
            if ($pay_type['cardType'] == 'DC') {
                $brush['card_type'] = 0;
            }
            $brush['pos_sn'] = $pay_type['sn'];
            $brush['merchant_name'] = $pay_type['merchantName'];
            $brush['category'] = 1;
            $brush['add_time'] = date('Y-m-d H:i:s');
            Db::name("deal_flow_sft")->insert($brush);
            $result = "SUCCESS";
        }
        return $result;

    }


    /**
     * 合利宝（AES）
     * @return string
     */
    public function getHelibaultData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getHelibaultData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $key = 'cnzx6d4qAvg13GsQ';
        $datas = explode('data=', $datas);
        $agent = explode('=', $datas[0]);
        $agent_id = str_replace('&', '', $agent[1]);
        //根据机构号查询该机构的密钥
        $agent_key = Db::name('receive_key')->where(['agent_id' => $agent_id, 'platform_id' => 16])->field('decryption_key')->find();
        $datas = explode('&', $datas[1]);

        $rsa = [];

        try {
            $rsa = $business->AESDecrypt(urldecode($datas[0]), $agent_key['decryption_key']);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }

        $data = json_decode($rsa, true);

        $result = "success";

        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->HelibaultData($data);

            $res = $this->uploadflashdata($datas);
        } catch (\Exception $e) {
            // 这里需要加控制，
//            $result = "交易异常";
            return $result;
        }


        return $result;

    }


    /**
     * 电银付
     * @return string
     */
    public function getElectronicBankPayment()
    {
        $datas = file_get_contents('php://input');
        Log::record("getElectronicBankPayment");
        Log::record($datas);
        $business = new GetDataBusiness();
        $data = json_decode($datas, true);

        $result = "success";
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $datas = $lib->electronicBankPayment($data);

            $res = $this->uploadflashdata($datas);
        } catch (\Exception $e) {
            // 这里需要加控制，
//            $result = "交易异常";
            return $result;
        }


        return $result;

    }


    /**
     * 拉卡拉（交易）
     * @return string
     */
    public function getLacaraData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getLacaraData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $datas = json_decode($datas, true);
        try {
            $data = $business->rsaDecrypt($datas['data'], 'lacara_config', 128);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }

        $result = "200";
        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $lib->LacaraData($data);
        } catch (\Exception $e) {
            // 这里需要加控制，
//            $result = "交易异常";
            $result = "200";
        }
        return $result;

    }


    /**
     * 拉卡拉银（交易）
     * @return string
     */
    public function getLacaraSilverData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getLacaraSilverData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $datas = json_decode($datas, true);
        $data = json_decode($datas['data'], true);
        $result = "RECV_NOTICE_ID_" . $data['noticeId'];

//        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $res_data = $lib->LacaraSilverData(json_decode($data['dataList'], true));

            $this->uploadflashdata($res_data);
        } catch (\Exception $e) {
            // 这里需要加控制，
//            $result = "交易异常";
        }
        return $result;

    }


    /**
     * 青岛海通（安易付）
     * @return string
     */
    public function getAnYiFuData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getAnYiFuData");
        Log::record($datas);
        $business = new GetDataBusiness();
        try {
            $data = $business->decryptRsa($datas, $business->anyifu_private_key);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }
//        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $res_data = $lib->dataAnYiFuData(json_decode($data, true));
            $this->uploadflashdata($res_data);
            $result = "SUCCESS";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "SUCCESS";
        }
        return $result;

    }

    /**
     * 拉卡拉（获取手续费）
     */
    public function getLacaraCommissionData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getLacaraCommissionData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $datas = json_decode($datas, true);
        // try {
            $data = $business->rsaDecrypt($datas['data'], 'lacara_config', 128);
        // } catch (\Exception $e) {
        //     // 设置HTTP状态码为403，并打印出来
        //     http_response_code(403);
        //     header("HTTP/1.1 " . http_response_code() . " " . $this->get_status_message(http_response_code())); // 使用辅助函数获取状态消息（可选）
        // }

        //根据订单号获取基础信息
        $deal = Db::name('lacara_deal')->where(['rrn' => $data['orderNo']])->find();
        // if ($deal) {
            $deal['service_charge_fee'] = $data['fee'];
            $deal_data[0] = $deal;
            //这里处理用户逻辑
            // try {
                $res = $this->uploadflashdata($deal_data);
            // } catch (\Exception $e) {
            //     http_response_code(403);
            //     header("HTTP/1.1 " . http_response_code(403) . " " . $this->get_status_message(http_response_code())); // 使用辅助函数获取状态消息（可选）
            // }
        // } else {
        //     http_response_code(403);
        //     header("HTTP/1.1 " . http_response_code(403) . " " . $this->get_status_message(http_response_code())); // 使用辅助函数获取状态消息（可选）
        // }
    }


    public function get_status_message($code) {
        $status = [
            100 => 'Continue',
            101 => 'Switching Protocols',
            // ... 其他状态码 ...
            403 => 'Forbidden',
            // ... 更多状态码 ...
        ];
        return ($status[$code]) ? $status[$code] : $status[500]; // 默认返回500 Internal Server Error 如果找不到对应的状态码
    }


    /**
     * 拉卡拉（D0手续费）
     * @return string
     */
    public function getLacaraCommissionZeroData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getLacaraCommissionZeroData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $datas = json_decode($datas, true);
        try {
            $data = $business->rsaDecrypt($datas['data'], 'lacara_config', 128);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }

        //根据订单号获取基础信息
        $deal = Db::name('lacara_deal')->where(['rrn' => $data['oldSeqNo']])->find();
        $result = "200";
        if ($deal) {
            $deal['service_charge_fee'] = $deal['amount'] - $data['tranAmt'];
            if($deal['service_charge_fee'] / $deal['amount'] >= 0.0067 ){
                $deal['service_charge_fee'] = $deal['amount'] * 0.0055; 
            }
            $deal_data[0] = $deal;
            //这里处理用户逻辑
            try {
                $res = $this->uploadflashdata($deal_data);
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "200";
            }
        } else {
            $result = "暂未接收到交易信息推送~~~";
        }
        return $result;

    }


    /**
     * 拉卡拉（梦想）
     * @return string
     */
    public function getLacaraDreamData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getLacaraDreamData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $datas = json_decode($datas, true);
        $result['rspCode'] = "00";
        $result['rspMsg'] = "推送成功";
        if ($datas['data']['busType'] == 'Tran') {
            //这里处理用户逻辑
            try {
                $lib = new GetDataLib();
                $datas = $lib->LacaraDream($datas['data']);
                $res = $this->uploadflashdata($datas);
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result['rspCode'] = "00";
                $result['rspMsg'] = "推送成功";
            }
        }

        return json($result);

    }


    /**
     * 拉卡拉（绑定）
     * @return string
     */
    public function lacaraBinding()
    {
        $datas = file_get_contents('php://input');
        Log::record("LacaraBinding");
        Log::record($datas);
        $business = new GetDataBusiness();
        $datas = json_decode($datas, true);
        try {
            $data = $business->rsaDecrypt($datas['data'], 'lacara_config', 128);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }
        $result = "200";
        //这里处理用户逻辑
        try {
            //1.SN表记录商户名和商户编号
            Db::name('pos')->where(['pos_sn' => $data['posSn']])->update(['customer_no' => $data['externalCustomerNo'], 'merchants_name' => $data['customerName'], 'update_time' => time()]);
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "200";
        }


        return $result;

    }


    /**
     * 拉卡拉（流量卡）
     * @return string
     */
    public function lacaraFlowCard()
    {
        $datas = file_get_contents('php://input');
        Log::record("LacaraFlowCard");
        Log::record($datas);
        $business = new GetDataBusiness();
        $finance = new FinanceBusiness();
        $datas = json_decode($datas, true);

        try {
            $data = $business->rsaDecrypt($datas['data'], 'lacara_config', 128);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "解密失败";
            return $result;
        }

        $result = "200";
        //这里处理用户逻辑
        try {
            //操作流量卡分成
            $apply = array(
                "posSn" => $data['posSn'],
                "guaranteeCash" => $data['amount'],
                "actTime" => date("Y-m-d H:i:s", time()),
                "customerNo" => $data['externalCustomerNo'],
                "brandNo" => "8362899668",
                "brandNoRelation" => "8360822033,8362899668",
                "tran_time" => $data['time'],
                "order_id" => $this->make_businessnumber(6)
            );
            $finance->operating_split($apply);
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "200";
        }

        return $result;

    }


    /**
     * 5、生成银行流水号
     *
     * @param [int] $num
     *            [位数]
     * @return [int] [生成的流水号]
     */
    public function make_businessnumber($num)
    {
        $max = pow(10, $num) - 1;
        $min = pow(10, $num - 1);

        return 'happy' . date('YmdHis', time()) . rand($min, $max);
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
        Log::record('getGenTongData');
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
            $result['code'] = "0000";
            $result['msg'] = true;
        }
        return json_encode($result);
    }


    /**
     *杉德接收数据
     * @return bool|\think\response\Json
     */
    public function getChineseFirData()
    {
        Log::record('getChineseFirData');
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
        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->ChineseFirData($datas);
            $res = $this->uploadflashdata($datas);
            $result['code'] = "0000";
            $result['msg'] = true;
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0000";
            $result['msg'] = true;
        }
        return json_encode($result);
    }


    /**
     *用户联动数据通知（优POS）
     * @return bool|\think\response\Json
     */
    public function getLinkageData()
    {
        Log::record('getLinkageData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        // $data['data'] = "bzbVhU2URH8Kv4lxvmOuFeWZMjF3rP3kPSIIHHCRUPZmmxDcsVutkee/+3hDpAwvfkUkaEVCTtInOz+FBK9wW68bLnbVRD5zZNLBMCVqdgDjyulw2PZNLLqEfbvcyrRV2fUpMZDKFvItQiGhLwVC8c9pqAh7C/FLW4wqnN/bz92FPo7e1CbfjBs3vqzjttC3FhQNWSVe7tG5wP942LEzdNZjfzYCsn07FVUWEeuZf/WpdS01ZhdoqSAlWZGN8ngGK631C8nKIDH5lLHWyBgoUp5xQd6DMUc0F2M8cy84dxqHwCSqv7bN8WAqaqDnqXpK9FPvYoesQXgPr06rX56RAldBggcuwMW/sWXPwzL60eVMycGO5vGTO6a93YqOlDlHlbkHbj9ykuGkYAajNR3co2bVMMjy4iSK33nL2lU9/QiTZw6cXxdhVcD7zEFviwr/I/drfzBiNXCNNgOI92eAjQ+qwcTXY9Uyb6tj/uRxEDSffRWxQHOervaWfIpsW9jFg1HokgqzBF971OvWIwpUj9ps2TBtgS3fEXuOQXbfyeKLm5FCD4sCzmf5+uA8OCRO6f4ZvKkvX0JO95p98Qw6YCcZmOBbfwG6uzFGFopWUWDVEMXE+eb+1Gdbv+MvxHmgygdMUrDq0Y2KtN+IeeEoxh2kleTUPHSdYm6CmGAsRzQ=";
        Log::record($data);
        $key = "MIICdgIBADANBgkqhkiG9w0BAQEFAASCAmAwggJcAgEAAoGBAKd+J7Gyoq6buSQgBeYR5gKJLiZTzdSfrh2EXioB4m55nWjg2BqOD8YL1URatJAMNz9TXB7Lf0ldxniFGG0sL6UWANQKD/m5Sx6lztr/A9DVaUup9uSVOOMnP8pXBjYJFwySEz7nsubhCSfgFCgw6aSzrWWLDZWipI4wKaJ04uurAgMBAAECgYAudR2JemUJTYRC8ubv89L6rRYx51jWOxxOb6K2wCMQRYdVydfnNbRGWI3lEcu3kMvaMsMAf61kqjAcyb4GuhTUoI8NfCWFlxc+XiXjUJhfX9f3i0kJGIRChpdMA1S83ZcWIljGZPcktlsS2lKZWYT09eDEbQkL3KCN/E1gIqsbgQJBANkw7zJXemEuf3RJ6QYmiAd2hPPMpnIQLwOUgGjIm7g3L9usRLN/h+uMqz47kDUlg63Qpw5ZbtGv/NAnkJaPBIsCQQDFa9kUoR+ZgFY5X77fUoLoYJNY9LGm7aAEUquZ5ryBNTVxcHV2K/fEHUwVKkBUV/cSdM692+GPk45K+iYltflhAkEAnGU4WS/U2BX7gWmXeu5UFcuqgURkts4gjJtqvAl42HYk6DJsZjT3Uw7AYNfTR/HzmD4fjZ2oxyXLDrjuzPu/cQJAVwVq8sTzAN6pIzEpGZdtTLEFQjjZ9hLYbg9ixLwIa4vgutgvbp+C31dqqgmtwX/k0KXcW6QIkRkhp7sMBaNpAQJAYIaIWWRDHBtm05/6VaiEI1Tg1YLLU2g5Cp1ZerK356G/k+0e0eDfza5s0DBommwCXQplYJDkYPpF5qhXwZyVwg==";
        //验签操作
        $data = json_decode($data, true);
        $business = new GetDataBusiness();
        try {
            $datas = $business->encryptedByPrivateKeys($data['data'], $key);
            $datas = json_decode($datas, true);
            Log::record($datas);
            $results = $datas;
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['ret_code'] = "0001";
            $result['rpid'] = $data['rpid'];
            return json_encode($result);
        }
        try {
            if ($datas['status'] == 0) {
                //这里处理用户逻辑
                $lib = new GetDataLib();

                $datas = $lib->dataLinkage($datas);
                $this->uploadflashdata($datas);

            }

            $result['ret_code'] = "0000";
            $result['rpid'] = $data['rpid'];
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['ret_code'] = "0000";
            $result['rpid'] = $data['rpid'];
        }

        return json($result);
    }



    /**
     *用户摘星数据通知
     */
    public function getPickingStarsData()
    {
        Log::record('getPickingStarsData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        // $data['data'] = "bzbVhU2URH8Kv4lxvmOuFeWZMjF3rP3kPSIIHHCRUPZmmxDcsVutkee/+3hDpAwvfkUkaEVCTtInOz+FBK9wW68bLnbVRD5zZNLBMCVqdgDjyulw2PZNLLqEfbvcyrRV2fUpMZDKFvItQiGhLwVC8c9pqAh7C/FLW4wqnN/bz92FPo7e1CbfjBs3vqzjttC3FhQNWSVe7tG5wP942LEzdNZjfzYCsn07FVUWEeuZf/WpdS01ZhdoqSAlWZGN8ngGK631C8nKIDH5lLHWyBgoUp5xQd6DMUc0F2M8cy84dxqHwCSqv7bN8WAqaqDnqXpK9FPvYoesQXgPr06rX56RAldBggcuwMW/sWXPwzL60eVMycGO5vGTO6a93YqOlDlHlbkHbj9ykuGkYAajNR3co2bVMMjy4iSK33nL2lU9/QiTZw6cXxdhVcD7zEFviwr/I/drfzBiNXCNNgOI92eAjQ+qwcTXY9Uyb6tj/uRxEDSffRWxQHOervaWfIpsW9jFg1HokgqzBF971OvWIwpUj9ps2TBtgS3fEXuOQXbfyeKLm5FCD4sCzmf5+uA8OCRO6f4ZvKkvX0JO95p98Qw6YCcZmOBbfwG6uzFGFopWUWDVEMXE+eb+1Gdbv+MvxHmgygdMUrDq0Y2KtN+IeeEoxh2kleTUPHSdYm6CmGAsRzQ=";
        Log::record($data);
        $key = "MIIBVAIBADANBgkqhkiG9w0BAQEFAASCAT4wggE6AgEAAkEAg7GgTzHLH/NUuPLI7M8wbui1yJwYjlk4fWwaxcXLJVyI4GSTHJMwgdmpw6CwReA4cytYv+WVoTUMaSCjRtybxQIDAQABAkBcPXqqXZcHbvjlfe/rpgcnd8lzlJnCgo2Fk8WAxtRN+uiwQ8LRNzmssLCswbvhRo0VG13CoZGHKTOcmhMfrEMVAiEA1+PXt7WU9+0dfUY6M62tBBIV3itA4Gvw6yI9EguxF3cCIQCcKT9H5DIqZMVhHJk0rHyVoHxuOkcdNvJBci3e9AttowIhAIQNqsqFOFy6XhpdlYY8yqK9yUB/JozfmZrJ858RJb6bAiA14m25it5cjoUlK08aQ+KBZu1Iw8dCJ3GUb6ewZRmEbQIgETS8K525/H2Ixr0UDrt4MelH+VQoIGNb5bojm94MuYg=";
        //验签操作
        $data = json_decode($data, true);
        $business = new GetDataBusiness();

        try {
            $datas = $business->encryptedByPrivateKeysBy64($data['content'], $key);
            $datas = json_decode($datas, true);
            Log::record($datas);
            $results = $datas;
        } catch (\Exception $e) {
            //这里需要加控制，
            return "01";
        }
        try {
            if ($datas['transStatus'] == "SUCCESS") {
                //这里处理用户逻辑
                $lib = new GetDataLib();
                $datas = $lib->dataPickingStars($datas);
                $this->uploadflashdata($datas);
            }
            return "00";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            return "02";
        }
    }


    /**
     *嘉联数据通知
     * @return bool|\think\response\Json
     */
    public function getJiaLianData()
    {
//        $data = array (
//            'merch_no' => 'N00000M046M1887',
//            'amount' => '105000',
//            'agent_id' => '50705062',
//            'area_code' => '0',
//            'sign' => 'GzrPpOuqxJf0LfmjPqKI3silLk9ADXBLDNkUjzDtq6fPaVHEVt7bJ8cmQQ9U5+v7xOXjqpqb9Ry4gV2+MleIgwSCotkdIiE17slwf2GQFv51VrAB7FU1xU3DtX42CCKly7f6f+8Wb4OcImQbR+WRI61YErzSk9TkEJFygPoMTbzFEKpuzCSn+lTXhkjjQVrPQ/I5/279agkgdRfhsA9o7TXsA1t2M7nepa842f1DDbp1Wv2veMe+prjLIkxXKq9uZA/z3WuetMLtLXSoQJD+RcW2c63CdNwjmk5GUajkoHF6RzYX6CCMVm/J3NGE4qpHehAUhg6S4t8F7AMYJVO4RQ==',
//            'busi_sub_type' => '0104',
//            'trans_id' => '411064403501366699622430',
//            'trans_time' => '20220607142236',
//            'ret_msg' => '成功',
//            'refer_no' => '071422482337',
//            'term_no' => 'NO38VTOB',
//            'fee_amount' => '630',
//            'card_no' => '6221*********122',
//            'busi_type' => '2101',
//            'pos_sn' => 'TP20G0048185',
//            'pay_type' => '02',
//            'order_id' => '411064403501366699622430',
//            'ret_code' => '00',
//        );
//        $data = json_encode($data,true);
//        var_dump($data);
//        die;
        $data = file_get_contents('php://input');
        Log::record('getJiaLianData');
        Log::record($data);
        $wait_data = json_decode($data, true);
        $business = new GetDataBusiness();
        try {
            if (!isset($wait_data['order_id']) || !isset($wait_data['pay_type']) || !isset($wait_data['ret_code']) || !isset($wait_data['amount']) || !isset($wait_data['trans_time']) || !isset($wait_data['pos_sn']) || !isset($wait_data['merch_no'])) {
                // 这里需要加控制，
                $result['ret_code'] = "02";
                $result['ret_msg'] = "缺少必传参数~~~";
                return json_encode($result);
            }
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataJiaLian($wait_data);
            $this->uploadflashdata($datas);
            $result['ret_code'] = "00";
            $result['ret_msg'] = "成功";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['ret_code'] = "00";
            $result['ret_msg'] = "成功";
        }
        return json_encode($result);
    }



    /**
     * 随行付
     * @return string
     */
    public function getAccompanyingData()
    {
        $datas = file_get_contents('php://input');
        Log::record("getAccompanyingData");
        Log::record($datas);
        $business = new GetDataBusiness();
        $data = json_decode($datas,true);
//        //这里处理用户逻辑
//        try {
            if ($data['infType'] == "03"){//交易逻辑
                $lib = new GetDataLib();
                $res_data = $lib->dataAccompanying($data);
                $this->uploadflashdata($res_data);
                $result = "SUCCESS";
            }elseif($data['infType'] == "04"){//流量卡逻辑
                $business = new FinanceBusiness();
                //操作流量卡分成
                $apply = array(
                    "posSn" => $data['snk'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $data['merchNo'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $data['tranId']
                );
                $business->operating_split($apply);
                $result = "SUCCESS";
            }
//        } catch (\Exception $e) {
//            // 这里需要加控制，
//            $result = "SUCCESS";
//        }
        return $result;

    }


    /**
     *嘉联流量卡
     * @return bool|\think\response\Json
     */
    public function getJiaLianSimData()
    {
        $data = file_get_contents('php://input');
        Log::record('getJiaLianSimData');
        Log::record($data);
        $wait_data = json_decode($data, true);
        $business = new FinanceBusiness();
        try {
            //操作流量卡分成
            $apply = array(
                "posSn" => $wait_data['possn'],
                "guaranteeCash" => 0,
                "actTime" => date("Y-m-d H:i:s", time()),
                "customerNo" => $wait_data['merchNo'],
                "brandNo" => "8362899668",
                "brandNoRelation" => "8360822033,8362899668",
                "tran_time" => date('Y-m-d H:i:s'),
                "order_id" => $wait_data['orderId']
            );
            $business->operating_split($apply);
            $result['ret_code'] = "00";
            $result['ret_msg'] = "成功";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['ret_code'] = "00";
            $result['ret_msg'] = "成功";
        }
        return json_encode($result);
    }


    /**
     *用户收付呗数据通知
     * @return bool|\think\response\Json
     */
    public function getReceiptsData()
    {
        Log::record('getReceiptsData');
//        $data = array (
//            'data' => '{"amount":"98000","belongTo":"1","cardType":"2","customerNo":"2331010254","directAgentId":"2563935","directAgentName":"龙岩卡融信息技术有限公司","merchantName":"商户_张权鸿","nfcMobilePayFlag":0,"orderCode":"2204191134170331","payType":"0","posCode":"962004182907104","smallTranFlag":"0","t0TranFlag":"0","topAgentId":"2563935","tradeDate":"2022-04-19 11:34:16","tradeRate":"58"}',
//            'sign' => 'MWVjMTRkODBiM2RiZDdmYWJkZDFkZTg5YWU0YzdhMDM4NDNlYThmMWNhNTk4OTA3NWU1YTE0OWY1MDRmOGNjMw==');
//        $data = json_encode($data);
//        print_r($data);
//        die;
        //获取三方的数据
//        $data = file_get_contents('php://input');
//        $data = json_decode($data, true);
        Log::record($_POST['data']);
        $wait_data = json_decode($_POST['data'], true);
        if (array_key_exists("tradeRate", $wait_data) && $wait_data['tradeRate'] > 0) {
            try {
                if (!isset($wait_data['smallTranFlag']) || !isset($wait_data['tradeDate']) || !isset($wait_data['payType']) || !isset($wait_data['amount']) || !isset($wait_data['tradeRate']) || !isset($wait_data['posCode']) || $wait_data['tradeRate'] == 0) {
                    // 这里需要加控制，
                    $result = "000004";
                    return $result;
                }
                //这里处理用户逻辑
                $lib = new GetDataLib();
                $datas = $lib->dataReceipts($wait_data);
                $this->uploadflashdata($datas);
                $result = "000000";
            } catch (\Exception $e) {
                //抓取到错误信息，直接返回
                // 这里需要加控制，
                $result = "000000";
            }
        } else {
            $result = "000000";
        }

        return $result;
    }


    /**
     *融和通数据通知
     * @return bool|\think\response\Json
     */
    public function getRongHeTongData()
    {
        Log::record('getRongHeTongData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $data = json_decode($data,true);
        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataRongHeTong($data);
            $this->uploadflashdata($datas);
            $result = "SUCCESS";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result = "SUCCESS";
        }

        return $result;
    }


    /**
     * 收付呗(流量卡代扣通知)
     * @return \think\response\Json
     */
    public function getTraffic()
    {
        //获取三方的数据
        Log::record('getTraffic');
        Log::record($_POST['data']);
        $data = json_decode($_POST['data'], true);

        $business = new FinanceBusiness();
        foreach ($data as $key => $value) {
            //这里处理用户逻辑
            try {
                //操作流量卡分成
                $apply = array(
                    "posSn" => $value['sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $value['merchantId'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $value['feeList'][0]['orderId']
                );
                $business->operating_split($apply);
                $result = "000000";
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "000000";
            }
        }
        return json($result);

    }

//

    /**
     *卡友数据通知
     * @return bool|\think\response\Json
     */
    public function getCardFriendData()
    {
        Log::record('getPayTreasureData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        //$data = '{"msg":"获取成功","code":200,"data":{"total":2599,"list":[{"id":"7a0a3565f43d4e9eacca16c91ffc4012","id2":"750798797268844544","srcOrderId":"656d9994354749dcaff21dddb4214d1f","tradeType":"2","orderFrom":"30","orgCode":"A00100350010000c","deviceVendor":null,"deviceType":"55","deviceCode":"T12001908532","parentAgentId":"b2e947626c744c4bb14a512cbb3a29a3","agentId":"ae222177a132413ab484725a50e528ff","agentAccount":"151****7231","agentName":"黄桂成","merchantId":"64a197d0e52a4692a32a8f3e3a9a0a5e","merchantCode":"972390015420264","merchantName":"黄桂成","merchantPhone":"151****7231","deviceSn":"T12001908532","tradeAmount":10.1,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:48:22","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:41:45","creator":"定时任务","createTime":"2022-09-03 19:26:22","modifier":"定时任务","modifyTime":"2022-09-03 19:41:45","recStatus":"N","paymentType":null,"rateType":"3","pan":null,"tradeFee":0.03,"settAmount":10.07,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null},{"id":"06fb97b8aec944c5a63776f84dceeea6","id2":"750798838154919936","srcOrderId":"d9810ce4479f4dd491d238ad0947294b","tradeType":"0","orderFrom":"30","orgCode":"A0010035000o","deviceVendor":null,"deviceType":"55","deviceCode":"T13700417943","parentAgentId":"6ecadd22cbbf455f8c8c29bd6572e1d6","agentId":"53f2a33001784fdd81b9eb7ecf5f197e","agentAccount":"159****8363","agentName":"陈睿","merchantId":"f329c5644651487b9d97ababe9219fc3","merchantCode":"972997415756702","merchantName":"厉国君","merchantPhone":"135****9939","deviceSn":"T13700417943","tradeAmount":986,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:52:25","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:46:04","creator":"定时任务","createTime":"2022-09-03 19:26:32","modifier":"定时任务","modifyTime":"2022-09-03 19:46:04","recStatus":"N","paymentType":null,"rateType":"3","pan":"622623****0050","tradeFee":2.96,"settAmount":983.04,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null}}';
        $data = json_decode($data, true);
//        //验签操作
        try {
            $lib = new GetDataLib();
            $datas = $lib->dataCardFriend($data);
            $this->uploadflashdata($datas);
            $result = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "false";
            return $result;
        }
        return $result;
    }

    /**
     *恒付通数据通知
     * @return bool|\think\response\Json
     */
    public function getConstant()
    {
        Log::record('getConstant');
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        $data = json_decode($data, true);
//
        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataConstant($data);
            $this->uploadflashdata($datas);
            $result['code'] = "success";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "success";
        }
        return json($result);
    }


    public function getTreasureData()
    {
        Log::record('getTreasureData');
//        $data = array (
//            'agentName' => '黑龙江禾略技术服务有限公司',
//            'agentNo' => 'Ag00188252',
//            'agentOrderId' => 'SK72886704232206081345460E1C37',
//            'brandType' => '华智融',
//            'd0IncreaseRate' => 0,
//            'debitTopRate' => 0,
//            'directAgentName' => '黑龙江禾略技术服务有限公司',
//            'directAgentNo' => 'Ag00188252',
//            'finishDate' => '2022-06-08 13:45:59',
//            'firstPay' => '0',
//            'manaRate1' => 0,
//            'manaRate2' => 0,
//            'memberFee' => 0.38,
//            'memberFeeRate' => 0.0038,
//            'memberNo' => 'SR_22031311164N0U',
//            'modelType' => 'NEW7220',
//            'orderAmount' => 100,
//            'orderStatus' => 'SUCCESS',
//            'phoneNoTemp' => '155*******2',
//            'posProductId' => 233,
//            'posProductName' => '4G出票坚果-TC299',
//            'posTradeType' => 'POS_FLASH',
//            'realName' => '多智',
//            'reasServeFee' => 0,
//            'sign' => 'e5e37e0820606905c499f4806d69e6c1',
//            'simFee' => 0,
//            'singleFee' => 0,
//            'snno' => 'FD241000060921330105',
//            'tusn' => '000006027288670423',
//        );
//        $data = json_encode($data);
//        var_dump($data);
//        die;
        $data = file_get_contents('php://input');
        Log::record($data);
        $wait_data = json_decode($data, true);
        Log::record($wait_data);
        $lib = new GetDataLib();
        try {
            if (!isset($wait_data['agentOrderId']) || !isset($wait_data['posTradeType']) || !isset($wait_data['memberFeeRate']) || !isset($wait_data['orderAmount']) || !isset($wait_data['finishDate']) || !isset($wait_data['memberNo']) || !isset($wait_data['realName']) || !isset($wait_data['orderStatus']) || !isset($wait_data['tusn'])) {
                // 这里需要加控制，
                $result['code'] = "0002";
                $result['msg'] = "false";
                return json_encode($result);
            }

            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataTreasure($wait_data);
            $this->uploadflashdata($datas);
            $result['ret_code'] = "0000";
            $result['ret_msg'] = "success";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['ret_code'] = "0000";
            $result['ret_msg'] = "success";
        }
        return json_encode($result);
    }


    /**
     * 接收云POS数据
     * @return bool|\think\response\Json
     */
    public function getCloudData()
    {
        Log::record('getCloudData');
        //获取三方的数据
//        $data = request()->post();
        $data = file_get_contents('php://input');
//        $data = urldecode($data);
        Log::record($data);
        $data = json_decode($data, true);
        $business = new GetDataBusiness();
        //根据商户号查询对应的密钥
        $paid = Db::name('paids')->where(['merchants' => $data['mch_no'], 'type' => 4])->field('key')->find();
        if (!$paid) {
            $result = "false";
            return $result;
        }
        $key = $paid['key'];
        try {
            $sign = $business->yunSign($data, $key);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "false";
            return $result;
        }
        //验签操作
        if ($sign == $data['sign']) {//验签成功

//            //这里处理用户逻辑
            try {
                $lib = new GetDataLib();
                $datas = $lib->dataConversion($data);

                $this->uploadflashdata($datas);
                $result = "success";
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "success";
//                $result = "false";
//                return $result;
            }

        } else {
            $result = "false";
        }
        return $result;
    }


    /**
     * 杉德付宝
     * @return bool|\think\response\Json
     */
    public function getChamboData()
    {
        Log::record('getChamboData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        //$data = '{"msg":"获取成功","code":200,"data":{"total":2599,"list":[{"id":"7a0a3565f43d4e9eacca16c91ffc4012","id2":"750798797268844544","srcOrderId":"656d9994354749dcaff21dddb4214d1f","tradeType":"2","orderFrom":"30","orgCode":"A00100350010000c","deviceVendor":null,"deviceType":"55","deviceCode":"T12001908532","parentAgentId":"b2e947626c744c4bb14a512cbb3a29a3","agentId":"ae222177a132413ab484725a50e528ff","agentAccount":"151****7231","agentName":"黄桂成","merchantId":"64a197d0e52a4692a32a8f3e3a9a0a5e","merchantCode":"972390015420264","merchantName":"黄桂成","merchantPhone":"151****7231","deviceSn":"T12001908532","tradeAmount":10.1,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:48:22","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:41:45","creator":"定时任务","createTime":"2022-09-03 19:26:22","modifier":"定时任务","modifyTime":"2022-09-03 19:41:45","recStatus":"N","paymentType":null,"rateType":"3","pan":null,"tradeFee":0.03,"settAmount":10.07,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null},{"id":"06fb97b8aec944c5a63776f84dceeea6","id2":"750798838154919936","srcOrderId":"d9810ce4479f4dd491d238ad0947294b","tradeType":"0","orderFrom":"30","orgCode":"A0010035000o","deviceVendor":null,"deviceType":"55","deviceCode":"T13700417943","parentAgentId":"6ecadd22cbbf455f8c8c29bd6572e1d6","agentId":"53f2a33001784fdd81b9eb7ecf5f197e","agentAccount":"159****8363","agentName":"陈睿","merchantId":"f329c5644651487b9d97ababe9219fc3","merchantCode":"972997415756702","merchantName":"厉国君","merchantPhone":"135****9939","deviceSn":"T13700417943","tradeAmount":986,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:52:25","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:46:04","creator":"定时任务","createTime":"2022-09-03 19:26:32","modifier":"定时任务","modifyTime":"2022-09-03 19:46:04","recStatus":"N","paymentType":null,"rateType":"3","pan":"622623****0050","tradeFee":2.96,"settAmount":983.04,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null}}';
        //$data = '{"data":[{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304929","posNum":"00003202K9624650006100","poundage":81,"sendDate":"20230202201438","transamt":21200},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304921","posNum":"00003202K9624650006100","poundage":66,"sendDate":"20230202201105","transamt":17400},{"crdTyp":"0","mercFeeType":"支付宝","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304220","posNum":"00003202K9624650006100","poundage":33,"sendDate":"20230202174631","transamt":8800},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304206","posNum":"00003202K9624650006100","poundage":38,"sendDate":"20230202174019","transamt":9900},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304199","posNum":"00003202K9624650006100","poundage":38,"sendDate":"20230202173936","transamt":9900},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202303800","posNum":"00003202K9624650006100","poundage":38,"sendDate":"20230202163614","transamt":10000}],"resultCode":"1","resultDesc":"成功"}';
        $data = json_decode($data, true);
        //验签操作
        $lib = new GetDataLib();
        $datas = $lib->dataChambo($data);
        $this->uploadflashdata($datas);
        $result = "SUCCESS";
        return $result;
    }

    /**
     * 恒付通（绑定）
     * @return \think\response\Json
     */
    public function SimFeeNotice()
    {
        $datas = file_get_contents('php://input');
        Log::record("SimFeeNotice");
        Log::record($datas);
        $datas = json_decode($datas, true);
        //这里处理用户逻辑
        try {
            //操作流量卡分成
            $apply = array(
                "posSn" => $datas['sn'],
                "guaranteeCash" => 0,
                "actTime" => date("Y-m-d H:i:s", time()),
                "customerNo" => $datas['merID'],
                "brandNo" => "8362899668",
                "brandNoRelation" => "8360822033,8362899668",
                "tran_time" => date('Y-m-d H:i:s'),
                "order_id" => $this->createOrderCode(),
            );
            $business = new FinanceBusiness();
            $business->operating_split($apply);
            $result['code'] = 1;
            $result['msg'] = "成功";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result['code'] = 0;
            $result['msg'] = "失败";
        }
        return json($result);

    }

    /**
     * 恒付通
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function PayInfo()
    {
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record('PayInfo');
        Log::record($data);
        $data = json_decode($data, true);
        $lib = new GetDataLib();
        if ($data['payType'] == 1) {
            try {
                $datas = $lib->dataPayInfo($data);
                $this->uploadflashdata($datas);
                $result['code'] = 1;
                $result['msg'] = "成功";
            } catch (\Exception $e) {
                $result['code'] = 0;
                $result['msg'] = "失败";
            }
        } else {
            $result['code'] = 1;
            $result['msg'] = "成功";
        }
        return json($result);
    }


    /**
     * 至尊宝
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function getSupremeTreasureData()
    {
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record('getSupremeTreasureData');
        Log::record($data);
        //$data = '{"msg":"获取成功","code":200,"data":{"total":2599,"list":[{"id":"7a0a3565f43d4e9eacca16c91ffc4012","id2":"750798797268844544","srcOrderId":"656d9994354749dcaff21dddb4214d1f","tradeType":"2","orderFrom":"30","orgCode":"A00100350010000c","deviceVendor":null,"deviceType":"55","deviceCode":"T12001908532","parentAgentId":"b2e947626c744c4bb14a512cbb3a29a3","agentId":"ae222177a132413ab484725a50e528ff","agentAccount":"151****7231","agentName":"黄桂成","merchantId":"64a197d0e52a4692a32a8f3e3a9a0a5e","merchantCode":"972390015420264","merchantName":"黄桂成","merchantPhone":"151****7231","deviceSn":"T12001908532","tradeAmount":10.1,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:48:22","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:41:45","creator":"定时任务","createTime":"2022-09-03 19:26:22","modifier":"定时任务","modifyTime":"2022-09-03 19:41:45","recStatus":"N","paymentType":null,"rateType":"3","pan":null,"tradeFee":0.03,"settAmount":10.07,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null},{"id":"06fb97b8aec944c5a63776f84dceeea6","id2":"750798838154919936","srcOrderId":"d9810ce4479f4dd491d238ad0947294b","tradeType":"0","orderFrom":"30","orgCode":"A0010035000o","deviceVendor":null,"deviceType":"55","deviceCode":"T13700417943","parentAgentId":"6ecadd22cbbf455f8c8c29bd6572e1d6","agentId":"53f2a33001784fdd81b9eb7ecf5f197e","agentAccount":"159****8363","agentName":"陈睿","merchantId":"f329c5644651487b9d97ababe9219fc3","merchantCode":"972997415756702","merchantName":"厉国君","merchantPhone":"135****9939","deviceSn":"T13700417943","tradeAmount":986,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:52:25","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:46:04","creator":"定时任务","createTime":"2022-09-03 19:26:32","modifier":"定时任务","modifyTime":"2022-09-03 19:46:04","recStatus":"N","paymentType":null,"rateType":"3","pan":"622623****0050","tradeFee":2.96,"settAmount":983.04,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null}}';
        //$data = '{"data":[{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304929","posNum":"00003202K9624650006100","poundage":81,"sendDate":"20230202201438","transamt":21200},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304921","posNum":"00003202K9624650006100","poundage":66,"sendDate":"20230202201105","transamt":17400},{"crdTyp":"0","mercFeeType":"支付宝","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304220","posNum":"00003202K9624650006100","poundage":33,"sendDate":"20230202174631","transamt":8800},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304206","posNum":"00003202K9624650006100","poundage":38,"sendDate":"20230202174019","transamt":9900},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202304199","posNum":"00003202K9624650006100","poundage":38,"sendDate":"20230202173936","transamt":9900},{"crdTyp":"1","mercFeeType":"双免","mercName":"山东省青岛市市南区个体苏乃香","mercNum":"666452000003992","mercSysNo":"230202303800","posNum":"00003202K9624650006100","poundage":38,"sendDate":"20230202163614","transamt":10000}],"resultCode":"1","resultDesc":"成功"}';
        $data = json_decode($data, true);
        $lib = new GetDataLib();
        try {
            $datas = $lib->dataSupremeTreasure($data);
            $this->uploadflashdata($datas);
            $result['code'] = 200;
            $result['msg'] = "成功";
            $result['data'] = "";
        } catch (\Exception $e) {
            $result['code'] = 200;
            $result['msg'] = "失败";
            $result['data'] = "";
        }
        return json($result);
    }


    /**
     *用户交易通知（金控）
     * @return bool|\think\response\Json
     */
    public function getAllTimeData()
    {
        Log::record('getAllTimeData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        $business = new GetDataBusiness();
        Log::record($data);
        //获取header信息
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        $data = json_decode($data, true);
        $xsign = isset($headers['X-Sign']) ? $headers['X-Sign'] : $headers['x-sign'];
        $client_id = isset($headers['X-Client-Id']) ? $headers['X-Client-Id'] : $headers['x-client-id'];
        //验签操作
        $checkSign = $business->verify($data['param'], $xsign);
        if ($checkSign) {
            try {
                $datas = $business->encryptedByPrivateKey($data['param']);
                $datas = json_decode($datas, true);
                Log::record($datas);
            } catch (\Exception $e) {
                //这里需要加控制，
                $result['code'] = "0001";
                $result['message'] = "false";
                return json_encode($result);
            }

            if (isset($datas['customerName'])) {
                //1.SN表记录商户名和商户编号
                Db::name('pos')->where(['pos_sn' => $datas['posSn']])->update(['customer_no' => $datas['customerNo'], 'merchants_name' => $datas['customerName'], 'update_time' => time()]);
                $result['code'] = "0000";
                $result['message'] = "OK";

            } else {
                $pos = Db::name('pos')->where(['pos_sn' => $datas['posSn']])->field('merchants_name')->find();
                $datas['customerNo'] = $pos['merchants_name'];
                try {
                    //这里处理用户逻辑
                    $lib = new GetDataLib();
                    $datas = $lib->dataAllTime($datas);
                    $this->uploadflashdata($datas);
                    $result['code'] = "000000";
                    $result['message'] = "OK";
                } catch (\Exception $e) {
                    //抓取到错误信息，直接返回
                    // 这里需要加控制，
                    $result['code'] = "000000";
                    $result['message'] = "OK";
                }
            }
        } else {
            $result['code'] = "000002";
            $result['message'] = "false";
        }
        $result['trace'] = $this->getNonceStr(16);

        $result['data'] = (object)[];
        $rs = $business->encrypt(json_encode($result['data']));
        $result['data'] = $rs;
        $sign = $business->getSignAllTime($rs);
        header('Content-Type:application/json; charset=utf-8');
        header('X-Sign:' . $sign);
        header('X-Security:RSA');
        header('X-client-ID:' . $client_id);
        return json($result);
    }

    /**
     *
     * 产生随机字符串，不长于32位
     * @param int $length
     * @return 产生的随机字符串
     */
    public static function getNonceStr($length = 32)
    {
        $chars = "abcdefghijklmnopqrstuvwxyz0123456789";
        $str = "";
        for ($i = 0; $i < $length; $i++) {
            $str .= substr($chars, mt_rand(0, strlen($chars) - 1), 1);
        }
        return $str;
    }

    /**
     *金小宝
     * @return bool|\think\response\Json
     */
    public function getKimboData()
    {
        Log::record('getKimboData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        $business = new GetDataBusiness();
        Log::record($data);
//        //获取header信息
//        foreach ($_SERVER as $name => $value) {
//            if (substr($name, 0, 5) == 'HTTP_') {
//                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
//            }
//        }
        $data = json_decode($data, true);
//        $xsign = isset($headers['X-Sign']) ? $headers['X-Sign'] : $headers['x-sign'];
//        //验签操作
//        $checkSign = $business->verify($data['param'], $xsign);
//        if ($checkSign) {
        try {
            $datas = $business->decryptJin($data['param']);
            $datas = json_decode($datas, true);

        } catch (\Exception $e) {
            //这里需要加控制，
            $result['code'] = 200;
            $result['msg'] = "成功";
        }

        if (isset($datas['merchantName'])) {
            //1.SN表记录商户名和商户编号
            Db::name('pos')->where(['pos_sn' => $datas['terminalSn']])->update(['customer_no' => $datas['merchantCode'], 'merchants_name' => $datas['merchantName'], 'update_time' => time()]);
            $result['code'] = 200;
            $result['msg'] = "成功";
        } else {
            $pos = Db::name('pos')->where(['pos_sn' => $datas['terminalSn']])->field('merchants_name')->find();
            if ($pos) {
                $datas['customerNo'] = $pos['merchants_name'];
            }
            try {
                //这里处理用户逻辑
                $lib = new GetDataLib();
                $datas = $lib->dataKimbo($datas);
                $this->uploadflashdata($datas);
                $result['code'] = 200;
                $result['msg'] = "成功";
            } catch (\Exception $e) {
                //抓取到错误信息，直接返回
                // 这里需要加控制，
                $result['code'] = 200;
                $result['msg'] = "成功";
            }
        }


//        } else {
//            $result['code'] = "0002";
//            $result['msg'] = "false";
//        }

        return json($result);
    }


    /**
     *易收呗数据通知
     * @return bool|\think\response\Json
     */
    public function getEasyData()
    {
        Log::record('getEasyData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $wait_data = json_decode($data, true);

        try {
            if (!isset($wait_data['cardType']) || !isset($wait_data['createTime']) || !isset($wait_data['orderNo']) || !isset($wait_data['orderType']) || !isset($wait_data['txnType']) || !isset($wait_data['amount']) || !isset($wait_data['txnRate']) || !isset($wait_data['TUSN']) || !isset($wait_data['selAmount'])) {
                // 这里需要加控制，
                $result = "0004";
                return $result;
            }
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataEasyAccept($wait_data);
            $this->uploadflashdata($datas);
            $result['code'] = "0000";
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0000";
//            $result['code'] = "0002";
        }
        return json($result);
    }


    /**
     *杉德衫付贝数据通知
     * @return bool|\think\response\Json
     */
    public function getPayTreasureData()
    {
        Log::record('getPayTreasureData');
        //获取三方的数据
        $data = file_get_contents('php://input');
        Log::record($data);
        //$data = '{"msg":"获取成功","code":200,"data":{"total":2599,"list":[{"id":"7a0a3565f43d4e9eacca16c91ffc4012","id2":"750798797268844544","srcOrderId":"656d9994354749dcaff21dddb4214d1f","tradeType":"2","orderFrom":"30","orgCode":"A00100350010000c","deviceVendor":null,"deviceType":"55","deviceCode":"T12001908532","parentAgentId":"b2e947626c744c4bb14a512cbb3a29a3","agentId":"ae222177a132413ab484725a50e528ff","agentAccount":"151****7231","agentName":"黄桂成","merchantId":"64a197d0e52a4692a32a8f3e3a9a0a5e","merchantCode":"972390015420264","merchantName":"黄桂成","merchantPhone":"151****7231","deviceSn":"T12001908532","tradeAmount":10.1,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:48:22","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:41:45","creator":"定时任务","createTime":"2022-09-03 19:26:22","modifier":"定时任务","modifyTime":"2022-09-03 19:41:45","recStatus":"N","paymentType":null,"rateType":"3","pan":null,"tradeFee":0.03,"settAmount":10.07,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null},{"id":"06fb97b8aec944c5a63776f84dceeea6","id2":"750798838154919936","srcOrderId":"d9810ce4479f4dd491d238ad0947294b","tradeType":"0","orderFrom":"30","orgCode":"A0010035000o","deviceVendor":null,"deviceType":"55","deviceCode":"T13700417943","parentAgentId":"6ecadd22cbbf455f8c8c29bd6572e1d6","agentId":"53f2a33001784fdd81b9eb7ecf5f197e","agentAccount":"159****8363","agentName":"陈睿","merchantId":"f329c5644651487b9d97ababe9219fc3","merchantCode":"972997415756702","merchantName":"厉国君","merchantPhone":"135****9939","deviceSn":"T13700417943","tradeAmount":986,"singleFee":0,"tradeRate":0.003,"tradeTime":"2022-09-03 18:52:25","tradeStatus":"1","tradeRemark":"00","orderStatus":"3","processStatus":"2","processRemark":"定时任务","processTime":"2022-09-03 19:46:04","creator":"定时任务","createTime":"2022-09-03 19:26:32","modifier":"定时任务","modifyTime":"2022-09-03 19:46:04","recStatus":"N","paymentType":null,"rateType":"3","pan":"622623****0050","tradeFee":2.96,"settAmount":983.04,"settStatus":"1","isNotice":"N","isProfit":null,"agentNum":null}}';
        $data = json_decode($data, true);
//        //验签操作
        try {
            $lib = new GetDataLib();
            $datas = $lib->dataPayTreasure($data);
            $this->uploadflashdata($datas);
            $result = "success";
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result = "false";
            return $result;
        }
        return $result;
    }

    /**
     * 接收直连483互通数据
     * @return bool|\think\response\Json
     */
    public function eachOtherDataConversion()
    {
        Log::record('eachOtherDataConversion');
        //获取三方的数据
//        $data = request()->post();
        $data = file_get_contents('php://input');
        Log::record($data);
//        $data = urldecode($data);
        $data = json_decode($data, true);
        //验签操作
//        if ($sign == $data['sign']) {//验签成功
        if (!isset($data['amnount']) || !isset($data['addi_amount']) || !isset($data['card_type']) || !isset($data['trans_type']) || !isset($data['enter_mode']) || !isset($data['pos_sn']) || !isset($data['merchant_no'])) {
            // 这里需要加控制，
            $result['ret_code'] = "01";
            $result['ret_msge'] = "缺少必要参数~~~";
            return json($result);
        }
//            //这里处理用户逻辑
        try {
//            if (isset($data['tran_sim'])) {
//                $lib = new GetDataLib();
//                $datas = $lib->eachOtherDataConversion($data);
//                $this->uploadflashdata($datas);
//                $result['ret_code'] = "0";
//                $result['ret_msge'] = "接收成功";
//            } else {
            $lib = new GetDataLib();
            $datas = $lib->eachOtherDataConversion($data);

            $this->uploadflashdata($datas);
            $result['ret_code'] = "0";
            $result['ret_msge'] = "接收成功";
//            }
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result['ret_code'] = "0";
            $result['ret_msge'] = "接收成功";
//            $result['ret_code'] = "01";
//            $result['ret_msge'] = "系统繁忙，请稍后再试~~~";
        }
        return json($result);
    }


    /**
     *联动优付数据通知
     * @return bool|\think\response\Json
     */
    public function getBestPayData()
    {
        Log::record('getBestPayData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $wait_data = json_decode($data, true);
        $business = new GetDataBusiness();
        $key = "4daec515fec8e6eca5ea66d8ff38b758";
        try {
            $datas = $business->decryptBestPay($wait_data['data'], $key);
            $datas = json_decode($datas, true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['code'] = "0001";
            $result['msg'] = "false";
            return json_encode($result);
        }


        try {
//            if (!isset($wait_data['orderNo']) || !isset($wait_data['createTime']) || !isset($wait_data['sn']) || !isset($wait_data['transTypeInt']) || !isset($wait_data['txnAmount']) || !isset($wait_data['txnRate'])) {
//                // 这里需要加控制，
//                $result['code'] = "0002";
//                $result['msg'] = "false";
//
//            } else {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataBestPay($datas);
            $this->uploadflashdata($datas);
            $result['code'] = "0000";
            $result['msg'] = "处理成功";
//            }
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0000";
            $result['msg'] = "处理成功";
//            $result['code'] = "0003";
//            $result['msg'] = "false";
        }
        header("Access-Control-Allow-Origin: *");
        return json($result);
    }

    private $qianbao_key = "0BAE4264B5B1FB23E0630A00D40AC9D5";

    /**
     *钱宝数据通知
     * @return bool|\think\response\Json
     */
    public function getQianBaoData()
    {
        Log::record('getQianBaoData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $wait_data = json_decode($data, true);
        $business = new GetDataBusiness();
        try {
            $datas = $business->decrypt_pkcs5($wait_data['data'], $this->qianbao_key);
            $datas = json_decode($datas, true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['statusCode'] = "200";
            return json_encode($result);
        }

        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataQianBao($datas);
            $this->uploadflashdata($datas);
            $result['statusCode'] = "200";
//            $result['msg'] = "处理成功";
//            }
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['statusCode'] = "200";
        }
        header("Access-Control-Allow-Origin: *");
        return json($result);
    }

    private $myPrivateKey = "MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCgzxu5k668gptWRUr5pBNcHoF1CDalcjJoetbECOYMPkyZ7y5YQWhm3AscF7WzYcrrMO4MVyn5lDtFcYCYE1C5aHawdUomCo9+NJcDp5Y+rSKnkt9tVwGD13M/wq1bVz6ywD1ZuTipUJT5qXq2O9qqH4I7S9jnJJOkAN29Rk+DjZ79pfCpZqA/qarRTV+D2K46yLgKK7qIBx3oPLKU47gW8rAQy4IURqWRB3mu80wpI7/DpgcnC2qVWumn8gEb0bNP3kF+w2pdlXxVIy2ebWHm1zFUAB1dvmypUgVYD34ihCuT6SuwfU40+MMQUbtnArw4pshYJ3fYF5nQgUv6x3XtAgMBAAECggEASjZqgCFkwcCwuYavDDipapj1e7I3rfDezJLsLHpC2KGjrmLQi5BcAyRHyEY0570Y7aOeKHnNeE3tcKXqB8TaO0a3h8YJWzcCc+cHTnt3/iLe3GEO1aISo+q5WFKauI2x9MJ9TbwKJzF2HyYU6KcEygBSlNTzG/EoZca0jpY1OetSHlCjQW9yDK/QlDx3oNsfSTlnypvaMmqg8jvYzRyoKTjD2UBv87j4b3j2ZHc1Z4Il73FNvX2W4EFS+A4sluadE7eN/0LHYi0mYCYZixAkZisyutHPSjZAaBnDzzqR4uvKj0HexBaOK3lB0JXAyF5RFA9/L7IPv5QEC5ohJmlsrQKBgQD1sy0yiW1+2frU9rA+2aiswV61zFwT2npqNsCwAG9WUrmGu7KxQ7dOHunmwc4st/eNDvwd2K4DCPB/3Ir4gld9S/FfWQaV3qGms9cy5LSEpAUQDOYchU5GntVCH4Qo3DpfvviYO9ol1UnpRbPmzIG6n9dGuRW3nfD9PXCkw4h/WwKBgQCnjORx5UbClHuS6PxRNneLRvHTSCp3GSxrIXwNVpgkED2wcB7ofwZdLBrMfwvD4PAXB/3omvaR2HCDmUSLgZ+ffCvGXpOhGgMkPjxzPvfm3YH1NoHVNC1Tr3qN3vs0HbjXsr2fCyDVBJrBGCB/cbBM6q4UPsdFQx3NtmJ8vOHqVwKBgBOtuyP+D9AGI2nlLC6Mfk7/2dcTvBg2+nEBW6N9FW3DiGp7JA/AjbDrFu7NfPbl8STSG21EioNhtul2v4ax4dH+QCHT3owoXagdZVIFMVQiUul7Lv7/ykortIbsQUiIgwBiKkT/HjTDhXzygTsuDAHnhXV7o3qmYsPVpOz9YDRbAoGARDMBOasNpl4x/pZ/Pb9h4Xs7K7kQL/I7NlAm4ncA7oz9zzeUHSa3PG2baum7rDt+/qDuJSQOgUcMZUSZtf9JLe2pE9GjXcvsw2/hwzc6SOqY32sUZegbGxkuVVkR/yCqAIJs1LP+5TY+l6Jud/GaxXQw72SuT+8FzpoSdJudiXkCgYEAwYK4wgDj2e3KNISm9TMRgbTVv4XUjwQxUsVApxlFq+dNME+DIT8ZIcIYuGx0ngwI+Zbj2lTAujhtiggvyFYR94yPjrN2W9sBhL9eEj37mQ1QDElSrhDXgqPD7kGoh3TMYNTq3YphTmcFw0kyVoxFq94DjTjv6D60o3j5fHc0RAg=";
    public $cipherAlgo = 'AES-128-CBC';    //AES加密算法
        /**
     *快钱刷数据通知
     * @return bool|\think\response\Json
     */
    public function getQuickMoneyData()
    {
        Log::record('getQuickMoneyData');
        $data = file_get_contents('php://input');
        Log::record($data);
        // $wait_data = json_decode($data, true);
        // foreach ($_SERVER as $name => $value) {
        //     if (substr($name, 0, 5) == 'HTTP_') {
        //         $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
        //     }
        // }
        $data = json_decode($data, true);
        $responseSecurityKey = Openssl::rsaDecrypt(
            $data['head']['securityKey'],
            Openssl::replenishKey($this->myPrivateKey,2)
        );
        if(!$responseSecurityKey){
            throw new \Exception('Response securityKey error');
        }

        $responseSecurityOffSet = Openssl::rsaDecrypt(
            $data['head']['securityOffSet'],
            Openssl::replenishKey($this->myPrivateKey,2)
        );
        if(!$responseSecurityOffSet){
            throw new \Exception('Response securityOffSet error');
        }

        try {
                    $datas = Openssl::aesDecryp(
            $data['body'],
            $this->cipherAlgo,
            $responseSecurityKey,
            $responseSecurityOffSet
        );
            $datas = json_decode($datas, true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result["success"] = false;
            $result["code"] = "202";
            $result["msg"] = "解密失败";
            return json($result);
        }
        if($datas['orderStatus'] == "SUCCESS"){
            try {
                //这里处理用户逻辑
                $lib = new GetDataLib();
                $datas = $lib->dataQuickMoney($datas);
                $this->uploadflashdata($datas);
                $result["success"] = true;
                $result["code"] = "200";
                $result["msg"] = "交易通知接收成功";
            } catch (\Exception $e) {
                //抓取到错误信息，直接返回
                // 这里需要加控制，
                $result["success"] = true;
                $result["code"] = "200";
                $result["msg"] = "交易通知接收成功";
            }
        }else{
            $result["success"] = true;
            $result["code"] = "200";
            $result["msg"] = "交易通知接收成功";
        }

        header("Access-Control-Allow-Origin: *");
        return json($result);
    }

    private $xiaofuPrivateKey = 'MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQDCDOENkVgCcq/TWZfnXJwdFMFdShiuToF1cLEGihu0Yf/F8GS7V3vJkY/r68b7RbWuVN/9OYnHGZKJSmsqYENbx1lTyYvo1uEXfH4KQvP0LvXp8eDdmjpF4kpkLSu0C4KmNUPjuMUXPERHLYAldL2LlgKIQ7VaDYur2xSz25GsdF8kle+ACEXWDn1xHEbcEKlz4Bgris3qY4W8cFNNZFPyft6rGYjqBOf4eRjC9NfU5gzPf3XIsj4OnTzH/4U2XxTfqX+GNvAiAllFC52kq9TDtOLnraai9suHKs0IUZ2vI/B2NgaVdJv0cWO5Pxg6O110+NFeQlEOM3euDxt3kx35AgMBAAECggEACRs4nn3hHvBJ3wW30rQuYVD9iAa3pMprWdsJe7CUf0EQEzZmS8JdvUZW9i/Q3S7WyVETV9tQ42aIUWgMImd1EcQHpZ5yMeGPm54MfifJMf7YLHvc3RllPa1SZ2QVRnQ509nxDyk3GpGJ9LsmZduWH4xRHxrqUkkLcmusC4q0yd5xOkEhBesWDBnpnQlZ8OgHyb6LARoUN5IOgtqenGPE8Zy4NO7xvRZS5pJGBgGdDVq9vLg99KOs1XA8Mz4VmxPFBOxVVOTa89eZ3ZOBFeDCUjjyS4Qdz35XtSF896QjeQmgavDmSv/Ggd48Glv0ZhGFprBfRkGJq+W4pbS9HOxMXwKBgQDsNSq4yTVy0JhcCtUxkXdV0kPBeH8Y9zsOCjFfkFz9/+qWw0eXUDDC2ucPhvDmJ59SFSBePIqkLO6Qq12dzXn3qrfloZan05kdt0UOeBRuKdx6VsPgyxtPad353gOWgUUQFjHVYOlJwSuY20z28iJOkwG52aZ1tDFM+9cnwSSdewKBgQDST2ecgspWOzH7XR/WjLv6ta9r1HWEnhDHh4ifADZLzWZOgqGRX+O2KtUeT+Xj3Kf8aAzhHo9xgF7rFWibW6D5sIYJKf1lwZvTCHrhzFbKh8Kj4GnO3YvkX3ValWHe9dfDZwYLrFGYO8jP78uxqCllbuLTiwin1RXj/bmxu47mGwKBgF2XB1FmL+5JJkU56ZUVTRJNGJmc08chll2OvldeDOp7LwkDYOdcV6WtNGYbknGu+1p7knKkTE6WmwPpUlOHKa9vDiRHLTlcBswWZJ9CBt5Laddzb3MvJqgFi3VIeWV13NZt5Nrl5ilaB5suMUWbVOqLJuDrkyAKAIq/MlXHGmnnAoGBAMoeFe2MpPiKm1aAAQEo79/ajGSNIwP5BRc9Ykes5IGlPRVm5e/Yv/dq4rbnAoEipy8ksHwJ6sGiJZa4VHg6b1KIG8ji2ezZTPBbzf0DbMXoA1+LZSSyNqecNiSAPDcS/fGFKYI+cYxkqHFue8yZWG9rSgMUM5VYbFlYlwYAwyzRAoGBAJGlhF3ykEXL9c0/sRA+fql/+ZUsKOSQ96Ei+20gMlnTu2gms8Lvlk7F6iBchaxHDS9YnqU9SCjuxgk/gEe/iBxPuB9HBQRF6M2CDeAABhVWI/o8q43xJvw90QZGIMC3aVDnHLo1+j1bF0CNf13D40tANxA+hZC1C8E4Oc3cikE4';

    /**
     * 聚小富
     * Summary of getQuickMoneyData
     * @throws \Exception
     * @return \think\response\Json
     */
    public function getXiaofuData()
    {
        Log::record('getXiaofuData');
        $data = file_get_contents('php://input');
        Log::record($data);
        // $wait_data = json_decode($data, true);
        // foreach ($_SERVER as $name => $value) {
        //     if (substr($name, 0, 5) == 'HTTP_') {
        //         $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
        //     }
        // }
        $data = json_decode($data, true);
        $responseSecurityKey = Openssl::rsaDecrypt(
            $data['encryptKey'],
            Openssl::replenishKey($this->xiaofuPrivateKey,2)
        );
        if(!$responseSecurityKey){
            throw new \Exception('Response securityKey error');
        }

        $business = new GetDataBusiness();
        try {
            $datas = $business->decrypt_aes_pkcs5($data['data'], $responseSecurityKey);
            $datas = json_decode($datas, true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = false;
        }
        Log::record($datas);
        if($data['serviceType'] == "PAY_ORDER"){
            if($datas['status'] == "SUCCESS"){
                try {
                    //这里处理用户逻辑
                    $lib = new GetDataLib();
                    $datas = $lib->dataXiaofu($datas);
                    $this->uploadflashdata($datas);
                    $result = "OK";
                } catch (\Exception $e) {
                    //抓取到错误信息，直接返回
                    // 这里需要加控制，
                    $result = "OK";
                }
            }else{
                $result = "OK";
            }
        }elseif($data['serviceType'] == "SIM_STOP_ORDER"){
            try {
                //这里处理用户逻辑
                $pos = Db::name("pos")->where(array('pos_sn' => $datas['deviceNo']))->find();
                //操作流量卡分成
                $apply = array(
                    "posSn" => $pos['pos_sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $pos['customer_no'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $this->createOrderCode(),
                );
                $business = new FinanceBusiness();
                $business->operating_split($apply);
                $result = "OK";
            } catch (\Exception $e) {
                //抓取到错误信息，直接返回
                // 这里需要加控制，
                $result = "OK";
            }
        }

        header("Access-Control-Allow-Origin: *");
        return json($result);
    }



    private $kunyuan_key = "30098ee1e1c67212ff254cf19a469e";

        /**
     *数据通知
     * @return bool|\think\response\Json
     */
    public function getKunyuanData()
    {
        $data = $_POST['data'];
        Log::record('getKunyuanData');
        Log::record($data);
        $business = new GetDataBusiness();
        try {
            $data = str_ireplace("-", "+", $data);
            $data = str_ireplace("_", "/", $data);


            $datas = $business->decrypt($this->kunyuan_key, base64_decode($data));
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
        Log::record($datas);


        try {
            if ($datas['transStat'] == 'S' && $datas['transType'] != 'CASH') {
                //这里处理用户逻辑
                $lib = new GetDataLib();
                $datas = $lib->dataKunyuan($datas);

                $res = $this->uploadflashdata($datas);
            }

//            }
            $result['code'] = "0000";
            $result['msg'] = true;
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0000";
            $result['msg'] = true;
        }
        return json_encode($result);
    }



    /**
     * 快钱刷流量卡
     * Summary of getQuickMoneySimDataSim
     * @throws \Exception
     * @return \think\response\Json
     */
    public function getQuickMoneySimData()
    {
        //获取三方的数据
        Log::record('getQuickMoneySimDataSim');
        $data = file_get_contents('php://input');
        Log::record($data);
        $data = json_decode($data, true);
        $responseSecurityKey = Openssl::rsaDecrypt(
            $data['head']['securityKey'],
            Openssl::replenishKey($this->myPrivateKey,2)
        );
        if(!$responseSecurityKey){
            throw new \Exception('Response securityKey error');
        }

        $responseSecurityOffSet = Openssl::rsaDecrypt(
            $data['head']['securityOffSet'],
            Openssl::replenishKey($this->myPrivateKey,2)
        );
        if(!$responseSecurityOffSet){
            throw new \Exception('Response securityOffSet error');
        }

        try {
                    $datas = Openssl::aesDecryp(
            $data['body'],
            $this->cipherAlgo,
            $responseSecurityKey,
            $responseSecurityOffSet
        );
            $datas = json_decode($datas, true);
        } catch (\Exception $e) {
            //这里需要加控制，
            $return["success"] = false;
            $return["code"] = "202";
            $return["msg"] = "解密失败";
            return json($return);
        }
        if($datas['freezeStatus'] != 'SUCCESS'){
            $result["success"] = true;
            $result["code"] = "200";
            $result["msg"] = "交易通知接收成功";
            return json($result);
        }

        // $data = $datas['reqdatajson'];
        try {
            $pos = Db::name("pos")->where(array('customer_no' => $datas['merchantNo']))->find();
            //操作流量卡分成
            $apply = array(
                "posSn" => $pos['pos_sn'],
                "guaranteeCash" => 0,
                "actTime" => date("Y-m-d H:i:s", time()),
                "customerNo" => $pos['customer_no'],
                "brandNo" => "8362899668",
                "brandNoRelation" => "8360822033,8362899668",
                "tran_time" => date('Y-m-d H:i:s'),
                "order_id" => $this->createOrderCode(),
            );
            $business = new FinanceBusiness();
            $business->operating_split($apply);
            $result["success"] = true;
            $result["code"] = "200";
            $result["msg"] = "交易通知接收成功";
        } catch (\Exception $e) {
            $result["success"] = true;
            $result["code"] = "200";
            $result["msg"] = "交易通知接收成功";
        }
//        {"timestamp":1658460916,"totcount":0,"errormsg":"推送成功","data":null,"errorcode":"00000","datajson":null}
        return json($result);
    }


    /**
     *亿远商服数据通知
     * @return bool|\think\response\Json
     */
    public function getYiyuanData()
    {
        Log::record('getYiyuanData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $business = new GetDataBusiness();
        try {
            $datas = $business->des3Decrypt($data);
            $datas = json_decode($datas, true);
            Log::record($datas);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['code'] = "0003";
            $result['msg'] = "false";
            return json($result);
        }


        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataYiyuan($datas['data']);
            $this->uploadflashdata($datas);
            $result['code'] = "0000";
            $result['msg'] = "success";
//            }
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0000";
            $result['msg'] = "success";
//            $result['code'] = "0003";
//            $result['msg'] = "false";
        }
        header("Access-Control-Allow-Origin: *");
        return json($result);
    }

    private $won_key = 'MRNwEAGjvj2kAm8QnVHaTslH';

    /**
     *元宇客服数据通知
     * @return bool|\think\response\Json
     */
    public function getWonData()
    {
        Log::record('getWonData');
        Log::record('接收数据');
        $data = file_get_contents('php://input');
        Log::record($data);
        $data = json_decode($data, true);

        $business = new GetDataBusiness();
        try {
            $datas = $business->decryptWon($data['data'], $this->won_key);
            $datas = json_decode($datas, true);
            Log::record($datas);
        } catch (\Exception $e) {
            //这里需要加控制，
            $result['code'] = "0003";
            $result['msg'] = "false";
            return json($result);
        }

        try {
            //这里处理用户逻辑
            $lib = new GetDataLib();
            $datas = $lib->dataWon($datas);
            $this->uploadflashdata($datas);
            $result['code'] = "0000";
            $result['msg'] = "success";
//            }
        } catch (\Exception $e) {
            //抓取到错误信息，直接返回
            // 这里需要加控制，
            $result['code'] = "0000";
            $result['msg'] = "success";
//            $result['code'] = "0003";
//            $result['msg'] = "false";
        }
        header("Access-Control-Allow-Origin: *");
        return json($result);
    }


    /**
     * 易收付数据接收
     * @return string
     */
    public function getDataBrush()
    {
        //获取三方的数据
        Log::record('getDataBrush');
        $data = $_POST['data'];
        Log::record($data);
        $business = new GetDataBusiness();
        $datas = Log::record($data);
        try {
            $data_key = $business->signbrush($data, "brush");
        } catch (\Exception $e) {
            //这里需要加控制，
            $result = "000001";
            return $result;
        }
        //验签操作
        $sign = $_POST['sign'];
        if ($sign == $data_key) {//验签成功
            $datas = json_decode($data, true);
            if (!isset($datas['rate']) || !isset($datas['serviceChargeFee']) || !isset($datas['settleAmount']) || !isset($datas['sn']) || !isset($datas['sn']) || $datas['rate'] == " " || $datas['rate'] == "无") {
                // 这里需要加控制，
                $result = "000004";
                return $result;
            }
            //这里处理用户逻辑
            try {
                $lib = new GetDataLib();
                $wait_data = $lib->dataBrush($datas);
                $res = $this->uploadflashdata($wait_data);
            } catch (\Exception $e) {
                // 这里需要加控制，
                $result = "000000";
//                $result = "000003";
//                return $result;
            }
        }
        $result = "000000";
        return json($result);
    }

    /**
     * 合利宝收盈通
     * @return void
     */
    public function getCollectData()
    {
        //获取三方的数据
        Log::record("接收盈通数据");
        Log::record("getCollectData");
        var_dump("接收盈通数据");
        $data = file_get_contents('php://input');
        Log::record($data);

        $datas = json_decode($data, true);
        $business = new HeLiBao();
        $rsa = $business->decrypt($datas['reqData']);
        $datas = json_decode($rsa, true);
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataCollect($datas);
            if ($datas['rc'] == '0') {
                $res = $this->uploadflashdata($wait_data);
            }
            $return['code'] = "200";
            $return['msg'] = "接受成功";
        } catch (\Exception $e) {
            $return['code'] = "120";
            $return['msg'] = "数据处理失败~~~";
        }
        return json($return);
    }


    /**
     * 海科heiko
     * @return string
     */
    public function getDataHeiko()
    {
        //获取三方的数据
        Log::record('getDataHeiko');
        $data = file_get_contents('php://input');
        Log::record($data);
        $data = urldecode($data);
        $data_json_one = explode('&', $data);
        $data_json_two = explode('=', $data_json_one[0]);

        Log::record($data_json_two);
//        $business = new GetDataBusiness();
        $datas = json_decode($data_json_two[1], true);

        $extSeqId = $datas['extSeqId'];
        $datas = json_decode($datas['orderDataList'], true);

        //这里处理用户逻辑
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataHeiko($datas);
            $res = $this->uploadflashdata($wait_data);

        } catch (\Exception $e) {
//            // 这里需要加控制，
//            $result = "000003";
            return json("RECV_ORD_ID_" . $extSeqId);
//            return json("false" . $extSeqId);
        }
        return json("RECV_ORD_ID_" . $extSeqId);
    }


    /**
     * 海Pos
     * @return string
     */
    public function getSeaPos()
    {
        //获取三方的数据
        Log::record('getSeaPos');
        $data = file_get_contents('php://input');
        Log::record($data);
        //       $data = 'c6MZwRxhbe9ivszCTPpRMPtfbw8pvwMzsuRnlfofO0usRtSRgWZ007yCOZpwMYSPbnVNqLKUJ9U2fUuldjcXxMgGtTTB6fMhWpK4U1EixwRU1Eu0wtGpy8tY4ZodFfkDKoyTbC/dV5fKtxVNapWLAq8qpbIQSLQLyTPlbdKCeVquGMhxH1yUcs3ajUf/GZAO72hmS6uT+YFn74Z4BnluOlsYyFtXI4JNMHPxaOkWh6fwqQLYWppMQPZ5IEpqWiowCQQr1DjHxqX1cQyeFBbK1k2+FqswVnDhvUtqjS2cClCI7F8p29fqmN7nNEHcc+N9jQ1Jpuq/pC1iyNHmtEcDoalOVo3+nvW+3t+lkqSA5UkWcnbAcOanvHpG+cyUXYQnyFEvgsDmyB1L1xpgSB438PfZk0L5hwnB26IrCfSZGCbNarDpyS3c154rHTu9BLhN8VBNTWLHyGoZZCmux/YcBhs20TiMbqqC4JeOTpXWLfso6YoCe084YDYar7E4JTc6V6+dH7pDMU6oBJpp3nbPhhoXenGqvufO4Ysa4AtliVMifx1gEzlpOQo4E/r/cKcSxiPOmQSPobpdl6viPQqJyNfjkP+BweVa2FGTetQwg1GmDS5NCa5TQUdboUYN5+O7tuKKnwhanmZYAKWU4umyheI0Qi4B1XB2gWVa2cG/SG0j+PRHnLipbmjbKIavyJdgBy9TYKo4YzWgOhkg6jktKL09xrhd3V3xU5NCSjhm+aTuPHngWysBFKi7ga6/IqzVRpKtErd14nXuUrcPa+c+oW5esRMUGTguDFYw8wRA0RLvJ8m1+7nVOWpkCvDxWPOpZs4ntxh8x9MprnXcbkyMkV4Uzjp7/DewajhUgJ9mMAE6dngvC/KLJqv7GR46ADhHVfbq25FHmRkW4Byhqyk0LuNit9fbtoXjOGFKtLByT8g44GcprUmbybRaqmeTuOtYx14bS79qZbmvWTcK0UMaqfn2UObX3eGAohgDzk+3jMhl0Ih71IO4y3IpI/E4CiOzUDc4bbdMmJnUz/G4B3GfhvoABkWagmzwTCIryqbpwZYcqzOwS4/oQFjhsGo7WILKRqSet4DdPSFWOdRMXRbvYaM5aaUA5FJU5ECHORiuUrmNYB2/B30HWYyiJp5oJ2Xsxv0tk1ZbLCaswQMkOnQMOTeVxj9EkaG6fW/r5aN/GSfvgMX+VUE463/PsllkAHl/pBlAfMB2hGa7G97vIqXkfWJqSq+ONx6YbJ123sLd98NvIR01zrkYhuooKgFCQjN6UUV4hZWuQ7meoNpAP+tJRJtir6UK42Fd6sh9ApjLyFIxVo56Z/CmhVAOg6lAGFRcczwh2n+r79w6a84wrxgFAg==';
        //获取header信息
        $business = new GetDataBusiness();
        $data = $business->rsaDecrypt($data, '_config', 256);
        Log::record($data);
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataSeaPos($data);
            $res = $this->uploadflashdata($wait_data);

        } catch (\Exception $e) {
            // 这里需要加控制，
            return "RESP_OK";
//            return json('RESP_x');
        }
        return "RESP_OK";

    }


    /**
     * 海Pos(2)
     * @return string
     */
    public function getSeaPosSecond()
    {
        //获取三方的数据
        Log::record('getSeaPosSecond');
        $data = file_get_contents('php://input');
        Log::record($data);
        //       $data = 'c6MZwRxhbe9ivszCTPpRMPtfbw8pvwMzsuRnlfofO0usRtSRgWZ007yCOZpwMYSPbnVNqLKUJ9U2fUuldjcXxMgGtTTB6fMhWpK4U1EixwRU1Eu0wtGpy8tY4ZodFfkDKoyTbC/dV5fKtxVNapWLAq8qpbIQSLQLyTPlbdKCeVquGMhxH1yUcs3ajUf/GZAO72hmS6uT+YFn74Z4BnluOlsYyFtXI4JNMHPxaOkWh6fwqQLYWppMQPZ5IEpqWiowCQQr1DjHxqX1cQyeFBbK1k2+FqswVnDhvUtqjS2cClCI7F8p29fqmN7nNEHcc+N9jQ1Jpuq/pC1iyNHmtEcDoalOVo3+nvW+3t+lkqSA5UkWcnbAcOanvHpG+cyUXYQnyFEvgsDmyB1L1xpgSB438PfZk0L5hwnB26IrCfSZGCbNarDpyS3c154rHTu9BLhN8VBNTWLHyGoZZCmux/YcBhs20TiMbqqC4JeOTpXWLfso6YoCe084YDYar7E4JTc6V6+dH7pDMU6oBJpp3nbPhhoXenGqvufO4Ysa4AtliVMifx1gEzlpOQo4E/r/cKcSxiPOmQSPobpdl6viPQqJyNfjkP+BweVa2FGTetQwg1GmDS5NCa5TQUdboUYN5+O7tuKKnwhanmZYAKWU4umyheI0Qi4B1XB2gWVa2cG/SG0j+PRHnLipbmjbKIavyJdgBy9TYKo4YzWgOhkg6jktKL09xrhd3V3xU5NCSjhm+aTuPHngWysBFKi7ga6/IqzVRpKtErd14nXuUrcPa+c+oW5esRMUGTguDFYw8wRA0RLvJ8m1+7nVOWpkCvDxWPOpZs4ntxh8x9MprnXcbkyMkV4Uzjp7/DewajhUgJ9mMAE6dngvC/KLJqv7GR46ADhHVfbq25FHmRkW4Byhqyk0LuNit9fbtoXjOGFKtLByT8g44GcprUmbybRaqmeTuOtYx14bS79qZbmvWTcK0UMaqfn2UObX3eGAohgDzk+3jMhl0Ih71IO4y3IpI/E4CiOzUDc4bbdMmJnUz/G4B3GfhvoABkWagmzwTCIryqbpwZYcqzOwS4/oQFjhsGo7WILKRqSet4DdPSFWOdRMXRbvYaM5aaUA5FJU5ECHORiuUrmNYB2/B30HWYyiJp5oJ2Xsxv0tk1ZbLCaswQMkOnQMOTeVxj9EkaG6fW/r5aN/GSfvgMX+VUE463/PsllkAHl/pBlAfMB2hGa7G97vIqXkfWJqSq+ONx6YbJ123sLd98NvIR01zrkYhuooKgFCQjN6UUV4hZWuQ7meoNpAP+tJRJtir6UK42Fd6sh9ApjLyFIxVo56Z/CmhVAOg6lAGFRcczwh2n+r79w6a84wrxgFAg==';
        //获取header信息
        $business = new GetDataBusiness();
        $data = $business->rsaDecrypt($data, '_config_second', 256);
        Log::record($data);
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataSeaPos($data);
            $res = $this->uploadflashdata($wait_data);

        } catch (\Exception $e) {
            // 这里需要加控制，
            return "RESP_OK";
//            return json('RESP_x');
        }
        return "RESP_OK";

    }


    /**
     * 金小宝plus (目前没有用到)
     * @return string
     */
    public function getJinPlus()
    {
        //获取三方的数据
        Log::record('getJinPlus');
        $data = file_get_contents('php://input');
        Log::record($data);
        //       $data = 'c6MZwRxhbe9ivszCTPpRMPtfbw8pvwMzsuRnlfofO0usRtSRgWZ007yCOZpwMYSPbnVNqLKUJ9U2fUuldjcXxMgGtTTB6fMhWpK4U1EixwRU1Eu0wtGpy8tY4ZodFfkDKoyTbC/dV5fKtxVNapWLAq8qpbIQSLQLyTPlbdKCeVquGMhxH1yUcs3ajUf/GZAO72hmS6uT+YFn74Z4BnluOlsYyFtXI4JNMHPxaOkWh6fwqQLYWppMQPZ5IEpqWiowCQQr1DjHxqX1cQyeFBbK1k2+FqswVnDhvUtqjS2cClCI7F8p29fqmN7nNEHcc+N9jQ1Jpuq/pC1iyNHmtEcDoalOVo3+nvW+3t+lkqSA5UkWcnbAcOanvHpG+cyUXYQnyFEvgsDmyB1L1xpgSB438PfZk0L5hwnB26IrCfSZGCbNarDpyS3c154rHTu9BLhN8VBNTWLHyGoZZCmux/YcBhs20TiMbqqC4JeOTpXWLfso6YoCe084YDYar7E4JTc6V6+dH7pDMU6oBJpp3nbPhhoXenGqvufO4Ysa4AtliVMifx1gEzlpOQo4E/r/cKcSxiPOmQSPobpdl6viPQqJyNfjkP+BweVa2FGTetQwg1GmDS5NCa5TQUdboUYN5+O7tuKKnwhanmZYAKWU4umyheI0Qi4B1XB2gWVa2cG/SG0j+PRHnLipbmjbKIavyJdgBy9TYKo4YzWgOhkg6jktKL09xrhd3V3xU5NCSjhm+aTuPHngWysBFKi7ga6/IqzVRpKtErd14nXuUrcPa+c+oW5esRMUGTguDFYw8wRA0RLvJ8m1+7nVOWpkCvDxWPOpZs4ntxh8x9MprnXcbkyMkV4Uzjp7/DewajhUgJ9mMAE6dngvC/KLJqv7GR46ADhHVfbq25FHmRkW4Byhqyk0LuNit9fbtoXjOGFKtLByT8g44GcprUmbybRaqmeTuOtYx14bS79qZbmvWTcK0UMaqfn2UObX3eGAohgDzk+3jMhl0Ih71IO4y3IpI/E4CiOzUDc4bbdMmJnUz/G4B3GfhvoABkWagmzwTCIryqbpwZYcqzOwS4/oQFjhsGo7WILKRqSet4DdPSFWOdRMXRbvYaM5aaUA5FJU5ECHORiuUrmNYB2/B30HWYyiJp5oJ2Xsxv0tk1ZbLCaswQMkOnQMOTeVxj9EkaG6fW/r5aN/GSfvgMX+VUE463/PsllkAHl/pBlAfMB2hGa7G97vIqXkfWJqSq+ONx6YbJ123sLd98NvIR01zrkYhuooKgFCQjN6UUV4hZWuQ7meoNpAP+tJRJtir6UK42Fd6sh9ApjLyFIxVo56Z/CmhVAOg6lAGFRcczwh2n+r79w6a84wrxgFAg==';
        //获取header信息
        $business = new GetDataBusiness();
        $data = $business->decryptJin($data, '_config');
        Log::record($data);
        try {
            $lib = new GetDataLib();
            $pos = Db::name('pos')->where(['pos_sn' => $data['sn']])->field('merchants_name')->find();
            $data['customerNo'] = $pos['merchants_name'];
            $wait_data = $lib->dataSeaPos($data);
            $res = $this->uploadflashdata($wait_data);
//
        } catch (\Exception $e) {
            return json("RESP_OK");
            // 这里需要加控制，
//            return json('RESP_x');
        }


        return json("RESP_OK");

    }


    private $cbc_iv = "1234567-";

//     /**
//      * @return string[]|\think\response\Json
//      */
//     public function fuLinmen()
//     {
//         //获取三方的数据
//         Log::record('fuLinmen');
//         $data = file_get_contents('php://input');
//         $data = json_decode($data, true);
//         Log::record($data);
//         try {
//             $lib = new GetDataLib();
//             $wait_data = $lib->fuLinmen($data);
//             $res = $this->uploadflashdata($wait_data);
//         } catch (\Exception $e) {
//             return json(array('resultCode' => '0003', 'resultContent' => '失败'));
//             // 这里需要加控制，
// //            return json('RESP_x');
//         }


//         return json(array('resultCode' => '0000', 'resultContent' => '成功'));

//     }


    /**
     * 开店宝（车）
     * @return string
     */
    public function getShopCheData()
    {
        //获取三方的数据
        Log::record('getShopCheData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataShopChe($datas);
            $res = $this->uploadflashdata($wait_data);

        } catch (\Exception $e) {
            // 这里需要加控制，
            return json('RESP_x');
        }


        return json("RESP_OK");

    }


    /**
     *字符串转十六进制函数
     * @pream string $str='abc';
     */

    public function strToHex($str)
    {

        $hex = "";

        for ($i = 0; $i < strlen($str); $i++) $hex .= dechex(ord($str[$i]));

        $hex = strtoupper($hex);

        return $hex;

    }


    /**
     * 接口调用通用模板(乐榕付)
     * @return void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function getDataTemplate()
    {
        $data = $this->request->param();
        $merchants_id = $data['merchantId'];
        $pos_sn = $data['tuSn'];
        $pos = Db::name('pos')->where(['pos_sn' => $pos_sn])->field('affiliation,act_code,traffic_code')->find();
//        模板Y01流量卡第10天扣费36、模板Y02流量卡第10天扣费48、模板Y03流量卡第10天扣费60、模板Y04流量卡第10天扣费99
//模板Y05流量卡第1天扣费60、模板Y06流量卡第31天扣费60
        $array_traffic = array(
            "Y00" => ['day' => 0, 'money' => 0],
            "Y01" => ['day' => 10, 'money' => 36],
            "Y02" => ['day' => 10, 'money' => 48],
            "Y03" => ['day' => 10, 'money' => 60],
            "Y04" => ['day' => 5, 'money' => 68],
            "Y05" => ['day' => 1, 'money' => 60],
            "Y06" => ['day' => 31, 'money' => 48],
            "Y07" => ['day' => 1, 'money' => 48],
            "Y08" => ['day' => 30, 'money' => 60],
            "Y09" => ['day' => 1, 'money' => 60],
            "Y10" => ['day' => 1, 'money' => 68],
            "Y11" => ['day' => 1, 'money' => 48],
        );
        if ($pos) {
            $result['returnCode'] = 0;
            $result['returnDesc'] = 'success';
            if ($pos['act_code'] == null || !$pos['act_code']) {
                $pos['act_code'] = 0;
            }
            if ($pos['affiliation'] == 1134) {
                $result['data']['frozenAmount'] = $pos['act_code'];
            } else {
                $result['data']['frozenAmount'] = $pos['act_code'] * 100;
            }

            if ($pos['traffic_code'] == null || !$pos['traffic_code']) {
                $result['returnCode'] = 02;
                $result['returnDesc'] = '流量卡模板未设置';
                return json($result);
            }
            $result['data']['flowCard']['modeType'] = "B";
            if (array_key_exists($pos['traffic_code'], $pos)) {
                $result['data']['flowCard']['modeDays'] = $array_traffic[$pos['traffic_code']]['day'];
                $result['data']['flowCard']['modeAmount'] = $array_traffic[$pos['traffic_code']]['money'] * 100;
            } else {
                $result['data']['flowCard']['modeDays'] = $array_traffic["Y00"]['day'];
                $result['data']['flowCard']['modeAmount'] = $array_traffic["Y00"]['money'] * 100;
            }

        } else {
            $result['returnCode'] = 01;
            $result['returnDesc'] = '未查询到此SN相关数据~~~';

        }
        return json($result);
    }


    /**
     * 盛意宝
     * @return string|void
     */
    public function getShengYibaoData()
    {
        //获取三方的数据
        Log::record('getShengYibaoData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        if ($datas['businessType'] == 1) {//交易通知
            try {
                $lib = new GetDataLib();
                $pos = Db::name('pos')->where(['pos_sn' => $datas['dataJson']['toolsNum']])->field('merchants_name')->find();
                $datas['dataJson']['merchants_name'] = $pos['merchants_name'];
                $wait_data = $lib->dataShengYibao($datas['dataJson']);
                $this->uploadflashdata($wait_data);
                return "SUCCESS";
            } catch (\Exception $e) {
                return "ERROR";
            }
        } elseif ($datas['businessType'] == 2) {//绑定通知
            Db::name('pos')->where(['pos_sn' => $datas['dataJson']['toolsNum']])->update(['customer_no' => $datas['dataJson']['merchantsName'], 'update_time' => $datas['dataJson']['createTime']]);
            return "SUCCESS";
        } elseif ($datas['businessType'] == 4) {//流量卡扣费通知
            try {
                //操作流量卡分成
                $apply = array(
                    "posSn" => $datas['dataJson']['sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $datas['dataJson']['merchantId'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $this->createOrderCode(),
                );
                $business = new FinanceBusiness();
                $business->operating_split($apply);
                return "SUCCESS";
            } catch (\Exception $e) {
                return "ERROR";
            }
        } else {
            return "SUCCESS";
        }

    }


    /**
     * 盛刷
     * @return string|void
     */
    public function getShengShuaData()
    {
        //获取三方的数据
        Log::record('getShengShuaData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        if ($datas['busTyp'] == 2) {//交易通知
            try {
                $lib = new GetDataLib();
                $wait_data = $lib->dataShengShua($datas);
                $this->uploadflashdata($wait_data);
                $result['respCode'] = "00";
                $result['respMsg'] = "成功";
            } catch (\Exception $e) {
                $result['respCode'] = "01";
                $result['respMsg'] = "失败";
            }
        } elseif ($datas['busTyp'] == 5) {//流量卡扣费通知
            try {
                //操作流量卡分成
                $apply = array(
                    "posSn" => $datas['sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $datas['mercId'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $this->createOrderCode(),
                );
                $business = new FinanceBusiness();
                $business->operating_split($apply);
                $result['respCode'] = "00";
                $result['respMsg'] = "成功";
            } catch (\Exception $e) {
                $result['respCode'] = "01";
                $result['respMsg'] = "失败";
            }
        } else {
            $result['respCode'] = "00";
            $result['respMsg'] = "成功";
        }
        return json($result);
    }

    /**
     * 国通交易通知（传统）
     * @return void
     */
    public function guoTong()
    {
        //获取三方的数据
        Log::record('guoTong');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $return['timestamp'] = time();
        $return['totcount'] = 0;
        $return['errormsg'] = "推送成功";
        $return['data'] = null;
        $return['errorcode'] = "00000";
        $return['datajson'] = null;
        try {
            $lib = new GetDataLib();

            $wait_data = $lib->dataGuoTong($datas['reqdatajson']);
            if ($datas['reqdatajson']['txnsts'] == 'S' && $datas['reqdatajson']['txncd'] == '0200000000') {
                $res = $this->uploadflashdata($wait_data);
            }
        } catch (\Exception $e) {
            // 这里需要加控制，
//            return json('RESP_x');
        }
//        {"timestamp":1658460916,"totcount":0,"errormsg":"推送成功","data":null,"errorcode":"00000","datajson":null}
        return json($return);
    }


    public function guoTongWei()
    {
        //获取三方的数据
        Log::record('guoTongWei');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $return['timestamp'] = time();
        $return['errormsg'] = "推送成功";
        $return['errorcode'] = "00000";
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataGuoTongWei($datas['reqdatajson']);
            $res = $this->uploadflashdata($wait_data);
        } catch (\Exception $e) {
            // 这里需要加控制，
        }
        return json($return);
    }

    private $guotong_private_key = "MIICdQIBADANBgkqhkiG9w0BAQEFAASCAl8wggJbAgEAAoGBAOW5ODvmcymhL9xt8jlclZJF76yvxwhq1KGRBIQbQvn6Fn1SZ/y+u7xF0EVh7Sr2YuFzfoWsh041m9I0LJx78rY5hWh+OxAYgBMqMKe7eO6VsBq+WTHTIjikKfjwswvFwhCD0DPKEmn3fxZEWzErLH2ObfiMezAbXCoz2im/G8yVAgMBAAECgYAIgdp2RWuAYCrAlAXDYA1d9F8S2xOY2TP0o8UyCzxou303uOSG9J1JNKCo4R6CV8uDo95Mnv4HxG5301zPkruDOBcotY2tus0O3oijoDUEzqte9kogXGaoidaPAOshvfxQ6CqIhOK1ZfA6EjtUGak63r+b1HiHkJDaqyHmd/KTJQJBAPsggVFG2HuUIAEudtsud4xH7xoDzYfvWbVsCrf9yQzmKNhIhzGALZDQvwkWFbwF+0Wug9dLbwyZHPl2fguWAj8CQQDqLmQYIi05r/dsJUyHMp/+8hJczwwOi7D/FMHenSQ52tyLNOfU4bzpugxK1r1z3Ljs0wOf8ndsLEvHdiv7I5QrAkBbKcaoKa7G1dP0edid4rV1UFvFNuIy2bnYOVt+xXtp2lezhEjHuH9SFeVzt/e15Pn9psenrXOnwCGbkd9Z91/jAkBjOskbGNBFE3UqFBv7Zc45/2Ucgnc/ap3TWH5V0Axbn4u4SPC7WfPsrfMrexbIE40gfMGacul7osFxgXddcVQFAkARsDbncRROEXfCNNKOE9XNZLi8rhWy9vmzG3mptQw+Of5u0jFwdpx4karxnZdXvhJfAMvQFdA4KrmQiWNOfPO5";

    /**
     * 国通交易通知
     * @return void
     */
    public function getHarmony()
    {
        //获取三方的数据
        Log::record('getHarmony');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $business = new GetDataBusiness();
        $data = $business->decryptRsa($datas['data'], $this->guotong_private_key);
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataHarmony(json_decode($data, true));
            $res = $this->uploadflashdata($wait_data);

        } catch (\Exception $e) {
            // 这里需要加控制，
            return "false";
        }
        return "success";
    }


    private $chuangzhitong_private_key = "MIICeAIBADANBgkqhkiG9w0BAQEFAASCAmIwggJeAgEAAoGBAMhzQ9xMZdFsRihBHut9C9tTgqknDrcYnK8SD9cSUyFTeDV874QE4XZvZ5EM3bQgEHussJ6SSRStn9xuD+YVzJuXtwOEGDKvlrPo2QFyykSdnoeRtayBeQhD920L8tEu15MOUPrvGpSF0HLoOwlEwqPcz/MIB+5h4pDxheSGQUdvAgMBAAECgYAbW+gqPF81S1L0EZdXyvSAVhCiZ8tRYFGab5ur3jtsdAkXO9sxKL1hPelj2d60xB+b0cE1k3/YC66jFn6jB9yqLd8ytlhz+TFiWpAHgPDy5YqSgqYfld3rrbLiaJjbxqC0N85eIG/LWTXsZtzEkiaPGwWrpooeuituSCutRr9v0QJBAPfiki0VWA7MElDMhwwiIUqEfItFcKsR5bYf5Kq0ro1JW/uaHdk2+H/gBg5NXhi1adEKMnQgUm1aq3ZVlicqFvkCQQDPAylRbPckoW6ugQOhr39vrdT09mT+DgcBKWjbLpzoWJY/Fg2vzmFL0d7vIWZm8lE2BWHmIni3bI1RAUWSumOnAkEAroapIHDMpO5tXtIBqztEcTDCd1QWtXtOXmIqHz5DP1qNFqI1rb+USoQx/1Pdkkv4CqPBTh2Lq06RNimgJEbwEQJBAJer+EzpalZTVPXUHuYK4HLhySLFmI8vleA7B9F3YI03wrVsIhEKQ+06Un2gWhfZOLk8zlLANPQnO477QI9VswcCQQDvMoXakRMAKFswqEFX14u8UHrimLOiNruYjwSnq6xwgKYKBsmY3CsNI2ORbR+Jbq8S8rPLrnCSNnvHtg4FBduP";

    /**
     * 创之通
     * @return string
     */
    public function getChuangzhitong()
    {
        //获取三方的数据
        Log::record('getChuangzhitong');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $business = new GetDataBusiness();
        $data = $business->decryptRsa($datas['data'], $this->chuangzhitong_private_key);
        $data_array = json_decode($data, true);
        $lib = new GetDataLib();
        try {
            if ($data_array['type'] == 4) {
                $wait_data = $lib->dataReceipts($data_array['content']);
                $res = $this->uploadflashdata($wait_data);
            } elseif ($data_array['type'] == 2) {
                //1.SN表记录商户名和商户编号
                Db::name('pos')->where(['pos_sn' => $data_array['content']['sn']])->update(['customer_no' => $data_array['content']['merchantId'], 'merchants_name' => $data_array['content']['merchantName'], 'update_time' => time()]);
            } elseif ($data_array['type'] == 8) {
                //操作流量卡分成
                $finance_business = new FinanceBusiness();
                foreach ($data_array['content'] as $key => $value) {
                    //操作流量卡分成
                    $apply = array(
                        "posSn" => $value['sn'],
                        "guaranteeCash" => 0,
                        "actTime" => date("Y-m-d H:i:s", time()),
                        "customerNo" => $value['merchantId'],
                        "brandNo" => "8362899668",
                        "brandNoRelation" => "8360822033,8362899668",
                        "tran_time" => date('Y-m-d H:i:s'),
                        "order_id" => $value['feeList'][0]['orderId']
                    );
                    $finance_business->operating_split($apply);
                }
            }
        } catch (\Exception $e) {
            // 这里需要加控制，
            return "false";
        }
        return "success";
    }


    /**
     * 卡友交易通知
     * @return void
     */
    public function cardMate()
    {
        //获取三方的数据
        Log::record('Cardmate');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        try {
            $lib = new GetDataLib();

            $wait_data = $lib->dataCardMate($datas['data']);

            $res = $this->uploadflashdata($wait_data);
//            {"resultCode":"200","resultDesc":"注册成功","data":"{"userid":"c00000000001"}"}
            $return['resultCode'] = "1";
            $return['resultDesc'] = "接收成功";
            $return['data'] = "";
        } catch (\Exception $e) {
            // 这里需要加控制，
//            return json('RESP_x');
            $return['resultCode'] = "2";
            $return['resultDesc'] = "接收失败";
            $return['data'] = "";
        }
        return json($return);
    }


    /**
     * 银闪闪
     * @return void
     */
    public function getGlitteringSilver()
    {
        //获取三方的数据
        Log::record('getGlitteringSilver');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $business = new GetDataBusiness();

        try {
            $rsa = $business->decryptRsaGlittering($datas['content'], 'MIIBVAIBADANBgkqhkiG9w0BAQEFAASCAT4wggE6AgEAAkEAyN+vNyaJwFOYTuPxAM8R8KI1Mzs7lUKw4VR1mCpsRRkSXmReMzfFhH/oPuNuU8K1hwrPvZVdfDZk4tQ9PrtbEwIDAQABAkEAt8FoV9s5SGcwfXqnjUXf83FvmV4mM3S+umK48GpegRW+NHYysCrQtNPAL4SgDfS8eCsaLMLVfJf7GIGM91gDAQIhAPWC0JM+6WxHEPPAU3JjnEBhJapOW9UhBlFZOQJMaSApAiEA0XSqpmAPN0kqaEj6XL0Ggcz6CuRomK/8QYQEseyhGNsCIESGQpkWkig6nayrHZ9r1gzSEKU8Qb12/kBuWs8dbKohAiAQNCRXhqrmrgRX2P11WzI7rG3TleP5m/O55cqvMQ0tbQIgN6LNkNAL1hzPSad/b9UTqJ9kKnmHIDECa6bdf+jm3Z0=');
        } catch (\Exception $e) {
            //这里需要加控制，
            $return['code'] = "101";
            $return['msg'] = "解密失败";
            return json($return);
        }
        $datas = json_decode($rsa, true);

        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataGlitteringSilver($datas);
            if ($datas['transStatus'] == 'SUCCESS') {
                $res = $this->uploadflashdata($wait_data);
            }
            $return['code'] = "200";
            $return['msg'] = "接受成功";
        } catch (\Exception $e) {
            $return['code'] = "120";
            $return['msg'] = "数据处理失败~~~";
        }
        return json($return);
    }

    private $wanLian_key = "-----BEGIN PRIVATE KEY-----
MIICeQIBADANBgkqhkiG9w0BAQEFAASCAmMwggJfAgEAAoGBAMiqPtyy0+hZ+FBV
rVytWPlBB8V9oP8Pgoo14VWqB55jd8EyhAo6xwmKRJLpMj/hwYIgYFN/9EiygvTR
l/JFvUnxkModeZkrXOQfnsaVgYNdeLDOqcSSSwpRki3tGsAECHFhereOpRc1zWzo
Ze/6R19HdMgnss7zffTYSfgVw5sFAgMBAAECgYEAwtm9zOTBLIAgxTFM9A9HtFFX
UIgbC1FuOvLy6hH+7+g6YxnAaYaFu1fOGrHin3GCS+9QWgSHmwfsbfoQB6t8j1YV
IX1bGGhfiARPKR90ZZCACxRsHCnDhKP2yksZMZg0glI7JmlyY6f/sk6w02mLI/hT
9PrUXDp6TK5mcHHwfYkCQQDuCGAIlZOiqdqFBcsWLTBk6jzXdaanV6Un3Fl5zk99
5zKybVDNNRoJJ0HNau9nZbmTBs1aVGHog02LhfXaAo+LAkEA18/LvGuCSB5KZR9W
LQJ7KaTH7Tr8QYFv3ZPy/+doyV2h37a1XalyDtfVAkSmgLhyvRhMPmUROWQ65FKK
HtnRrwJBAK8+50UqqokluEYbX8ux9WE2uxh9+/ZUJrnUFuQAqrGtF7wZk1WhdMus
ZVvREPT1Bc1jQqjwWy0ODndcZwbcv8UCQQDTcSH5/5NruVHGdcdm3fFxwaKoCYyx
WXIStCv3EfEWqYg5ubdEhwnbBRgL2tsPbqfsIOxCjZ8sjcktfrkYtOy9AkEAocb2
dnxBWMocAWBFPsn/UE9JPQ6l+XpfuUZWZ5aHskER586W/TGhRvbdlrX1Kon/efsG
u0xATiRXeS7Ci47ciA==
-----END PRIVATE KEY-----";


    private $huiyijia_key = "MIICdgIBADANBgkqhkiG9w0BAQEFAASCAmAwggJcAgEAAoGBAKo/pcqiu8YMLUS1bADL+j0gkgpPZSqjoK2xtOm8JCqJ5LiBnxjGmt16KQp/QjxRvO1dSIONsNZBBHOTuhEvHOcCfBgtrwH2R7dVho0pqDb2N+wVR0nKIJELrwA45Z14HB+KDYNhFAlsgSLTgjr3bI4iV2OasytVdACivi8G02mxAgMBAAECgYBEr+Mq6xcJI1aMNwn5FFLEoMRrBndRiazFB0JvXunUg8fUrO9MZqyKmMPAKXHGtk+cEJu1/8+N0bODEeHrFu/4ly53ATGqS6ohSCGyrvNnLIYs0IzM6OJfF7umebBLLaibNm0r4p1/Aq2Al4YEiaeQOYWplupKz+TvKYXKcddVlQJBANzH8VWCpH+R2IEmSZtMDmN0n/f4iCJWFr1cD/WZmhnaiY3p0raIC5CO7Yzgg5THVYHLm3hI0YZtWj7hCFmVWvMCQQDFaBunyUQJJ717g/QKsc289A/bVrNtETlPZDgAsnf6VL9nZt65qBoXCiiaHPUDllJmTPRijLls+EWQ+21C90nLAkAhDtsm96HT7C2j4OzCkRfScoMFaTRRF9zdy6wkFTTKzDsugaVoaWR557zQDEoHe/Vksuz7jMO6wiLyKVXLvB5bAkEAr4Lsc7VCRFGM6nBbXdbP8RudrYncZTBXH/sev5/thCgtNSYFCFQpPirOBpeQT+wqvsHU1nn/sp7aWxjwAAYVGQJAU+JKe316Fblgexzi/LMjTIHl7RaLUq2oMIriB4QUxMxXlyiOrxQ2DTKkqd3cZAXu1IUVjQEFScUYm1WGu/Z6Bw==";

    /**
     * 万联收银（李福松）
     * @return void
     */
    public function getWanlianSilver()
    {
        //获取三方的数据
        Log::record('getWanlianSilver');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $business = new GetDataBusiness();
        $wait_data = json_decode($datas['content'], true);
        $aes_key = GetDataBusiness::superLongPrivateKeyDecryptPublic($wait_data['key'], $this->wanLian_key);

        try {
            $rsa = $business->AESDecrypt($wait_data['data'], $aes_key);
        } catch (\Exception $e) {
            //这里需要加控制，
            $return['code'] = "101";
            $return['msg'] = "解密失败";
            return json($return);
        }
        Log::record($rsa);
        $datas = json_decode($rsa, true);

        try {
            $lib = new GetDataLib();
            $wait_data = $lib->getWanlianSilver($datas);
            if ($datas['tradeStatus'] == 'SUCCESS') {
                $this->uploadflashdata($wait_data);
            }
            $return['code'] = "200";
            $return['msg'] = "接受成功";
        } catch (\Exception $e) {
            $return['code'] = "120";
            $return['msg'] = "数据处理失败~~~";
        }
        return json($return);
    }


    /**
     * 联盟系统
     * @return string|void
     */
    public function getExotorData()
    {
        //获取三方的数据
        Log::record('getExotorData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
//        var_dump($datas['dataList'][0]);
//        die;

        try {
            $lib = new GetDataLib();
            if ($datas['dataList'][0]['transType'] == "流量卡") {
                //操作流量卡分成
                $apply = array(
                    "posSn" => $datas['dataList'][0]['sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $datas['dataList'][0]['customerNo'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $this->createOrderCode(),
                );
                $business = new FinanceBusiness();
                $business->operating_split($apply);
            } else {
                if ($datas['dataList'][0]['transFee'] > 0) {
                    $wait_data = $lib->dataExotor($datas['dataList'][0]);
                    $res = $this->uploadflashdata($wait_data);
                    return "success";
                }
            }
        } catch (\Exception $e) {
            return "false";
        }

    }


    public function getGeneral(){
        //获取三方的数据
        Log::record('getGeneral');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        Log::record($datas);
        // {"dataJson":{"orderNo":"52132564852452552","transType":"1","channelName":"渠道商名称1","agentName":"代理商名1","merchantName":"商户名","posSn":"12000052368","referenceNo":"230521345658","transAmt":"100.25","fee":"0.5","rate":"0.8",
        // "t0FeeRate":"12","transTime":"2024-08-15 04:03:20","state":"0","remarks":"备注","cardNo":"2534623582142536556","cardType":"1","cutCardMoney":"50.24","orderType":"0","pushChannelNo":"25364852123","orgCode":"code"}}
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataGeneral($datas);

            $this->uploadflashdata($wait_data);
            $return['code'] = "200";
            $return['msg'] = "接受成功";
        } catch (\Exception $e) {
            $return['code'] = "120";
            $return['msg'] = "数据处理失败~~~";
        }
        return json($return);

    }


    public function getAgentData(){
        //获取三方的数据
        Log::record("getAgentData");
        //获取三方的数据
        $data = $_POST['data'];
        Log::record($data);
        // $business = new GetDataBusiness();
        Log::record($data);
        // 接⼊⽅取值后先⽤Base64解码，再使⽤AES解密得到jsonData和sign
        $business = new GetDataBusiness();
        $test = "zQ5MpGPynonjcwluNNttBpZBD%2FScBFQDg3gpHpbyXZV6wGLjpAiS%2FeD%2Byt1FIVMkZC4zXDBvdnwQ9Vxlgq8W6C8qof5y%2BCqSg0o2IuRm94YcFX68rZ1dH4G53bv4mwAKivg7p%2FxD8kcpyNNedqnT1v1vqhbEqJy4vHAVpl5QAbFJ6QRzXwffjQJ%2B5eU39ZAOMxJXevdKTGyUjEOMTp29h7o8IXs%2B59ywIp6XBFzXexrLesz1XlLdPQB%2FRvA%2BsFqLpswOR48GwEcsEhOnKLe2wdN1LRSuKYTzcvOLGzsO5SJvrCmNajvkD7dawv2VqZHlkF5UzZONdipMnXDrDa5PANx3evoNI8j7Bfy1ph3Po%2Fa5u3exP4GMrS60M3fQGTSkcGuzSnzvM0FpmTFWIh0yPRypGAc2eG23LD7BFTunT%2Bhjbj1VZmtDwiFM5OGem6PuObaZrO9jd6c5w2JV8H6GSSsT6h7BX0hwrJSg%2Fj%2FF%2FxfsmnEgm23%2BGOtMjMTRHVT9gAVAXDd79vMBher2RGAYDAqlwazTKNb3zV3bwwIZhfPrxAv7853PeD%2F1aWgJsmsee%2BW94%2Bpa4x5%2F1a%2BHam2l4RgxrS8nWGFLr9%2FVOkX3Omzws0s32tK%2FWM6gH8blThG2nwEdpmfBkC9i0CnpL680V%2F9PUSDr6qgdqFNX9hZH09b9kLgH2EW6YcqTYMF%2FCHxTGjgPACfqegGtLEJP3b2%2BdfvQfNcmTPu9kDUnXzD%2F1IpFySwv5IW2R1pTh90Vi6qPkKHD2dl2EsV5OcVKn4iHQv9kkxDC5DBRoTTsN6ojxbXYPpWSmxQkajZ%2BrX04MB4HfkhzYbTI6XZwhWZUTI5Bc%2BiyKdyDtZ1%2BAEhClJBt9eEi6lVmXbNyh%2FoXLvZCRUaSAix6GMNvNFHgNraGS9EguwNjAuaIRh4JwuLeAAcfH1z1b9v14cG2GqgQ2%2Bst%2Bpd6u%2Fc4cH8UeTfq4X%2BQaUtajmAAi%2FWatjQLu9fmu8UVe%2Bm8Y1aSOw2Ip3XNJtFC1pufntwiU83OcsE88E48IxHGBBOReaRCxQFcnTErLw1WxhmuEJGsloPigu15h%2FsaFBtes1uSC4Cn38fJ3tSV81wsXPeCkY4P%2FBmRcSEKoNGFwOnLzTZcfhiDkErNxoPlBUjBez0JX7KUi%2FK9%2BvO1%2Fn8gJx8foc221KZpSFDsa7ju%2F0byh6UPn4roPkN2sgS8v%2FZAR0kJmttqcKZz7%2BtrJcsBBgTKfVYBDb0eJPaPAiatHPCKXadGIyHMj%2Fcj3ElQCTY4AP3rHK1DgV%2BP1Ol6sdFMY3Op49sBMCgxnuXMCHz%2FZDr6EwJHT4oH44NX2XoMm81P";
        $jsonData = urldecode($test);
        $key = "79b13739ff4e4e07";
        // AES解密
        $data = $business->decrypt_aes_pkcs5($jsonData, $key);
        $jsonData = json_decode($data, true);
        $jsonData = json_decode($jsonData['jsonData'], true);
        try {
            $lib = new GetDataLib();
            $wait_data = $lib->dataAgent($jsonData );
            $this->uploadflashdata($wait_data);
        } catch (\Exception $e) {   
            return json("SUCCESS");
        }
        return json("SUCCESS");
    }

    /**
     * 荟亿家
     * @return string
     */
    public function getHuiyijiaData(){
        //获取三方的数据
        Log::record('getHuiyijiaData');
        $data = file_get_contents('php://input');
        Log::record($data);
        $wait_data = json_decode($data, true);
        $huiyijia_key = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($this->huiyijia_key, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        try {
            $rsa = GetDataBusiness::superLongPrivateKeyDecryptPublic($wait_data['data'], $huiyijia_key);
        } catch (\Exception $e) {
            //这里需要加控制，
            return "SUCCESS";
        }
        Log::record($rsa);
        $datas = json_decode($rsa, true);
        Log::record($datas);
        if ($datas['txnSts'] == "S" && $datas['transRate'] != null && $datas['tradeFlag'] == 0){
            try {
                $lib = new GetDataLib();
                $pos =  Db::name('pos')->where(['customer_no' => $datas['merchantNo']])->field('pos_sn')->find();
                if ($pos){
                    $datas['pos_sn'] = $pos['pos_sn'];
                    $wait_data = $lib->HuiyijiaData($datas);
                        $this->uploadflashdata($wait_data);
                    return "SUCCESS";
                }else{
                    return "SUCCESS";
                }

            } catch (\Exception $e) {
                return "SUCCESS";
            }
        }elseif ($datas['txnSts'] == "S" && $datas['transRate'] != null && $datas['tradeFlag'] == 2){
            $pos =  Db::name('pos')->where(['customer_no' => $datas['merchantNo']])->field('pos_sn')->find();
            try {
                //操作流量卡分成
                $apply = array(
                    "posSn" => $pos['pos_sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $datas['merchantNo'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $this->createOrderCode(),
                );
                $business = new FinanceBusiness();
                $business->operating_split($apply);
            }catch (\Exception $e) {
                return "SUCCESS";
            }
        }

        return "SUCCESS";
    }

    public function huiyijiaBinding(){
        //获取三方的数据
        Log::record('huiyijiaBinding');
        $datas = file_get_contents('php://input');
        Log::record($datas);
        $wait_data = json_decode($datas, true);
        $huiyijia_key = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($this->huiyijia_key, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        try {
            $rsa = GetDataBusiness::superLongPrivateKeyDecryptPublic($wait_data['data'], $huiyijia_key);
        } catch (\Exception $e) {
            //这里需要加控制，
            return "FAIL";
        }
        Log::record($rsa);
        $datas = json_decode($rsa, true);
        Log::record($datas);
        try {
            //1.SN表记录商户名和商户编号
            Db::name('pos')->where(['pos_sn' => $datas['deviceSn']])->update(['customer_no' => $datas['merchantNo'], 'merchants_name' => urldecode($datas['merchantName']), 'update_time' => time()]);
        } catch (\Exception $e) {
            // 这里需要加控制，
            return "FAIL";
        }
        return "SUCCESS";
    }


    public function huiyijiaSim(){
        //获取三方的数据
        Log::record('huiyijiaSim');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $wait_data = json_decode($datas, true);
        try {
            $rsa = GetDataBusiness::superLongPrivateKeyDecryptPublic($wait_data['data'], $this->wanLian_key);
        } catch (\Exception $e) {
            //这里需要加控制，
            return "FAIL";
        }
        Log::record($rsa);
        $datas = json_decode($rsa, true);
        Log::record($datas);
//        try {
//            $lib = new GetDataLib();
//            $wait_data = $lib->getWanlianSilver($datas);
//            if ($datas['tradeStatus'] == 'SUCCESS') {
//                $this->uploadflashdata($wait_data);
//            }
//            $return['code'] = "200";
//            $return['msg'] = "接受成功";
//        } catch (\Exception $e) {
//            $return['code'] = "120";
//            $return['msg'] = "数据处理失败~~~";
//        }
        return "SUCCESS";
    }


    /**
     * 沈阳王峰
     * @return string|void
     */
    public function getQianyibao()
    {
        //获取三方的数据
        Log::record('getQianyibao');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        try {
            if ($datas['action'] == "order") {
                $lib = new GetDataLib();
                $wait_data = $lib->dataQianyibao($datas);
                $this->uploadflashdata($wait_data);
                return "SUCCESS";
            } elseif ($datas['action'] == "activity") {
                //流量卡
                $pos = Db::name("pos")->where(array('customer_no' => $datas['merchant_id']))->find();

                //操作流量卡分成
                $apply = array(
                    "posSn" => $pos['pos_sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $pos['customer_no'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => date('Y-m-d H:i:s'),
                    "order_id" => $this->createOrderCode(),
                );
                $business = new FinanceBusiness();
                $business->operating_split($apply);
            }

        } catch (\Exception $e) {
            return "FALSE";
        }

    }


    /**
     * 国通
     * @return void
     */
    public function guoTongSim()
    {
        //获取三方的数据
        Log::record('guoTong');
        $data = file_get_contents('php://input');
        Log::record($data);
        $datas = json_decode($data, true);
        $data = $datas['reqdatajson'];
        $return['timestamp'] = time();
        $return['totcount'] = 0;
        $return['errormsg'] = "推送成功";
        $return['data'] = null;
        $return['errorcode'] = "00000";
        $return['datajson'] = null;
        try {
            $lib = new GetDataLib();
            $pos = Db::name("pos")->where(array('customer_no' => $data['mercid']))->find();

            //操作流量卡分成
            $apply = array(
                "posSn" => $pos['pos_sn'],
                "guaranteeCash" => 0,
                "actTime" => date("Y-m-d H:i:s", time()),
                "customerNo" => $pos['customer_no'],
                "brandNo" => "8362899668",
                "brandNoRelation" => "8360822033,8362899668",
                "tran_time" => date('Y-m-d H:i:s'),
                "order_id" => $this->createOrderCode(),
            );
            $business = new FinanceBusiness();
            $business->operating_split($apply);
        } catch (\Exception $e) {

        }
//        {"timestamp":1658460916,"totcount":0,"errormsg":"推送成功","data":null,"errorcode":"00000","datajson":null}
        return json($return);
    }

    /**
     * 创建订单编号
     * @return string
     */
    public function createOrderCode()
    {
        //订购日期
        $order_date = date('Y-m-d');
        //订单号码主体（YYYYMMDDHHIISSNNNNNNNN）
        $order_id_main = date('YmdHis') . rand(10000000, 99999999);
        //订单号码主体长度
        $order_id_len = strlen($order_id_main);
        $order_id_sum = 0;
        for ($i = 0; $i < $order_id_len; $i++) {
            $order_id_sum += (int)(substr($order_id_main, $i, 1));
        }
        //唯一订单号码（YYYYMMDDHHIISSNNNNNNNNCC）
        return $order_id_main . str_pad(strval((100 - $order_id_sum % 100) % 100), 2, '0', STR_PAD_LEFT);
    }




}
