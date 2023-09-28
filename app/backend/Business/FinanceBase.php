<?php

namespace app\backend\business;

use http\Exception\BadQueryStringException;
use think\facade\Db;
use think\validate\ValidateRule;

class FinanceBase
{

    /**
     * 根据等级获取等级字段
     */
    public function getFiledByLevel($user_level)
    {
        switch ($user_level) {
            case 1:
                $data['user_level'] = "one";
                break;
            case 2:
                $data['user_level'] = "two";
                break;
            case 3:
                $data['user_level'] = "three";
                break;
            case 4:
                $data['user_level'] = "four";
                break;
            case 5:
                $data['user_level'] = "five";
                break;
            case 6:
                $data['user_level'] = "six";
                break;
            case 7:
                $data['user_level'] = "seven";
                break;
            case 8:
                $data['user_level'] = "eight";
                break;
            case 9:
                $data['user_level'] = "nine";
                break;
            case 10:
                $data['user_level'] = "ten";
                break;
            case 11:
                $data['user_level'] = "eleven";
                break;
            case 12:
                $data['user_level'] = "twelve";
                break;
            case 13:
                $data['user_level'] = "thirteen";
                break;
            case 14:
                $data['user_level'] = "fourteen";
                break;
            case 15:
                $data['user_level'] = "fifteen";
                break;
            case 16:
                $data['user_level'] = "sixteen";
                break;
            case 17:
                $data['user_level'] = "seventeen";
                break;
            case 18:
                $data['user_level'] = "eighteen";
                break;
            case 19:
                $data['user_level'] = "nineteen";
                break;
            case 20:
                $data['user_level'] = "twenty";
                break;
        }
        return $data;
    }


    public $years_month = array(
        '1' => 'january',
        '01' => 'january',
        '2' => 'february',
        '02' => 'february',
        '3' => 'march',
        '03' => 'march',
        '4' => 'april',
        '04' => 'april',
        '5' => 'may',
        '05' => 'may',
        '6' => 'june',
        '06' => 'june',
        '7' => 'july',
        '07' => 'july',
        '8' => 'august',
        '08' => 'august',
        '9' => 'september',
        '09' => 'september',
        '10' => 'october',
        '11' => 'november',
        '12' => 'december',
    );

    /**
     * 根据用户的ID和传入的类型，查询出对应的返现值(1.0)
     */
    public function getActivateCashback($id, $type)
    {
        //根据用户的ID和传入的类型
        $act_cashback = Db::name("act_cash")->where(array('partner_id' => $id, 'type' => $type))->find();

        return $act_cashback;

    }

    /**
     * 判断两日期相差月份
     */
    public function month_numbers($start_m, $end_m)
    { //日期格式为2018-8-28
        $date1 = explode('-', $start_m);
        $date2 = explode('-', $end_m);

        if ($date1[1] < $date2[1]) { //判断月份大小，进行相应加或减
            $month_number = abs($date1[0] - $date2[0]) * 12 + abs($date1[1] - $date2[1]);
        } else {
            $month_number = abs($date1[0] - $date2[0]) * 12 - abs($date1[1] - $date2[1]);
        }
        return $month_number;
    }


    /**
     * 根据机构ID和产品ID查询机构设置的2.0返现数据
     */
    public function getCashback($institutionsId, $goods_id)
    {
        //根据用户的ID和传入的类型
        $act_cashback = Db::name("cashback")->where(array('institutions_id' => $institutionsId, 'goods_id' => $goods_id))->find();
        if (!$act_cashback) {
            return false;
        }
        return $act_cashback;

    }

    /**
     * 根据机构ID和产品ID查询用户设置的返现规则
     */
    public function getActCash($partner_id, $goods_id)
    {
        //根据用户的ID和传入的类型
        $act_cashback = Db::name("cashback")->where(array('partner_id' => $partner_id, 'goods_id' => $goods_id))->find();
        if (!$act_cashback) {
            return false;
        }
        return $act_cashback;

    }

    /**
     * @param $superior_active
     * @param $id
     * @param $pos_sn
     * @param $unique
     * @param $goods_id
     * @param $month
     * @param $hierarchy
     * @param $db
     * @param $superiorids
     * 激活返现操作
     */
    public function activate_operation($hierarchy, $id, $pos, $active_cash, $type_style)
    {
        $hierarchy = array_reverse($hierarchy);
        $hierarchy = array_values($hierarchy);
        //操作用户的返现金额
        if (floatval($active_cash) > 0) {
            $type = 2;
            $this->act_active($id, $active_cash, $pos, $type);
            //操作用户上级的返现金额
            if ($hierarchy) {
                foreach ($hierarchy as $k => $v) {
                    if ($hierarchy[$k + 1] == 0) {
                        break;
                    }
                    $cash = 0;

                    $superior_cash = $this->getActivateCashback($v, $pos['goods_id']);//用户上级的返现值
                    $instead_cash = $this->getActivateCashback($hierarchy[$k + 1], $pos['goods_id']);
                    if ($type_style == 2) {
                        $cash = (float)$superior_cash['act_money'] - (float)$instead_cash['act_money'];
                    } elseif ($type_style == 3) {
                        $cash = (float)$superior_cash['standard_cash'] - (float)$instead_cash['standard_cash'];
                    }
                    $this->act_active($v, $cash, $pos, $type);

                }
            }
        } else {
            Db::name('pos')->where(['pos_sn' => $pos['pos_sn']])->update(['state_cash' => 2, 'update_time' => time()]);
        }
    }


