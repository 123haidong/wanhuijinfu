<?php

namespace app\backend\Lib;


use Monolog\Handler\IFTTTHandler;
use think\facade\Db;
use think\helper\Str;

class GetData
{


    /**
     * 乐付畅捷数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataChangjie($data)
    {
        $datas = [];
        foreach ($data['dataList'] as $key => $value) {
            $datas[$key]['tran_time'] = $value['tranTime'];
            $datas[$key]['amount'] = round((float)$value['amount'] / 100, 2);
            $datas[$key]['service_charge_fee'] = $datas[$key]['amount'] - round((float)$value['settleAmount'] / 100, 2);
            $datas[$key]['card_type'] = $value['cardType'];
            $datas[$key]['order_id'] = $value['rrn'];
            $datas[$key]['rrn'] = $value['rrn'];
            $datas[$key]['pos_sn'] = $value['termSn'];
            $datas[$key]['merchantid'] = isset($value['merchantId']) ? $value['merchantId'] : "";
            $datas[$key]['merchant_name'] = isset($value['merchantName']) ? $value['merchantName'] : "";
            $datas[$key]['fee_type'] = $value['feeType'];
            if ($datas[$key]['fee_type'] == "Q") {
                if ($datas[$key]['amount'] > 1000) {
                    $datas[$key]['fee_type'] = "B";
                }
            } elseif ($datas[$key]['fee_type'] == "Y") {
                $datas[$key]['fee_type'] = "T";
            } else {
                $datas[$key]['fee_type'] = "B";
            }
            $datas[$key]['sys_resp_code'] = "success";
            $datas[$key]['category'] = 1;
            $datas[$key]['traceno'] = "";
        }
        return $datas;

    }


    /**
     * 杉德付宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataChambo($data)
    {
        $datas = [];
        foreach ($data['data'] as $key => $value) {
            $datas[$key]['tran_time'] = date("Y-m-d H:i:s", strtotime($value['sendDate']));
            $datas[$key]['amount'] = round((float)$value['transamt'] / 100, 2);
            $datas[$key]['service_charge_fee'] = round((float)$value['poundage'] / 100, 2);
            $datas[$key]['card_type'] = $value['crdTyp'];
            $datas[$key]['order_id'] = $value['mercSysNo'];
            $datas[$key]['rrn'] = $value['mercSysNo'];
            $datas[$key]['pos_sn'] = $value['posNum'];
            $datas[$key]['merchantid'] = isset($value['mercNum']) ? $value['mercNum'] : "";
            $datas[$key]['merchant_name'] = isset($value['mercName']) ? $value['mercName'] : "";
            $datas[$key]['fee_type'] = $value['mercFeeType'];
            if ($datas[$key]['fee_type'] == "支付宝" || $datas[$key]['fee_type'] == "微信") {
                $datas[$key]['fee_type'] = "Q";
            } elseif ($datas[$key]['fee_type'] == "双免") {
                $datas[$key]['fee_type'] = "YM";
            } else {
                $datas[$key]['fee_type'] = "B";
            }
            $datas[$key]['sys_resp_code'] = "success";
            $datas[$key]['category'] = 1;
            $datas[$key]['traceno'] = "";
        }
        return $datas;

    }

    /**
     * 乐榕付数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataHappyPay($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['orderTime'];
        $datas['amount'] = $data['orderAmount'] / 100;
        $datas['service_charge_fee'] = $data['orderAmount'] / 100 * $data['commission'] / 10000;
        $datas['card_type'] = 1;
        if (array_key_exists('withHoldAmount', $data)) {
            $datas['withhold_price'] = $data['withHoldAmount'] / 100;
        } else {
            $datas['withhold_price'] = 0;
        }
        if (isset($data['extraFee'])) {
            $datas['single_poundage'] = $data['extraFee'] / 1000000;
        }
//        switch ($data['cardType']) {
//            case 1:
//                $datas['card_type'] = 0;
//                break;
//            case 0 || 2 || 3 || 4 || 5 || 6:
//                $datas['card_type'] = 1;
//                break;
//        }
//        $datas['card_type'] = 1;
        $datas['order_id'] = $data['orderId'];
        $datas['rrn'] = $data['orderId'];
        if (isset($data['posCode'])) {
            $datas['pos_sn'] = $data['posCode'];
        } else {
            $datas['pos_sn'] = $data['merchantId'];
        }

        $datas['merchantid'] = isset($data['merchantId']) ? $data['merchantId'] : "";
        $datas['merchant_name'] = isset($data['cupsMerchantName']) ? $data['cupsMerchantName'] : "";

        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        if ($data['payType'] == 1 || $data['payType'] == 3) {//标准
            if ($data['commission'] > 38) {
                $datas['fee_type'] = "B";
            } else {//云闪付
                $datas['fee_type'] = "YM";
            }
            $data['payType'] = 1;
        } elseif ($data['payType'] == 4) {//快捷
            $data['payType'] = 6;
            $datas['fee_type'] = "QK";
        } elseif ($data['payType'] == 5) {//
            $data['payType'] = 1;
            if ($data['commission'] > 38) {
                $datas['fee_type'] = "Q";
            } else {//云闪付
                $datas['fee_type'] = "YM";
            }
        }
        $datas['category'] = 1;
        if (isset($data['feeType'])) {
            if ($data['feeType'] == '801') {
                $datas['category'] = 2;
            } elseif ($data['feeType'] == '800') {
                $datas['category'] = 3;
            }
        }

//        "error_msg":"成功","data":[{"orderId":"2311232016123370002","orderAmount":100000,"state":5,"merchantId":"123456","orderTime":"2024-01-02 20:16:14","refundAmount":0,"t0Flag":1,"billId":"20231123012000362547","settleAmount":9821,"settleState":1,"commission":60,"commissionAmount":19979,"withHoldAmount":19800,"feeType":"801","settleDate":"2024-01-02 20:16:14","bankAccount":"622************0875","bankName":"中国农业银行","maxFee":0,"maxFlag":0,"voucherInfo":"[]","cardId":"622*********7552","cardIdSign":"07e1576bd914ff79885e5ee7cafa1c87","feeData":"[{\"withHoldAmount\":19800,\"feeType\":\"800\",\"reqId\":\"happy20231123200345228021\"}]","extraFee":0,"nfcMobilePayFlag":0,"toBankTime":"1970-01-01 08:00:01","posCode":"9300016006","cardType":"2","payType":"3","errorCode":"0","stopAmount":0,"manualWithdrawFlag":0,"reqId":"happy2023112320034522802"}],"error_code":0,"trace_no":"231123201615727"}

        if ($data['state'] == 2 || $data['state'] == 5) {
            $datas['status'] = 5;
            $data_array[0] = $datas;
            return $data_array;
        } else {
            return false;
        }

    }


    /**
     * 汇付数据转换
     */
    public function dataGenTong($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmt'];
        $datas['service_charge_fee'] = $data['feeAmt'];//手续费
        $datas['card_type'] = 1;
        switch ($data['cardType']) {
            case "D":
                $datas['card_type'] = 0;
                break;
        }
        $datas['order_id'] = $data['ordId'];
        $datas['rrn'] = $data['ordId'];
        $datas['pos_sn'] = $data['devId'];
        $datas['merchantid'] = $data['merchId'];
        $datas['merchant_name'] = $data['merchName'];
        if ($data['transType'] == "CLOUDPAY" || $data['transType'] == "SMALLFREEPAY" && $datas['amount'] <= 1000) {//云闪付
            $datas['ProductType'] = 100;
            $datas['fee_type'] = "YM";
        } elseif ($data['transType'] == "WXQRPAY" || $data['transType'] == "ALIQRPAY" || $data['transType'] == "UNIONQRPAY") {//扫码交易
            if ($datas['amount'] <= 1000 && $data['transType'] == "UNIONQRPAY") {
                $datas['ProductType'] = 41;
                $datas['fee_type'] = "Q";
            } else {
                $datas['ProductType'] = 0;
                $datas['fee_type'] = "B";
            }
        } elseif ($data['transType'] == "VIPPAY" || $data['transType'] == "CARDPAY") {
            if ($data['gatherType'] == "VIP") {//标准
                $datas['ProductType'] = 0;
                $datas['fee_type'] = "B";
            } elseif ($data['gatherType'] == "NORMAL") {//特惠
                $datas['ProductType'] = 57;
                $datas['fee_type'] = "Q";
            }
        } elseif ($data['transType'] == "QUICKPAY") {
            $datas['ProductType'] = 57;
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['category'] = 1;

        if ($data['isActive'] == 1) {
            $datas['category'] = 2;
        }

        if (isset($data['isSim']) && $data['isSim'] > 0) {
            $datas['category'] = 3;
        }
        $datas['traceno'] = "";
        $datas['sys_resp_code'] = "success";
        if ($data['transType'] == 'CASH') {
            return false;
        } else {
            $data_array[0] = $datas;
            return $data_array;
        }


    }


    /**
     * 电银数据转换
     * @param $data
     * @return array
     */
    public function dataElectricSilver($data)
    {
        $datas = [];

        $datas['tran_time'] = urldecode($data['CreateTime']);
        $datas['amount'] = $data['OrderMoney'];
        $datas['service_charge_fee'] = $data['TradeHandlingCharge'];//手续费
        if ($data['CardType'] == 1) {//1.借记卡(乐刷)
            $datas['card_type'] = 0;//（畅捷）0：借记卡
        } else {//2.信用卡（乐刷）
            $datas['card_type'] = 1;//（畅捷）1：信用卡
        }

        if ($data['ProductType'] == 41 || $data['ProductType'] == 51 || $data['ProductType'] == 55 || $data['ProductType'] == 56) {
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }

        $datas['order_id'] = $data['OrderNumber'];
        $datas['pos_sn'] = $data['TerminalSN'];
        $datas['merchantid'] = $data['MemberCode'];
        $datas['merchant_name'] = urldecode($data['MerchantName']);

        $datas['category'] = 1;
        if ($data['OrderType'] == 1) {//代扣
            $datas['category'] = 2;
        }

        if ($data['IsCutCard'] == 1) {//流量卡
            $datas['category'] = 3;
        }
        $datas['rrn'] = $data['OrderNumber'];
        $datas['traceno'] = "";
        $datas['sys_resp_code'] = "success";

        $data_array[0] = $datas;
        return $data_array;


    }


    /**
     * 乐Epay数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function getEpayData($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['flowId'];
        $brush['rrn'] = $data['flowId'];
        $brush['merchantid'] = $data['customerNo'];
        $brush['tran_time'] = $data['createTime'];
        $brush['amount'] = $data['amount'];
        $brush['service_charge_fee'] = $data['orderHandFee'];
        //(交易类型，1-云闪付刷卡 2-云闪付快捷 3-刷卡 4-特惠 5-支付宝 6-畅享)(1-POS交易2-微信交易3-支付宝交易4-实名支付5-快捷支付6-银联扫码)
        if ($data['payType'] == 1 || $data['payType'] == 3 || $data['payType'] == 6) {//云闪付
            $brush['fee_type'] = "B";
        } elseif ($data['payType'] == 4 || $data['payType'] == 2) {//快捷
            $brush['fee_type'] = "QK";
        } elseif ($data['payType'] == 5) {//扫码
            $brush['fee_type'] = "Q";
        }
        if ($data['cardType'] == 1) {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }
        $brush['status'] = $data['transStatus'];
        $brush['pos_sn'] = $data['posTusn'];
        $brush['merchant_name'] = $data['customerName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }



    /**
     * 乐Epay数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataOpenPay($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = "haike".$data['orderNo'];
        $brush['rrn'] = "haike".$data['orderNo'];
        $brush['merchantid'] = $data['chnMerchNo'];
        $brush['tran_time'] = date('Y-m-d H:i:s',strtotime($data['transTime']));
        $brush['amount'] = $data['transAmount']/100;
        $brush['service_charge_fee'] = $brush['amount'] * $data['merchRate'] / 100;
        //"transType" :Integer,//交易类型，交易类型：1普通银⾏卡。3云闪付。4⽀付宝⼆维码。5微信⼆维码
        if ($data['transType'] == 1) {//云闪付
            $brush['fee_type'] = "B";
        } elseif ($data['transType'] == 4 || $data['transType'] == 5) {//快捷
            $brush['fee_type'] = "Q";
        } elseif ($data['transType'] == 3) {//扫码
            $brush['fee_type'] = "YM";
        }
        if ($data['cardType'] == 1) {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }
        $brush['status'] = "success";
        $brush['pos_sn'] = $data['terminalSn'];
        $brush['merchant_name'] = $data['chnMerchName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        $brush['traceno'] = "";
        $brush['withhold_price'] = 0;
        $brush['single_poundage'] = $data['merchD0SingleFee'] / 100;
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 乐Epay数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function TreasureData($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['posSn'] . $data['transTime'];
        $brush['rrn'] = $data['posSn'] . $data['transTime'];
        $brush['merchantid'] = $data['customerNo'];
        $time = str_split($data['transTime'], 10);
        $brush['tran_time'] = date('Y-m-d H:i:s', $time[0]);
        $brush['amount'] = $data['amount'];
        $brush['service_charge_fee'] = round((float)$data['amount'] * $data['rate'], 2);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['transType'] == 'DEBIT_BY_CARD' || $data['transType'] == 'CREDIT_BY_CARD') {//
            $brush['fee_type'] = "B";
        } elseif ($data['transType'] == 'WECHAT' || $data['transType'] == 'ALIPAY') {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['transType'] == 'CLOUD_PAY') {//云闪付
            $brush['fee_type'] = "YM";
        }
        if ($data['transType'] == 'DEBIT_BY_CARD') {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }
        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['posSn'];
        $brush['merchant_name'] = "";
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        if ($data['type'] == 'SIM_FEE') {
            $brush['category'] = 3;
        }

        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }



    /**
     * 恒付通数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataPayInfo($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['orderNo'];
        $brush['rrn'] = $data['orderNo'];
        $brush['merchantid'] = $data['merID'];
        $brush['tran_time'] = $data['payDate'];
        $brush['amount'] = $data['money']/100;
        $brush['service_charge_fee'] = ($brush['amount'] * $data['rate']);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['rate'] <= 0.0038) {//
            $brush['fee_type'] = "Q";
        }  else {
            $brush['fee_type'] = "B";
        }
        $brush['card_type'] = 1;


        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['sn'];
        $brush['merchant_name'] = $data['userName'];
        $brush['sys_resp_code'] = "success";
        $brush['single_poundage'] = 0;
        $brush['withhold_price'] = 0;

        $brush['category'] = 1;

        if ($data['businessType'] == "2") {
            $brush['withhold_price'] = $brush['amount'];
            $brush['category'] = 2;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 至尊宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataSupremeTreasure($data)
    {
//        {"id":1022145264229679104,"deviceType":"55","deviceCode":"00002402012981433519","merchantCode":"220222759492790","merchantName":"\u5f20\u5f71","merchantPhone":"170****2557","tradeAmount":892,"singleFee":0,"tradeRate":0.003,"tradeTime":"2024-09-21 13:50:51","tradeStatus":"1","rateType":"41","pan":null,"tradeFee":2.68,"settAmount":889.32,"modifyTime":"2024-09-21 14:10:17","tradeRemark":"\u301000\u3011\u4ea4\u6613\u652f\u4ed8\u6210\u529f","trafficSingleFee":null,"activityCouponFee":null,"tradeType":"10","settStatus":"1","variableTradeRate":0,"variableTradeRate2":0,"variableTradeRate3":0,"excellentTradeRate":0,"rateCapping":null}
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['id'];
        $brush['rrn'] = $data['id'];
        $brush['merchantid'] = $data['merchantCode'];
        $brush['tran_time'] = $data['tradeTime'];
        $brush['amount'] = $data['tradeAmount'];
        $brush['service_charge_fee'] = $data['tradeFee'];
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['tradeRate'] <= 0.0038) {//
            $brush['fee_type'] = "Q";
        } else {
            $brush['fee_type'] = "B";
        }
        $brush['card_type'] = 1;
        if ($data['tradeRate'] == 20) {
            $brush['card_type'] = 0;
        }
        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['deviceCode'];
        $brush['merchant_name'] = $data['merchantName'];
        $brush['sys_resp_code'] = "success";
        $brush['single_poundage'] = $data['singleFee'];
        $brush['withhold_price'] = 0;

        $brush['category'] = 1;
        if ($data['trafficSingleFee'] > 0) {
            $brush['withhold_price'] = $data['trafficSingleFee'];
            $brush['category'] = 3;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 乐Epay数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function OpenShop($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['agentOrderId'];
        $brush['rrn'] = $data['agentOrderId'];
        $brush['merchantid'] = $data['userId'];
        $brush['tran_time'] = $data['completeDate'];
        $brush['amount'] = $data['orderAmount'];
        $brush['service_charge_fee'] = round((float)$data['orderAmount'] * $data['trxFeeRadio'], 2);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['mposTrxType'] == 'FLASH') {//
            $brush['fee_type'] = "YM";
        } else {
            $brush['fee_type'] = "B";
        }

        if ($data['payOrderFlag'] == 3) {//
            $brush['fee_type'] = "T";
        }

        if ($data['onlineCardType'] == 'DEBIT') {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }
        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['tusn'];
        $brush['merchant_name'] = $data['userName'];
        $brush['sys_resp_code'] = "success";
        $brush['single_poundage'] = $data['singleFee'];
        $brush['withhold_price'] = 0;

        $brush['category'] = 1;
        if ($data['deposit'] == $data['orderAmount']) {
            $brush['withhold_price'] = $data['deposit'];
            $brush['category'] = 2;
        }
        if ($data['simFee'] > 0) {
            $brush['withhold_price'] = $data['simFee'];
            $brush['category'] = 3;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 乐Epay数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function OpenShopScan($data)
    {
        $brush = [];
        $brush['order_id'] = $data['orderNo'];
        $brush['rrn'] = $data['orderNo'];
        $brush['merchantid'] = $data['userId'];
        $brush['tran_time'] = $data['completeDate'];
        $brush['amount'] = $data['orderAmount'];
        $brush['service_charge_fee'] = round((float)$data['orderAmount'] * $data['trxFeeRadio'], 2);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
//        $brush['fee_type'] = "Q";
        if ($data['orderAmount'] > 1000 && $data['appType'] == "UNIONPAY"){
            $brush['fee_type'] = "B";
        } else {
            $brush['fee_type'] = "Q";
        }
        $brush['card_type'] = 1;
        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['sn'];
        $brush['merchant_name'] = $data['realName'];
        $brush['sys_resp_code'] = "success";
        $brush['single_poundage'] = $data['singleFee'];
        $brush['category'] = 1;
        $brush['withhold_price'] = 0;
//        if ($data['deposit'] == $data['orderAmount']) {
//            $brush['withhold_price'] = $data['deposit'];
//            $brush['category'] = 2;
//        }
        if ($data['simFee'] > 0) {
            $brush['withhold_price'] =$data['simFee'];
            $brush['category'] = 3;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 合收银（SM4）
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function OpenCombinedCash($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['agentOrderId'];
        $brush['rrn'] = $data['agentOrderId'];
        $brush['merchantid'] = $data['memberNo'];
        $brush['tran_time'] = date('Y-m-d H:i:s');
        $brush['amount'] = $data['orderAmount'];
        $brush['service_charge_fee'] = round((float)$data['orderAmount'] * $data['memberFeeRate'], 2);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['posTradeType'] == 'POS_FLASH') {//
            $brush['fee_type'] = "YM";
        } elseif ($data['posTradeType'] == 'WXPAY' || $data['posTradeType'] == 'ALIPAY' || $data['posTradeType'] == 'UNIONPAY') {
            $brush['fee_type'] = "Q";
        } else {
            $brush['fee_type'] = "B";
        }


        if ($data['posTradeType'] == 'POS_DEBIT') {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }
        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['tusn'];
        $brush['merchant_name'] = $data['realName'];
        $brush['sys_resp_code'] = "success";
        $brush['single_poundage'] = $data['singleFee'];

        $brush['category'] = 1;
        if ($data['firstPay'] > 0) {
            $brush['category'] = 2;
        }
        if ($data['simFee'] > 0) {
            $brush['category'] = 3;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 快汇宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function XinCheckstand($data)
    {

        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['payOrderId'];
        $brush['rrn'] = $data['payOrderId'];
        $brush['merchantid'] = $data['mchNo'];
        $brush['tran_time'] = date('Y-m-d H:i:s',$data['successTime']/1000);
        $brush['amount'] = $data['amount']/100;
        $brush['service_charge_fee'] = $data['mchFeeAmount'];
        if ($data['wayCode'] == "QUICK_PAY"){
            $brush['fee_type'] = "B";
        }elseif ($data['wayCode'] == "ZJYSF_FQ" || $data['wayCode'] == "ZJYSF_FQ2"){
            return false;
        }elseif ($data['wayCode'] == "WX_JSAPI" || $data['wayCode'] == "ALI_JSAPI"){
            $brush['fee_type'] = "Q";
        }elseif ($data['wayCode'] == "UNION_JSAPI"){
            if ($brush['amount']<=1000){
                $brush['fee_type'] = "Q";
            }else{
                $brush['fee_type'] = "B";
            }
        }
        $brush['withhold_price'] = 0;
        $brush['card_type'] = 1;
        $brush['status'] = "success";

        $brush['pos_sn'] = $data['snCode'];
        $brush['merchant_name'] = "未知商户";
        $brush['sys_resp_code'] = "success";
        $brush['single_poundage'] = $data['strategySnapshot']['fixedFeeAmt'];
        $brush['category'] = 1;
        $brush['traceno'] = "";
        $datas[0] = $brush;

        return $datas;
    }


    /**
     * 胜钱乐
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function Chanlac($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['stlBillNo'];
        $brush['rrn'] = $data['stlBillNo'];
        $brush['merchantid'] = $data['merchantId'];
        $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['txnTime']));
        $brush['amount'] = $data['amt'] / 100;
        $brush['service_charge_fee'] = $data['fee'];
        $pay_type = json_decode($data['extData'], true);
        $brush['fee_type'] = "B";
        if ($data['feeRate'] <= 0.0038) {
            $brush['fee_type'] = "Q";
        }

        $brush['card_type'] = 1;
        if ($pay_type['cardType'] == 'DC') {
            $brush['card_type'] = 0;
        }
        $brush['status'] = "success";;
        $brush['pos_sn'] = $pay_type['sn'];
        $brush['merchant_name'] = $pay_type['merchantName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 胜钱乐
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function ShengFuTong($data)
    {
        $brush = $data;
        //Epay 数据转为乐刷数据
        $brush['rrn'] = $data['order_id'];
        $brush['service_charge_fee'] = $data['fee'];
        $brush['status'] = "success";;
        $brush['sys_resp_code'] = "success";
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }



    /**
     * 合利宝（AES）
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function HelibaultData($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['orderNo'];
        $brush['rrn'] = $data['orderNo'];
        $brush['merchantid'] = $data['merchantNo'];
        $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['orderTime']));
        $brush['amount'] = $data['orderAmt'];
        $brush['service_charge_fee'] = round((float)$data['orderAmt'] * $data['feeRate'], 2);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['transType'] == 'pos') {//
            $brush['fee_type'] = "B";
        } elseif ($data['transType'] == 'wechat' || $data['transType'] == 'alipay') {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['transType'] == 'flash') {//云闪付
            if ($data['orderAmt'] <= 1000) {
                $brush['fee_type'] = "YM";
            } else {
                $brush['fee_type'] = "B";
            }
        } elseif ($data['transType'] == 'unionscan') {
            if ($data['orderAmt'] <= 1000) {
                $brush['fee_type'] = "Q";
            } else {
                $brush['fee_type'] = "B";
            }
        }

        if ($data['isVip'] == "Y") {
            $brush['fee_type'] = "T";
        }
        $brush['card_type'] = 1;
        if (array_key_exists("cardType", $data)) {
            if ($data['cardType'] == 'debit') {
                $brush['card_type'] = 0;
            }
        }


        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['terminalNo'];
        $brush['merchant_name'] = $data['merchantName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        if ($data["simcardFee"] > 10) {
            $brush['category'] = 3;
        }

        if ($data["serviceFee"] > 10) {
            $brush['category'] = 2;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        if ($data['orderStatus'] == 'N') {
            return false;
        }
        return $datas;
    }

    /**
     * 电银付
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function electronicBankPayment($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['orderNo'];
        $brush['rrn'] = $data['orderNo'];
        $merchants = explode('/', $data['merchantName']);
        $brush['merchantid'] = $merchants[0];
        $time = $data['transTime']/1000;

        $brush['tran_time'] = date('Y-m-d H:i:s', $time);


        $brush['amount'] = $data['transAmt'];
        $brush['service_charge_fee'] = round((float)$data['transAmt'] * $data['rate'] / 100, 2);
        //(交易类型 DEBIT_BY_CARD:借记卡，CREDIT_BY_CARD:贷记卡，WECHAT:微信，ALIPAY:支付宝，CLOUD_PAY:云闪付（默认贷记卡）)
        if ($data['transType'] == 41 || $data['transType'] == 51|| $data['transType'] == 55|| $data['transType'] == 56) {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['transType'] == 65 || $data['transType'] == 66) {//云闪付
            $brush['fee_type'] = "YM";
        } else{
            $brush['fee_type'] = "B";
        }
        $brush['card_type'] = 1;
        if ($data['transType'] == 1) {
            $brush['card_type'] = 0;
        }
        $brush['status'] = "success";
        $brush['pos_sn'] = $data['posSn'];
        $brush['merchant_name'] = $merchants[1];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        $brush['withhold_price'] = 0;
        if ($data["orderType"] == 2) {
            $brush['category'] = 3;
            $brush['withhold_price'] = $data['cutCardMoney'];
        }elseif ($data["orderType"] == 1){
            $brush['withhold_price'] = $data['transAmt'];
            $brush['category'] = 2;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 拉卡拉交易添加数据表
     * @param $data
     * @return void
     */
    public function LacaraData($data)
    {
        $brush = [];
        $brush['order_id'] = $data['orderNo'];
        $brush['rrn'] = $data['orderNo'];
        $brush['merchantid'] = $data['externalCustomerNo'];//外部商户编号
        $brush['customerNo'] = $data['customerNo'];//内部商户编号
        $brush['tran_time'] = $data['transTime'];
        $brush['amount'] = $data['amount'] / 100;
//        $brush['fee_type'] = $data['extTransCode'];
        if ($data['extTransCode'] == '012401') {//扫码
            $brush['fee_type'] = "Q";
        } else {//
            $brush['fee_type'] = "B";
        }

        if ($data['transCardType'] == "00") {
            $brush['card_type'] = 0;//贷记卡
        } else {
            $brush['card_type'] = 1;//贷记卡
        }
        $brush['customerName'] = $data['customerName'];
        $brush['legalName'] = $data['legalName'];
        $brush['pos_sn'] = $data['posSn'];
        $brush['sys_resp_code'] = "success";
        $brush['merchant_name'] = $data['customerName'];
        $brush['withhold_price'] = 0;
        if ($data['type'] == "TRANS"){
            $brush['category'] = 1;
        }elseif($data['type'] = "DEPOSIT"){
            $brush['withhold_price'] = $brush['amount'];
            $brush['category'] = 2;
        }

        $brush['traceno'] = "";
        Db::name("lacara_deal")->insert($brush);
    }


    /**
     * 拉卡拉（梦想+）
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function LacaraDream($data)
    {
        $brush = [];
        $brush['order_id'] = $data['logNo'];
        $brush['rrn'] = $data['logNo'];
        $brush['merchantid'] = $data['mercId'];
        $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['txnTm']));
        $brush['amount'] = $data['txnAmt'];
        $brush['service_charge_fee'] = $data['mercFee'];

        if ($data['rateCd'] == 'JJK' || $data['rateCd'] == 'DJK') {//
            $brush['fee_type'] = "B";
        } elseif ($data['rateCd'] == 'WX' || $data['rateCd'] == 'ALI') {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['rateCd'] == 'UN') {//扫码
            if ($brush['amount'] <= 1000) {
                $brush['fee_type'] = "Q";
            } else {
                $brush['fee_type'] = "B";
            }
        }


        if ($data['crdFlg'] == '05') {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }
        $brush['pos_sn'] = $data['snNo'];
        $brush['status'] = "success";;
        $brush['sys_resp_code'] = "success";
        $brush['merchant_name'] = " ";
        $brush['category'] = 1;
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }

    public function jsonFormatting($data)
    {
        // 将urlencode的内容进行urldecode
        $data = urldecode($data);

        // 缩进处理
        $ret = '';
        $pos = 0;
        $length = strlen($data);
        $indent = isset($indent) ? $indent : '    ';
        $newline = "\n";
        $prevchar = '';
        $outofquotes = true;
        for ($i = 0; $i <= $length; $i++) {
            $char = substr($data, $i, 1);
            if ($char == '"' && $prevchar != '\\') {
                $outofquotes = !$outofquotes;
            } elseif (($char == '}' || $char == ']') && $outofquotes) {
                $ret .= $newline;
                $pos--;
                for ($j = 0; $j < $pos; $j++) {
                    $ret .= $indent;
                }
            }
            $ret .= $char;
            if (($char == ',' || $char == '{' || $char == '[') && $outofquotes) {
                $ret .= $newline;
                if ($char == '{' || $char == '[') {
                    $pos++;
                }

                for ($j = 0; $j < $pos; $j++) {
                    $ret .= $indent;
                }
            }

            $prevchar = $char;
        }
        return $ret;
    }


    /**
     * 杉德数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function ChineseFirData($data)
    {
        $brush = [];
        $data = $this->jsonFormatting($data);
        $data = preg_replace('/[\x00-\x1F\x80-\x9F]/u', '', trim($data));
        $data = json_decode($data, true);
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['tradeNumber'];
        $brush['rrn'] = $data['tradeNumber'];
        $brush['merchantid'] = $data['mercNum'];
        $brush['tran_time'] = date('Y-m-d H:i:s', $data['tradeTime'] / 1000);
        $brush['amount'] = $data['money'] / 100;
        $brush['service_charge_fee'] = $data['fee'];
        //(交易类型，1-云闪付刷卡 2-云闪付快捷 3-刷卡 4-特惠 5-支付宝 6-畅享)(1-POS交易2-微信交易3-支付宝交易4-实名支付5-快捷支付6-银联扫码)
        if ($data['tradeType'] == "tradeType") {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['tradeType'] == "yun_pay" || $data['tradeType'] == "wrnt") {//云闪付
            $brush['fee_type'] = "YM";
        } else {//扫码
            $brush['fee_type'] = "B";
        }
        $brush['card_type'] = 1;
        if (isset($data['cardType'])) {
            if ($data['cardType'] == '00') {
                $brush['card_type'] = 0;
            }
        }
        $brush['status'] = "success";
        $brush['pos_sn'] = $data['posNum'];
        $brush['merchant_name'] = $data['mercName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;
    }


    /**
     * 联动（优POS）数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataLinkage($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['localDate'] . " " . $data['localTime'];
        $datas['amount'] = $data['amount'] / 100;
        $datas['service_charge_fee'] = $data['tradeCharges'] / 100;
        if (!isset($data['cardType'])) {
            $datas['card_type'] = 1;
        } else {
            switch ($data['cardType']) {
                case 1:
                    $datas['card_type'] = 0;
                    break;
                case 2:
                    $datas['card_type'] = 1;
                    break;
            }
        }


        $datas['pos_sn'] = $data['sn'];
        $datas['merchantid'] = $data['merNo'];
        $datas['order_id'] = $data['serial'];
        $datas['rrn'] = $data['serial'];
        $datas['merchant_name'] = $data['merName'];

        if ($data['isYsf'] == 1 && $datas['amount'] <= 1000) {
            $datas['fee_type'] = "YM";
        } else {
            $datas['fee_type'] = "B";
        }
        if ($data['payType'] == 2 || $data['payType'] == 3 || $data['payType'] == 1) {
            if ($data['payType'] == 1 && $datas['amount'] > 1000) {
                $datas['fee_type'] = "B";
            } else {
                $datas['fee_type'] = "Q";
            }
        }
        if ($data['merRateType'] == 3 && !isset($data['binBankId'])) {
            $datas['fee_type'] = "T";
        }
        $datas['category'] = 1;
        if ($data['msgType'] == "Y007") {
            $datas['category'] = 2;
        } elseif ($data['msgType'] == "S007") {
            $datas['category'] = 3;
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 摘星
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataPickingStars($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['createTime'];
        $datas['amount'] = $data['amount'];
        $datas['service_charge_fee'] = $data['amount'] * $data['rate']/100;
        $datas['card_type'] = 1;
        if ($data['cardType'] == "DEBIT"){
            $datas['card_type'] = 0;
        }
        $datas['pos_sn'] = $data['posSn'];
        $datas['merchantid'] = $data['customerNo'];
        $datas['order_id'] = $data['flowId'];
        $datas['rrn'] = $data['flowId'];
        $datas['merchant_name'] = $data['customerName'];

        if ($data['rate'] <= 0.38) {
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = $data['withdrawFee'];
        $datas['category'] = 1;
        if ($data['depositAmt'] > 0) {
            $datas['withhold_price'] = $data['depositAmt'];
            $datas['category'] = 2;
        }
        if ($data['simAmt'] > 0) {
            $datas['withhold_price'] = $data['simAmt'];
            $datas['category'] = 3;
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 嘉联
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataJiaLian($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['trans_time'];
        $datas['amount'] = $data['amount'] / 100;
        $datas['service_charge_fee'] = $data['fee_amount'] / 100;
        switch ($data['pay_type']) {
            case "01" || "11" || "12" || "02":
                $datas['fee_type'] = "B";
                break;
            case "03" || "30" || "31":
                $datas['fee_type'] = "Q";
                break;
        }
        $datas['card_type'] = 1;
        $datas['order_id'] = $data['order_id'];
        $datas['rrn'] = $data['order_id'];
        $datas['pos_sn'] = $data['pos_sn'];
        $datas['merchantid'] = $data['merch_no'];
        $datas['merchant_name'] = " ";
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $data_wait[0] = $datas;
        return $data_wait;
    }


    /**
     * 随行付
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataAccompanying($data)
    {
        $datas = [];
        $datas['tran_time'] =date('Y-m-d H:i:s',strtotime($data['days'].$data['times']));
        $datas['amount'] = $data['tranAmt'];
        $datas['service_charge_fee'] = $data['tranAmt'] * $data['feeRate'] / 100;

        if ($data['tradeType'] == "01") {
            $datas['card_type'] = 0;
        } else {
            $datas['card_type'] = 1;
        }

        $datas['fee_type'] = 'B';

        $datas['order_id'] = $data['tranId'];
        $datas['rrn'] = $data['tranId'];
        $datas['pos_sn'] = $data['snk'];
        $datas['merchantid'] = $data['merchantId'];
        $datas['merchant_name'] = "";
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $datas['single_poundage'] = $data['actualSettlementFee'];
        $data_wait[0] = $datas;
        return $data_wait;
    }


    /**
     * 乐优付
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function LeYouFu($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmt'];
        $datas['service_charge_fee'] = $data['transAmt'] * $data['rate'] / 100;

        if ($data['transType'] == 1) {
            $datas['card_type'] = 0;
        } else {
            $datas['card_type'] = 1;
        }

        if ($data['transType'] == 65 || $data['transType'] == 65) {
            $datas['card_type'] = 'YM';
        } elseif ($data['transType'] == 41 || $data['transType'] == 51 || $data['transType'] == 55 || $data['transType'] == 56) {
            $datas['fee_type'] = 'Q';
        } elseif ($data['transType'] == 1 || $data['transType'] == 2 || $data['transType'] == 3 || $data['transType'] == 57 || $data['transType'] == 58) {
            $datas['fee_type'] = 'B';
        } else {
            $datas['fee_type'] = 'QK';
        }
        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['posSn'];
        $merchantName = explode("/", $data['merchantName']);
        $datas['merchantid'] = $merchantName[0];
        $datas['merchant_name'] = $merchantName[1];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['orderType'] == 1) {
            $datas['category'] = 2;
        }

        if ($data['cutCardMoney'] > 0) {
            $datas['category'] = 3;
        }
        $data_wait[0] = $datas;
        return $data_wait;
    }

    /**
     * 收付呗数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataReceipts($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['tradeDate'];
        $datas['amount'] = $data['amount'] / 100;
        $datas['service_charge_fee'] = ($data['amount'] / 100 * $data['tradeRate'] / 10000);
        $datas['card_type'] = 1;
//        if ($data['cardType'] == 0) {
//            $datas['card_type'] = 0;
//        }
        $datas['order_id'] = $data['orderCode'];
        $datas['rrn'] = $data['orderCode'];
        $datas['pos_sn'] = $data['posCode'];
        $datas['merchantid'] = $data['customerNo'];
        $datas['merchant_name'] = $data['merchantName'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;

        if ($data['nfcMobilePayFlag'] == 1 && $data['tradeRate'] == 38) {
            $datas['fee_type'] = "YM";
        } else {
            $datas['fee_type'] = "B";
        }
        if ($data['payType'] == 1 || $data['payType'] == 2 || $data['payType'] == 5) {
            $datas['fee_type'] = "Q";
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 融和通数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataRongHeTong($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmount'];
        $datas['service_charge_fee'] = ($data['transAmount']  * $data['transRate']);
        $datas['card_type'] = 1;
        if ($data['cardType'] == "DEBIT") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['transOrderNo'];
        $datas['rrn'] = $data['transOrderNo'];
        $datas['pos_sn'] = $data['terminalId'];
        $datas['merchantid'] = $data['merchantNo'];
        $datas['merchant_name'] = $data['merchantName'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;

        if ($data['groupType'] == "POS_STANDARD" || $data['groupType'] == "POS_VIP" || $data['groupType'] == "CLOUD_QUICK_PASS" || $data['groupType'] == "YL_CODE_MORE" || $data['groupType'] == "YL_JSAPI_MORE") {
            $datas['fee_type'] = "B";
        } else {
            $datas['fee_type'] = "Q";
        }
        if ($data['serviceFeeFalg'] == 1){
            $datas['category'] = 2;
        }
        if ($data['flowFeeFlag'] == 1){
            $datas['category'] = 3;
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 恒运通数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataConstant($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['trade_time'];
        $datas['amount'] = $data['trade_total'];
        $datas['service_charge_fee'] = $data['trade_total'] * $data['trade_rate'] / 100;
        $datas['card_type'] = 1;
//        if ($data['card_type'] == 2) {
//            $datas['card_type'] = 0;
//        }
        $datas['order_id'] = $data['trade_order'];
        $datas['rrn'] = $data['trade_order'];
        $datas['pos_sn'] = $data['pos_sn'];
        $datas['merchantid'] = $data['merchant_no'];
        $datas['merchant_name'] = $data['mer_name'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['trade_type'] == 4 && $data['trade_total'] <= 1000) {
            $datas['fee_type'] = "YM";
        } elseif ($data['trade_type'] == 5 || $data['trade_type'] == 6 || $data['trade_type'] == 3) {
            if ($data['trade_type'] == 3 && $data['trade_total'] > 1000) {
                $datas['fee_type'] = "B";
            } else {
                $datas['fee_type'] = "Q";
            }
        } else {
            $datas['fee_type'] = "B";
        }
        if ($data['frooze_type'] == 1) {
            $datas['category'] = 2;
        } elseif ($data['frooze_type'] == 2) {
            $datas['category'] = 3;
        } elseif ($data['frooze_type'] == 0 || $data['frooze_type'] == 3) {
            $datas['category'] = 1;
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     *合利宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataTreasure($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['finishDate'];
        $datas['amount'] = $data['orderAmount'];
        $datas['service_charge_fee'] = ($data['orderAmount'] * $data['memberFeeRate']);
        switch ($data['posTradeType']) {
            case 'POS_DEBIT':
                $datas['card_type'] = 0;
                $datas['fee_type'] = "B";
                break;
            case 'POS_CREDIT':
                $datas['card_type'] = 1;
                $datas['fee_type'] = "B";
                break;
            case 'POS_FLASH':
                $datas['card_type'] = 1;
                $datas['fee_type'] = "YM";
                break;
            case 'WXPAY' || 'ALIPAY' || 'UNIONPAY':
                $datas['card_type'] = 1;
                $datas['fee_type'] = "Q";
                break;
        }
        $datas['order_id'] = $data['agentOrderId'];
        $datas['rrn'] = $data['agentOrderId'];
        $datas['pos_sn'] = $data['tusn'];
        $datas['merchantid'] = $data['memberNo'];
        $datas['merchant_name'] = $data['realName'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['orderStatus'] == 'SUCCESS') {
            $data_wait[0] = $datas;
            return $data_wait;
        } else {
            return false;
        }

    }


    /**
     *杉德付宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataPayTreasure($value)
    {

        $datas = [];

        if ($value['tradeStatus'] == 1) {
            $datas['tran_time'] = $value['tradeTime'];
            $datas['amount'] = $value['tradeAmount'];
            $datas['service_charge_fee'] = $value['tradeAmount'] * $value['tradeRate'];

            $datas['card_type'] = 1;

            $datas['order_id'] = $value['id'];
            $datas['rrn'] = $value['id'];
            $datas['pos_sn'] = $value['deviceCode'];
            $datas['merchantid'] = isset($value['merchantCode']) ? $value['merchantCode'] : "";
            $datas['merchant_name'] = isset($value['merchantName']) ? $value['merchantName'] : "";

            if ($value['rateType'] == 2 || $value['rateType'] == 4) {
                if ($value['tradeRate'] > 0.0038) {
                    $datas['fee_type'] = "B";
                } else {
                    $datas['fee_type'] = "YM";
                }
            } elseif ($value['rateType'] == 3) {
                $datas['fee_type'] = "Q";
            } else{
                $datas['fee_type'] = "B";
            }
            $datas['sys_resp_code'] = "success";
            $datas['category'] = 1;
            $datas['traceno'] = "";
            if ($value['singleFee'] > 30) {
                $datas['category'] = 3;
            }
        }

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     *杉德付宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataCardFriend($value)
    {
//        {"crdTyp":"1","depositAmt":0,"mercFeeType":"双免","mercName":"青岛市市北区小云皮具店","mercNum":"801452000040357","mercSysNo":"231016680329","posNum":"00003202Q8624750038597","poundage":17,"sendDate":"20231016133818","simFee":0,"transamt":4500}

        $datas = [];
        $datas['tran_time'] = date('Y-m-d H:i:s', strtotime($value['sendDate']));
        $datas['amount'] = $value['transamt'] / 100;
        $datas['service_charge_fee'] = $value['poundage'] / 100;

        $datas['card_type'] = 1;
        if ($value['crdTyp'] == 0) {
            $datas['card_type'] = 0;
        }

        $datas['order_id'] = $value['mercSysNo'];
        $datas['rrn'] = $value['mercSysNo'];
        $datas['pos_sn'] = $value['posNum'];
        $datas['merchantid'] = isset($value['mercNum']) ? $value['mercNum'] : "";
        $datas['merchant_name'] = isset($value['mercName']) ? $value['mercName'] : "";

        if ($value['mercFeeType'] == "微信" || $value['mercFeeType'] == "支付宝") {

            $datas['fee_type'] = "Q";

        } elseif ($value['mercFeeType'] == "双免") {
            $datas['fee_type'] = "YM";
        } elseif ($value['mercFeeType'] == "云闪付" || $value['mercFeeType'] == "刷卡") {
            $datas['fee_type'] = "B";
        }
        $datas['sys_resp_code'] = "success";
        $datas['category'] = 1;
        $datas['traceno'] = "";
        if (array_key_exists("depositAmt", $value)) {
            if ($value['depositAmt'] > 0) {
                $datas['category'] = 2;
            }
        }
        if (array_key_exists("simFee", $value)) {
            if ($value['simFee'] > 0) {
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 电银云POS数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataConversion($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['pay_time'];
        $datas['amount'] = $data['tran_amount'];
        $datas['service_charge_fee'] = $data['tran_amount'] * $data['tard_rate'] / 100;
        switch ($data['order_type']) {
            case 0:
                $datas['card_type'] = 0;
                $datas['fee_type'] = "B";
                break;
            case 1:
                $datas['card_type'] = 1;
                $datas['fee_type'] = "B";
                break;
            case 2 || 3 || 4:
                $datas['card_type'] = 1;
                $datas['fee_type'] = "Q";
                break;
        }
        if ($data['order_type'] == 2) {
            if ($datas['amount'] <= 1000) {
                $datas['fee_type'] = "Q";
            } else {
                $datas['fee_type'] = "B";
            }
        }
        if ($data['is_ysf'] == 0 && $datas['amount'] <= 1000) {
            $datas['fee_type'] = "YM";
        }
        $datas['order_id'] = $data['order_no'];
        $datas['rrn'] = $data['order_no'];
        $datas['pos_sn'] = $data['masn'];
        $datas['merchantid'] = $data['merc_id'];
        $datas['merchant_name'] = $data['merc_name'];
        $datas['category'] = 1;
        if ($data['is_first'] == 1) {
            $datas['category'] = 2;
        }

        if ($data['action'] == "machine_bind") {
            $datas['is_apply'] = 2;
        }

        if ($data['is_first'] == 2) {
            $datas['category'] = 3;
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";

        $data_wait[0] = $datas;
        return $data_wait;
    }


    /**
     * 易收呗
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataEasyAccept($data)
    {
        $datas = [];
        $datas['tran_time'] = date("Y-m-d H:i:s", strtotime($data['createTime']));
        $datas['amount'] = $data['amount'] / 100;
        $datas['service_charge_fee'] = ($data['amount'] * $data['txnRate'] / 10000);
        switch ($data['cardType']) {
            case 1:
                $datas['card_type'] = 0;
                break;
            case 2:
                $datas['card_type'] = 1;
                break;
        }
        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['TUSN'];
        $datas['merchantid'] = $data['customerNo'];
        $datas['merchant_name'] = $data['customerName'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        if ($data['txnType'] == 7) {
            $datas['fee_type'] = "YM";
        } elseif ($data['txnType'] == 5) {
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['category'] = 1;
        if ($data['orderType'] == 2) {
            $datas['category'] = 2;
        }
        if ($data['simFlag'] == 1) {
            $datas['category'] = 3;
        }
        if ($data['cardType'] == 1 || $data['cardType'] == 2) {
            $data_wait[0] = $datas;
            return $data_wait;
        } else {
            return false;
        }
    }


    /**
     * 直连483互通数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function eachOtherDataConversion($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['host_date'] . $data['host_time'];
        $addi = $data['addi_amount'] / $data['amnount'];
        if ($addi >= 0.01) {
            $data['addi_amount'] = $data['addi_amount'] - 3;
        }
        $datas['amount'] = $data['amnount'];
        $datas['service_charge_fee'] = $data['addi_amount'];

//        if ($data['card_type'] == 1) {
//            $datas['card_type'] = 0;
//        } else {
//            $datas['card_type'] = 1;
//        }
        $datas['card_type'] = 1;
        if ($data['card_type'] == 7 || $data['card_type'] == 8) {
            $datas['fee_type'] = "Q";
        } else {
            if ($data['card_type'] == 5 && $data['amnount'] < 1000) {
                $datas['fee_type'] = "YM";
            } else {
                $datas['fee_type'] = "B";
            }

        }

        $datas['order_id'] = $data['pos_sn'] . $data['host_date'] . $data['host_time'];

        $datas['rrn'] = $data['pos_sn'] . $data['host_date'] . $data['host_time'];
        $datas['pos_sn'] = $data['pos_sn'];
        $datas['merchant_name'] = $data['chl_merchant_name'];
        $datas['merchantid'] = $data['chl_merchant_no'];
        $datas['category'] = 1;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['withhold_price'] = 0;
        if (isset($data['tran_sim']) && $data['tran_sim'] == 1) {
            $datas['category'] = 3;
        }

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 优付数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataBestPay($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['createTime'];
        $datas['amount'] = $data['txnAmount'] / 100;
        $datas['service_charge_fee'] = ($datas['amount'] * $data['txnRate']);
        $datas['card_type'] = 1;
        if ($data['cardType'] == 1) {
            $datas['card_type'] = 0;
        }

        if ($data['transTypeInt'] == 3 && $data['txnRate'] < 0.0039) {
            $datas['fee_type'] = "YM";
        } elseif ($data['transTypeInt'] == 2 || $data['transTypeInt'] == 4 || $data['transTypeInt'] == 5) {
            if ($data['transTypeInt'] == 2 && $datas['amount'] > 1000) {
                $datas['fee_type'] = "B";
            } else {
                $datas['fee_type'] = "Q";
            }
        } elseif ($data['transTypeInt'] == 6) {
            if ($data['txnRate'] < 0.0051) {
                $datas['fee_type'] = "T";
            } else {
                $datas['fee_type'] = "B";
            }
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchant_name'] = $data['payMerchantName'];
        $datas['merchantid'] = $data['payMerchantCode'];

        $datas['category'] = 1;
        if (isset($data['activeFee']) && $data['activeFee'] > 0) {
            $datas['category'] = 2;
        }

        if (isset($data['voucherFee']) && $data['voucherFee'] > 0) {
            $datas['category'] = 3;
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 钱宝数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataQianBao($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['tradeDate'];
        $datas['amount'] = $data['amount'];
        $datas['service_charge_fee'] = $data['tradeCharges'];
        $datas['card_type'] = 1;
        if ($data['cardType'] == 1) {
            $datas['card_type'] = 0;
        }

        if ($data['msgType'] == "H007") {
            $datas['fee_type'] = "B";
        } elseif ($data['msgType'] == "H301" || $data['msgType'] == "H302" || $data['msgType'] == "H303") {
            if ($datas['amount'] >= 1000) {
                $datas['fee_type'] = "B";
            } else {
                $datas['fee_type'] = "Q";
            }

        }
        $datas['order_id'] = $data['serial'];
        $datas['rrn'] = $data['serial'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchant_name'] = $data['merShortName'];
        $datas['merchantid'] = $data['merNum'];

        $datas['category'] = 1;
        if ($data['feeType'] == 0){
            $datas['category'] = 3;
        }

        if ($data['feeType'] == 1) {
            $datas['category'] = 2;
        }
        $datas['withhold_price'] = $data['feeMoney'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $data_wait[0] = $datas;
        return $data_wait;

    }



        /**
     * 钱宝数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataXiaofu($data)
    {
        $datas = [];
        $datas['tran_time'] = date('Y-m-d H:i:s',strtotime($data['successTime']));
        $datas['amount'] = $data['amount'];
        $datas['service_charge_fee'] = $data['fee'];
        $datas['card_type'] = 1;
        if ($data['cardType'] == "DC") {
            $datas['card_type'] = 0;
        }

        if ($data['payTypeCode'] == "WECHAT" || $data['payTypeCode'] == "ALIPAY" || $data['payTypeCode'] == "UNIONPAY_DOWN_DC" || $data['payTypeCode'] == "UNIONPAY_DOWN_CC") {
            $datas['fee_type'] = "Q";
        }elseif($data['payTypeCode'] == "AT_BIG_WECHAT" || $data['payTypeCode'] == "AT_BIG_ALIPAY"){
            $datas['fee_type'] = "T";
        }else{
            $datas['fee_type'] = "B";
        }

        
        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['deviceNo'];
        $datas['merchant_name'] = $data['merchantName'];
        $datas['merchantid'] = $data['merchantNo'];

        $datas['category'] = 1;
        $datas['withhold_price'] = "0";
        $datas['single_poundage'] = $data['fixedValue'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $data_wait[0] = $datas;
        return $data_wait;

    }

        /**
     * 钱宝数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataQuickMoney($data)
    {
        $datas = [];
        $datas['tran_time'] = date('Y-m-d H:i:s',$data['completeTime']/1000);
        $datas['amount'] = $data['amount'];
        $datas['service_charge_fee'] = $data['fee'];
        $datas['card_type'] = 1;
        if ($data['cardType'] == "DEBIT_CARD") {
            $datas['card_type'] = 0;
        }

        if ($data['productDetailNo'] == "WJ_02_0103" || $data['productDetailNo'] == "WJ_02_0203") {
            $datas['fee_type'] = "YM";
        } elseif ($data['productDetailNo'] == "WJ_02_0001") {
            $datas['fee_type'] = "Q";
        }else{
            $datas['fee_type'] = "B";
        }

        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['sn'];

        $datas['merchant_name'] = "未知商户";
        $datas['merchantid'] = $data['merchantNo'];

        $datas['category'] = 1;

        $datas['withhold_price'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $data_wait[0] = $datas;
        return $data_wait;

    }

    

    /**
     * 元宇客
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataWon($data)
    {
        $brush = [];
        $brush['order_id'] = $data['agentOrderId'];
        $brush['rrn'] = $data['agentOrderId'];
        $brush['merchantid'] = $data['memberNo'];
        $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['finishDate']));
        $brush['amount'] = $data['orderAmount'];
        $brush['service_charge_fee'] = $data['orderAmount'] * $data['memberFeeRate'];
        if ($data['posTradeType'] == 'POS_DEBIT' || $data['posTradeType'] == 'POS_CREDIT') {//
            $brush['fee_type'] = "B";
        } elseif ($data['posTradeType'] == 'WXPAY' || $data['posTradeType'] == 'ALIPAY') {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['posTradeType'] == 'POS_FLASH') {//云闪付
            if ($brush['amount'] <= 1000) {
                $brush['fee_type'] = "YM";
            } else {
                $brush['fee_type'] = "B";
            }
        } elseif ($data['posTradeType'] == 'UNIONPAY') {
            if ($brush['amount'] <= 1000) {
                $brush['fee_type'] = "Q";
            } else {
                $brush['fee_type'] = "B";
            }
        } elseif ($data['posTradeType'] == 'VIP') {
            $brush['fee_type'] = "T";
        }


        if ($data['posTradeType'] == 'POS_DEBIT') {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }

        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['tusn'];
        $brush['merchant_name'] = $data['realName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        if ($data["simFee"] > 0) {
            $brush['category'] = 3;
        }

        if ($data["firstPay"] == 1) {
            $brush['category'] = 2;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;

    }


    /**
     * 亿远商服数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataYiyuan($data)
    {
        $brush = [];
        $brush['order_id'] = $data['transId'];
        $brush['rrn'] = $data['transId'];
        $brush['merchantid'] = $data['merchantId'];
        $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['transTime']));
        $brush['amount'] = $data['transAmt'];
        $brush['service_charge_fee'] = round((float)$data['transAmt'] * $data['transRate'] / 100, 2);
        if ($data['transType'] == 100 || $data['transType'] == 104) {//
            $brush['fee_type'] = "B";
        } elseif ($data['transType'] == 101 || $data['transType'] == 102) {//扫码
            $brush['fee_type'] = "Q";
        } elseif ($data['transType'] == 103) {//云闪付
            if ($data['orderAmt'] <= 1000) {
                $brush['fee_type'] = "YM";
            } else {
                $brush['fee_type'] = "B";
            }
        } elseif ($data['transType'] == 105) {
            if ($data['orderAmt'] <= 1000) {
                $brush['fee_type'] = "Q";
            } else {
                $brush['fee_type'] = "B";
            }
        }


        if ($data['cardKind'] == 1) {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }

        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['psamId'];
        $brush['merchant_name'] = $data['merchantName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        if ($data["isTaffic"] == '01') {
            $brush['category'] = 3;
        }

        if ($data["isDeposit"] == '01') {
            $brush['category'] = 2;
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;

    }



    
    /**
     * 坤元付转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataKunyuan($data)
    {
        $brush = [];
        $brush['order_id'] = $data['ordId'];
        $brush['rrn'] = $data['ordId'];
        $brush['merchantid'] = $data['merchId'];
        $brush['tran_time'] = date('Y-m-d H:i:s', strtotime($data['transTime']));
        $brush['amount'] = $data['transAmt'];
        $brush['service_charge_fee'] = $data['feeAmt'];
        $brush['fee_type'] = "B";
        if ($data['transType'] == "WXQRPAY" || $data['transType'] == "ALIQRPAY") {//云闪付
            $brush['fee_type'] = "Q";
        } 


        if ($data['cardType'] == 'D') {
            $brush['card_type'] = 0;
        } else {
            $brush['card_type'] = 1;
        }

        $brush['status'] = "success";;
        $brush['pos_sn'] = $data['devId'];
        $brush['merchant_name'] = $data['merchName'];
        $brush['sys_resp_code'] = "success";
        $brush['category'] = 1;
        $brush['withhold_price'] = 0;
        if(array_key_exists("isActive",$data)){
            if ($data["isActive"] == 1) {
                $brush['withhold_price'] = $data['actAmt'];
                $brush['category'] = 2;
            }
        }

        if(array_key_exists("isSim",$data)){
            if ($data["isSim"] == 1) {
                $brush['withhold_price'] = $data['simAmt'];
                $brush['category'] = 3;
            }
        }
        $brush['traceno'] = "";
        $datas[0] = $brush;
        return $datas;

    }


    /**
     * 金控数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataAllTime($data)
    {

        $datas = [];
        $datas['tran_time'] = $data['createTime'];
        $datas['amount'] = $data['amount'] / 100;
        $datas['service_charge_fee'] = ($data['customerFee'] - $data['couponUsedAmtTrade'] - $data['reductionFeeAmount'] + $data['merSurchargesFee'] + $data['insuranceAmount']) / 100;
        if ($data['cardType'] == "00") {
            $datas['card_type'] = 0;//（畅捷）0：借记卡
        } else {//2.
            $datas['card_type'] = 1;//（畅捷）1：信用卡
        }

        if (isset($data['otherFee'])) {
            $datas['single_poundage'] = $data['otherFee'] / 100;
        }
        if ($data['transType'] == "03" || $data['transType'] == "WX" || $data['transType'] == "AP") {//银联扫码，微信，支付宝
            if ($datas['amount'] <= 1000 && $data['transType'] == "03") {
                $datas['fee_type'] = "Q";
            } else {
                $datas['fee_type'] = "B";
            }
        } elseif ($data['transType'] == "02") {
            if ($datas['amount'] <= 1000) {
                $datas['fee_type'] = "YM";
            } else {
                $datas['fee_type'] = "B";
            }
        } elseif ($data['transType'] == "NQ") {
            $datas['fee_type'] = "QK";
        } else {
            $datas['fee_type'] = "B";
        }

        if ($data['settleMethod'] == "E") {
            $datas['fee_type'] = "T";
        }
        $datas['order_id'] = $data['posSn'] . strtotime($data['createTime']);
        $datas['rrn'] = $data['posSn'] . strtotime($data['createTime']);

        $datas['pos_sn'] = $data['posSn'];
        $datas['merchant_name'] = " ";
        $datas['merchantid'] = $data['customerNo'];
        $datas['category'] = 1;
        if ($data['terminalDataFlowFee']/100 >= 36) {
            $datas['category'] = 3;
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 金小宝
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataKimbo($data)
    {

        $datas = [];
        $datas['tran_time'] = date('Y-m-d H:i:s', strtotime($data['gmtCreate']));
        $datas['amount'] = $data['amount'] / 100;
        $datas['service_charge_fee'] = $data['tradeFee'] / 100;
        if ($data['cardType'] == 0) {
            $datas['card_type'] = 0;//（畅捷）0：借记卡
        } else {//2.
            $datas['card_type'] = 1;//（畅捷）1：信用卡
        }
        if ($data['productType'] == 5 || $data['productType'] == 6) {
            $datas['fee_type'] = "Q";
        } elseif ($data['productType'] == 7) {
            if ($datas['amount'] <= 1000) {
                $datas['fee_type'] = "Q";
            } else {
                $datas['fee_type'] = "B";
            }
        } else {
            $datas['fee_type'] = "B";
        }

        $datas['order_id'] = $data['orderId'];
        $datas['rrn'] = $data['orderId'];

        $datas['pos_sn'] = $data['terminalSn'];
        $datas['merchant_name'] = $data['customerNo'];
        $datas['merchantid'] = $data['merchantCode'];
        if ($data['serviceType'] == 1) {
            $datas['category'] = 2;
        } elseif ($data['serviceType'] == 2) {
            $datas['category'] = 3;
        } else {
            $datas['category'] = 1;
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 易收呗数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataBrush($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['tradeDate'];
        $datas['amount'] = round((float)$data['amount'] / 100, 2);
        $datas['settleAmount'] = round((float)$data['settleAmount'] / 100, 2);
        $rate = round($data['rate'] / 10000, 4);
        if ($data['cardType'] == 1 && $data['t0TransactionFlag'] == 0) {//借记卡，按照推送的手续费计算(借记卡并且T1结算)
            $datas['service_charge_fee'] = round($datas['serviceChargeFee'] / 100, 2);
        } else {//信用卡
            $datas['service_charge_fee'] = round($datas['amount'] * $rate, 2);
        }
        switch ($data['cardType']) {
            case 1:
                $datas['card_type'] = 0;
                break;
            case 2:
                $datas['card_type'] = 1;
                break;
        }
        $datas['order_id'] = $data['orderId'];
        $datas['rrn'] = $data['orderId'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchantid'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['merchant_name'] = isset($data['customerName']) ? $data['customerName'] : "";
        if ($data['payType'] == 1) {
            if ($data['rate'] <= 38) {
                $datas['fee_type'] = "YM";
            } else {
                $datas['fee_type'] = "B";
            }
        } else {
            $datas['fee_type'] = "B";
        }

        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 海科数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataHeiko($datas)
    {

        foreach ($datas as $key => $data) {
            $data_array[$key]['tran_time'] = date('Y-m-d H:i:s');
            $data_array[$key]['amount'] = $data['txnAmt'];
            $data_array[$key]['service_charge_fee'] = round($data['mercFeeAmt'] / 100, 2);
            switch ($data['crdFlg']) {
                case "00":
                    $data_array[$key]['card_type'] = 0;
                    break;
                case "01" || "02" || "03":
                    $data_array[$key]['card_type'] = 1;
                    break;
            }
            $data_array[$key]['order_id'] = $data['logNo'];
            $data_array[$key]['rrn'] = $data['logNo'] . date('Ymdhis');
            $data_array[$key]['pos_sn'] = $data['snNo'];
            $data_array[$key]['merchantid'] = isset($data['agtMercId']) ? $data['agtMercId'] : "";
            $data_array[$key]['merchant_name'] = isset($data['MercNm']) ? $data['MercNm'] : "";
            if ($data['txnCd'] == "CARDPAY" || $data['txnCd'] == "VIPPAY") {
                $data_array[$key]['fee_type'] = "B";
            } else {
                $data_array[$key]['fee_type'] = "Q";
            }
            $data_array[$key]['sys_resp_code'] = "success";
            $data_array[$key]['traceno'] = "";
            $data_array[$key]['category'] = 1;
        }
        $data_wait = $data_array;
        return $data_wait;

    }


    /**
     * 海科数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataSeaPos($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['trade_time'];
        $datas['amount'] = round((float)$data['money'] / 100, 2);

        $rate = round($data['fee_rate'] / 1000000, 4);
        $datas['service_charge_fee'] = round($datas['amount'] * $rate, 2);
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['card_type'] == 2) {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['trade_number'];
        $datas['rrn'] = $data['trade_number'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchantid'] = isset($data['merchant_number']) ? $data['merchant_number'] : "";
        $datas['merchant_name'] = isset($data['merchant_name']) ? $data['merchant_name'] : "";
        if ($data['trade_type'] == '01' || $data['trade_type'] == '04' || $data['trade_type'] == '06' || $data['trade_type'] == '08' || $data['trade_type'] == '09') {
            $datas['fee_type'] = "B";
        } elseif ($data['trade_type'] == '05') {
            $datas['fee_type'] = "T";
        } elseif ($data['trade_type'] == '02' || $data['trade_type'] == '03' || $data['trade_type'] == '07') {
            $datas['fee_type'] = "Q";
        }

        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if (isset($data['is_deposit'])) {
            if ($data['is_deposit'] == '01') {
                $datas['category'] = 2;
            }
        }
        if (isset($data['is_traffic'])) {
            if ($data['is_traffic'] == '01') {
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 海科数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function fuLinmen($data)
    {
        $datas = [];

        $datas['tran_time'] = date('Y-m-d H:i:s',strtotime($data['transDate'].$data['transTime']));
        $datas['amount'] = $data['transAmt'];

        if (array_key_exists('fee',$data)){
            $datas['service_charge_fee'] = $data['fee'];
        }else{
            $datas['service_charge_fee'] = 0;
        }

        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['cardClass'] == "01") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['keyRsp'];
        $datas['rrn'] = $data['keyRsp'];
        $datas['pos_sn'] = $data['snNo'];
        $datas['merchantid'] = isset($data['memNo']) ? $data['memNo'] : "";
        $datas['merchant_name'] = isset($data['memName']) ? $data['memName'] : "";
        if ($data['transType'] == '1011' || $data['transType'] == '1171') {
            $datas['fee_type'] = "B";
        } else{
            $datas['fee_type'] = "Q";
        }

        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $datas['withhold_price'] = 0;
        if (isset($data['freezeflag'])) {
            if ($data['freezeflag'] == 'Y') {
                $datas['withhold_price'] = $datas['amount'];
                $datas['category'] = 2;
            }
        }
        if (isset($data['communicationFee'])) {
            if ($data['communicationFee'] >0) {
                $datas['withhold_price'] = $data['communicationFee']/100;
                $datas['category'] = 3;
            }
        }

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 开店宝（车）数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataShopChe($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmount'];
        $datas['service_charge_fee'] = $data['transFee'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['transType'] == "debitPay") {
            $datas['card_type'] = 0;
        }

        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['ksnNo'];
        $datas['merchantid'] = isset($data['merCode']) ? $data['merCode'] : "";
        $datas['merchant_name'] = "";
        if ($data['transType'] == 'scanPay') {
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 国通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataGuoTong($data)
    {
        $datas = [];
        $time = strtotime($data['hstdat'] . $data['logdat']);
        $time = date('Y-m-d H:i:s');

        $datas['tran_time'] = $time;
        $datas['amount'] = $data['txnamt'];
        $datas['service_charge_fee'] = $data['fee'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
//        if ($data['crdflg'] == "01") {
//            $datas['card_type'] = 0;
//        }

        $datas['order_id'] = $data['logno'];
        $datas['rrn'] = $data['logno'];
        $datas['pos_sn'] = $data['termphyno'];
        $datas['merchantid'] = isset($data['mercid']) ? $data['mercid'] : "";
        $datas['merchant_name'] = "";
        if ($data['payflg'] == '01' || $data['payflg'] == '02' || $data['payflg'] == '04') {
            $datas['fee_type'] = "Q";
        } elseif ($data['payflg'] == '06') {
            $datas['fee_type'] = "YM";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = $data['txfee'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['stl'] == 1) {
            $datas['category'] = 2;//服务费代扣交易
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }



    /**
     * 国通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataGuoTongWei($data)
    {
        $datas = [];
        $time = strtotime($data['orderdat'] . $data['ordertime']);
        $time = date('Y-m-d H:i:s');

        $datas['tran_time'] = $time;
        $datas['amount'] = $data['txnamt'];
        $datas['service_charge_fee'] = $data['ssfee'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['paychannel'] == "05") {
            $datas['card_type'] = 0;
        }

        $datas['order_id'] = $data['logno'];
        $datas['rrn'] = $data['logno'];
        $datas['pos_sn'] = $data['termphyno'];
        $datas['merchantid'] = isset($data['mercid']) ? $data['mercid'] : "";
        $datas['merchant_name'] = "";
        if ($data['paychannel'] == '01' || $data['paychannel'] == '02'|| $data['paychannel'] == '03' || $data['paychannel'] == '04') {
            $datas['fee_type'] = "Q";
        } elseif ($data['paychannel'] == '07') {
            $datas['fee_type'] = "YM";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = $data['txf'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['paychannel'] == "11") {
            $datas['category'] = 2;//服务费代扣交易
        }

        if (isset($data['wlfwf'])){
            if ($data['wlfwf'] > 0){
                $datas['category'] = 3;//服务费代扣交易
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }



    /**
     * 国通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataShengYibao($data)
    {
//        "dataJson": {
//        "orderNo": "20240515115520SYB2631",
//    "payStatus": 2,
//    "payMoney": 100000,
//    "payType": 3,
//    "payTime": 1715745319,
//    "toolsNum": "00000302QSNL01247975",
//    "merchantId": "42237005",
//    "channelSendSn": "1499723153",
//    "createTime": 1715745319,
//    "pushTime": 1715931838,
//    "rate": "0.6"
//  }
        $datas = [];
        $time = date('Y-m-d H:i:s',$data['payTime']);
        $datas['tran_time'] = $time;

        $datas['amount'] = $data['payMoney']/100;
        $datas['service_charge_fee'] = $datas['amount']*$data['rate']/100;
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];
        $datas['card_type'] = 1;
        if ($data['payType'] == 3) {
            $datas['card_type'] = 0;
        }

        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['toolsNum'];
        $datas['merchantid'] = isset($data['merchantId']) ? $data['merchantId'] : "";
        $datas['merchant_name'] = $data['merchants_name'];
        if ($data['rate'] < 0.38) {
            $datas['fee_type'] = "Q";
        }else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $datas['withhold_price'] = 0;
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 盛刷
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataShengShua($data)
    {
        $datas = [];
        $time = date('Y-m-d H:i:s',strtotime($data['txnTm']));
        $datas['tran_time'] = $time;

        $datas['amount'] = $data['txnAmt'];
        $datas['service_charge_fee'] = $data['mercFeeAmt'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];
        $datas['card_type'] = 1;
        if ($data['crdFlg'] == "DC") {
            $datas['card_type'] = 0;
        }

        $datas['order_id'] = $data['logNo'];
        $datas['rrn'] = $data['logNo'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchantid'] = isset($data['mercId']) ? $data['mercId'] : "";
        $datas['merchant_name'] = $data['mercNm'];
        if ($data['crdFlg'] == "OA") {
            $datas['fee_type'] = "Q";
        }else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $datas['withhold_price'] = 0;
        $data_wait[0] = $datas;
        return $data_wait;

    }
    
        /**
     * 国通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataHarmony($data)
    {
        $datas = [];
        $time = strtotime($data['txnday'] . $data['txntime']);
        $time = date('Y-m-d H:i:s',$time);

        $datas['tran_time'] = $time;
        $datas['amount'] = $data['txnSamt'];
        $datas['service_charge_fee'] = $data['txnFee'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
//        if ($data['crdflg'] == "01") {
//            $datas['card_type'] = 0;
//        }

        $datas['order_id'] = $data['orderid'];
        $datas['rrn'] = $data['orderid'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchantid'] = isset($data['hrtMid']) ? $data['hrtMid'] : "";
        $datas['merchant_name'] = "";
        if ($data['txnType'] == "扫码" ) {
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if (isset($data['servicefee'])) {
            if ($data['servicefee'] > 0) {
                $datas['withhold_price'] = $data['servicefee'];
                $datas['category'] = 2;
            }
        }
        
        if (isset($data['gprsmoney'])) {
            if ($data['gprsmoney'] > 0) {
                $datas['withhold_price'] = $data['gprsmoney'];
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }

//     /**
//      * 国通
//      * @param $data
//      * @return array|bool|float|int|mixed|\stdClass|string|null
//      */
//     public function dataHarmony($data)
//     {
//         $datas = [];
//         $time = strtotime($data['txnday'] . $data['txntime']);
//         $time = date('Y-m-d H:i:s',$time);

//         $datas['tran_time'] = $time;
//         $datas['amount'] = $data['txnSamt'];
//         $datas['service_charge_fee'] = $data['txnFee'];
//         $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

//         $datas['card_type'] = 1;
// //        if ($data['crdflg'] == "01") {
// //            $datas['card_type'] = 0;
// //        }

//         $datas['order_id'] = $data['orderid'];
//         $datas['rrn'] = $data['orderid'];
//         $datas['pos_sn'] = $data['sn'];
//         $datas['merchantid'] = isset($data['hrtMid']) ? $data['hrtMid'] : "";
//         $datas['merchant_name'] = "";
//         if ($data['txnType'] == "扫码" ) {
//             $datas['fee_type'] = "Q";
//         } else {
//             $datas['fee_type'] = "B";
//         }
//         $datas['single_poundage'] = 0;
//         $datas['sys_resp_code'] = "success";
//         $datas['traceno'] = "";
//         $datas['category'] = 1;
//         if (isset($data['servicefee'])) {
//             if ($data['servicefee'] > 0) {
//                 $datas['withhold_price'] = $data['servicefee'];
//                 $datas['category'] = 2;
//             }
//         }

//         if (isset($data['gprsmoney'])) {
//             if ($data['gprsmoney'] > 0) {
//                 $datas['withhold_price'] = $data['gprsmoney'];
//                 $datas['category'] = 3;
//             }
//         }
//         $data_wait[0] = $datas;
//         return $data_wait;

//     }



    /**
     * 国通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataChuangzhitong($data)
    {
        $datas = [];
        $time = strtotime($data['trans_time']);
        $time = date('Y-m-d H:i:s',$time);

        $datas['tran_time'] = $time;
        $datas['amount'] = $data['amount']/100;
        $datas['service_charge_fee'] = $data['fee_amount']/1000;
        $datas['settleAmount'] = $datas['amount'] - $datas['fee_amount'];

        $datas['card_type'] = 1;
//        if ($data['crdflg'] == "01") {
//            $datas['card_type'] = 0;
//        }

        $datas['order_id'] = $data['order_id'];
        $datas['rrn'] = $data['order_id'];
        $datas['pos_sn'] = $data['pos_sn'];
        $datas['merchantid'] = isset($data['merch_no']) ? $data['merch_no'] : "";
        $datas['merchant_name'] = "";
        if ($data['busi_type'] == "扫码" ) {
            $datas['fee_type'] = "Q";
        } else {
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if (isset($data['servicefee'])) {
            if ($data['servicefee'] > 0) {
                $datas['withhold_price'] = $data['servicefee'];
                $datas['category'] = 2;
            }
        }

        if (isset($data['gprsmoney'])) {
            if ($data['gprsmoney'] > 0) {
                $datas['withhold_price'] = $data['gprsmoney'];
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 国通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataCardMate($data)
    {
        $datas = [];
        $datas['tran_time'] = date('Y-m-d H:i:s',strtotime($data['sendDate']));
        $datas['amount'] = $data['transamt'] / 100;
        $datas['service_charge_fee'] = $data['poundage'] / 100;
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = $data['crdTyp'];

        $datas['order_id'] = $data['mercSysNo'].$data['mercNum'];
        $datas['rrn'] = $data['mercSysNo'].$data['mercNum'];
        $datas['pos_sn'] = $data['posNum'];
        $datas['merchantid'] = isset($data['mercNum']) ? $data['mercNum'] : "";
        $datas['merchant_name'] = $data['mercName'];

        if ($data['mercFeeType'] == "微信" || $data['mercFeeType'] == "支付宝") {
            $datas['fee_type'] = "Q";
        } elseif ($data['mercFeeType'] == "云闪付" || $data['mercFeeType'] == "双免") {
            $datas['fee_type'] = "YM";
        } else {
            $datas['fee_type'] = "B";
        }

        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if (isset($data['depositAmt'])) {
            if ($data['depositAmt'] > 0) {
                $datas['withhold_price'] = $data['depositAmt']/100;
                $datas['category'] = 2;
            }
        }
        if (isset($data['simFee'])) {
            if ($data['simFee'] > 0) {
                $datas['withhold_price'] = $data['simFee']/100;
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 银闪闪
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataGlitteringSilver($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['createTime'];
        $datas['amount'] = round((float)$data['amount'], 2);
        $datas['service_charge_fee'] = $data['handFee'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['cardType'] == "DEBIT") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['flowId'];
        $datas['rrn'] = $data['flowId'];
        $datas['pos_sn'] = $data['posSn'];
        $datas['merchantid'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['merchant_name'] = isset($data['customerName']) ? $data['customerName'] : "";
        if ($data['payType'] == 'YHK') {
            $datas['fee_type'] = "B";
        } elseif ($data['payType'] == 'NFC') {
            $datas['fee_type'] = "YM";
        } elseif ($data['payType'] == 'ZFB') {
            $datas['fee_type'] = "Q";
        }
        $datas['single_poundage'] = $data['withdrawFee'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;


        if (isset($data['depositFlag'])) {
            if ($data['depositFlag'] == 'Y') {
                $datas['withhold_price'] = $data['depositAmt'];
                $datas['category'] = 2;
            }
        }
        if (isset($data['simFlag'])) {
            if ($data['simFlag'] == 'Y') {
                $datas['withhold_price'] = $data['simAmt'];
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }



    /**
     * 万联收银（李福松）
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function getWanlianSilver($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['tradeTime'];
        $datas['amount'] = round((float)$data['amount'], 2);
        $datas['service_charge_fee'] = $datas['amount'] * $data['tradeRate'];
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['cardType'] == "DEBIT_CARD") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['tradeNo'];
        $datas['rrn'] = $data['tradeNo'];
        $datas['pos_sn'] = $data['tusn'];
        $datas['merchantid'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['merchant_name'] = isset($data['customerName']) ? $data['customerName'] : "";
        if ($data['tradeType'] == 'POS_CREDIT') {
            $datas['fee_type'] = "B";
        } elseif ($data['tradeType'] == 'POS_FLASH') {
            $datas['fee_type'] = "YM";
        } elseif ($data['tradeType'] == 'WXPAY' || $data['tradeType'] == 'ALIPAY' || $data['tradeType'] == 'UNIONPAY' ) {
            $datas['fee_type'] = "Q";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;


        if (isset($data['isDeposit'])) {
            if ($data['isDeposit'] == 'Y') {
                $datas['withhold_price'] = $datas['amount'];
                $datas['category'] = 2;
            }
        }
        if (isset($data['simAmount'])) {
            if ($data['simAmount'] > 0) {
                $datas['withhold_price'] = $data['simAmount'];
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }



    /**
     * 荟亿家
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function HuiyijiaData($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['tranTime'];
        $datas['amount'] = $data['transAmount']/100;
        $datas['service_charge_fee'] = $data['transFee']/100;
        $datas['settleAmount'] = $datas['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;

        if ($data['crdFlg'] == "00") {
            $datas['card_type'] = 0;
        }

        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['pos_sn'];
        $datas['merchantid'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['merchant_name'] = isset($data['merchantName']) ? $data['merchantName'] : "";
        if($data['transRate'] > 0.0038){
            $datas['fee_type'] = "B";
        }else{
            $datas['fee_type'] = "Q";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        $datas['withhold_price'] = 0;
//        if ($data['tradeFlag'] == 1) {
//            $datas['withhold_price'] = $data['cardAmount'];
//            $datas['category'] = 2;
//
//        }elseif ($data['tradeFlag'] == 1){
//            $datas['withhold_price'] = $data['cardAmount'];
//            $datas['category'] = 3;
//        }

        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 逸拓客
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataExotor($data)
    {

        $datas = [];

        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmt'];
        $datas['service_charge_fee'] = $data['transFee'];
        $datas['settleAmount'] = $data['transAmt'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['cardType'] == "借记卡") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['orderNum'];
        $datas['rrn'] = $data['orderNum'];
        $datas['pos_sn'] = $data['sn'];
        $datas['merchantid'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['merchant_name'] = isset($data['mercName']) ? $data['mercName'] : "";
        if ($data['transType'] == "贷记卡" || $data['transType'] == "消费交易") {
            $datas['fee_type'] = "B";
        } elseif ($data['transType'] == '支付宝' || $data['transType'] == '微信') {
            $datas['transType'] = "Q";
        } elseif ($data['transType'] == '银联二维码贷记') {
            if ($datas['amount'] > 1000){
                $datas['fee_type'] = "B";
            }else{
                $datas['fee_type'] = "Q";
            }
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['transType'] == '流量卡'){
            $datas['withhold_price'] = 0;
            $datas['category'] = 3;
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }

        /**
     * 逸拓客
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataGeneral($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmt'];
        $datas['service_charge_fee'] = $data['fee'];
        $datas['settleAmount'] = $data['transAmt'] - $data['fee'];

        $datas['card_type'] = 1;
        // if ($data['cardType'] == 1) {
        //     $datas['card_type'] = 0;
        // }
        $datas['order_id'] = $data['orderNo'];
        $datas['rrn'] = $data['orderNo'];
        $datas['pos_sn'] = $data['posSn'];
        // 商户号20250701114459444/昆明市老街科技店 merchantName 截取/前后
        $merchantName = $data['merchantName'];
        $merchantName = explode('/', $merchantName);
        $datas['merchantid'] = $merchantName[0];
        $datas['merchant_name'] = $merchantName[1];
        // $data['transType'] = 1;
        if ($data['transType'] == 3 || $data['transType'] == 4) {
            $datas['fee_type'] = "Q";
        } elseif ($data['transType'] == 5) {
            if ($datas['amount'] > 1000){
                $datas['fee_type'] = "B";
            }else{
                $datas['fee_type'] = "Q";
            }
        }elseif($data['transType'] == 1 || $data['transType'] == 2){
            $datas['fee_type'] = "B";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['orderType'] == 1){
            $datas['withhold_price'] = $data['transAmt'];
            $datas['category'] = 2;
        }

        if(array_key_exists('cutCardMoney', $data) && $data['cutCardMoney'] > 0){
            $datas['withhold_price'] = $data['cutCardMoney'];
            $datas['category'] = 3;
        }


        $data_wait[0] = $datas;
        return $data_wait;

    }

        /**
     * 
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataAgent($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['transTime'];
        $datas['amount'] = $data['transAmount'];
        $datas['service_charge_fee'] = ($data['transAmount']  * $data['transRate']);
        $datas['card_type'] = 1;
        // if ($data['cardType'] == "DEBIT") {
        //     $datas['card_type'] = 0;
        // }
        $datas['order_id'] = $data['transOrderNo'];
        $datas['rrn'] = $data['transOrderNo'];
        //如果SN不存在根据商户号查询出来对应SN
        if(array_key_exists('terminalId', $data)){
            $datas['pos_sn'] = $data['terminalId'];
        }else{
            $pos = Db::name("pos")->where(array('customer_no' => $data['merchantNo']))->field('pos_sn')->find();
            $datas['pos_sn'] = $pos['pos_sn'];
        }

        $datas['merchantid'] = $data['merchantNo'];
        $datas['merchant_name'] = $data['merchantName'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;

        if ($data['groupType'] == "POS_STANDARD" || $data['groupType'] == "POS_VIP" || $data['groupType'] == "CLOUD_QUICK_PASS" || $data['groupType'] == "YL_CODE_MORE" || $data['groupType'] == "YL_JSAPI_MORE") {
            $datas['fee_type'] = "B";
        } else {
            $datas['fee_type'] = "Q";
        }
        if ($data['serviceFeeFalg'] == 1){
            $datas['withhold_price'] = $data['transAmount'];
            $datas['category'] = 2;
        }
        if ($data['flowFeeFlag'] == 1){
            $datas['withhold_price'] = $data['vasFlowFee'];
            $datas['category'] = 3;
        }

        $datas['single_poundage'] = 0;
        $data_wait[0] = $datas;
        return $data_wait;

    }
    

    // /**
    //  * 沈阳王峰
    //  * @return string|void
    //  */
    // public function getQianyibao()
    // {
    //     //获取三方的数据
    //     Log::record('getQianyibao');
    //     $data = file_get_contents('php://input');
    //     Log::record($data);
    //     $datas = json_decode($data, true);
    //     try {
    //         $lib = new GetDataLib();
    //         if ($data['action'] == "order"){
    //             $wait_data = $lib->dataQianyibao($datas);
    //             $this->uploadflashdata($wait_data);
    //             return "SUCCESS";
    //         }elseif($data['action'] == "activity"){
    //             $pos = Db::name("pos")->where(array('customer_no' => $data['merchant_id']))->find();
    //             //操作流量卡分成
    //             $apply = array(
    //                 "posSn" => $pos['pos_sn'],
    //                 "guaranteeCash" => 0,
    //                 "actTime" => date("Y-m-d H:i:s", time()),
    //                 "customerNo" => $pos['merchant_id'],
    //                 "brandNo" => "8362899668",
    //                 "brandNoRelation" => "8360822033,8362899668",
    //                 "tran_time" => date('Y-m-d H:i:s'),
    //                 "order_id" => $this->createOrderCode(),
    //             );
    //             $business = new FinanceBusiness();
    //             $business->operating_split($apply);
    //         }

    //     } catch (\Exception $e) {
    //         return "FALSE";
    //     }

    // }




    /**
     * 沈阳王峰
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataQianyibao($data)
    {

        $datas = [];

        $datas['tran_time'] = date('Y-m-d H:i:s',$data['timestamp']);
        $datas['amount'] = $data['amount'];
        $datas['service_charge_fee'] = $data['amount'] - $data['deposit_amount']- $data['flow_amount'] - $data['settle_amount'];
        $datas['settleAmount'] = $data['amount'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['type'] == 0 || $data['type'] == 7) {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['code'];
        $datas['rrn'] = $data['code'];
        $datas['pos_sn'] = $data['pos_sn'];
        $datas['merchantid'] = isset($data['merchant_id']) ? $data['merchant_id'] : "";
        $datas['merchant_name'] = isset($data['merchant_name']) ? $data['merchant_name'] : "";
        $datas['fee_type'] = "B";
        if ($data['type'] == 2 || $data['type'] == 3 || $data['type'] == 4) {
            $datas['fee_type'] = "Q";
        } elseif ($data['type'] == 5) {
            $datas['fee_type'] = "YM";
        }
        $datas['single_poundage'] = 0;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;

        if (isset($data['deposit_amount'])) {
            if ($data['deposit_amount'] >0) {
                $datas['withhold_price'] = $data['deposit_amount'];
                $datas['category'] = 2;
            }
        }
        if (isset($data['flow_amount'])) {
            if ($data['flow_amount'] >0) {
                $datas['withhold_price'] = $data['flow_amount'];
                $datas['category'] = 3;
            }
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 合利宝收盈通
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataCollect($data)
    {

        $datas = [];
        $datas['tran_time'] = $data['tradeDate'] ." ". $data['tradeTime'];
        $datas['amount'] = $data['amount']/100;
        $datas['service_charge_fee'] = $data['amount']/100*$data['merRate'];
        $datas['settleAmount'] = $data['amount'] - $datas['service_charge_fee'];
        $datas['card_type'] = 1;
        if ($data['cardType'] == "借记卡") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['tradeSerial'];
        $datas['rrn'] = $data['tradeSerial'];
        $datas['pos_sn'] = $data['terminalSn'];
        $datas['merchantid'] = isset($data['merNo']) ? $data['merNo'] : "";
        $datas['merchant_name'] = isset($data['merNm']) ? $data['merNm'] : "";
        if ($data['tradeType'] == 0) {
            $datas['fee_type'] = "B";
        } elseif ($data['tradeType'] == 5) {
            $datas['transType'] = "T";
        }
        $datas['single_poundage'] = $data['singleFee']/100;
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['tradeGroup'] == 2){
            $datas['withhold_price'] = $data['otherMoney']/100;
            $datas['category'] = 2;
        }elseif ($data['tradeGroup'] == 1){
            $datas['withhold_price'] = $data['otherMoney']/100;
            $datas['category'] = 3;
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }


    /**
     * 拉卡拉银
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function LacaraSilverData($data)
    {
        $datas = [];
        foreach ($data as $key => $value) {
            $datas[$key]['tran_time'] = $value['tradeTime'];
            $datas[$key]['amount'] = round((float)$value['tradeAmount']/100, 2);
            $datas[$key]['service_charge_fee'] = round($datas[$key]['amount']*$value['tradeRate']/1000000, 2);
            $datas[$key]['card_type'] = 1;
            if ($value['tradeCardType'] = 0){
                $datas[$key]['card_type'] = 0;
            }

            $datas[$key]['order_id'] = $value['tradeNo'];
            $datas[$key]['rrn'] = $value['tradeNo'];

            $datas[$key]['pos_sn'] = $value['codePlate'];
            $datas[$key]['merchantid'] = isset($value['merchantNo']) ? $value['merchantNo'] : "";
            $datas[$key]['merchant_name'] = isset($value['merchantName']) ? $value['merchantName'] : "";
            $datas[$key]['fee_type'] = $value['tradeType'];
//            111、112、113、121、122、123
            if ($datas[$key]['fee_type'] == 111 || $datas[$key]['fee_type'] == 112 || $datas[$key]['fee_type'] == 113 || $datas[$key]['fee_type'] == 121 || $datas[$key]['fee_type'] == 122 || $datas[$key]['fee_type'] == 123) {
                $datas[$key]['fee_type'] = "Q";
            } else {
                $datas[$key]['fee_type'] = "B";
            }
            $datas[$key]['withhold_price'] = 0;
            $datas[$key]['sys_resp_code'] = "success";
            $datas[$key]['category'] = 1;
            $datas[$key]['traceno'] = "";
        }
        return $datas;

    }

    /**
     * 拉卡拉银
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataAnYiFuData($data)
    {
        $datas = [];
        $datas['tran_time'] = $data['payDateTime'];
        $datas['amount'] = $data['payMoney'];
        $datas['service_charge_fee'] = $data['payMoney']*$data['tradeRate']/100;
        $datas['settleAmount'] = $data['payMoney'] - $datas['service_charge_fee'];

        $datas['card_type'] = 1;
        if ($data['cardType'] == "D") {
            $datas['card_type'] = 0;
        }
        $datas['order_id'] = $data['transNo'];
        $datas['rrn'] = $data['transNo'];
        $datas['pos_sn'] = $data['possNo'];
        $datas['merchantid'] = isset($data['cusNo']) ? $data['cusNo'] : "";
        $datas['merchant_name'] = isset($data['cusName']) ? $data['cusName'] : "";
        if ($data['tradeType'] == "T0") {
            $datas['fee_type'] = "B";
        } elseif ($data['tradeType'] == "upsT0") {
            $datas['transType'] = "YM";
        }elseif ($data['tradeType'] == "SCAN") {
            $datas['transType'] = "Q";
        }
        $datas['single_poundage'] = $data['txRate'];
        $datas['sys_resp_code'] = "success";
        $datas['traceno'] = "";
        $datas['category'] = 1;
        if ($data['kfType'] == 2){
            $datas['withhold_price'] = $data['kfAmt']/100;
            $datas['category'] = 3;
        }elseif ($data['kfType'] == 1){
            $datas['withhold_price'] = $data['kfAmt'];
            $datas['category'] = 2;
        }
        $data_wait[0] = $datas;
        return $data_wait;

    }



}