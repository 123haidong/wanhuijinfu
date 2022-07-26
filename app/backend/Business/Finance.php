<?php

namespace app\backend\business;

use Monolog\Handler\IFTTTHandler;
use think\facade\Db;
use app\backend\Model\Finance as FinanceModel;
use util\Filter;
use app\backend\Business\FinanceBase;
use function Composer\Autoload\includeFile;

class Finance extends FinanceBase
{
    /**
     * 判断是否需要优化（卡类型）
     * @param $partner
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    public function optimizeCard($partner, $pos, $data)
    {
        //如果优化得次数大于0、这笔交易是信用卡、交易金额大于等于优化金额、优化数据开启状态,用户的注册时间大于一个月
        $optimize_card = 2;
        if (intval($pos['optimize_number']) > 0 && $data['card_type'] == 1 && intval($data['amount']) >= intval($pos['optimize_amount']) && intval($partner['switch_card']) == 1) {
            $data['optimize_card'] = 1;
            $data['card_type'] = 0;//信用卡转成借记卡
            Db::name('pos')->where('id', $pos['id'])->Dec('optimize_number')->update();//优化次数减一
            Db::name('optimize')->insert(['partner_id' => $pos['partner_id'], 'amount' => $data['amount'], 'pos_sn' => $data['pos_sn'], 'add_time' => time(), 'service_charge_fee' => $data['service_charge_fee'], 'affiliation' => $pos['affiliation'], 'trading_month' => date("Ymd", time())]);
            $data['service_charge_fee'] = 20;
        }
        return $data;
    }

    /**
     * 增加交易数据
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addTransaction($pos, $data, $hierarchy)
    {
        $month = date("Y_m");
        $insert = [];
        //循环用户层级数组
        foreach ($hierarchy as $key => $value) {
            if ($value == 0) {
                break;
            }
            $type = $pos['partner_id'] == $value ? 1 : 2;
            $insert[] = ['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'amount' => $data['amount'], 'platform' => $pos['receive_type'], 'goods_id' => $pos['goods_id'],
                'partner_id' => $value, 'pos_sn' => $pos['pos_sn'], 'category' => $data['category'], 'type' => $type, 'card_type' => $data['card_type'], 'fee_type' => $data['fee_type'],
                'order_id' => $data['order_id'], 'merchantid' => $data['merchantid'], 'merchant_name' => $data['merchant_name'], 'service_charge_fee' => $data['service_charge_fee'],
                'sys_resp_code' => $data['sys_resp_code'], 'rrn' => $data['order_id'] . $value, 'traceno' => $data['traceno'], 'trading_day' => date("Ymd"), 'tran_time' => $data['tran_time'], 'add_time' => time()];
        }
        $res = Db::name('deal_flow_' . $month)->insertAll($insert);
        return $res;

    }

    /**
     * 修改SN表、SN年表、机构表
     * @param $pos
     * @param $data
     * @param $hierarchy
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function updatePos($pos, $data, $hierarchy)
    {
        $years = date("Y");
        $update = [];
        if ($pos['state_id'] == 1) {//修改cj_pos表：取三方推送的商户名称、商户编号字段修改cj_pos表的merchants_name、customer_no字段（字段不为空的不修改），同时state_id变为2已激活，deal_month为当前日期，act_time为交易时间
            $update['customer_no'] = $data['merchantid'];
            $update['merchants_name'] = $data['merchant_name'];
            $update['deal_month'] = date("Y_m");
            $pos['act_time'] = $update['act_time'] = time();
            $update['state_id'] = 2;
        }
        if ($data['fee_type'] != "YM" && $data['fee_type'] != "YN" && $data['card_type'] == 1) {
            //001、判定费率creditcard_rate字段:不为空时，不修改此字段，往下执行
            //为空时，计算出费率（手续费/交易金额，限制为0.0053、0.0055、0.0058、0.006），不是这四个值，忽略，是的话添加
            if (empty($pos['creditcard_rate']) || $pos['creditcard_rate'] == 0.0000) {
                $rate = $data['service_charge_fee'] / $data['amount'];
                $rate = sprintf("%.4f", $rate);
                if ($rate == 0.0053 || $rate == 0.0055 || $rate == 0.0058 || $rate == 0.006) {
                    $update['creditcard_rate'] = $rate;
                }
            }
            //002、pos_volume累计交易增加该金额
            $update['pos_volume'] = $pos['pos_volume'] + $data['amount'];
            $years_month = date('m', strtotime($data['tran_time']));
            $years_month = $this->years_month[$years_month];
            $count = Db::name("pos_years_" . $years)->where(array('pos_sn' => $data['pos_sn']))->count();
            if ($count == 0) {//如果不存在添加数据
                $sql = "insert  into cj_pos_years_" . $years . "(pos_sn,partner_id,affiliation,investment_id,goods_id,receive_type," . $years_month . ",update_time) values('" . $data['pos_sn'] . "'," . $pos['partner_id'] . ",'" . $pos['affiliation'] . "','" . $pos['investment'] . "','" . $pos['goods_id'] . "','" . $pos['receive_type'] . "','" . $data['amount'] . "','" . time() . "')";
                $res = Db::execute($sql);
            } else {
                //增加月交易
                Db::name("pos_years_" . $years)->where(array('pos_sn' => $data['pos_sn']))->inc($years_month, $data['amount'])->update();
            }
            if ($pos['merchants_id'] != 0) {
                Db::name("adminuser")->where(array('id' => $pos['affiliation']))->inc('cumulative', $data['amount'])->update();
            }
        }
        $update_pos = Db::name('pos')->where('id', $pos['id'])->update($update);
        $pos['pos_volume'] = $pos['pos_volume'] + $data['amount'];
        return $pos;
    }

    /**
     * 统计交易和激活
     * @param $pos
     * @param $partner
     * @param $data
     * @param $hierarchy
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function statistical($pos, $partner, $data, $hierarchy)
    {
        $month = date("Ym");
        $hierarchy = array_values($hierarchy);
        //循环用户层级数组
        $update_day = [];
        $update_month = [];
        $update_day['investment'] = $pos['investment'];
        $update_day['affiliation'] = $pos['affiliation'];
        $update_day['trading'] = $data['amount'];
        $update_day['date'] = date("Ymd");
        $update_day['add_time'] = date("Y-m-d H:i:s");

        $update_month['investment'] = $pos['investment'];
        $update_month['affiliation'] = $pos['affiliation'];
        $update_month['trading'] = $data['amount'];
        $update_month['month'] = $month;
        $update_month['add_time'] = date("Y-m-d H:i:s");

        foreach ($hierarchy as $key => $value) {
            if ($value == 0) {
                break;
            }
            if ($key == 0) {
                $superior_id = 0;
            } else {
                $superior_id = $hierarchy[$key - 1];
            }
            $day_count = 0;
            $month_count = 0;
            $day_count = Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->count();
            if ($day_count > 0) {//月总统计数据存在
                if ($value == $pos['partner_id']) {//直属用户
                    if ($pos['state_id'] == 1) {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('activation')->Inc('proprietary_activation')->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number')->update();
                    } else {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number')->update();
                    }
                } else {//上级用户
                    if ($pos['state_id'] == 1) {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('activation')->Inc('trading', $data['amount'])->Inc('trading_number')->update();
                    } else {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('trading', $data['amount'])->Inc('trading_number')->update();
                    }
                }
            } else {//月总统计数据不存在
                $update_day['user_level'] = $key + 1;
                $update_day['superior_id'] = $superior_id;
                $update_day['trading_number'] = 1;
                $update_day['partner_id'] = $value;
                $update_day['activation'] = 1;
                if ($value == $pos['partner_id']) {
                    $update_day['proprietary_activation'] = 1;
                    $update_day['proprietary_trading'] = $data['amount'];
                    Db::name("agent_mcount_" . $month)->insert($update_day);
                } else {
                    Db::name("agent_mcount_" . $month)->insert($update_day);
                }
            }
            //查看是否存在总统计数据
            $month_count = Db::name("agent_mcount")->where(array('partner_id' => $value, 'month' => date("Ym")))->count();

            if ($month_count > 0) {//总统计数据存在
                if ($value == $pos['partner_id']) {//直属用户
                    if ($pos['state_id'] == 1) {
                        Db::name("agent_mcount")->where(array('partner_id' => $value, 'month' => $month))->Inc('activation')->Inc('proprietary_activation')->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number')->update();
                    } else {
                        Db::name("agent_mcount")->where(array('partner_id' => $value, 'month' => $month))->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number')->update();
                    }
                } else {//上级用户
                    if ($pos['state_id'] == 1) {
                        Db::name("agent_mcount")->where(array('partner_id' => $value, 'month' => $month))->Inc('activation')->Inc('trading', $data['amount'])->Inc('trading_number')->update();
                    } else {
                        Db::name("agent_mcount")->where(array('partner_id' => $value, 'month' => $month))->Inc('trading', $data['amount'])->Inc('trading_number')->update();
                    }
                }
            } else {//总统计数据不存在
                $update_month['user_level'] = $key + 1;
                $update_month['superior_id'] = $superior_id;
                $update_month['trading_number'] = 1;
                $update_month['partner_id'] = $value;
                $update_month['activation'] = 1;
                if ($value == $pos['partner_id']) {
                    $update_month['proprietary_activation'] = 1;
                    $update_month['proprietary_trading'] = $data['amount'];
                    Db::name("agent_mcount")->insert($update_month);
                } else {
                    Db::name("agent_mcount")->insert($update_month);
                }
            }
        }
    }

    /**
     * 2.0用户激活返现
     * @param $pos
     * @param $partner
     * @param $data
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function actCashTwo($pos, $partner, $data)
    {
        if ($pos['state_cash'] == 1) {//免押激活返现逻辑
            $active = $this->getCashback($pos['affiliation'], $pos['goods_id']);//返现数据
            if ($active) {//存在返现规则
                //根据用户的id和该台pos机的SN查询出1.该台机器是否被激活，2.该机器是否给了激活奖励，3.该机器是否达到达标交易金额，4.该台机器是否返现达标金额
                //激活返现
                $type_style = 1;
                if ((float)$pos['pos_volume'] >= (float)$active['freeze']) {
                    if (intval((time() - $pos['act_time']) / 86400) <= 30) {
                        $this->act_standard($pos, $active['act_money'], $active['activate_integral'], $active['superior_cashback'], $partner['parent_id']);
                    } else {
                        Db::name('pos')->where(['pos_sn' => $pos['pos_sn']])->update(['state_cash' => 4]);//标记为未在激活时间内完成激活
                    }
                }
            }
        } elseif ($pos['state_cash'] == 5) {//根据交易类型判断是否走返现逻辑
            $active = $this->getCashback($pos['affiliation'], $pos['goods_id']);//返现数据
            if ($active){
                if ($data['category'] == 2) {
                    $this->act_standard($pos, $active['act_money'], $active['activate_integral'], $active['superior_cashback'], $partner['parent_id']);
                }
            }

        }

    }


    /**
     * 添加商户流水
     * @param $pos
     * @param $partner
     * @param $data
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function addMerchantsWater($pos, $data)
    {
        if ($data['card_type'] == 1 && $pos['merchants_level'] != 0) {//SN绑定了商户并且卡类型为贷记卡
            if ($pos['merchants_level'] != 1) {
                $insert_day['investment_id'] = $pos['investment'];
                $insert_day['affiliation'] = $pos['affiliation'];
                $insert_day['merchants_id'] = $pos['merchants_id'];
                $insert_day['date'] = date("Ymd");
                $insert_day['add_time'] = date("Y-m-d H:i:s");
                //03、标准时，交易金额往standard_price加，手续费往standard_poundage里加
                //04、扫码时，交易金额往sweep_price加，手续费往sweep_poundage里加
                if ($data['fee_type'] == "B" || $data['fee_type'] == "Q") {
                    if ($data['fee_type'] == "B") {//添加商户日交易流水表cj_merchant_data_flow
                        $insert_day['standard_price'] = $data['amount'];
                        $insert_day['standard_poundage'] = $data['service_charge_fee'];
                        $price = "standard_price";
                        $poundage = "standard_poundage";
                    } elseif ($data['fee_type'] == "Q") {
                        $insert_day['sweep_price'] = $data['amount'];
                        $insert_day['sweep_poundage'] = $data['service_charge_fee'];
                        $price = "sweep_price";
                        $poundage = "sweep_poundage";
                    }
                    $day_count = Db::name("merchant_data_flow")->where(array('merchants_id' => $pos['merchants_id'], 'date' => date("Ymd")))->count();
                    if ($day_count > 0) {
                        Db::name("merchant_data_flow")->where(array('merchants_id' => $pos['merchants_id'], 'date' => date("Ymd")))->Inc($price, $data['amount'])->Inc($poundage, $data['service_charge_fee'])->update();
                    } else {
                        Db::name("merchant_data_flow")->insert($insert_day);
                    }
                }
            }
            $re['t1'] = Db::name("merchants")->where("id", $pos['merchants_id'])->Inc('remaining_integral', $data['service_charge_fee'])->update();
            $re['t2'] = Db::name("integral_water")->insert(['partner_id' => $pos['merchants_id'], 'type' => 1, 'integral' => $data['service_charge_fee'], 'amount' => $data['amount'], 'add_time' => time(), 'type_partner' => 2, 'pos_sn' => $pos['pos_sn']]);
        }
    }


    /**
     * 操作分润逻辑（2.0）
     * @param $pos
     * @param $data
     * @return bool|void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @throws \think\exception\PDOException
     */
    public function operationFenRun($pos, $data)
    {
        if ($data['card_type'] == 1) {//贷记卡
            $merchants_vip = Db::name("rules")->where(array('institutions_id' => $pos['affiliation'], 'level' => 1))->field('level_fenrun')->find();

            $their_earnings = $data['amount'] / 10000 * $merchants_vip['level_fenrun'];
            if ($their_earnings > 0.01 && $their_earnings < 100) {
                //1.5操作商户分润
                if ($this->operation_fenrun($pos, $their_earnings, $data)) {
                    return true;
                } else {
                    return false;
                }
            }
        }

    }