    /**
     * 1.0返现
     * @param $pos
     * @param $money
     * @param $integral
     * @param $superior_cashback
     * @param $superior_id
     * @return false|void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function act_active($id, $money, $pos, $type)
    {
        $month = date("Y_m");
        if ($money > 0) {
            //启动事务
//            Db::startTrans();
            try {
                //操作用户自己的账单
                $re['t1'] = Db::name("partner")->where("id", $id)->Inc('actmoney', $money)->update();
                $re['t2'] = Db::name("adminuser")->where("id", $pos['affiliation'])->Inc('partner_earnings', $money)->update();
                $re['t3'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $id, 'type' => $type, 'price' => $money, 'add_time' => time(), 'type_partner' => 1, 'pos_sn' => $pos['pos_sn']]);
                if ($type == 2) {
                    $re['t4'] = Db::name('pos')->where(['pos_sn' => $pos['pos_sn']])->update(['state_cash' => 2, 'update_time' => time()]);
                } else {
                    $re['t4'] = Db::name('pos')->where(['pos_sn' => $pos['pos_sn']])->update(['is_standard' => 2, 'standard_time' => date("Y-m-d H:i:s", time())]);
                }
//                if (isset($re)) {
//                    //任意一个表写入失败都会抛出异常：
//                    if (in_array(0, $re)) {
//                        Db::rollback();
//                    } else {
//                        // 提交事务
//                        Db::commit();
//                    }
//                }
            } catch (Exception $e) {
                // 回滚事务
//                Db::rollback();
                return false;
            }
        }
    }


    /**
     * @param $pos
     * @param $money
     * @param $integral
     * @param $superior_cashback
     * @param $superior_id
     * @return false|void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function act_standard($pos, $money, $integral, $superior_cashback, $superior_id,$integral_type)
    {
        $month = date("Y_m");
        if ($money > 0 || $integral > 0) {
            if ($integral_type == 1){
                $integral_filed = 'remaining_integral';
            }else{
                $integral_filed = 'two_integral';
            }
            //启动事务
            Db::startTrans();
            try {
                //操作用户自己的账单
                if ($money > 0){
                    $re['t1'] = Db::name("partner")->where("id", $pos['partner_id'])->Inc('actmoney', $money)->update();
                }
                if ($integral > 0){
                    $re['t1'] = Db::name("partner")->where("id", $pos['partner_id'])->Inc($integral_filed, $integral)->update();
                }

                if ($superior_cashback > 0) {
                    $re['t2'] = Db::name("partner")->where("id", $superior_id)->Inc('actmoney', $superior_cashback)->update();
                    $re['t5'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $superior_id, 'type' => 2, 'price' => $superior_cashback, 'add_time' => time(), 'type_partner' => 1, 'pos_sn' => $pos['pos_sn']]);
                }
                if ($superior_cashback + $money > 0){
                    $re['t3'] = Db::name("adminuser")->where("id", $pos['affiliation'])->Inc('partner_earnings', $superior_cashback + $money)->update();
                }

                $re['t4'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $pos['partner_id'], 'type' => 2, 'price' => $money, 'add_time' => time(), 'type_partner' => 1, 'pos_sn' => $pos['pos_sn']]);
                $re['t6'] = Db::name("integral_water")->insert(['partner_id' => $pos['partner_id'], 'type' => 1, 'integral' => $integral, 'add_time' => time(), 'type_partner' => 1, 'pos_sn' => $pos['pos_sn']]);
                $re['t7'] = Db::name('pos')->where(['pos_sn' => $pos['pos_sn']])->update(['state_cash' => 2, 'update_time' => time()]);
                if (isset($re)) {
                    //任意一个表写入失败都会抛出异常：
                    if (in_array(0, $re)) {
                        Db::rollback();
                    } else {
                        // 提交事务
                        Db::commit();
                    }
                }
            } catch (Exception $e) {
                // 回滚事务
                Db::rollback();
                return false;
            }
        }
    }


    /**
     * 操作流量卡分润
     * @param $id
     * @param $income
     * @param $month
     * @param $unique
     * @param $type_card
     * @param $pos
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_splits($id, $income, $month, $unique, $type_card, $pos)
    {
//        //启动事务
        Db::startTrans();
        try {
            //三个操作 1.更新用户金额，2.插入账单，3.当月金额累加到个人收益表,
            $re['t1'] = Db::name("partner")->where("id", $id)->Inc('actmoney', $income)->update();
            //插入月账单
            $re['t2'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $id, 'type' => 3, 'type_partner' => 1, 'price' => $income, 'add_time' => time(), 'pos_sn' => $pos['pos_sn']]);
            //操作机构总分润金额
            $re['t3'] = Db::name("adminuser")->where("id", $pos['affiliation'])->Inc('partner_earnings', $income)->update();
            $state = Db::name("pos")->where("pos_sn", $pos['pos_sn'])->field('traffic_state_id')->find();
            if ($state['traffic_state_id'] == 1) {
                $re['t4'] = Db::name("pos")->where("pos_sn", $pos['pos_sn'])->update(array('traffic_state_id' => 2, 'update_time' => time()));
            }
            $re['t5'] = Db::name("pos")->where("pos_sn", $pos['pos_sn'])->Inc('traffic_deduction_count')->update();

            // 任意一个表写入失败都会抛出异常：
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

    /**
     * 操作流量卡分润
     * @param $id
     * @param $income
     * @param $month
     * @param $unique
     * @param $type_card
     * @param $pos
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_split($id, $income, $month, $unique, $type_card, $pos)
    {
//        //启动事务
        Db::startTrans();
        try {
            //三个操作 1.更新用户金额，2.插入账单，3.当月金额累加到个人收益表,
            $re['t1'] = Db::name("partner")->where("id", $id)->Inc('traffic', $income)->update();
            //插入月账单
            $re['t2'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $id, 'type' => 20, 'type_partner' => 1, 'price' => $income, 'add_time' => time(), 'pos_sn' => $pos['pos_sn']]);
            //操作机构总分润金额
            $re['t3'] = Db::name("adminuser")->where("id", $pos['affiliation'])->Inc('partner_earnings', $income)->update();
            $state = Db::name("pos")->where("pos_sn", $pos['pos_sn'])->field('traffic_state_id')->find();
            if ($state['traffic_state_id'] == 1) {
                $re['t4'] = Db::name("pos")->where("pos_sn", $pos['pos_sn'])->update(array('traffic_state_id' => 2, 'update_time' => time()));
            }
            $re['t5'] = Db::name("pos")->where("pos_sn", $pos['pos_sn'])->Inc('traffic_deduction_count')->update();
//        var_dump($re);
//        die;
            // 任意一个表写入失败都会抛出异常：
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

    /**
     * 操作分润
     * @param $pos
     * @param $income
     * @param $data
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_fenrun($pos, $income, $data)
    {
        //启动事务
        Db::startTrans();
        try {
            $month = date("Ym", time());
            $date = date('Ymd');
            $months = date("Y_m", time());
            $month_date = date("Ymd", time());
            //三个操作 1.更新用户金额，2.插入账单，3.当月金额累加到个人收益表,
            $re['t1'] = Db::name("partner")->where(['id' => $pos['partner_id']])->Inc('personalmoney', $income)->update();
            $re['t2'] = Db::name("adminuser")->where(['id' => $pos['affiliation']])->Inc('partner_earnings', $income)->update();
            $re['t3'] = Db::name("agent_mcount")->where(array('partner_id' => $pos['partner_id'], 'month' => $month))->Inc('agent_profit', $income)->update();
            $re['t4'] = Db::name("agent_mcount_" . $month)->where(array('partner_id' => $pos['partner_id'], 'date' => $date))->Inc('agent_profit', $income)->update();
            $re['t5'] = Db::name('bill_' . $months)->insert(['investment_id' => $pos['investment'], 'receive_type' => $pos['receive_type'], 'amount' => $data['amount'], 'service_charge_fee' => $data['service_charge_fee'], 'affiliation' => $pos['affiliation'], 'partner_id' => $pos['partner_id'], 'price' => $income, 'add_time' => time(), 'rrn' => $data['rrn'], 'card_type' => $data['card_type'], 'pos_sn' => $pos['pos_sn'], 'incomes' => $income, 'tran_time' => $data['tran_time'], 'month_date' => $month_date, 'fee_type' => $data['fee_type']]);
//            var_dump($re);
//            die;
//            //任意一个表写入失败都会抛出异常：
            if (in_array(0, $re)) {
                Db::rollback();
                return false;
            } else {
                // 提交事务
                Db::commit();
            }
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return false;
        }
    }


    /**
     * 根据字段获取用户等级
     */
    public function getLevelByFiled($filed)
    {
        switch ($filed) {
            case "one":
                $data['user_level'] = 1;
                break;
            case "two":
                $data['user_level'] = 2;
                break;
            case "three":
                $data['user_level'] = 3;
                break;
            case "four":
                $data['user_level'] = 4;
                break;
            case "five":
                $data['user_level'] = 5;
                break;
            case "six":
                $data['user_level'] = 6;
                break;
            case "seven":
                $data['user_level'] = 7;
                break;
            case "eight":
                $data['user_level'] = 8;
                break;
            case "nine":
                $data['user_level'] = 9;
                break;
            case "ten":
                $data['user_level'] = 10;
                break;
            case "eleven":
                $data['user_level'] = 11;
                break;
            case "twelve":
                $data['user_level'] = 12;
                break;
            case "thirteen":
                $data['user_level'] = 13;
                break;
            case "fourteen":
                $data['user_level'] = 14;
                break;
            case "fifteen":
                $data['user_level'] = 15;
                break;
            case "sixteen":
                $data['user_level'] = 16;
                break;
            case "seventeen":
                $data['user_level'] = 17;
                break;
            case "eighteen":
                $data['user_level'] = 18;
                break;
            case "nineteen":
                $data['user_level'] = 19;
                break;
            case "twenty":
                $data['user_level'] = 20;
                break;
        }
        return $data;
    }

