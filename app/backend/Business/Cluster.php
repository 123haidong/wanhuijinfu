<?php

namespace app\backend\Business;

use think\facade\Db;

class Cluster
{

    /**
     * 用于计算分润
     * @param $data
     * @param $grade
     * @param $settlement_ratio
     * @param $pos
     * @return array
     */
    public function get_fenrun($data, $grade, $settlement_ratio, $pos)
    {
        //  1、计算分润：card_type不为0时走逻辑，为0时，所有值全部赋值为0
//     01、合伙人分润=交易金额/10000*grade_profit值，保留两位小数只舍不入
//     02、分公司分润=交易金额/10000*profit_team值，保留两位小数只舍不入
//     03、公司分润=交易分润+单笔分润
//       A、交易分润=手续费—交易金额*结算成本，保留两位小数只舍不入
//       B、单笔分润=单笔手续费single_poundage值
//     04、用户积分=交易手续费service_charge_fee取整，无小数只舍不入
//     05、负债奖励：
//       A、fee_type不为1时：负债奖励为0
//       B、fee_type为1、liabilities_state为1时：负债奖励=交易金额*0.0001值，保留两位小数只舍不入
//       C、fee_type为1、liabilities_state为2时：负债奖励=手续费—交易金额*0.006+单笔手续费single_poundage值，保留两位小数只舍不入
        if ($data['fee_type'] == 3 && $pos['platform_id'] == 14){
            $fenrun['partner_fenrun'] = sprintf("%.2f", substr(sprintf("%.3f", $data['amount'] / 10000 * 10), 0, -2));
        }else{
            $fenrun['partner_fenrun'] = sprintf("%.2f", substr(sprintf("%.3f", $data['amount'] / 10000 * $grade['grade_profit']), 0, -2));
        }

//        $fenrun['subsidiary_fenrun'] = sprintf("%.2f", substr(sprintf("%.3f", $data['amount'] / 10000 * $grade['profit_team']), 0, -2));

        $fenrun['company_fenrun']['trading'] = sprintf("%.2f", substr(sprintf("%.3f", $data['service_charge_fee'] - $data['amount'] * $settlement_ratio), 0, -2));
        $fenrun['company_fenrun']['single'] = $data['single_poundage'];
        $fenrun['company_profit'] = $fenrun['company_fenrun']['trading'] + $fenrun['company_fenrun']['single'];
        if ($pos['user_id'] == 0){
            $fenrun['integral'] = 0;
        }else{
            $fenrun['integral'] = intval($data['service_charge_fee']);
        }

//        if ($data['fee_type'] != 1) {
//            $fenrun['liabilities'] = 0;
//        } else {
////            if ($pos['liabilities_state'] == 1) {
//                $fenrun['liabilities'] = sprintf("%.2f", substr(sprintf("%.3f", $data['amount'] * 0.0001), 0, -2));
////            } elseif ($pos['liabilities_state'] == 2) {
////                $fenrun['liabilities'] = sprintf("%.2f", substr(sprintf("%.3f", $data['service_charge_fee'] - $data['amount'] * 0.006 + $data['single_poundage']), 0, -2));
////
////            }
//        }
        return $fenrun;
    }

