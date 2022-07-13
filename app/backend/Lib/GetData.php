<?php

namespace app\backend\Lib;


class GetData
{
    /**
     * 乐付数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataHappyPay($data)
    {
        $datas = [];

        $datas['tran_time'] = $data['orderTime'];
        $datas['amount'] = $data['orderAmount'];
        $datas['service_charge_fee'] = $data['orderAmount'] / 100 * $data['commission'] / 10000;
        switch ($data['cardType']) {
            case 1:
                $datas['card_type'] = 1;
                break;
            case 0 || 2 || 3 || 4 || 5 || 6:
                $datas['card_type'] = 2;
                break;
        }
        $datas['order_id'] = $data['orderId'];
        $datas['pos_sn'] = $data['posCode'];
        $datas['merchantid'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['merchant_name'] = isset($data['cupsMerchantName']) ? $data['cupsMerchantName'] : "";


        if ($data['payType'] == 1 || $data['payType'] == 3) {//标准
            if ($data['nfcMobilePayFlag'] == 1) {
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
            $datas['fee_type'] = "Q";
        }
        if ($data['settleState'] == 2) {
            $datas['status'] = 5;
            return $datas;
        } else {
            return false;
        }

    }


    /**
     * 汇付数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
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
        $datas['pos_sn'] = $data['devId'];
        $datas['merchantid'] = $data['merchId'];
        $datas['merchant_name'] = $data['merchName'];
        if ($data['transType'] == "CLOUDPAY" || $data['transType'] == "SMALLFREEPAY") {//云闪付
            $datas['ProductType'] = 100;
            $datas['fee_type'] = "YM";
        } elseif ($data['transType'] == "WXQRPAY" || $data['transType'] == "ALIQRPAY" || $data['transType'] == "UNIONQRPAY") {//扫码交易
            $datas['ProductType'] = 41;
            $datas['fee_type'] = "Q";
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
        $data_array[0] = $datas;
        return $data_array;

    }


    /**
     * 汇付数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function getEpayData($data)
    {
        $brush = [];
        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['flowId'];
        $brush['merchantid'] = $data['customerNo'];
        $brush['tran_time'] = $data['createTime'];
        $brush['amount'] = $data['amount'];
        $brush['service_charge_fee'] = $data['orderHandFee'];
        //(交易类型，1-云闪付刷卡 2-云闪付快捷 3-刷卡 4-特惠 5-支付宝 6-畅享)(1-POS交易2-微信交易3-支付宝交易4-实名支付5-快捷支付6-银联扫码)
        if ($data['payType'] == 1 || $data['payType'] == 2) {//云闪付
            $brush['fee_type'] = "YM";
        } elseif ($data['payType'] == 3 || $data['payType'] == 6) {//刷卡
            $brush['fee_type'] = "B";
        } elseif ($data['payType'] == 4) {//特惠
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
        var_dump($data);
        die;

        //Epay 数据转为乐刷数据
        $brush['order_id'] = $data['tradeNumber'];
        $brush['merchantid'] = $data['mercNum'];
        $brush['tran_time'] = date('Y-m-d H:i:s',$data['tradeTime']);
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


}