    /**
     * 根据用户ID获取机构id
     */
    public function getInstitutionsId($id)
    {
        $institutions_id = Db::name("partner")->where(array('id' => $id))->field('affiliation')->find();
        if ($institutions_id['affiliation']) {
            $result = $institutions_id['affiliation'];
        } else {
            $result = 0;
        }
        return $result;
    }

    public function get_switch($id,$receive_type)
    {
        $cost = Db::name('settlement_cost')->where(['user_id'=>$id,'receive_type'=>$receive_type])->field('switch_fenrun,optimize_share_price,switch_card')->find();
        return $cost;
    }

    public function get_rules($id)
    {
        $result = Db::name('adminuser_rule')->where('adminuser_id', $id)->field('optimize_share_price')->find();
        return $result;
    }

    /**
     * 添加月份表
     * @param $month
     */
    public function operating_table($month)
    {
        //每个月的流水表，没有则添加，有就不做操作
        $isTable = Db::query('SHOW TABLES LIKE "cj_pos_' . $month . '"');
        if (!$isTable) {
            $sql = "CREATE TABLE `cj_pos_" . $month . "` (
                                               `pos_sn` varchar(50) NOT NULL,
                                              `profit` decimal(50,2) NOT NULL DEFAULT '0.00',
                                              `id` varchar(50) NOT NULL,
                                              `add_time` varchar(20) NOT NULL,
                                              `goods_id` int(20) NOT NULL,
                                              `model` varchar(20) NOT NULL,
                                              `state_id` tinyint(2) NOT NULL COMMENT '1:代表有效数据2：代表无效数据',
                                              `partner_id` int(20) NOT NULL COMMENT '用户ID',
                                              `card_type` int(2) NOT NULL COMMENT '0:借记卡1：贷记卡',
                                              `fee_type` varchar(20) NOT NULL COMMENT 'YM YN云闪付 B普通',
                                              `level_one_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为1的用户id',
                                              `level_two_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为2的用户id',
                                              `level_three_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为3的用户id',
                                              `level_four_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为4的用户id',
                                              `level_five_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为5的用户id',
                                              `level_six_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为6的用户id',
                                              `level_seven_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为7的用户id',
                                              `level_eight_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为8的用户id',
                                              `platform` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1：畅捷2：乐刷',
                                              `affiliation` int(10) NOT NULL DEFAULT '1' COMMENT '机构id',
                                              PRIMARY KEY (`id`),
                                              UNIQUE KEY `id` (`id`) USING BTREE,
                                              KEY `goods_id` (`goods_id`) USING BTREE,
                                              KEY `pos_sn` (`pos_sn`) USING BTREE,
                                              KEY `card_type_p` (`card_type`,`partner_id`) USING BTREE,
                                              KEY `fee_type_p` (`fee_type`,`partner_id`) USING BTREE,
                                              KEY `partner_id` (`partner_id`) USING BTREE,
                                              KEY `level_one_partnerid` (`level_one_partnerid`,`platform`) USING BTREE,
                                              KEY `level_two_partnerid` (`level_two_partnerid`,`platform`) USING BTREE,
                                              KEY `level_three_partnerid` (`level_three_partnerid`,`platform`) USING BTREE,
                                              KEY `level_four_partnerid` (`level_four_partnerid`,`platform`) USING BTREE,
                                              KEY `level_five_partnerid` (`level_five_partnerid`,`platform`) USING BTREE,
                                              KEY `level_six_partnerid` (`level_six_partnerid`,`platform`) USING BTREE,
                                              KEY `level_seven_partnerid` (`level_seven_partnerid`,`platform`) USING BTREE,
                                              KEY `level_eight_partnerid` (`level_eight_partnerid`,`platform`) USING BTREE,
                                              KEY `card_type_plat` (`card_type`,`platform`) USING BTREE
                                            ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
            Db::execute($sql);

        }

        //增加详细当月流水表
        $isTable_deal = Db::query('SHOW TABLES LIKE "cj_deal_flow_' . $month . '"');
        if (!$isTable_deal) {
            $sql = "CREATE TABLE `cj_deal_flow_" . $month . "` (
                      `id` int(10) NOT NULL AUTO_INCREMENT COMMENT '自增主键id',
                      `partner_id` int(10) NOT NULL COMMENT '用户ID',
                      `type_partner` tinyint(4) NOT NULL DEFAULT '1' COMMENT '1：服务商 2：商户',
                      `pos_sn` char(32) NOT NULL COMMENT 'pos机的SN',
                      `tran_time` datetime NOT NULL COMMENT '交易时间',
                      `card_type` int(2) unsigned NOT NULL COMMENT '卡类型，0:借记卡，1:信用卡',
                      `merchant_name` varchar(255) NOT NULL COMMENT '商户名称',
                      `merchantid` char(50) NOT NULL COMMENT '商户号',
                      `amount` decimal(20,2) NOT NULL COMMENT '交易金额',
                      `settle_amount` decimal(20,2) NOT NULL COMMENT '结算金额',
                      `fee_type` varchar(10) NOT NULL COMMENT '手续费计算类型  Y - 优惠,M - 减免,B - 标准,YN - 云闪付NFC, YM - 云闪付双免',
                      `sys_resp_code` char(20) NOT NULL COMMENT '收单平台应答码； 00 – 交易成功； 其他返回为交易失败',
                      `add_time` datetime NOT NULL COMMENT '流水添加时间',
                      `rrn` char(50) NOT NULL COMMENT '参考号',
                      `state_id` tinyint(2) NOT NULL COMMENT '1：代表有效数据2：代表无效数据',
                      `traceno` varchar(20) NOT NULL COMMENT '凭证号',
                      `level_one_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为1的用户id',
                      `level_two_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为2的用户id',
                      `level_three_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为3的用户id',
                      `level_four_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为4的用户id',
                      `level_five_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为5的用户id',
                      `level_six_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为6的用户id',
                      `level_seven_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为7的用户id',
                      `level_eight_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为8的用户id',
                      `goods_id` int(10) NOT NULL COMMENT '产品ID',
                      `service_charge_fee` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '手续费',
                      `rate` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT '费率',
                      `platform` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1：畅捷2：乐刷',
                      `trading_day` int(11) NOT NULL DEFAULT '0' COMMENT '交易日期',
                      `single_poundage` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '单笔结算手续费',
                      PRIMARY KEY (`id`),
                      UNIQUE KEY `rrn` (`rrn`) USING BTREE,
                      KEY `time` (`tran_time`) USING BTREE,
                      KEY `card_type_pid` (`card_type`,`partner_id`) USING BTREE,
                      KEY `fee_type_pid` (`fee_type`,`partner_id`) USING BTREE,
                      KEY `goods_id` (`goods_id`) USING BTREE,
                      KEY `l_f_p` (`level_one_partnerid`,`fee_type`,`platform`),
                      KEY `l_w_f_p` (`level_two_partnerid`,`fee_type`,`platform`) USING BTREE,
                      KEY `l_trading_day` (`level_one_partnerid`,`trading_day`) USING BTREE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
            Db::execute($sql);
        }


        //增加账单表
        $isTable_bill = Db::query('SHOW TABLES LIKE "cj_bill_' . $month . '"');
        if (!$isTable_bill) {
            $sql = "CREATE TABLE `cj_bill_" . $month . "` (
                                                  `id` int(20) NOT NULL AUTO_INCREMENT,
                                                  `type_partner` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1:代理商2：商户',
                                                  `partner_id` int(20) NOT NULL,
                                                  `type` tinyint(2) NOT NULL DEFAULT '0' COMMENT '1:分润，2：激活返现3：达标返现4：累计或第三个月未达标5：第二个月未达标6:货款收入7:累计6个月划拨未激活 8：其他9:商户奖励 10:商户押金返现',
                                                  `description` varchar(250) DEFAULT NULL COMMENT '操作说明',
                                                  `price` decimal(20,2) NOT NULL,
                                                  `add_time` varchar(20) NOT NULL,
                                                  `state_id` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1:有效数据2：失效数据',
                                                  `rrn` char(50) NOT NULL COMMENT '唯一标识',
                                                  `card_type` int(10) NOT NULL DEFAULT '1' COMMENT '1：借记卡2：贷记卡3：云闪付4：其他',
                                                  `pos_sn` varchar(50) NOT NULL DEFAULT '1111111' COMMENT 'Sn号',
                                                  `lower_id` int(20) NOT NULL DEFAULT '0' COMMENT '下级ID',
                                                  `level_one_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为1的用户id',
                                                  `level_two_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为2的用户id',
                                                  `level_three_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为3的用户id',
                                                  `level_four_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为4的用户id',
                                                  `level_five_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为5的用户id',
                                                  `level_six_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为6的用户id',
                                                  `level_seven_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为7的用户id',
                                                  `level_eight_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为8的用户id',
                                                  `incomes` decimal(20,2) NOT NULL COMMENT '实际到账金额',
                                                  `is_show` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1：显示 2：隐藏',
                                                  `month_date` int(10) NOT NULL DEFAULT '20210801' COMMENT '信息增加年月日',
                                                  `investment_id` int(10) NOT NULL DEFAULT '0' COMMENT '招商中心ID',
                                                  `affiliation` int(10) NOT NULL DEFAULT '0' COMMENT '机构ID',
                                                  `trading_month` int(10) NOT NULL DEFAULT '20210801' COMMENT '交易月份',
                                                  `amount` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '交易金额',
                                                  `fee_type` varchar(10) NOT NULL COMMENT '交易方式',
                                                  PRIMARY KEY (`id`) USING BTREE,
                                                  KEY `id` (`id`) USING BTREE,
                                                  KEY `rrn` (`rrn`) USING BTREE,
                                                  KEY `type_pid` (`type`,`partner_id`) USING BTREE,
                                                  KEY `level_one_partnerid` (`level_one_partnerid`) USING BTREE,
                                                  KEY `level_two_partnerid` (`level_two_partnerid`) USING BTREE,
                                                  KEY `level_three_partnerid` (`level_three_partnerid`) USING BTREE,
                                                  KEY `level_four_partnerid` (`level_four_partnerid`) USING BTREE,
                                                  KEY `level_five_partnerid` (`level_five_partnerid`) USING BTREE,
                                                  KEY `level_six_partnerid` (`level_six_partnerid`) USING BTREE,
                                                  KEY `level_seven_partnerid` (`level_seven_partnerid`) USING BTREE,
                                                  KEY `level_eight_partnerid` (`level_eight_partnerid`) USING BTREE,
                                                  KEY `month_date` (`month_date`) USING BTREE,
                                                  KEY `affiliation` (`affiliation`) USING BTREE,
                                                  KEY `investment_id` (`investment_id`) USING BTREE,
                                                  KEY `partner_id` (`partner_id`,`state_id`,`type`) USING BTREE
                                                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
            Db::execute($sql);
        }


        //增加流量卡充值表
        $isTable_bill = Db::query('SHOW TABLES LIKE "cj_top_up_water_' . $month . '"');
        if (!$isTable_bill) {
            $sql = "CREATE TABLE `cj_top_up_water_" . $month . "` (
             `id` int(20) NOT NULL AUTO_INCREMENT,
              `investment` tinyint(10) NOT NULL DEFAULT '1' COMMENT '招商中心ID',
              `affiliation` int(10) NOT NULL DEFAULT '1' COMMENT '所属机构id',
              `partner_id` int(20) NOT NULL DEFAULT '0' COMMENT '合伙人id',
              `receive_type` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1：畅捷 2：乐刷',
              `goods_id` int(20) NOT NULL DEFAULT '0' COMMENT '产品ID',
              `pos_sn` varchar(50) DEFAULT NULL COMMENT 'pos机sn码',
              `traffic_card_id` char(50) NOT NULL COMMENT '流量卡ID',
              `state_id` tinyint(1) DEFAULT '1' COMMENT 'SIM卡状态，1：需充值 2：以充值3：不充值 4：休眠',
              `add_time` varchar(20) DEFAULT '0',
              `update_time` varchar(20) DEFAULT '0' COMMENT '激活时间',
              `internet_things_id` varchar(50) NOT NULL COMMENT '物联卡ID',
              `expiry_month` int(11) NOT NULL DEFAULT '202106' COMMENT '到期月份',
              `recharge_state_id` tinyint(10) NOT NULL DEFAULT '1' COMMENT '充值状态1：未充值2：充值成功3：充值失败',
              `recharge_price` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '充值金额',
              `show_recharge_price` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '显示金额',
              `is_show` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1：显示2：不显示',
              `use_amount` decimal(10,3) DEFAULT NULL COMMENT '使用量',
              PRIMARY KEY (`id`),
              UNIQUE KEY `traffic_card_id` (`traffic_card_id`) USING BTREE,
              KEY `partner_id` (`partner_id`) USING BTREE,
              KEY `state_id` (`state_id`) USING BTREE,
              KEY `id` (`id`) USING BTREE,
              KEY `state_id_partner_id_act_time` (`state_id`,`partner_id`,`update_time`) USING BTREE,
              KEY `goods_id_state_id_transfer_time` (`goods_id`,`state_id`) USING BTREE,
              KEY `goods_id_state_id_time_limit` (`goods_id`,`state_id`) USING BTREE,
              KEY `receive_type_goods_id_partner_id` (`goods_id`,`receive_type`,`partner_id`) USING BTREE,
              KEY `pos_sn` (`pos_sn`) USING BTREE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='每月统计充值表';";
            Db::execute($sql);
        }


        //增加账单表
        $isTable_bill_detail = Db::query('SHOW TABLES LIKE "cj_bill_detail_' . $month . '"');
        if (!$isTable_bill_detail) {
            $sql = "CREATE TABLE `cj_bill_detail_" . $month . "` (
                                          `id` int(20) NOT NULL AUTO_INCREMENT,
                                          `type_partner` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1:代理商2：商户',
                                          `type` tinyint(2) NOT NULL DEFAULT '0' COMMENT '1:分润，2：激活返现3：达标返现4：累计或第三个月未达标5：第二个月未达标6:货款收入7:累计6个月划拨未激活 8：其他',
                                          `add_time` varchar(20) NOT NULL,
                                          `state_id` tinyint(2) NOT NULL DEFAULT '1' COMMENT '1:有效数据2：失效数据',
                                          `rrn` char(50) NOT NULL COMMENT '唯一标识',
                                          `card_type` int(10) NOT NULL DEFAULT '1' COMMENT '1：借记卡2：贷记卡3：云闪付4：其他',
                                          `pos_sn` varchar(50) NOT NULL DEFAULT '1111111' COMMENT 'Sn号',
                                          `lower_id` int(20) NOT NULL DEFAULT '0' COMMENT '下级ID',
                                          `level_one_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为1的用户id',
                                          `level_two_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为2的用户id',
                                          `level_three_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为3的用户id',
                                          `level_four_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为4的用户id',
                                          `level_five_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为5的用户id',
                                          `level_six_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为6的用户id',
                                          `level_seven_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为7的用户id',
                                          `level_eight_partnerid` int(10) NOT NULL DEFAULT '1' COMMENT '层级为8的用户id',
                                          `level_one_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '一代分润',
                                          `level_two_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '二代分润',
                                          `level_three_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '三代分润',
                                          `level_four_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '四代分润',
                                          `level_five_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '五代分润',
                                          `level_six_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '六代分润',
                                          `level_seven_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '七代分润',
                                          `level_eight_fenrun` decimal(20,2) NOT NULL DEFAULT '0.00' COMMENT '八代分润',
                                          `incomes` decimal(20,2) NOT NULL COMMENT '实际到账金额',
                                          PRIMARY KEY (`id`) USING BTREE,
                                          UNIQUE KEY `rrn` (`rrn`) USING BTREE,
                                          KEY `id` (`id`) USING BTREE,
                                          KEY `type_pid` (`type`) USING BTREE,
                                          KEY `level_one_partnerid` (`level_one_partnerid`) USING BTREE,
                                          KEY `level_two_partnerid` (`level_two_partnerid`) USING BTREE,
                                          KEY `level_three_partnerid` (`level_three_partnerid`) USING BTREE,
                                          KEY `level_four_partnerid` (`level_four_partnerid`) USING BTREE,
                                          KEY `level_five_partnerid` (`level_five_partnerid`) USING BTREE,
                                          KEY `level_six_partnerid` (`level_six_partnerid`) USING BTREE,
                                          KEY `level_seven_partnerid` (`level_seven_partnerid`) USING BTREE,
                                          KEY `level_eight_partnerid` (`level_eight_partnerid`) USING BTREE
                                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
            Db::execute($sql);
            //优化数据
            $this->optimize();
        }
    }