    /**
     * 激活返现
     * @param $pos
     * @param $partner
     * @param $data
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function actCashOne($pos, $policy)
    {
        Db::startTrans();
        try {
//  4、返现逻辑：
//    01、修改sh_pos表：该SN的cashback_state改为3
//    02、policy表的type为2时：修改sh_company_total表，对应company_id、month的数据的deposit增加activate_trading值
//    03、修改sh_merchants表：ID为对应merchants_id数据的return_cash和total_earnings分别增加activate_pice值，integral_pos增加activate_integral值，且取出改后return_cash和integral_pos值
//      A、activate_pice大于0时：
//         a、添加sh_merchants_water表：merchants_id为对应merchants_id值、account_type为5、type为3、amount为activate_pice值、balance为改后activate_pice值，note为SN号，其他为对应字段值
//         b、修改sh_merchants_total表：对应merchants_id、month的数据的rewards_pice增加activate_pice值
//      B、activate_integral大于0时：
//         添加sh_merchants_water表：merchants_id为对应merchants_id值、account_type为1、type为3、amount为activate_integral值、balance为改后integral_pos值，note为SN号，其他为对应字段值
//    04、activate_team大于0时：
//      A、修改sh_merchants表：ID为对应team_id数据的return_cash和total_earnings增加activate_team值，取出改后return_cash值
//      B、添加sh_merchants_water表：merchants_id为对应team_id值、account_type为5、type为3、amount为activate_team值、balance为改后return_cash值，note为SN号，其他为对应字段值
//      C、修改sh_team_total表：merchants_id为对应team_id、month的数据rewards_price增加activate_team值

            $re['t1'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['cashback_state' => 3,'cash_two_state'=>$policy['cash_two_state']]);
//            if ($policy['type'] == 2) {
//                $re['t2'] = Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->Inc('deposit', $policy['activate_trading'])->update();
//            }
//            3、判定activate_integral值：（加）
//       A、transfer_time为0000-00-00 00:00:00时：activate_integral为取出值
//       B、transfer_time不为0000-00-00 00:00:00时：
//          a、当前时间小于等于该SN的transfer_time时：activate_integral为取出值
//          b、当前时间大于该SN的transfer_time时：activate_integral为0
//    4、activate_price和activate_integral都不为0时：加判定
//            if ($pos['transfer_time'] != '0000-00-00 00:00:00') {
//                if (time() > strtotime($pos['transfer_time'])) {
//                    $policy['activate_integral'] = 0;
//                }
//            }
            if ($policy['activate_price'] > 0 || $policy['activate_integral'] > 0) {
                $re['t3'] = Db::connect('顺风车')->table('sh_merchants')->where(array('id' => $pos['merchants_id']))->Inc('return_cash', $policy['activate_price'])->Inc('total_earnings', $policy['activate_price'])->Inc('integral_pos', $policy['activate_integral'])->update();
//        $merchants =  Db::connect('顺风车')->table('sh_merchants')->where(array('id' => $pos['merchants_id']))->field('integral_pos,return_cash')->find();
                if ($policy['activate_price'] > 0) {
                    $re['t4'] = Db::connect('顺风车')->table('sh_merchants_water')->insert(['merchants_id' => $pos['merchants_id'], 'account_type' => 5, 'type' => 3, 'amount' => $policy['activate_price'], 'note' => $pos['pos_sn'], 'month' => date('Ym'), 'add_time' => date('Y-m-d H:i:s'), 'company_id' => $pos['company_id']]);
                    $re['t5'] = Db::connect('顺风车')->table('sh_merchants_total')->where(array('merchants_id' => $pos['merchants_id'], 'month' => date('Ym')))->Inc('rewards_price', $policy['activate_price'])->update();
                }

                if ($policy['activate_integral'] > 0) {
                    $re['t6'] = Db::connect('顺风车')->table('sh_merchants_water')->insert(['merchants_id' => $pos['merchants_id'], 'account_type' => 1, 'type' => 3, 'amount' => $policy['activate_integral'], 'note' => $pos['pos_sn'], 'month' => date('Ym'), 'add_time' => date('Y-m-d H:i:s'), 'company_id' => $pos['company_id']]);
                }
                if ($policy['activate_team'] > 0) {
                    $re['t7'] = Db::connect('顺风车')->table('sh_merchants')->where(array('id' => $pos['team_id']))->Inc('return_cash', $policy['activate_team'])->Inc('total_earnings', $policy['activate_team'])->update();
//            $merchants_two =  Db::connect('顺风车')->table('sh_merchants')->where(array('id' => $pos['merchants_id']))->field('return_cash')->find();
                    $re['t8'] = Db::connect('顺风车')->table('sh_merchants_water')->insert(['merchants_id' => $pos['team_id'], 'account_type' => 5, 'type' => 3, 'amount' => $policy['activate_team'], 'note' => $pos['pos_sn'], 'month' => date('Ym'), 'add_time' => date('Y-m-d H:i:s'), 'company_id' => $pos['company_id']]);
                    $re['t9'] = Db::connect('顺风车')->table('sh_merchants_total')->where(['merchants_id' => $pos['team_id'], 'month' => date('Ym')])->Inc('rewards_team', $policy['activate_team'])->update();
                }
            }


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
     * 获取用户基础信息
     * @param $pos
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function getBasics($pos)
    {
        $data['hierarchy'] = Db::connect('顺风车')->table('sh_merchants_hierarchy')->where(array('merchants_id' => $pos['merchants_id']))->field('parent_id')->select()->toArray();
        $data['grade'] = Db::connect('顺风车')->table('sh_merchants_grade')->where(array('company_id' => 101, 'level' => 1))->field('grade_profit')->find();
        $data['cost'] = Db::connect('顺风车')->table('sh_settlement')->where(['platform_id' => $pos['platform_id']])->field('credit_card,sweep,cloud,scan_code,quick')->find();
        $data['rules'] = Db::connect('顺风车')->table('sh_reward_rules')->where(['company_id' => $pos['company_id'], 'reward_state' => 1])->field('profit_than')->find();
        return $data;
    }


    /**
     * 操作商户
     * @param $pos
     * @param $partner
     * @param $data
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function operatingMerchant($pos, $data, $fenrun)
    {
        Db::startTrans();
        try {
            $re['1'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['last_trading_time' => date('Y-m-d H:i:s')]);
            $re['2'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->Inc('total_volume', $data['amount'])->update();
            if($pos['user_id'] != 0){
                $re['3'] = Db::connect('顺风车')->table('sh_merchants')->where(['id' => $pos['user_id']])->Inc('total_trading', $data['amount'])->Inc('integral', $fenrun['integral'])->update();
                Db::connect('顺风车')->table('sh_merchants')->where(['id' => $pos['user_id']])->update(['last_trading_time'=>date('Y-m-d H:i:s')]);
            }
            $re['4'] = Db::connect('顺风车')->table('sh_merchants')->where(['id' => $pos['merchants_id']])->Inc('profit', $fenrun['partner_fenrun'])->Inc('total_earnings', $fenrun['partner_fenrun'])->update();
            if ($fenrun['partner_fenrun'] > 0){
                $re['5'] = Db::connect('顺风车')->table('sh_merchants_water')->insert(['merchants_id' => $pos['merchants_id'], 'account_type' => 4, 'type' => 7, 'amount' => $fenrun['partner_fenrun'], 'note' => $pos['pos_sn'], 'month' => date('Ym'), 'add_time' => date('Y-m-d H:i:s'), 'company_id' => $pos['company_id']]);
            }
//            $re['5'] = Db::connect('顺风车')->table('sh_merchants')->where(['id' => $pos['team_id']])->Inc('profit', $fenrun['subsidiary_fenrun'])->Inc('total_earnings', $fenrun['subsidiary_fenrun'])->update();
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


    public function getFeeType($fee_type)
    {
        if ($fee_type == "B") {
            $data['fee_type'] = 1;
        } elseif ($fee_type == "YM" || $fee_type == "YN") {
            $data['fee_type'] = 2;
        } elseif ($fee_type == "Q") {
            $data['fee_type'] = 3;
        } elseif ($fee_type == "QK") {
            $data['fee_type'] = 4;
        } elseif ($fee_type == "T") {
            $data['fee_type'] = 5;
        }
        return $data['fee_type'];
    }

    public function getPos($data)
    {

        $pos = Db::connect('顺风车')->table('sh_pos')->where(array('pos_sn' => $data['pos_sn']))->find();
        if (!$pos) {
            $pos = Db::connect('顺风车')->table('sh_pos')->where(array('customer_no' => $data['merchantid']))->find();
            if (!$pos) {
                return false;
            } else {
                if (empty($pos['partner_id'])) {
                    return false;
                }
                $data['pos_sn'] = $pos['pos_sn'];
            }
        }
        return $pos;
    }

    /**
     * 增加交易数据
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addMerchantsTotal($pos, $data, $hierarchy, $fenrun)
    {
//      04、添加或修改sh_merchants_total统计表
//         A、添加多条数据，同展业吧，对应merchants_id、month的数据存在时修改，不存在时添加1条数据
//         B、直属合伙人的trading和trading_team分别增加交易金额值、profit增加合伙人分润值
//         C、所有上级合伙人的trading_team加交易金额值
        $month = date("Ym");

        $hierarchy = array_column($hierarchy, 'parent_id');
        array_push($hierarchy, $pos['merchants_id']);
        //循环用户层级数组
        $update_day = [];

        $update_day['company_id'] = $pos['company_id'];
        $update_day['merchants_id'] = $pos['merchants_id'];
        $update_day['trading_team'] = $data['amount'];
        $update_day['month'] = $month;
        $update_day['update_time'] = date("Y-m-d H:i:s");

        foreach ($hierarchy as $key => $value) {
            if ($value == 0) {
                break;
            }
            $count = Db::connect('顺风车')->table('sh_merchants_total')->where(['merchants_id' => $value, 'month' => date('Ym')])->count();
            if ($count > 0) {
                if ($value == $pos['merchants_id']) {//直属用户
                    Db::connect('顺风车')->table('sh_merchants_total')->where(array('merchants_id' => $value, 'month' => date('Ym')))->Inc('trading_team', $data['amount'])->Inc('trading', $data['amount'])->Inc('profit', $fenrun['partner_fenrun'])->update();
                } else {//上级用户
                    Db::connect('顺风车')->table('sh_merchants_total')->where(array('merchants_id' => $value, 'month' => date('Ym')))->Inc('trading_team', $data['amount'])->update();
                }
            } else {

                $update_day['merchants_id'] = $value;
                if ($value == $pos['merchants_id']) {
                    $update_day['profit'] = $fenrun['partner_fenrun'];
                    $update_day['trading'] = $data['amount'];
                }
                Db::connect('顺风车')->table('sh_merchants_total')->insert($update_day);
            }
        }
    }

    /**
     * 增加公司交易
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addCompanytotal($data, $fenrun, $pos)
    {
        $count = Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->count();
        if ($count > 0) {
            $res = Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->Inc('trading', $data['amount'])->Inc('trading_number')->Inc('profit', $fenrun['company_profit'])->update();
        } else {
            $res = Db::connect('顺风车')->table('sh_company_total')->insert(['company_id' => $pos['company_id'], 'trading' => $data['amount'], 'trading_number' => 1, 'profit' => $fenrun['company_profit'], 'month' => date('Ym'), 'update_time' => date('Y-m-d H:i:s')]);
        }

        return $res;
    }

    /**
     * 增加分公司公司交易
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addTeamTotal($data, $fenrun, $pos)
    {
        $count = Db::connect('顺风车')->table('sh_team_total')->where(['merchants_id' => $pos['team_id'], 'month' => date('Ym')])->count();
        if ($count > 0) {
            $res = Db::connect('顺风车')->table('sh_team_total')->where(['merchants_id' => $pos['team_id'], 'month' => date('Ym')])->Inc('trading', $data['amount'])->Inc('profit', $fenrun['subsidiary_fenrun'])->update();
        } else {
            $res = Db::connect('顺风车')->table('sh_team_total')->insert(['company_id' => $pos['company_id'], 'merchants_id' => $pos['team_id'], 'trading' => $data['amount'], 'profit' => $fenrun['subsidiary_fenrun'], 'month' => date('Ym'), 'update_time' => date('Y-m-d H:i:s')]);
        }

        return $res;
    }

    /**
     * 增加分公司公司交易
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addPosMonth($data, $fenrun, $pos)
    {
        $count = Db::connect('顺风车')->table('sh_pos_month')->where(['pos_id' => $pos['id'], 'month' => date('Ym')])->count();
        if ($count > 0) {
            $res = Db::connect('顺风车')->table('sh_pos_month')->where(['pos_id' => $pos['id'], 'month' => date('Ym')])->Inc('trading', $data['amount'])->Inc('trading_number')->update();
        } else {
            $res = Db::connect('顺风车')->table('sh_pos_month')->insert(['pos_id' => $pos['id'], 'pos_sn' => $pos['pos_sn'], 'trading' => $data['amount'], 'trading_number' => 1, 'month' => date('Ym'), 'update_time' => date('Y-m-d H:i:s')]);
        }

        return $res;
    }


    /**
     * 增加交易数据
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addTransaction($pos, $data, $fenrun)
    {
        $res = Db::connect('顺风车')->table('sh_deal_flow')->insert(['pos_sn' => $pos['pos_sn'], 'withhold_price' => $data['withhold_price'], 'company_id' => $pos['company_id'], 'company_profit' => $fenrun['company_profit'], 'user_id' => $pos['user_id'], 'user_integral' => $fenrun['integral'], 'merchants_id' => $pos['merchants_id'], 'merchants_profit' => $fenrun['partner_fenrun'], 'team_id' => $pos['team_id'], 'platform_id' => $pos['platform_id'], 'category' => $data['category'], 'card_type' => $data['card_type'], 'fee_type' => $data['fee_type'], 'customer_no' => $data['merchantid'], 'merchant_name' => $data['merchant_name'], 'service_charge_fee' => $data['service_charge_fee'], 'single_poundage' => $data['single_poundage'], 'trading_month' => date('Ym'), 'rrn' => $data['rrn'], 'amount' => $data['amount'], 'tran_time' => $data['tran_time'], 'add_time' => date('Y-m-d H:i:s')]);
        return $res;
    }


    /**
     *根据用户的id查询用户的结算比例
     */
    public function get_settlement_ratio($settlement, $data)
    {
        if ($data['fee_type'] == 2) {
            $settlement_ratio = $settlement['cloud'];
        } elseif ($data['fee_type'] == 3) {
            $settlement_ratio = $settlement['sweep'];
        } elseif ($data['fee_type'] == 4) {
            $settlement_ratio = $settlement['quick'];
        } elseif ($data['fee_type'] == 5) {
            $settlement_ratio = $settlement['scan_code'];
        } elseif ($data['fee_type'] == 1) {
            $settlement_ratio = $settlement['credit_card'];
        }
        return $settlement_ratio;
    }


