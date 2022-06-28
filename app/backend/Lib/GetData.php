<?php

namespace app\backend\Lib;
use think\Model;

class GetData extends Model
{
    /**
     * 乐付数据转换
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function dataHappyPay($data)
    {
        $datas = [];

        $datas['tradeDate'] = $data['orderTime'];
        $datas['amount'] = $data['orderAmount'];
        $datas['rate'] = $data['commission'];
        $datas['t0TransactionFlag'] = $data['t0Flag'];
        $datas['settleAmount'] = $data['orderAmount'] - ($data['orderAmount'] / 100 * $data['commission'] / 10000);
        switch ($data['cardType']) {
            case 1:
                $datas['cardType'] = 1;
                break;
            case 0 || 2 || 3 || 4 || 5 || 6:
                $datas['cardType'] = 2;
                break;
        }
        $datas['cardNo'] = isset($data['bankAccount']) ? $data['bankAccount'] : "";
        $datas['referenceNo'] = $data['orderId'];
        $datas['sn'] = $data['posCode'];
//        $datas['payType'] = $data['payType'];
        $datas['customerNo'] = isset($data['customerNo']) ? $data['customerNo'] : "";
        $datas['orderId'] = $data['orderId'];
        $datas['customerName'] = isset($data['cupsMerchantName']) ? $data['cupsMerchantName'] : "";
        $datas['payType'] = $data['payType'];
        $datas['bankName'] = isset($data['cardBank']) ? $data['cardBank'] : "";

        if ($data['payType'] == 1 || $data['payType'] == 3) {//标准
            if ($data['nfcMobilePayFlag'] == 1) {
                $datas['feeType'] = "B";
            } else {//云闪付
                $datas['feeType'] = "YM";
            }
            $data['payType'] = 1;
        } elseif ($data['payType'] == 4) {//扫码交易
            $data['payType'] = 6;
            $datas['feeType'] = "Q";
        } elseif ($data['payType'] == 5) {
            $data['payType'] = 1;
            $datas['feeType'] = "Q";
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
        $datas['CreateTime'] = $data['transTime'];
        $datas['OrderMoney'] = $data['transAmt'];
        $datas['TradeHandlingCharge'] = $data['feeAmt'];
        switch ($data['cardType']) {
            case "D":
                $datas['CardType'] = 1;
                break;
            case "C" || "S":
                $datas['CardType'] = 2;
                break;
        }
        $datas['BankCardNumber'] = isset($data['cardNo']) ? $data['cardNo'] : "";
        $datas['ReferenceNo'] = $data['ordId'];
        $datas['TerminalSN'] = $data['devId'];
        $datas['MemberCode'] = $data['merchId'];
        $datas['referenceNo'] = $data['ordId'];
        $datas['customerName'] = $data['merchName'];
        if ($data['transType'] == "CLOUDPAY" || $data['transType'] == "SMALLFREEPAY") {//云闪付
            $datas['ProductType'] = 100;
            $datas['feeType'] = "YM";
        } elseif ($data['transType'] == "WXQRPAY" || $data['transType'] == "ALIQRPAY" || $data['transType'] == "UNIONQRPAY") {//扫码交易
            $datas['ProductType'] = 41;
            $datas['feeType'] = "Q";
        } elseif ($data['transType'] == "VIPPAY" || $data['transType'] == "CARDPAY") {
            if ($data['gatherType'] == "VIP") {//标准
                $datas['ProductType'] = 0;
                $datas['feeType'] = "B";
            } elseif ($data['gatherType'] == "NORMAL") {//特惠
                $datas['ProductType'] = 57;
                $datas['feeType'] = "Q";
            }
        } elseif ($data['transType'] == "QUICKPAY") {
            $datas['ProductType'] = 57;
            $datas['feeType'] = "Q";
        }

        return $datas;

    }

}