    /**
     * 将机构设置好的优化数据分配给所属的SN
     */
    public function optimize()
    {
        //（1）查询出所有机构
        $institutions = Db::name('adminuser')->field('id,optimize_amount,optimize_number')->select();
        //(2)遍历数据
        foreach ($institutions as $key => $value) {
            //(3)根据机构的ID查询出机构下面的所有用户，
            $partner = Db::name('partner')->where('affiliation', $value['id'])->field('id')->select();
            //(4)遍历机构的所有用户
            foreach ($partner as $k => $val) {
                //(5)把所有SN归属当前用户的数据修改为机构设置的值
                Db::name('pos')->where('partner_id', $val['id'])->update(['optimize_amount' => $value['optimize_amount'], 'optimize_number' => $value['optimize_number']]);
            }
        }
    }

    /**
     * 根据用户ID和平台查询
     */
    public function getSettlementRatio($id, $type_settlement)
    {
        $settlement_ratio = Db::name("settlement_cost")->where(array('user_id' => $id, 'receive_type' => $type_settlement))->find();
        if (!$settlement_ratio) {
            return false;
        }
        return $settlement_ratio;
    }

    /**
     * 用于计算用户自己的分润
     * @param $type
     * @param $amount
     * @param $settle_money
     * @param $settlement
     * @param $cap_values
     * @return bool
     */
    public function get_fenrun($type, $amount, $service_charge_fee, $settlement_ratio, $cap_values, $optimizing)
    {
        //用户自己的收益（按照结算比例算）
        if ($type == 0 && intval($amount) >= 4300) {//借记卡，交易金额大于4250
            //手续费=交易金额-结算金额
            //分润 = 手续费-封顶结算值（咱们设置）
            if ($optimizing == 1) {//优化的数据
                $their_earnings = 20 - $cap_values;//分润
            } else {
                $their_earnings = $service_charge_fee - $cap_values;//分润
            }
        } else {//信用卡或其他（借记卡，交易金额小于4250）
            //直属
            //手续费=交易金额-结算金额
            //分润 = 手续费-交易金额*结算比例（需要设置的数值）
            $their_earnings = $service_charge_fee - $amount * $settlement_ratio;//分润
        }
        return $their_earnings;
    }