    /**
     * 操作商户
     * @param $pos
     * @param $partner
     * @param $data
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function operatingPartner($pos, $data, $hierarchy)
    {

        Db::startTrans();
        try {
            if ($pos['customer_no'] == NULL || $pos['customer_no'] == "" || $pos['customer_no'] == 0) {
                $re['1'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['customer_no' => $data['merchantid'], 'merchants_name' => $data['merchant_name']]);
            }
            if ($pos['state_id'] == 1) {
                $re['2'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['state_id' => 2, 'act_time' => date('Y-m-d H:i:s')]);
                $re['3'] = Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->Inc('activation_number')->update();
                //直属
                $re['4'] = Db::connect('顺风车')->table('sh_merchants_total')->where(array('merchants_id' => $pos['merchants_id'], 'month' => date('Ym')))->Inc('activation')->Inc('activation_team')->update();
                //上级
                $hierarchy_where = array_column($hierarchy, 'parent_id');
                $hierarchy_where = implode(',', $hierarchy_where);

                $re['5'] = Db::connect('顺风车')->table('sh_merchants_total')->whereIn('merchants_id', $hierarchy_where)->where(array('month' => date('Ym')))->Inc('activation_team')->update();
            }

            if ($data['category'] == 3) {
                $re['6'] = Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->Inc('traffic_price', $data['withhold_price'])->update();
                $re['7'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['traffic_state' => 3, 'last_sim_time' => $data['tran_time']]);
            } elseif ($data['category'] == 2) {
                if ($pos['cashback_state'] == 2)
                    $re['t2'] = Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->Inc('deposit', $data['withhold_price'])->update();
                    if ($pos['user_id'] == 0){
                        $re['2'] = Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['cashback_state' => 6]);
                    }

            }

//            if ($pos['liabilities_state'] == 2) {
//                $liabilities = Db::connect('顺风车')->table('sh_liabilities_merchants')->where(['user_id' => $pos['user_id']])->field('liabilities_surplus')->find();
//
//                if ($liabilities['liabilities_surplus'] > 0) {
//                    $liabilities_wate_count = Db::connect('顺风车')->table('sh_liabilities_water')->where(['user_id' => $pos['user_id'], 'month' => date('Ym')])->count();
//                    if ($liabilities_wate_count > 0) {
//                        $re['8'] = Db::connect('顺风车')->table('sh_liabilities_water')->where(['user_id' => $pos['user_id'], 'month' => date('Ym')])->Inc('trading', $data['amount'])->update();
//                    } else {
//                        $re['8'] = Db::connect('顺风车')->table('sh_liabilities_water')->insert(['user_id' => $pos['user_id'], 'month' => date('Ym'), 'liabilities_month' => $liabilities['liabilities_surplus'], 'trading' => $data['amount'], 'add_time' => date('Y-m-d H:i:s')]);
//                    }
//                }
//            }
//            4、判定添加负债流水表数据：（加）
//     01、查询sh_liabilities_water表：取出对应user_id、month为当前月份的数据的id、liabilities_month、trading、liabilities_state
//     02、存在数据时：
//        A、liabilities_state为1时：修改sh_liabilities_water表对应id数据的trading为trading加交易金额值
//        B、liabilities_state为2时：
//          a、判定出trading_state值：
//             001、trading加交易金额值大于等于liabilities_month时：trading_state为2
//             002、trading加交易金额值小于liabilities_month时：trading_state为1
//          b、修改sh_liabilities_water表：对应id数据的trading为trading加交易金额值、trading_state为判定值
//          c、判定trading_state为2时：修改sh_company_total表，对应company_id、month的数据的standard_number加1
//     03、数据不存在时：
//         A、判定出liabilities_state值：查询sh_liabilities_merchants表，user_id为SN的user_id的数据是否存在
//           a、不存在时：liabilities_state为1
//           b、存在时：liabilities_state为2
//         B、添加sh_liabilities_water表：user_id为SN的user_id、trading为交易金额值、month为当前月份、liabilities_state为判断值、其他为默认值
            $liabilities_water = Db::connect('顺风车')->table('sh_liabilities_water')->where(['user_id' => $pos['user_id'], 'month' => date('Ym')])->field('id,liabilities_month,trading,liabilities_state')->find();
            if ($liabilities_water) {
                $re['8'] = Db::connect('顺风车')->table('sh_liabilities_water')->where(['id' => $liabilities_water['id']])->Inc('trading', $data['amount'])->update();
//                if($liabilities_water['liabilities_state'] == 2){
//                    $trading_state = 1;
//                    if (($liabilities_water['trading'] + $data['amount']) >= $liabilities_water['liabilities_month']){
//                        $trading_state = 2;
//                        Db::connect('顺风车')->table('sh_liabilities_water')->where(['id' => $liabilities_water['id']])->update(['trading_state'=>$trading_state]);
//                        Db::connect('顺风车')->table('sh_company_total')->where(['company_id' => $pos['company_id'],'month'=>date('Ym')])->Inc('standard_number')->update();
//                    }
//                }
            } else {
                $liabilities_water = Db::connect('顺风车')->table('sh_liabilities_merchants')->where(['user_id' => $pos['user_id']])->field('liabilities_state')->find();
                if ($liabilities_water) {
                    $liabilities_state = $liabilities_water['liabilities_state'];
                } else {
                    $liabilities_state = 1;
                }
                $re['8'] = Db::connect('顺风车')->table('sh_liabilities_water')->insert(['user_id' => $pos['user_id'], 'company_id' => $pos['company_id'], 'month' => date('Ym'), 'liabilities_state' => $liabilities_state, 'trading' => $data['amount'], 'add_time' => date('Y-m-d H:i:s')]);
            }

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