    /**
     * @param $data
     *
     */
    public function operating_split($data)
    {
        set_time_limit(0);
//        $data = array(
//            "posSn" => "1236898944623",
//            "guaranteeCash" => 3600,
//            "actTime" => "2021-07-26 18:29:00",
//            "customerNo" => "8623423701",
//            "brandNo" => "8362899668",
//            "brandNoRelation" => "8360822033,8362899668"
//        );

//        $data = array(
//            "posSn" => "123456",
//            "guaranteeCash" => '48',
//            "actTime" => date("Y-m-d H:i:s", time()),
//            "customerNo" => '100205752',
//            "brandNo" => "8362899668",
//            "brandNoRelation" => "8360822033,8362899668"
//        );

//        //获取交易时间的年月，用于记录每月流水
        $data = json_decode($data, true);
        //1.根据SN和激活时间查询表中是否存在该条数据
        $traffic = Db::name('pos')->where(['pos_sn' => $data['posSn'], 'act_time' => $data['actTime']])->count();

        if ($traffic == 0) {
            $month = date("Y_m", strtotime($data['actTime']));//交易时间
            $this->operating_table($month);

            //根据pos机的SN查询用户的id
            $pos = Db::name("pos")->where(array('pos_sn' => $data['posSn']))->field('partner_id,investment,affiliation,receive_type,goods_id,traffic_state_id')->find();
            if ($pos['receive_type'] !=11){
                $apply['investment'] = $pos['investment'];
                $apply['affiliation'] = $pos['affiliation'];
                $apply['partner_id'] = $pos['partner_id'];
                $apply['receive_type'] = $pos['receive_type'];
                $apply['goods_id'] = $pos['goods_id'];
                $apply['type'] = 1;
                $apply['act_time'] = date("Y-m-d H:i:s");
                $apply['add_time'] = date("Y-m-d H:i:s");
                $apply['withholding_cash'] = $data['guaranteeCash'];
                $apply['pos_sn'] = $pos['pos_sn'];
                $uniqueness = date("Ymdhis", strtotime($data['tranTime']));
                $unique = substr($uniqueness, -8) . $data['order'];
                $apply['rrn'] = $unique;
                Db::name('traffic_withholding_water')->insert($apply);
            }

            //如果查询不到该台机器那么直接返回错误
            if (!$pos || $pos['traffic_state_id'] == 2) {
                return false;
            } else {
                //查询用户角色
                $role = Db::name("partner")->where(array('id' => $pos['partner_id']))->field('role_id')->find();
                $data['goods_id'] = $pos['goods_id'];
                $data['partner_id'] = $pos['partner_id'];
            }

            if ($role['role_id'] == 5 || $role['role_id'] == 8){
                Db::name("pos")->where("pos_sn", $data['posSn'])->update(array('traffic_state_id' => 2, 'update_time' => time()));
                return true;
            }

            if ($role['role_id'] == 3 || $role['role_id'] == 4){
                //一、操作用户得流量卡分成
                //1.查询出用户的所有上级ID，包括自己
                $superiorids = $this->getSuperiorId_special($pos['partner_id'], 1);
                $array_id = array('parent_id' => $pos['partner_id']);
                if (!$superiorids) {
                    $superiorids = array();
                }
                array_unshift($superiorids, $array_id);//把用户自己的ID追加上
                $traffic_cash = 0;
                //2.查询出所有上级
                foreach ($superiorids as $keys => $values) {
                    //3.根据用户ID查询出用户的流量卡分成金额
                    $settlement = $this->getSettlementRatio($values['parent_id'], $pos['receive_type']);
                    if ($settlement && $settlement['traffic_cash'] >= 0) {//如果分润大于等于0，跳出分润循环
                        $traffic_cash = $settlement['traffic_cash'];
                        $id_fenrun = $values['parent_id'];//将当前用户的id作为此交易的直属。
                        break;
                    }
                }

                //根据用户ID查询出用户的层级
                $partner_name = Db::name("partner")->where('id', $id_fenrun)->field('user_level')->find();
                //3.操作用户流量卡分成
                $hierarchy = $this->getHierarchy($partner_name['user_level']);
                Db::name("pos")->where("pos_sn", $data['posSn'])->setInc('traffic_deduction_count');

                if (floatval($traffic_cash) > 0.01) {
                    //根据用户的等级得到层级和层级分润参数
                    if ($this->operation_split($id_fenrun, $traffic_cash, $month, 1, $unique, 1, $data['posSn'], 2, $hierarchy, 1) === false) {
                        return false;
                    }
                }

                //4.操作用户上级的流量卡分成
                //根据用户的id查询他上级的id
                $superiorid = $this->getSuperiorId_special($id_fenrun, 1);
                if (!$superiorid) {
                    $superiorid = array();
                }
                $array_id = array('parent_id' => $id_fenrun);
                array_unshift($superiorid, $array_id);
                if ($superiorid) {//如果上级的用户的id存在，那么遍历它。
                    foreach ($superiorid as $key => $value) {
                        //根据上级用户的id查询出上级用户的结算比例和返现数据
                        $superior_settlement = $this->getSettlementRatio($value['parent_id'], $id['receive_type']);//结算比例
                        //直属下级结算比例
                        $superior_earnings = 0;
                        $superior_settlement_value = 0;
                        if (isset($superiorid[$key - 1])) {
                            $settlement_instead = $this->getSettlementRatio($superiorid[$key - 1]['parent_id'], $id['receive_type']);
                            $lower_traffic_cash = $settlement_instead['traffic_cash'];//直属下级的流量卡分成
                            $superior_traffic_cash = $superior_settlement['traffic_cash'];//上级的流量卡分成
                            $superior_earnings = $superior_traffic_cash - $lower_traffic_cash;
                        }
                        $user_levels = array();
                        $superior_hierarchy = array();
                        $user_levels = Db::name("partner")->where('id', $value['parent_id'])->field('user_level')->find();
                        $superior_hierarchy = $this->getHierarchy($user_levels['user_level']);
                        if ($superior_earnings > 0.01) {
                            $this->operation_split($value['parent_id'], (float)$superior_earnings, $month, 1, $unique, 1, $data['posSn'], 2, $superior_hierarchy, 1); //操作用户上级金额
                        }
                    }
                }

            }


        }
    }