    /**
     * @param $type 卡类型
     * @param $amount 交易金额
     * @param $superior_settlement_value 上级的结算成本
     * @param $lower_settlement 下级的结算成本
     * @param $superior_cap_values 上级的封顶值
     * @param $lower_cap_values 下级的封顶值
     * @return bool
     */
    public function get_fenruns($type, $amount, $superior_settlement_value, $lower_settlement, $superior_cap_values, $lower_cap_values)
    {
        if ($type == 0 && intval($amount) >= 4250) {//借记卡，交易金额大于4250
            //手续费=交易金额-结算金额
            //分润 = 手续费-封顶结算值（咱们设置）
            $superior_earnings = $lower_cap_values - $superior_cap_values;
        } else {//信用卡或其他 (借记卡，交易金额小于4250)
            //直属
            //手续费=交易金额-结算金额
            //分润 = 手续费-交易金额*结算比例（需要设置的数值）
            $superior_earnings = (float)($lower_settlement - $superior_settlement_value) * $amount;
        }
        return $superior_earnings;
    }

    /**
     * @param $their_earnings
     * @param $db
     * @param $id
     * @param $amount
     * @param $pos_sn
     * @param $is_cloud
     * @param $cardtype
     * @return int
     * 数据优化
     */
    public function optimizing($id,$receive_type)
    {
        $switch = $this->get_switch($id,$receive_type);
        return $switch;
    }


