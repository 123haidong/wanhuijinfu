<?php

namespace app\backend\controller;

use app\BaseController;
use think\facade\Db;
use app\backend\Business\Finance as FinanceBusiness;
use app\backend\Business\GetData as GetDataBusiness;
use think\facade\Log;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Finance extends BaseController
{

    private $happy_url = "https://pb-api.leshuazf.com/external-api/";
    private $open_url = "https://mpos-trx.helipay.com/";
    private $happy_key = "32D4B920CC964293810AD5F62A911C78";


    /**
     * @param $data
     * 计算用户的收益
     */
    public function uploadflashdata($data_array)
    {
//        $data_array = [[
//            'pos_sn' => '00006502V9000S268089',
//            'amount' => 20000,
//            'card_type' => '1',
//            'service_charge_fee' => 110,
//            'fee_type' => 'Q',
//            'tran_time' => '2022-06-29 15:32:54',
//            'order_id' => "12345456749578773",
//            'merchantid' => '77857878974894',
//            'merchant_name' => "测试",
//            'sys_resp_code' => "success",
//            'rrn' => "474456",
//            'traceno' => "41454",
//            'category' => 2,
//        ]];
        set_time_limit(0);

        $business = new FinanceBusiness();

        foreach ($data_array as $key => $data) {
//            if ($data['amount'] > 100000){
//                return false;
//            }
            /**
             * 1.0 取数据表字段
             */
            //2.1查询POS表
            $pos = [];
//            if (date('m', strtotime($data['tran_time'])) != date('m')) {
//                return true;
//            }
            $pos = Db::name("pos")->where(array('pos_sn' => $data['pos_sn']))->field('id,pos_sn,traffic_code,act_code,investment,affiliation,partner_id,merchants_id,receive_type,goods_id,merchants_name,customer_no,state_id,act_time,state_cash,pos_volume,is_standard,optimize_amount,optimize_number,is_optimal,creditcard_rate,traffic_state_id')->find();
            if (!$pos) {
                $pos = Db::name("pos")->where(array('customer_no' => $data['merchantid']))->find();
                if (!$pos) {
                    continue;
                } else {
                    if (empty($pos['partner_id'])) {
                        continue;
                    }
                    $data['pos_sn'] = $pos['pos_sn'];
                }
            }
            $merchant_name = $pos['merchants_name'];



            /**
             * 3.0判断是否走代扣逻辑(云POS)
             */
            if (isset($data['is_apply']) && $data['is_apply'] == 1) {
                $pos = Db::name('pos')->where('pos_sn', $data['pos_sn'])->field('id,pos_sn,affiliation,traffic_code')->find();
                $pos['mch_no'] = $data['merchantid'];
                $re = $business->applyWithholdings($pos);
                if ($re) {
                    $result = "success";
                } else {
                    $result = "false";
                }
                return $result;
            }

            /**
             * 4.0查询用户表
             */
//            $partner = Db::name("partner")->where('id', $pos['partner_id'])->field('id,parent_id,agent_belong,name,telephone,user_level,add_time,role_id,switch_settlement')->find();
            $partner = Db::name("partner")->where('id', $pos['partner_id'])->field('id,parent_id,role_id,user_level')->find();
            if (!$partner) {
                continue;
            }
            /**
             * 4.1查询层级关系
             */
            $filed = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
            $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $partner['id']))->field($filed)->find();
            if (!$hierarchy) {
                continue;
            }
            $cost = Db::name('settlement_cost')->where(['user_id' => $pos['partner_id'], 'receive_type' => $pos['receive_type']])->field('switch_fenrun,optimize_share_price,switch_card')->find();

            /**
             * 5.0判定卡类型优化
             */
            $data = $business->optimizeCard($partner, $pos, $data, $cost);//1.优化了卡类型 2： 未做任何优化


            /**
             * 6.0交易表添加数据
             */
            if (!isset($data['single_poundage'])) {
                $data['single_poundage'] = 0;
            }

            $add_data = $business->addTransaction($pos, $data, $hierarchy);
            if (!$add_data) {
                return false;
            }
            /**
             * 2.0判断是否走流量卡逻辑
             */
            if ($data['category'] == 3) {//走流量卡分润逻辑
                $apply = array(
                    "posSn" => $pos['pos_sn'],
                    "guaranteeCash" => 0,
                    "actTime" => date("Y-m-d H:i:s", time()),
                    "customerNo" => $data['merchantid'],
                    "brandNo" => "8362899668",
                    "brandNoRelation" => "8360822033,8362899668",
                    "tran_time" => $data['tran_time'],
                    "order_id" => $data['order_id']
                );
                $business->operating_split($apply);
            }

            /**
             * 7.0修改SN表
             */
            $pos = $business->updatePos($pos, $data, $hierarchy);//(这里为了覆盖累计交易金额)
            /**
             * 8.0统计交易和激活
             */
            $business->statistical($pos, $partner, $data, $hierarchy);
            /**
             * 9.0商户添加流水逻辑、操作积分
             */
            $business->addMerchantsWater($pos, $data);

            //(2.0用户)
            if ($partner['role_id'] == 5 || $partner['role_id'] == 8) {//（2.0用户）
                /**
                 *10.0激活返现
                 */

                $business->actCashTwo($pos, $partner, $data);
                /**
                 * 11.0达标返现
                 */
                $business->standardCashTwo($pos);
                /**
                 * 12.0操作分润
                 */
                $business->operationFenRun($pos, $data);
            } elseif ($partner['role_id'] == 3 || $partner['role_id'] == 4) {//(1.0用户)
                /**
                 * 13.0操作用户返现逻辑
                 */

                $business->actCashOne($pos, $data, $hierarchy);
                /**
                 * 14.0操作用户达标逻辑
                 */
                $business->standardCash($pos);
                /**
                 * 15.0操作用户分润
                 */
                $business->operationFenRunOne($pos, $data, $hierarchy, $partner);
                $count = Db::name("excel")->where('rrn', $data['rrn'])->count();
                if ($count > 0) {
                    //标记导入成功
                    Db::name("excel")->where('rrn', $data['rrn'])->update(['state_id' => 1]);
                }
                /**
                 * 16.0 单笔分润逻辑
                 */
                if (isset($data['single_poundage']) && $data['single_poundage'] > 0) {
                    $business->singlePoundage($pos, $hierarchy, $data);
                }
            }

//            /**
//             * 公排奖励
//             */
//            if ($data['card_type'] != 0) {
//                $business->male_reward($pos['affiliation']);
//            }
            /**
             * 16.0公排排名
             */
//            $is_binding = $pos['merchants_id'] !== null ? $pos['merchants_id'] : 0;
//            if ($is_binding != 0) {//机器绑定了商户
//                $business->male_line($pos);
//            }
            /**
             * 17.0
             */
            if ($pos['affiliation'] == 1070) {//如果affiliation不为1070，忽略，如果是1070，往下执行
                $business->standardCashThree($pos);
            }

            $insert['investment'] = $pos['investment'];
            $insert['affiliation'] = $pos['affiliation'];
            $insert['partner_id'] = $pos['partner_id'];
            $insert['act_time'] = date("Y-m-d H:i:s");
            $insert['add_time'] = date("Y-m-d H:i:s");
            $insert['pos_sn'] = $pos['pos_sn'];
            $insert['goods_id'] = $pos['goods_id'];

            /**
             * 18.0 流量卡代扣(乐榕付)
             */
            if ($pos['receive_type'] == 18) {
                if ($pos['traffic_code'] == 'Y01' || $pos['traffic_code'] == 'Y02' || $pos['traffic_code'] == 'Y03' || $pos['traffic_code'] == 'Y04' || $pos['traffic_code'] == 'Y05' || $pos['traffic_code'] == 'Y06' || $pos['traffic_code'] == 'Y07' || $pos['traffic_code'] == 'Y08') {
                    $array_traffic = array(
                        "Y01" => ['day' => 10, 'money' => 36],
                        "Y02" => ['day' => 10, 'money' => 48],
                        "Y03" => ['day' => 10, 'money' => 60],
                        "Y04" => ['day' => 5, 'money' => 68],
                        "Y05" => ['day' => 1, 'money' => 60],
                        "Y06" => ['day' => 31, 'money' => 48],
                        "Y07" => ['day' => 1, 'money' => 48],
                        "Y08" => ['day' => 30, 'money' => 60],
                    );
//                    var_dump((time() - $pos['act_time']) / 86400);
//                    var_dump($array_traffic[$pos['traffic_code']]['day']);
//                    die;

                    if ((time() - $pos['act_time']) / 86400 >= $array_traffic[$pos['traffic_code']]['day'] && $pos['act_time'] != 0) {
                        $data['busiType'] = 32;
                        $data['traffic_code'] = $array_traffic[$pos['traffic_code']]['money'];
                        $data['merchantId'] = $pos['customer_no'];
                        $result = $this->applyHappyPay($data);
                        $insert['rrn'] = $result['data']['reqId'];

                        if ($result['error_code'] == 0) {
                            $insert['withholding_cash'] = $data['traffic_code'];
                            $insert['receive_type'] = 18;
                            $insert['type'] = 1;
                            $insert['error_msg'] = "申请成功";
                            $insert['state_id'] = 1;
                            Db::name('pos')->where(['customer_no' => $data['merchantid']])->update(['traffic_code' => $array_traffic[$pos['traffic_code']]['money']]);
                            Db::name('traffic_withholding_water')->insert($insert);
                        }
                    }
                } else {
                    if (time() - $pos['act_time'] > 3600 * 24 * 300) {
                        $traffic = Db::name('traffic_withholding_water')->where(['pos_sn' => $pos['pos_sn'], 'type' => 1])->where('withholding_cash', '>', 0)->field('withholding_cash,add_time')->order('id desc')->find();
                        if ($traffic) {
                            if (time() - strtotime($traffic['add_time']) > 3600 * 24 * 300) {
                                $data['busiType'] = 32;
                                $data['traffic_code'] = $traffic['withholding_cash'];
                                $data['merchantId'] = $pos['customer_no'];
                                $result = $this->applyHappyPay($data);
                                $insert['rrn'] = $result['data']['reqId'];

                                if ($result['error_code'] == 0) {
                                    $insert['withholding_cash'] = $data['traffic_code'];
                                    $insert['receive_type'] = 18;
                                    $insert['type'] = 1;
                                    $insert['error_msg'] = "申请成功";
                                    $insert['state_id'] = 1;
                                    Db::name('pos')->where(['customer_no' => $data['merchantid']])->update(['traffic_code' => $traffic['withholding_cash'], 'update_time' => time()]);
                                    Db::name('traffic_withholding_water')->insert($insert);
                                }
                            }
                        }
                    }
                }
            }
            /**
             * 刘建通（合力宝）
             */
            if ($pos['receive_type'] == 40) {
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
                        Db::name('pos')->where(['customer_no' => $data['merchantid']])->update(['traffic_code' => $data['traffic_code']]);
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
                                Db::name('pos')->where(['customer_no' => $data['merchantid']])->update(['traffic_code' => $data['traffic_code'], 'update_time' => time()]);
                                Db::name('traffic_withholding_water')->insert($insert);
                            }
                        }
                    }

                }
            }
            /**
             * 19.0 流量卡代扣(恒付通)
             */
            if ($pos['receive_type'] == 28) {
                if ($pos['traffic_code'] == 'Y01' || $pos['traffic_code'] == 'Y02' || $pos['traffic_code'] == 'Y03' || $pos['traffic_code'] == 'Y04') {
                    $array_traffic = array(
                        "Y01" => ['day' => 1, 'money' => 48],
                        "Y02" => ['day' => 10, 'money' => 48],
                        "Y03" => ['day' => 10, 'money' => 60],
                        "Y04" => ['day' => 10, 'money' => 36],
                    );
                    $data['traffic_code'] = $array_traffic[$pos['traffic_code']]['money'];
                    $data['day'] = $array_traffic[$pos['traffic_code']]['day'];
                    $result = $this->applyConstantPay($data);
                    $insert['rrn'] = $result['request_no'];
                    if ($result['back_code'] == 'SUCCESS') {
                        $insert['withholding_cash'] = $data['traffic_code'];
                        $insert['receive_type'] = 28;
                        $insert['type'] = 1;
                        $insert['error_msg'] = "申请成功";
                        $insert['state_id'] = 1;
                        Db::name('pos')->where(['customer_no' => $data['merchantid']])->update(['traffic_code' => $array_traffic[$pos['traffic_code']]['money']]);
                        Db::name('traffic_withholding_water')->insert($insert);

                    }

                } else {
                    if (time() - $pos['act_time'] > 3600 * 24 * 270) {
                        $traffic = Db::name('traffic_withholding_water')->where(['pos_sn' => $pos['pos_sn'], 'type' => 1])->where('withholding_cash', '>', 0)->field('withholding_cash,add_time')->order('id desc')->find();
                        if ($traffic) {
                            if (time() - strtotime($traffic['add_time']) > 3600 * 24 * 270) {
                                $data['traffic_code'] = $traffic['withholding_cash'];
                                $data['day'] = date('Y-m-d H:i:s', strtotime('+1hour'));
                                $result = $this->applyConstantPay($data);
                                $insert['rrn'] = $result['request_no'];
                                if ($result['back_code'] == 'SUCCESS') {
                                    $insert['withholding_cash'] = $data['traffic_code'];
                                    $insert['receive_type'] = 28;
                                    $insert['type'] = 1;
                                    $insert['error_msg'] = "申请成功";
                                    $insert['state_id'] = 1;
                                    Db::name('pos')->where(['customer_no' => $data['merchantid']])->update(['traffic_code' => $array_traffic[$pos['traffic_code']]['money'], 'update_time' => time()]);
                                    Db::name('traffic_withholding_water')->insert($insert);
                                }
                            }
                        }
                    }
                }
            }

            if ($pos['affiliation'] == 1145) {//走小慧宝逻辑
                $hui = new Xiaohui();
                $hui->uploadflashdata($data);
            }

            if ($pos['affiliation'] == 1100 || $pos['affiliation'] == 1161 || $pos['affiliation'] == 1163) {//走聚展业逻辑
//                //修改费率
//                聚优客修改费率：
//   1、SN的state_id为2、creditcard_rate为0.006、act_time与当前时间差大于80天时：走逻辑
//   2、走三方修改费率接口：
//                01、SN的receive_type为18时：走乐榕付修改费率接口，费率修改为0.63%
//                02、SN的receive_type为40时：走合利宝修改费率接口，费率修改为0.63%
//                03、SN的receive_type为51时：走电银修改费率接口，费率修改为0.63%
//                3、成功后修改cj_pos表：对应pos_id数据的creditcard_rate为0.006
                if ($pos['state_id'] == 2 && $pos['creditcard_rate'] == 0.006 && time() - $pos['act_time'] > 3600 * 24 * 80){
                    if ($pos['receive_type'] == 18){
                        $this->happyPayModifyRate($pos['customer_no'],60,63);
                    } elseif ($pos['receive_type'] == 40){
                        $this->applyOpenModifiedRateInterface($pos);
                    }
                }
                $data['merchant_name'] = $merchant_name;
                $data['traffic_state_id'] = $pos['traffic_state_id'];
                $hui = new Cluster();
                $hui->uploadflashdata($data);
            }
        }
    }


    /**
     * 修改费率
     * @return array|string[]
     */
    public function happyPayModifyRate($customer_no,$alipay,$creditRate)
    {
        $business = new FinanceBusiness();
        try {
            $apply['agentId'] = '1592812';
            $apply['merchantId'] = $customer_no;

            if ($creditRate != 0) {
                $apply['cardT0CreditRate'] = $creditRate;
                $apply['cardT1CreditRate'] = $creditRate;
            }

            if ($alipay != 0) {
                $apply['aliPayT0Rate'] = $alipay;
                $apply['aliPayT1Rate'] = $alipay;
            }

            $apply['openCard'] = 1;
            $apply['openQuick'] = 1;
            $apply['openScan'] = 1;
            $apply['openUnion'] = 1;
            $apply['key'] = $this->happy_key;
            $apply_sing = $business->cloudSign($apply);
            $apply['sign'] = strtoupper(md5($apply_sing));
            unset($apply['key']);
            $apply['source'] = 'pb_externel_zy';
            $url = "/merchantinfo/v3/merchantRate";
            $apply = json_encode($apply);
            $result = $business->curl_post($this->happy_url . $url, $apply);
            $result_array = json_decode($result, true);
            if ($result_array['error_code'] == 0) {
                $return['code'] = "000000";
                $return['message'] = "操作成功~~~";
                if ($creditRate != 0){
                    Db::name('pos')->where('customer_no', $customer_no)->update(['creditcard_rate' => 0.0063]);
                }
            } else {
                $return['code'] = "000113";
                $return['message'] = $result_array['error_msg'];
            }
        } catch (\Exception $e) {
            // 这里需要加控制，
            $return['code'] = "000114";
            $return['message'] = "操作失败~~~";
        }

        return $return;
    }


    /**
     * 乐付申请代扣
     * @return string
     */
    public function applyHappyPay($data)
    {
        $business = new FinanceBusiness();
        try {
//            $res = Db::name('pos')->where(['customer_no' => $data['merchantId']])->field('affiliation')->find();

            //2.发起代扣申请
//            $agent = $business->getpaid_keys($res['affiliation'], 6);
            $apply['agentId'] = '1592812';
            $apply['merchantId'] = $data['merchantId'];
            $apply['reqId'] = $business->make_businessnumber(5);
            $apply['busiType'] = $data['busiType'];
            $apply['withholdFee'] = $data['traffic_code'] * 100;
            $apply['key'] = $this->happy_key;
            $apply_sing = $business->cloudSign($apply);
            $apply['sign'] = strtoupper(md5($apply_sing));
            unset($apply['key']);
            $apply['source'] = 'pb_externel_zy';
            $url = "/withholdPlan/create";
            $apply = json_encode($apply);
            $result = $business->curl_post($this->happy_url . $url, $apply);
            $result_array = json_decode($result, true);


        } catch (\Exception $e) {
            // 这里需要加控制，
            $result_array['error_code'] = 22;
            $result_array['msg'] = "操作失败~~~";
        }
        return $result_array;
    }


    /**
     * 合力宝SIM代扣（刘建聪）
     * @return string
     */
    public function applyOpenShopPay($data)
    {
        $business = new FinanceBusiness();
        $dataBusiness = new GetDataBusiness();
        try {
            $res = Db::name('pos')->where(['pos_sn' => $data['pos_sn']])->field('affiliation')->find();
            //2.发起代扣申请
            $agent = $business->get_receive_key($res['affiliation'], 40);
            $send['agentNo'] = $agent['agent_id'];
            $apply['agentNo'] = $agent['agent_id'];
            $send['userId'] = $data['merchantId'];
            $apply['userId'] = $data['merchantId'];
            $apply['sn'] = $data['pos_sn'];
            $apply['chargeDate'] = $data['date'];
            $apply['amount'] = $data['traffic_code'];

            $apply['orderNum'] = $business->make_businessnumber(15);
            $send['data'] = $dataBusiness->des3EncryptDynamicKey(json_encode($apply), $agent['decryption_key']);
            $apply_sing = $dataBusiness->rsaSign($send['data']);
            $send['sign'] = $apply_sing;
            $send = json_encode($send);
            $url = "mpos-trx/sim/addOrUpdateSimFeeCharge.action";
            $result = $business->curl_post($this->open_url . $url, $send);
            $result_array = json_decode($result, true);
            $result = $dataBusiness->des3DecryptOpen($result_array['data'], $agent['decryption_key']);
            $res = json_decode($result, true);
            $res['orderNum'] = $apply['orderNum'];
        } catch (\Exception $e) {
            // 这里需要加控制，
            $res['retCode'] = '9999';
            $res['orderNum'] = '000000';
            $res['msg'] = "操作失败~~~";
        }
        return $res;
    }

    /**
     * 合力宝修改费率（刘建聪）
     * @return string
     */
    public function applyOpenModifiedRateInterface($data)
    {
        $business = new FinanceBusiness();
        $dataBusiness = new GetDataBusiness();
        try {
            $agent = $business->get_receive_key($data['affiliation'], 40);
            $send_json['agentNo'] = $agent['agent_id'];
            $send['agentNo'] = $agent['agent_id'];
            $send_json['userId'] = $data['customer_no'];
            $send['userId'] = $data['customer_no'];
            $send['sn'] = $data['pos_sn'];
            $send['posFee'][0]['radioFee'] = 0.63;
            $send['posFee'][0]['onlineCardType'] = 'CREDIT';
            $send['posFee'][0]['mposTrxType'] = 'STAND';
            $send['posFee'][0]['withdrawType'] = 'D0';
            $send['posFee'][0]['singleFee'] = 0;

            $send['scanFee'][0]['radioFee'] = 0.6;
            $send['scanFee'][0]['appPayType'] = 'ALIPAY';
            $send['scanFee'][0]['withdrawType'] = 'D0';

//        $send_json['orderNum'] = $business->make_businessnumber(15);
            $send_json['data'] = $dataBusiness->des3EncryptDynamicKey(json_encode($send), $agent['decryption_key']);
            $apply_sing = $dataBusiness->rsaSign($send_json['data']);
            $send_json['sign'] = $apply_sing;
            $send_json = json_encode($send_json);
            $url = "mpos-trx/product/feeConfig.action";
            $result = $business->curl_post($this->open_url . $url, $send_json);
            $result_array = json_decode($result, true);
            $result = $dataBusiness->des3DecryptOpen($result_array['data'], $agent['decryption_key']);
            $res = json_decode($result, true);
            if ($res['retCode'] == 0) {
                Db::name('pos')->where(['pos_sn' => $data['pos_sn']])->update(['creditcard_rate' => 0.0063]);
            }
        } catch (\Exception $e) {
            // 这里需要加控制，
            $res['retCode'] = '9999';
            $res['msg'] = "操作失败~~~";
        }
        return json($res);
    }


    /**
     * 合力宝修改费率（刘建聪）
     * @return string
     */
    public function applyOpenModifiedRate()
    {
        $data = input('post.');
        $business = new FinanceBusiness();
        $dataBusiness = new GetDataBusiness();
        try {
//            $pos = Db::name('pos')->where(['pos_sn' => $data['pos_sn']])->field('affiliation,customer_no')->find();
            //2.发起代扣申请
            $agent = $business->get_receive_key($data['affiliation'], 40);
            $send_json['agentNo'] = $agent['agent_id'];
            $send['agentNo'] = $agent['agent_id'];
            $send_json['userId'] = $data['customer_no'];
            $send['userId'] = $data['customer_no'];
            $send['sn'] = $data['pos_sn'];
            $send['posFee'][0]['radioFee'] = number_format($data['radioFee'], 2);
            $send['posFee'][0]['onlineCardType'] = 'CREDIT';
            $send['posFee'][0]['mposTrxType'] = 'STAND';
            $send['posFee'][0]['withdrawType'] = 'D0';
            $send['posFee'][0]['singleFee'] = $data['singleFee'];

//        $send_json['orderNum'] = $business->make_businessnumber(15);
            $send_json['data'] = $dataBusiness->des3EncryptDynamicKey(json_encode($send), $agent['decryption_key']);
            $apply_sing = $dataBusiness->rsaSign($send_json['data']);
            $send_json['sign'] = $apply_sing;
            $send_json = json_encode($send_json);
            $url = "mpos-trx/product/feeConfig.action";
            $result = $business->curl_post($this->open_url . $url, $send_json);
            $result_array = json_decode($result, true);
            $result = $dataBusiness->des3DecryptOpen($result_array['data'], $agent['decryption_key']);
            $res = json_decode($result, true);
            if ($res['retCode'] == 0) {
                Db::name('pos')->where(['pos_sn' => $data['pos_sn']])->update(['creditcard_rate' => $data['radioFee'] / 100]);
            }
        } catch (\Exception $e) {
            // 这里需要加控制，
            $res['retCode'] = '9999';
            $res['msg'] = "操作失败~~~";
        }
        return json($res);
    }

    /**
     * 合力宝终端绑定(刘建聪）
     * @return string
     */
    public function applyOpenBinding()
    {
        $data = input('post.');
        $business = new FinanceBusiness();
        $dataBusiness = new GetDataBusiness();
        try {
            $res = Db::name('pos')->where(['pos_sn' => $data['pos_sn']])->field('affiliation,customer_no')->find();
            //2.发起代扣申请
            $agent = $business->get_receive_key($res['affiliation'], 40);
            $send['agentNo'] = $agent['agent_id'];
            $apply['agentNo'] = $agent['agent_id'];
            $send['userId'] = $data['merchantId'];
            $apply['userId'] = $data['merchantId'];
            $apply['operateType'] = 'unbind';
            $apply['terminalType'] = 'POS';
            $apply['tusn'] = $data['pos_sn'];

            $apply['orderNum'] = $business->make_businessnumber(15);
            $send['data'] = $dataBusiness->des3EncryptDynamicKey(json_encode($apply), $agent['decryption_key']);
            $apply_sing = $dataBusiness->rsaSign($send['data']);
            $send['sign'] = $apply_sing;
            $send = json_encode($send);
            $url = "mpos-trx/member/manage/bindTerimal.action";
//            var_dump($send);
            $result = $business->curl_post($this->open_url . $url, $send);
            $result_array = json_decode($result, true);
            $result = $dataBusiness->des3DecryptOpen($result_array['data'], $agent['decryption_key']);
            $res = json_decode($result, true);
//            var_dump($res);
//            die;
            if ($res['retCode'] == "0") {
                Db::name('pos')->where(['pos_sn' => $data['pos_sn']])->update(['customer_no' => "", 'pos_volume' => 0, 'state_id' => 1]);
            }
            $res['orderNum'] = $apply['orderNum'];
        } catch (\Exception $e) {
            // 这里需要加控制，
            $res['retCode'] = '9999';
            $res['orderNum'] = '000000';
            $res['msg'] = "操作失败~~~";
        }
        return json($res);
    }

    /**
     * 合力宝修改机具押金（刘建聪）
     * @return string
     */
    public function applyOpenChangeDeposit()
    {
        $data = input('post.');
        $business = new FinanceBusiness();
        $dataBusiness = new GetDataBusiness();
        $pos_id = json_decode($data['pos_id'], true);
        $arr_id = implode(',', $pos_id);
        $pos = Db::name('pos')->whereIn('id', $arr_id)->field('id,pos_sn')->select()->toArray();
        $agent = $business->get_receive_key($data['affiliation'], 40);

        foreach ($pos as $key => $value) {
            $send = [];
            $apply = [];
            $apply_sing ="";
            try {
                //2.发起代扣申请
                $send['agentNo'] = $agent['agent_id'];
                $apply['agentNo'] = $agent['agent_id'];
                $apply['tusn'] = $value['pos_sn'];
                $apply['deposit'] = $data['deposit'] * 100;
                $apply['orderNum'] = $business->make_businessnumber(15);
                $send['data'] = $dataBusiness->des3EncryptDynamicKey(json_encode($apply), $agent['decryption_key']);
                $apply_sing = $dataBusiness->rsaSign($send['data']);
                $send['sign'] = $apply_sing;
                $send = json_encode($send);
                $url = "mpos-trx/pos/member/changeDeposit.action";
                $result = $business->curl_post($this->open_url . $url, $send);
                $result_array = json_decode($result, true);
                $result = $dataBusiness->des3DecryptOpen($result_array['data'], $agent['decryption_key']);
                $res = json_decode($result, true);
                if ($res['retCode'] == '0000') {
                    Db::name('pos')->where('id', $value['id'])->update(['act_code' => $data['deposit']]);
                }
                $res['orderNum'] = $apply['orderNum'];
            } catch (\Exception $e) {
                // 这里需要加控制，
                $res['retCode'] = '9999';
                $res['orderNum'] = '000000';
                $res['msg'] = "操作失败~~~";
            }
        }

        return json($res);
    }


    /**
     * 获取商户信息
     * @param $data
     * @return mixed
     */
    public function getMerchants($merchantId)
    {
        $business = new FinanceBusiness();
        //2.发起代扣申请
        $apply['agentId'] = '1592812';
        $apply['merchantId'] = $merchantId;
        $apply['key'] = $this->happy_key;
        $apply_sing = $business->cloudSign($apply);
        $apply['sign'] = strtoupper(md5($apply_sing));
        unset($apply['key']);
        $apply['source'] = 'pb_externel_zy';
        $url = "/merchantinfo/v3/getMerchantInfoDetail";
        $apply = json_encode($apply);
        $result = $business->curl_post($this->happy_url . $url, $apply);
        $result_array = json_decode($result, true);
        return $result_array;
    }


    private $constant_url = "https://hft.op-server.com/hft/service/main";
    private $constant_key = "380478E5676D1F423D4A4A7FE7BC2A91";

    /**
     * 申请代扣（恒付通）
     * @return string
     */
    public function applyConstantPay($data)
    {
        $business = new FinanceBusiness();
        try {
            $res = Db::name('pos')->where(['customer_no' => $data['merchantid']])->field('affiliation')->find();
            //2.发起代扣申请
            $apply['request_type'] = 'merchant_communction_money';
            $apply['sign_type'] = 'MD5';
            $apply['channel_no'] = '82546813';
            $apply['time_stamp'] = date('YmdHis');
            $apply['request_no'] = $business->make_businessnumber(5);
            $apply['merchant_no'] = $data['merchantid'];
            $apply['frooze_time'] = date('Y-m-d H:i:s', strtotime('+' . $data['day'] . ' day'));
//            $apply['frooze_time'] = date('YmdHis');
            $apply['frooze_money'] = $data['traffic_code'];

            $apply['execut_type'] = 'TELECOMFEE';
            $apply['execut_standard'] = 'YEARONCE';

            $apply_sing = $business->signConstant($apply, $this->constant_key);
            $apply['sign'] = strtoupper(md5($apply_sing));
            $apply = json_encode($apply);
            $result = $business->curl_post($this->constant_url, $apply);
            $result_array = json_decode($result, true);
            $result_array['request_no'] = $apply['request_no'];

        } catch (\Exception $e) {
            // 这里需要加控制，
            $result_array['back_code'] = false;
            $result_array['msg'] = "操作失败~~~";
        }
        return $result_array;
    }

    private $lacara = [
        'client_id' => "guanghwy",
        'client_secret' => "QKcgc4McszPhNdKn",
        'token_url' => "https://tkapi.lakala.com/auth/oauth/token",
        'get_merchant_url' => "https://tkapi.lakala.com/htkmerchants/open/merchant/info"
    ];

    /**
     * 拉卡拉 获取TOKEN
     * @return string
     */
    public function getLacaraToken()
    {
        $business = new FinanceBusiness();
        try {
            //2.发起代扣申请
            $apply['grant_type'] = 'client_credentials';
            $apply['client_id'] = $this->lacara['client_id'];
            $apply['client_secret'] = $this->lacara['client_secret'];
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            $coding = base64_encode('client_id:client_secret');
            $headers[] = 'Basic: ' . $coding;
            $result = $business->curl_post_from($this->lacara['token_url'], $apply, $headers);
            $result_array = json_decode($result, true);
        } catch (\Exception $e) {
            // 这里需要加控制，
            $result_array['back_code'] = false;
            $result_array['msg'] = "操作失败~~~";
        }
        return $result_array;

    }


    /**
     * 拉卡拉 获取商户信息
     * @return string
     */
    public function getMerchantInformation()
    {
        $externalCustomerNo = $_POST['externalCustomerNo'];
        $affiliation = $_POST['affiliation'];
        $business = new FinanceBusiness();
        $business_crypto = new GetDataBusiness();
        $return['code'] = '000010';
        try {
            //2.发起代扣申请
//            '82213407011071L'
            $apply['externalCustomerNo'] = $externalCustomerNo;
            $token = $this->getLacaraToken();
            //Rsa私钥加密
            $data['data'] = $business_crypto->rsaPrivateEncrypt(json_encode($apply), 'lacara_config_saas');
            $headers[] = 'Content-Type: application/json; charset=utf-8';
            $headers[] = 'Authorization: bearer' . $token['access_token'];
            $result = $business->curl_post_from_json($this->lacara['get_merchant_url'], json_encode($data), $headers);
            $result_array = json_decode($result, true);
            $return['back_code'] = $result_array['code'];
            if ($result_array['code'] == '000000') {
                $rsa = $business_crypto->rsaDecrypt($result_array['data'], 'lacara_config_saas', 128);
                $return['returndata']['activeNo'] = $rsa['customer']['activeNo'];
                $return['returndata']['pos'] = $rsa['pos'];
            } else {
                $return['code'] = $result_array['code'];
                $return['message'] = $result_array['message'];
            }
        } catch (\Exception $e) {
            // 这里需要加控制，
            $return['code'] = '000010';
            $return['message'] = "操作失败~~~";
        }
        return json($return);

    }

}
