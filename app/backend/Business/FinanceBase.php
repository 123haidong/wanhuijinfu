<?php

namespace app\backend\business;

use think\facade\Db;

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
     * 根据用户的ID和传入的类型，查询出对应的返现值
     */
    public function getActivateCashback($id, $type)
    {
        //根据用户的ID和传入的类型
        $act_cashback = Db::name("act_cash")->where(array('partner_id' => $id, 'type' => $type))->find();
        if (!$act_cashback) {
            return false;
        }
        return $act_cashback;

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
    public function act_standard($pos, $money, $integral, $superior_cashback, $superior_id)
    {
        $month = date("Y_m");
        if ($money > 0) {
            //启动事务
            Db::startTrans();
            try {
                //操作用户自己的账单
                $re['t1'] = Db::name("partner")->where("id", $pos['partner_id'])->Inc('actmoney', $money)->Inc('remaining_integral', $integral)->update();
                if ($superior_cashback > 0){
                    $re['t2'] = Db::name("partner")->where("id", $superior_id)->Inc('actmoney', $superior_cashback)->update();
                    $re['t5'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $superior_id, 'type' => 2, 'price' => $superior_cashback, 'add_time' => time(), 'type_partner' => 1, 'pos_sn' => $pos['pos_sn']]);
                }
                $re['t3'] = Db::name("adminuser")->where("id", $pos['affiliation'])->Inc('partner_earnings', $superior_cashback + $money)->update();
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
     * 操作分润
     * @param $pos
     * @param $income
     * @param $data
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_fenrun($pos,$income,$data)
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
            $re['t4'] = Db::name("agent_mcount_".$month)->where(array('partner_id' => $pos['partner_id'], 'date' => $date))->Inc('agent_profit', $income)->update();
            $re['t5'] = Db::name('bill_' . $months)->insert(['investment_id' => $pos['investment'], 'amount'=>$data['amount'],'service_charge_fee'=>$data['service_charge_fee'],'affiliation' => $pos['affiliation'], 'partner_id' => $pos['partner_id'], 'price' => $income, 'add_time' => time(), 'rrn' => $data['rrn'], 'card_type' => $data['card_type'], 'pos_sn' => $pos['pos_sn'], 'incomes' => $income, 'tran_time'=>$data['tran_time'],'month_date' => $month_date, 'fee_type' => $data['fee_type']]);
            //任意一个表写入失败都会抛出异常：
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

    public function get_switch($id)
    {
        $result = Db::name('partner')->where('id', $id)->field('switch_fenrun,switch_card')->find();
        return $result;
    }
}