    /**
     * @param $id_fenrun
     * @param $their_earnings
     * @param $pos
     * @param $data
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_amount($id_fenrun, $their_earnings, $pos, $data,$switch)
    {
        $incomes = $their_earnings;
        if ($switch['switch_fenrun'] == 1) {//需要优化，
            $incomes = $their_earnings - $switch['optimize_share_price'];
        }
        $month = date("Ym", time());
        $date = date('Ymd');
        $months = date("Y_m", time());
        $month_date = date("Ymd", time());
        $data['rrn'] = $pos['pos_sn'].strtotime($data['tran_time']).$id_fenrun;

        //启动事务
//        Db::startTrans();
//        try {
        $re['t1'] = Db::name("partner")->where(['id' => $id_fenrun])->Inc('personalmoney', $incomes)->update();
        $re['t2'] = Db::name("adminuser")->where(['id' => $pos['affiliation']])->Inc('partner_earnings', $incomes)->update();
        $re['t3'] = Db::name("agent_mcount")->where(array('partner_id' => $id_fenrun, 'month' => $month))->Inc('agent_profit', $their_earnings)->update();
        $re['t4'] = Db::name("agent_mcount_" . $month)->where(array('partner_id' => $id_fenrun, 'date' => $date))->Inc('agent_profit', $their_earnings)->update();
        $re['t5'] = Db::name('bill_' . $months)->insert(['investment_id' => $pos['investment'], 'receive_type' => $pos['receive_type'], 'amount' => $data['amount'], 'service_charge_fee' => $data['service_charge_fee'], 'affiliation' => $pos['affiliation'], 'partner_id' => $id_fenrun, 'price' => $their_earnings, 'add_time' => time(), 'rrn' => $data['rrn'], 'card_type' => $data['card_type'], 'pos_sn' => $pos['pos_sn'], 'incomes' => $incomes, 'tran_time' => $data['tran_time'], 'month_date' => $month_date, 'fee_type' => $data['fee_type']]);
        //任意一个表写入失败都会抛出异常：

//            if (in_array(0, $re)) {
//                Db::rollback();
//                return false;
//            } else {
//                // 提交事务
//                Db::commit();
//            }
//        } catch (\Exception $e) {
//            // 回滚事务
//            Db::rollback();
//            return false;
//        }

    }


    /**
     * @param $id_fenrun
     * @param $their_earnings
     * @param $pos
     * @param $data
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_single($id_fenrun, $their_earnings, $pos, $data)
    {
        $incomes = $their_earnings;
        $month = date("Ym", time());
        $date = date('Ymd');
        $months = date("Y_m", time());
        $month_date = date("Ymd", time());
        $data['rrn'] = $pos['pos_sn'].strtotime($data['tran_time']).$id_fenrun;

        //启动事务
//        Db::startTrans();
//        try {
        $re['t1'] = Db::name("partner")->where(['id' => $id_fenrun])->Inc('personalmoney', $incomes)->update();
        $re['t2'] = Db::name("adminuser")->where(['id' => $pos['affiliation']])->Inc('partner_earnings', $incomes)->update();
        $re['t3'] = Db::name("agent_mcount")->where(array('partner_id' => $id_fenrun, 'month' => $month))->Inc('agent_profit', $their_earnings)->update();
        $re['t4'] = Db::name("agent_mcount_" . $month)->where(array('partner_id' => $id_fenrun, 'date' => $date))->Inc('agent_profit', $their_earnings)->update();
        $re['t5'] = Db::name('bill_' . $months)->insert(['investment_id' => $pos['investment'], 'receive_type' => $pos['receive_type'], 'amount' => $data['amount'], 'service_charge_fee' => $data['service_charge_fee'], 'affiliation' => $pos['affiliation'], 'partner_id' => $id_fenrun, 'price' => $their_earnings, 'add_time' => time(), 'rrn' => $data['rrn'], 'card_type' => $data['card_type'], 'pos_sn' => $pos['pos_sn'], 'incomes' => $incomes, 'tran_time' => $data['tran_time'], 'month_date' => $month_date, 'fee_type' => $data['fee_type']]);
        //任意一个表写入失败都会抛出异常：

//            if (in_array(0, $re)) {
//                Db::rollback();
//                return false;
//            } else {
//                // 提交事务
//                Db::commit();
//            }
//        } catch (\Exception $e) {
//            // 回滚事务
//            Db::rollback();
//            return false;
//        }

    }


    /**
     *根据用户的id查询用户的结算比例
     */
    public function get_settlement_ratio($id, $settlement, $data, $partner, $pos)
    {
        //根据用户的id查询用户的结算比例
        if ($data['card_type'] == 0 && $data['fee_type'] == 'B') {//借记卡
            $settlement_ratio = $settlement['debit_card'];
        } elseif ($data['card_type'] == 1 && $data['fee_type'] == 'B') {//信用卡
            $settlement_ratio = $settlement['credit_card'];
        }
        if ($data['fee_type'] == 'YM' || $data['fee_type'] == 'YN') {
            $settlement_ratio = $settlement['cloud'];
        } elseif ($data['fee_type'] == 'Q') {
            $settlement_ratio = $settlement['sweep'];
        } elseif ($data['fee_type'] == 'QK') {
            $settlement_ratio = $settlement['quick'];
        } elseif ($data['fee_type'] == 'T') {
            $settlement_ratio = $settlement['scan_code'];
        }

        if ($data['card_type'] == 1 && $pos['is_optimal'] == 1) {
            $settlement_ratio = $settlement_ratio + $settlement['optimal_credit'];
        }
        return $settlement_ratio;
    }

