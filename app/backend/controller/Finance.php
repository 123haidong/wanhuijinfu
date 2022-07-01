<?php

namespace app\backend\controller;

use app\BaseController;
use http\Exception\BadQueryStringException;
use think\facade\Db;
use app\backend\Business\Finance as FinanceBusiness;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Finance extends BaseController
{

    /**
     * @param $data
     * 计算用户的收益
     */
    public function uploadflashdata()
    {
        $data_array = [[
            'pos_sn' => 'G2001221380',
            'amount' => 20000,
            'card_type' => '1',
            'service_charge_fee' => 110,
            'fee_type' => 'B',
            'tran_time' => '2022-06-29 15:32:54',
            'order_id' => "12345456749578",
            'merchantid' => '77857878974894',
            'merchant_name' => "测试",
            'sys_resp_code' => "success",
            'rrn' => "474456",
            'traceno' => "41454",
            'category' => 1,
        ]];
        foreach ($data_array as $key => $data) {
            /**
             * 1.0判断是否走流量卡逻辑
             */
//            if ($data['category'] == 2) {//走流量卡分润逻辑
//
//            }
            /**
             * 2.0 取数据表字段
             */
            //2.1查询POS表
            $pos = [];
            $pos = Db::name("pos")->where(array('pos_sn' => $data['pos_sn']))->find();
            if (!$pos || $pos['partner_id'] == "") {
                continue;
            }
            //2.2查询用户表
            $partner = [];
            $partner = Db::name("partner")->where('id', $pos['partner_id'])->field('id,parent_id,switch_card,switch_fenrun,agent_belong,name,telephone,user_level,add_time,role_id,switch_settlement')->find();
            if (!$partner) {
                continue;
            }
            //2.2查询层级关系
            $filed = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
            $hierarchy = [];
            $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $partner['id']))->field($filed)->find();
            if (!$hierarchy) {
                continue;
            }
            /**
             * 3.0判定卡类型优化
             */
            $business = new FinanceBusiness();
            $optimize_card = $business->optimizeCard($partner, $pos, $data);//1.优化了卡类型 2： 未做任何优化
            if ($optimize_card == 1) {
                $data['service_charge_fee'] = 20;
            }
            /**
             * 4.0交易表添加数据
             */
            $add_data = $business->addTransaction($pos, $data, $hierarchy);
            if (!$add_data) {
                return false;
            }
            /**
             * 5.0修改SN表
             */
            $pos = $business->updatePos($pos,$data,$hierarchy);//(这里为了覆盖累计交易金额)
            /**
             * 6.0统计交易和激活
             */
            $update_data = $business->statistical($pos,$partner,$data,$hierarchy);
            /**
             *7.0激活返现
             */
            //(2.0用户)
            if ($partner['role_id'] == 5 || $partner['role_id'] == 8){
                $act_cash = $business->actCashTwo($pos,$partner,$data);
            }elseif($partner['role_id'] == 3 || $partner['role_id'] == 4){//(1.0用户)

            }
            /**
             * 8.0商户添加流水逻辑、操作积分
             */
            //(2.0用户)
            $business->addMerchantsWater($pos,$partner,$data);

            /**
             * 9.0操作分润（2.0）
             */
            $business->operationFenRun($pos,$data);

        }

        die;

        if ($data['dataType'] == 0) {//助贷通开通通知
            foreach ($data['dataList'] as $key => $data) {
                $id = Db::name("pos")->where(array('pos_sn' => $data['termSn'], 'pos_service_id' => 1))->field('partner_id,goods_id,affiliation,traffic_card_id,affiliation')->find();
                if (!$id) {
                    continue;
                } else {
                    $goods_cash = $this->get_goods_cash($id['goods_id']);
                    if ($goods_cash['active_cash'] == 3 || $goods_cash['active_cash'] == 5) {//判断是否是完成代扣POS服务费机器
                        //根据Sn查询是否存在Pos服务费流水
                        $water_count = Db::name("withholding_water")->where(['type' => 1, 'pos_sn' => $data['termSn']])->count();
                        if ($water_count == 0) {
                            $pos_result = $this->apply_withholding($id['affiliation'], $data['termSn'], $id['traffic_card_id'], $data, 1, $id['partner_id'], 2, 1, $id['goods_id']);
                        }
                    }
                }
            }
        } else {
            foreach ($data['dataList'] as $key => $data) {
                //获取交易时间的年月，用于记录每月流水
                $data['amount'] = round((float)$data['amount'] / 100, 2);
                $data['settleAmount'] = round((float)$data['settleAmount'] / 100, 2);
                $month = date("Y_m", strtotime($data['tranTime']));//交易月份
                $years = date("Y", strtotime($data['tranTime']));//交易年
                //判断是否是扫码类型
                if ($data['tranCode'] == "02B100" || $data['tranCode'] == "02B200" || $data['tranCode'] == "02W100" || $data['tranCode'] == "02W200" || $data['tranCode'] == "02Y100" || $data['tranCode'] == "02Y200" || $data['tranCode'] == "0AB200" || $data['tranCode'] == "0AW200" || $data['tranCode'] == "0AY200") {//扫码类型
                    $data['feeType'] = "Q";
                }
                if (!(isset($data['termSn']))) {
                    continue;
                }
                //记录流水
                $log = $this->prepare_log($data, 1);
                //月初生成表
                $this->operating_table($month);
                //生成唯一标识
                $uniqueness = date("Ymdhis", strtotime($data['tranTime']));
                $unique = substr($uniqueness, -8) . $data['rrn'];
                //数据过滤
                if ($data['termSn'] == " " || $data['sysRespCode'] != "00" || !(isset($data['sysRespCode'])) || $data['sysRespCode'] != "00" || $log == 2) {
                    continue;
                }
                //机型判断
                if (!(isset($data['termModel']))) {
                    $data['termModel'] = "H9";
                }
                //根据pos机的SN查询用户的id
                $id = Db::name("pos")->where(array('pos_sn' => $data['termSn']))->field('is_deposit,creditcard_rate,investment,pos_sn,pos_volume,partner_id,goods_id,merchants_id,state_id,act_time,optimize_number,optimize_amount,is_optimal,affiliation,state_cash,is_standard,traffic_card_id,receive_type,is_integral')->find();
                $this->returnDeposit($id['state_id'], $id['is_deposit'], $id['merchants_id'], $id['affiliation'], $id['goods_id'], $id['receive_type'], $id['pos_sn']);

                if ($id['creditcard_rate'] == 0.00) {//费率为空，计算出来添加进去
                    $rate = ($data['amount'] - $data['settleAmount']) / $data['amount'];
                    $rate = sprintf("%.4f", $rate);
                    if ($data['feeType'] == "B" && $data['cardType'] == 1) {
                        if ($rate < 0.0065) {
                            Db::name("pos")->where(array('pos_sn' => $data['termSn']))->update(['creditcard_rate' => $rate]);
                            $id['creditcard_rate'] = $rate;
                        }
                    }

                }

                if (!(isset($data['cardType']))) {
                    $data['cardType'] = 1;
                }

                if (!$id || $id['partner_id'] == "") {
                    continue;
                } else {
                    $partner_name = Db::name("partner")->where('id', $id['partner_id'])->field('parent_id,name,telephone,user_level,add_time,role_id,is_recom')->find();
                    $data['goods_id'] = $id['goods_id'];
                    $data['partner_id'] = $id['partner_id'];
                    $data['affiliation'] = $id['affiliation'];
                    $data['receive_type'] = $id['receive_type'];
                    $data['act_time'] = $id['act_time'];

                    $goods_cash = $this->get_goods_cash($id['goods_id']);//查询产品表规则设置
                    if (!$goods_cash) {
                        continue;
                    }

                    if ($goods_cash['active_conditions'] == 1) {//任意交易激活
                        if ($id['state_id'] == 1 || $id['state_id'] == 0) {
                            //更新pos机的激活时间
                            Db::name('pos')->where(array('pos_sn' => $data['termSn']))->update(['act_time' => time(), 'state_id' => 2, 'deal_month' => date("Y-m", time())]);
                            if ($partner_name['role_id'] == 5 || $partner_name['role_id'] == 8) {//2.0角色
                                //激活返积分
                                if ($id['is_integral'] == 1) {
                                    $type_style = 1;//返积分操作

                                    $cashback = $this->getRecom($id['affiliation'], $id['goods_id']);//返现数据
                                    $this->act_integral($id['partner_id'], $type_style, $cashback['activate_integral'], $data['termSn']);
                                }
                                //推荐奖励
//                                if ($partner_name['is_recom'] == 1) {//未反推荐奖励
//                                    //根据机构ID获取推荐奖数据
//                                    $recom = $this->getRecom($id['affiliation'], $id['goods_id']);
//                                    if ($recom['is_referral'] == 1) {//is_referral 推荐奖开关 开着的状态
//                                        $type_style = 26;//推荐奖励(给直属上级的)
//                                        $this->act_recom($id['partner_id'], $partner_name['parent_id'], $type_style, $recom['referral_bonuses'], $data['termSn'], $month, $id['affiliation']);
//                                    }
//
//                                }
                            }
                        }
                    }

                    if ($goods_cash['active_cash'] == 4) {//无激活返现
                        if ($id['state_cash'] == 1) {
                            Db::name('pos')->where(['pos_sn' => $data['termSn']])->update(['state_cash' => 3]);//标记为无激活
                        }
                    } elseif ($goods_cash['active_cash'] == 3) {//快钱押金逻辑(POS服务费代扣)（有时间限制）
                        if ($id['state_cash'] == 1) {
                            Db::name('pos')->where(['pos_sn' => $data['termSn']])->update(['state_cash' => 5]);//标记为快钱押金逻辑
                        }
                    }
                    if ($goods_cash['standard_conditions'] == 1) {//无达标返现
                        if ($id['is_standard'] == 0) {
                            Db::name('pos')->where(['pos_sn' => $data['termSn']])->update(['is_standard' => 3]);//标记为无达标
                        }
                    }

                }


                /**
                 * 卡类型优化
                 */
                //根据用户ID查询出用户的名字和手机号
//                $partner_name = Db::name("partner")->where('id', $id['partner_id'])->field('name,telephone,user_level,add_time,role_id')->find();
                $time_difference = intval((time() - $partner_name['add_time']) / 86400);
                //根据SN的归属查询合伙人所属机构
                $db = Db::connect('db1');
                $institutionsId = $this->getInstitutionsId($id['partner_id'], $db);
                //根据机构ID查询出机构设置的优化金额
                $adminuser = Db::name("adminuser")->where('id', $institutionsId)->field('name,optimize_amount,optimize_card_start_time,optimize_card_end_time')->find();
                //获取一级代理的优化状态
                $admin = $this->get_switch($id['partner_id']);
                //如果优化得次数大于0、这笔交易是信用卡、交易金额大于等于优化金额、优化数据开启状态,用户的注册时间大于一个月
                $optimizing = 2;
                if (intval($id['optimize_number']) > 0 && $data['cardType'] == 1 && intval($data['amount']) >= intval($id['optimize_amount']) && intval($admin['switch_card']) == 1 && $time_difference > 30) {
                    $data['cardType'] = 0;//信用卡转成借记卡
                    $optimizing = 1;
                    Db::name('pos')->where(['pos_sn' => $data['termSn']])->setDec('optimize_number', 1);//优化次数减一
                    //记录到流水中
                    $transaction_type = 1;//普通交易
                    if ($data['feeType'] == "YM" || $data['feeType'] == "YN") {//云闪付
                        $transaction_type = 2;
                    }
                    $res = Db::name('optimize')->insert(['partner_id' => $id['partner_id'], 'partner_name' => $partner_name['name'], 'partner_telephone' => $partner_name['telephone'], 'amount' => $data['amount'], 'settlement' => $data['settleAmount'], 'pos_sn' => $data['termSn'], 'add_time' => time(), 'institutions' => $adminuser['name'], 'type' => $transaction_type, 'card_type' => 1, 'affiliation' => $institutionsId, 'optimize_type' => 1, 'trading_month' => date("Ymd", time())]);
                }


                //如果是自备押金机，并且该机器是未激活状态，那么直接返回信息。
                if ($id['goods_id'] == 2) {
                    //查询该机器是否已经交付押金
                    $deposit = Db::name("goods_deposit")->where(array('pos_sn' => $data['termSn']))->field('state_id')->find();
                    //如果未交付押金，则直接退出本次循环，否则程序继续往下执行，这样可以有分润，激活返现，计算累计交易
                    if ($deposit['state_id'] == 1) {
                        continue;
                    }
                }

                //根据用户ID获取层级ID（包括自己）
                $superiorids = $this->get_superiorids($id['partner_id']);


                $data = $this->get_userid_by_level($superiorids, $data);

                //根据产品id获取他的平台ID
                $platform = Db::name("goods")->where(array('id' => $data['goods_id']))->field('type_id')->find();
                $data['platform'] = $platform['type_id'];

                //判断是增加流水还是冲正操作
                $res_water = $this->prepare($data, $month);
                if ($data['cardType'] != 0) {
                    $Institutions = $this->getInstitutions($data['affiliation']);
                }
                if ($res_water == 2) {
                    continue;
                }
                $data['receive_type'] = $data['platform'];
                /**
                 * 公排奖励
                 */
                if ($data['cardType'] != 0) {
                    $this->male_reward($id['affiliation'], $Institutions['cumulative']);
                }

                /**
                 * 公排排名
                 */
                $is_binding = $id['merchants_id'] !== null ? $id['merchants_id'] : 0;


                if ($is_binding != 0) {//机器绑定了商户
                    $this->male_line($id['merchants_id'], $id['affiliation'], $id['pos_sn']);
                }
                //增加对应SN的年数据表
                $years_water = $this->add_annual_data($data, $years);
                //记录代扣时间
                $this->record_withholding_time($goods_cash, $data['amount'], $id['pos_sn']);
                $type_settlement = $platform['type_id'];
                $settlement_ratio = $this->get_settlement_ratio($id, $data);
                $type = 1;
                //代理商结算成本（没有绑定商户）
                $this->earnings((float)$data['amount'], (float)$data['settleAmount'], $settlement_ratio, $id['partner_id'], $data['termModel'], $month, $unique, $data['termSn'], $id['goods_id'], $data['cardType'], $optimizing, $id['is_optimal'], $superiorids, $type_settlement, $db, $goods_cash, $time_difference, $is_binding, $institutionsId, $data['feeType'], $partner_name['role_id'], $id['receive_type'], $id['creditcard_rate'], $type);
                //如果是借记卡（单笔交易，也就是交易金额）
//              <=4250元以内，按照
                //直属
                //手续费=交易金额-结算金额
                //分润 = 手续费-交易金额*结算比例（需要设置的数值）
                //上级
                //分润 = （上级结算比例 - 直属下级结算比例）*交易金额
//              >4250元
                //直属
                //手续费=交易金额-结算金额
                //分润 = 手续费-封顶结算值（咱们设置）
                //上级
                //分润 = 直属的封顶结算值 - 自己的封顶结算值
//其他
                //直属
                //手续费=交易金额-结算金额
                //分润 = 手续费-交易金额*结算比例（需要设置的数值）
                //上级
                //分润 = （上级结算比例 - 直属下级结算比例）*交易金额
            }
        }
    }
}