    /**
     * 操作流量卡分润
     * @param $id
     * @param $income
     * @param $month
     * @param $operation_type
     * @param $unique
     * @param $type_card
     * @param $pos_sn
     * @param $type_fenrun
     * @param $hierarchy
     * @param $type
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_split($id, $income, $month, $operation_type, $unique, $type_card, $pos_sn, $type_fenrun, $hierarchy, $type)
    {
//        //启动事务
        Db::startTrans();
        try {
            //三个操作 1.更新用户金额，2.插入账单，3.当月金额累加到个人收益表,
            $re['t1'] = Db::name('partner')->where(['id' => $id])->setInc('money', $income);
            $re['t2'] = Db::name("partner")->where("id", $id)->setInc('traffic', $income);
            $re['t3'] = Db::name("partner")->where("id", $id)->setInc('accumulated_earnings', $income);
            //插入总账单
            // $re['t4'] = Db::name('bill')->insert(['partner_id' => $id, 'type' => 20, 'price' => $income, 'add_time' => time(), 'rrn' => $unique, 'card_type' => $type_card, 'pos_sn' => $pos_sn]);
            //插入月账单
            $re['t5'] = Db::name('bill_' . $month)->insert(['partner_id' => $id, 'type' => 20, 'price' => $income, 'add_time' => time(), 'rrn' => $unique, 'card_type' => $type_card, 'pos_sn' => $pos_sn]);
            $re['t6'] = Db::name("partner")->where("id", $id)->setInc('accumulated_earnings', $income);
            //操作机构总分润金额
//            $re['t6'] = Db::name("adminuser")->where("id", $institutions_id)->setInc('fenrun', $income);
            $re['t7'] = Db::name("adminuser")->where("id", $institutions_id)->setInc('partner_earnings', $income);
            $time = time();
            //插入月账单明细表
//            $sql = "INSERT INTO cj_bill_detail_" . $month . " (type,add_time,rrn,card_type,pos_sn," . $hierarchy['partnerid'] . "," . $hierarchy['fenrun'] . ") VALUES ( 20 ,'" . $time . "','" . $unique . "','" . $type_card . "','" . $pos_sn . "','" . $id . "','" . $income . "') ON DUPLICATE KEY UPDATE " . $hierarchy['partnerid'] . "='" . $id . "'," . $hierarchy['fenrun'] . "='" . $income . "'";
//            $re['t8'] = Db::execute($sql);
//            if ($type == 1){
            $state = Db::name("pos")->where("pos_sn", $pos_sn)->field('traffic_state_id')->find();
            if ($state['traffic_state_id'] == 1) {
                $re['t9'] = Db::name("pos")->where("pos_sn", $pos_sn)->update(array('traffic_state_id' => 2, 'update_time' => time()));
            }
            //任意一个表写入失败都会抛出异常：
            if (in_array(0, $re)) {
                Db::rollback();
                return false;
            } else {
                // 提交事务
                Db::commit();
//                return true;
            }
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return false;
        }
    }

}