    private $baseurl = 'https://acq-pos.furongyun.cn';//生产环境

    /**
     * 申请代扣
     */
    protected function apply_withholding($affiliation, $pos_sn, $traffic_card_id, $data, $type, $partner_id, $is_manual, $wid, $goods_id)
    {

        $agent = $this->getpaid_keys($affiliation, 3);
        //1.申请代扣
        //1.1获取token
        $token['agentId'] = $agent['merchants'];
        $token['tokenType'] = "2083";
        $token['sign'] = $this->signs($token, $agent['key']);
        $gettoken_url = "/api/acq-channel-gateway/v1/acq-channel-auth-service/tokens/token";
        $token = json_encode($token);
        $token_result = $this->curl_post($this->baseurl . $gettoken_url, $token);
        $token_result = json_decode($token_result, true);
        if (!isset($token_result['code']) || $token_result['code'] !== "00") {
            return false;
        } else {
            //1.2获取用户设置的代扣金额
            $withhold_cost = $this->get_withholding($affiliation, $goods_id);

            if ($type == 1) {//POS服务费
                $withhold['posCharge'] = $withhold_cost['pos_service'];
//                $withhold['vipCharge'] = $withhold_cost['vip_charge'];
                $withhold['simCharge'] = 0;
//                $withhold['smsCode'] = $withhold_cost['pos_sms_id'];
                $price = $withhold_cost['pos_service'];
            } else {//sim卡服务费
                $withhold['posCharge'] = 0;
//                $withhold['vipCharge'] = $withhold_cost['vip_charge'];
                $withhold['simCharge'] = $withhold_cost['sim_charge'];
//                $withhold['smsCode'] = $withhold_cost['sim_sms_id'];
                $price = $withhold_cost['sim_charge'];
            }
            //1.3申请POS服务费代扣或者SIM服务费
            $withhold['agentId'] = $agent['merchants'];
            $withhold['token'] = $token_result['data']['token'];
            $uniqueness = date("Ymdhis", time());
            $withhold['traceNo'] = $rrn = substr($uniqueness, -8) . $traffic_card_id . $type;
            $withhold['merchId'] = $data['merchantId'];
            $withhold['directAgentId'] = $agent['direct_agent'];
            $withhold['sn'] = $data['termSn'];
//            $withhold['smsSend'] = "1";

            $withhold['sign'] = $this->signs($withhold, $agent['key']);
            $apply_url = $this->baseurl . "/api/acq-channel-gateway/v1/terminal-service/terms/activityReformV3/amtFrozenNew";

            $withhold = json_encode($withhold);


            $apply = $this->curl_post($apply_url, $withhold);
            $apply = json_decode($apply, true);

            $withholding['partner_id'] = $partner_id;
            $withholding['adminuser_id'] = $affiliation;
            $withholding['merchantId'] = $data['merchantId'];
            $withholding['pos_sn'] = $pos_sn;
            $withholding['iccid'] = $traffic_card_id;
            $withholding['add_time'] = time();
            $withholding['rrn'] = $rrn;
            $withholding['type'] = $type;
            $withholding['price'] = $price;
            $withholding['goods_id'] = $goods_id;
            if ($apply['code'] !== "00") {
                if ($type == 1) {//POS服务费，
                    $pos_count = Db::name("withholding_water")->where(['type' => 1, 'state_id' => 3, 'pos_sn' => $pos_sn])->count();
                    if ($pos_count == 0) {
                        Db::name('pos')->where(['pos_sn' => $pos_sn])->update(['pos_service_id' => 3]);
                        $withholding['message'] = $apply['message'];
                        $withholding['state_id'] = 3;
                        //2.记录流水
                        $water = Db::name("withholding_water")->insert($withholding);
                    } else {
                        $water = Db::name("withholding_water")->where(['type' => 1, 'state_id' => 3, 'pos_sn' => $pos_sn])->update(array('message' => $apply['message'], 'update_time' => time()));
                    }
                } else {//流量卡服务费
                    $sim_count = Db::name("withholding_water")->where(['type' => 2, 'state_id' => 3, 'pos_sn' => $pos_sn])->count();
                    if ($sim_count == 0) {
                        $withholding['message'] = $apply['message'];
                        //2.记录流水
                        $water = Db::name("withholding_water")->insert($withholding);
                    } else {
                        $water = Db::name("withholding_water")->where(['type' => 2, 'state_id' => 3, 'pos_sn' => $pos_sn])->update(array('message' => $apply['message'], 'update_time' => time()));
                    }
                }
                return false;

            } else {
//
                if ($type == 1) {//POS服务费，
                    $pos_count = Db::name("withholding_water")->where(['type' => 1, 'state_id' => 3, 'pos_sn' => $pos_sn])->count();
                    if ($pos_count == 0) {//首次申请
                        Db::name('pos')->where(['pos_sn' => $pos_sn])->update(['pos_service_id' => 3]);
                        $withholding['optNo'] = $apply['data']['optNo'];
                        //2.记录流水
                        $water = Db::name("withholding_water")->insert($withholding);
                    } else {//手动申请
                        $water = Db::name("withholding_water")->where(['type' => 1, 'state_id' => 3, 'pos_sn' => $pos_sn])->update(array('is_select' => 1, 'rrn' => $rrn, 'state_id' => 1, 'optNo' => $apply['data']['optNo']));
                    }
                } else {//流量卡服务费
//                    if ($is_manual == 1) {//手动申请
//                        $water = Db::name("withholding_water")->where('id', $wid)->update(array('is_select' => 1, 'rrn' => $rrn, 'state_id' => 1, 'optNo' => $apply['data']['optNo']));
//                    } else {
                    $sim_count = Db::name("withholding_water")->where(['type' => 2, 'state_id' => 3, 'pos_sn' => $pos_sn])->count();
                    if ($sim_count == 0) {//首次申请
                        $withholding['optNo'] = $apply['data']['optNo'];
                        //2.记录流水
                        $water = Db::name("withholding_water")->insert($withholding);
                    } else {
                        $water = Db::name("withholding_water")->where(['type' => 2, 'state_id' => 3, 'pos_sn' => $pos_sn])->update(array('is_select' => 1, 'rrn' => $rrn, 'state_id' => 1, 'optNo' => $apply['data']['optNo']));
                    }
                }
//                }
                return true;
            }
        }
    }


    /**
     * @param $agentId
     * @param $type
     * @return mixed
     * 获取代扣密钥
     */
    public function getpaid_keys($agentId, $type)
    {
        $point = Db::name('paids')->where(array('adminuser_id' => $agentId, 'type' => $type))->field('merchants,key,direct_agent')->find();

        if ($point) {//该机构有自己的代扣，对接公司自己的代扣
            $result['merchants'] = $point['merchants'];
            $result['key'] = $point['key'];
            $result['direct_agent'] = $point['direct_agent'];
        } else {
            $points = Db::name('paids')->where(array('adminuser_id' => 1, 'type' => $type))->field('merchants,key,direct_agent')->find();
            $result['merchants'] = $points['merchants'];
            $result['key'] = $points['key'];
            $result['direct_agent'] = $points['direct_agent'];
        }
        return $result;
    }


    public function curl_post($url, $data = array())
    {

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);

        // POST数据

        curl_setopt($ch, CURLOPT_POST, 1);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json; charset=utf-8',
                'Content-Length: ' . strlen($data))
        );
        // 把post的变量加上
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $output = curl_exec($ch);

        curl_close($ch);

        return $output;

    }


    /**
     * @param $url
     * @param $data
     * @return bool|string
     */
    public function curl_post_from($url, $data = array(),$headers)
    {

        $curl = curl_init(); // 启动一个CURL会话
        curl_setopt($curl, CURLOPT_URL, $url); // 要访问的地址
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0); // 对认证证书来源的检查
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0); // 从证书中检查SSL加密算法是否存在
        curl_setopt($curl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']); // 模拟用户使用的浏览器
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); // 使用自动跳转
        curl_setopt($curl, CURLOPT_AUTOREFERER, 1); // 自动设置Referer
        curl_setopt($curl, CURLOPT_POST, 1); // 发送一个常规的Post请求
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data)); // Post提交的数据包
        curl_setopt($curl, CURLOPT_TIMEOUT, 30); // 设置超时限制防止死循环
        curl_setopt($curl, CURLOPT_HEADER, 0); // 显示返回的Header区域内容
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1); // 获取的信息以文件流的形式返回
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($curl); // 执行操作
        if (curl_errno($curl)) {
            echo 'Errno'.curl_error($curl);//捕抓异常
        }
        curl_close($curl); // 关闭CURL会话

        return $result;

    }


    /**
     * @param $url
     * @param $data
     * @return bool|string
     */
    public function curl_post_from_json($url, $data,$headers)
    {

        $curl = curl_init(); // 启动一个CURL会话
        curl_setopt($curl, CURLOPT_URL, $url); // 要访问的地址
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0); // 对认证证书来源的检查
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0); // 从证书中检查SSL加密算法是否存在
        curl_setopt($curl, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']); // 模拟用户使用的浏览器
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); // 使用自动跳转
        curl_setopt($curl, CURLOPT_AUTOREFERER, 1); // 自动设置Referer
        curl_setopt($curl, CURLOPT_POST, 1); // 发送一个常规的Post请求
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data); // Post提交的数据包
        curl_setopt($curl, CURLOPT_TIMEOUT, 30); // 设置超时限制防止死循环
        curl_setopt($curl, CURLOPT_HEADER, 0); // 显示返回的Header区域内容
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1); // 获取的信息以文件流的形式返回
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($curl); // 执行操作
        if (curl_errno($curl)) {
            return 'Errno'.curl_error($curl);//捕抓异常
        }
        curl_close($curl); // 关闭CURL会话

        return $result;

    }


    /**
     * 获取快钱签名
     * @param $data
     * @return string
     */
    protected function signs($data, $keys)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);
        $sign_wait = "";
        foreach ($data as $k => $val) {
            if ($k == "sign") unset($data[$k]);
        }
        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . $value;
        }

        $data_key = iconv("UTF-8", "GBK//IGNORE", $keys . $sign_wait);
        return md5($data_key);
    }


    /**
     * 获取用户的代扣信息
     */
    public function get_withholding($id, $goods_id)
    {
        $settlement_ratio = Db::name("withholding")->where(array('adminuser_id' => $id, 'goods_id' => $goods_id))->find();
        if (!$settlement_ratio) {
            return false;
        }
        return $settlement_ratio;
    }

    /**
     * 云POS获取签名
     * @param $data
     * @param $key
     * @return string
     */
    public function yunSign($data, $key)
    {
        //1.申请代扣
        $sign_wait = $this->cloudSign($data);
        $sign = strtoupper(md5($sign_wait . "&key=" . $key));
        return $sign;
    }


    /**
     * 云POS申请代扣
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function apply_withholding_yun($data)
    {
        $url = "http://yunpos.chinaebi.com/dyfplatform/app/payserver/main";
        $data = json_encode($data);
        $result_data = $this->curl_post($url, $data);
        $result_data = json_decode($result_data, true);
        return $result_data;
    }


    /**
     *云POS数据验签（数据整合）
     */
    public function cloudSign($data)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);
        $sign_wait = "";
        unset($data['sign']);
        foreach ($data as $k => $val) {
//            if ($k !== "flow_time"){
//                $data[$k] = urlencode($val);
//            }
            if ($k == "sign") unset($data[$k]);
            if ($val == "") {
                unset($data[$k]);
            }
        }
        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . "&" . $key . "=" . $value;
        }
        $sign_wait = substr($sign_wait, 1);
        return $sign_wait;
    }


    /**
     * （恒付通）签名方法
     * @param $param
     * @param $secretKey
     * @return string
     */
    public function signConstant($param, $secretKey)
    {
        ksort($param);

        $paramStr = "";

        foreach ($param as $key => $value) {
            if ($value) {
                $paramStr .= $key . "=" . $value . "&";
            }
        }

        $paramStr = rtrim($paramStr, "&") . $secretKey;
        return $paramStr;
    }


    /**
     * 根据机构ID获取机构的公排模式
     */
    public function getMaleLine($affiliation)
    {
        $male = Db::name("male_line")->where(array('affiliation' => $affiliation))->find();
        return $male;
    }

    /**
     * 根据用户ID获取机构id
     */
    public function getInstitutions($id)
    {
        $institutions = Db::name("adminuser")->where(array('id' => $id))->find();
        if ($institutions) {
            $result = $institutions;
        } else {
            $result = array();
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


}
