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
    public function optimizeCard($partner, $pos, $data, $cost)
    {
        //如果优化得次数大于0、这笔交易是信用卡、交易金额大于等于优化金额、优化数据开启状态,用户的注册时间大于一个月
        $data['optimize_card'] = 2;
        if (intval($pos['optimize_number']) > 0 && $data['card_type'] == 1 && intval($data['amount']) >= intval($pos['optimize_amount']) && intval($cost['switch_card']) == 1) {
            $data['optimize_card'] = 1;
            $data['card_type'] = 0;//信用卡转成借记卡
            Db::name('pos')->where('id', $pos['id'])->Dec('optimize_number')->update();//优化次数减一
            Db::name('optimize')->insert(['investment_id' => $pos['investment'], 'trading_time' => $data['tran_time'], 'partner_id' => $pos['partner_id'], 'amount' => $data['amount'], 'pos_sn' => $data['pos_sn'], 'add_time' => time(), 'service_charge_fee' => $data['service_charge_fee'], 'affiliation' => $pos['affiliation'], 'trading_month' => date("Ymd", time())]);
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
        $result = Db::name('deal_flow')->insert(['partner_id' => $pos['partner_id'], 'pos_sn' => $pos['pos_sn'], 'order_id' => $data['order_id'], 'rrn' => $data['rrn'], 'amount' => $data['amount'], 'tran_time' => $data['tran_time'], 'add_time' => time()]);

        $insert = [];
//        if ($pos['affiliation'] == 1070) {
        $count_month = Db::name('pos_years')->where(['pos_sn' => $pos['pos_sn'], 'month' => date("Ym")])->count();
        if ($count_month == 0) {
            Db::name('pos_years')->insert(['pos_id' => $pos['id'],'partner_id' => $pos['partner_id'], 'affiliation' => $pos['affiliation'], 'pos_sn' => $pos['pos_sn'], 'trading' => $data['amount'], 'month' => date("Ym"), 'add_time' => time()]);
        } else {
            Db::name('pos_years')->where(['pos_sn' => $pos['pos_sn'], 'month' => date("Ym")])->Inc('trading', $data['amount'])->update();
        }
//        }
        if (!array_key_exists('withhold_price', $data)) {
            $data['withhold_price'] = 0;
        }

//        //循环用户层级数组
        foreach ($hierarchy as $key => $value) {
            if ($value == 0) {
                break;
            }
            $type = $pos['partner_id'] == $value ? 1 : 2;
            $insert[] = ['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'amount' => $data['amount'], 'platform' => $pos['receive_type'], 'goods_id' => $pos['goods_id'],
                'partner_id' => $value, 'pos_sn' => $pos['pos_sn'], 'category' => $data['category'], 'type' => $type, 'card_type' => $data['card_type'], 'fee_type' => $data['fee_type'],
                'order_id' => $data['order_id'], 'merchantid' => $data['merchantid'], 'merchant_name' => $data['merchant_name'], 'service_charge_fee' => $data['service_charge_fee'],
                'sys_resp_code' => $data['sys_resp_code'], 'single_poundage' => $data['single_poundage'], 'rrn' => $data['order_id'] . $value . $pos['receive_type'], 'traceno' => $data['traceno'], 'trading_day' => date("Ymd"), 'tran_time' => $data['tran_time'], 'add_time' => time(), 'user_id' => $pos['merchants_id'], 'withhold_price' => $data['withhold_price']];
        }

        $res = Db::name('deal_flow_' . $month)->insertAll($insert);
//        $insert =  ['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'amount' => $data['amount'], 'platform' => $pos['receive_type'], 'goods_id' => $pos['goods_id'],'partner_id' => $pos['partner_id'], 'pos_sn' => $pos['pos_sn'], 'category' => $data['category'], 'type' => 1, 'card_type' => $data['card_type'], 'fee_type' => $data['fee_type'],'order_id' => $data['order_id'], 'merchantid' => $data['merchantid'], 'merchant_name' => $data['merchant_name'], 'service_charge_fee' => $data['service_charge_fee'],'sys_resp_code' => $data['sys_resp_code'], 'rrn' => $data['order_id'], 'traceno' => $data['traceno'], 'trading_day' => date("Ymd"), 'tran_time' => $data['tran_time'], 'add_time' => time()];
//        $res = Db::name('deal_flow_' . $month)->insert($insert);
        return $res;
    }


    /**
     * 修改SN表、SN年表、机构表
     * @param $pos
     * @param $data
     * @param $hierarchy
     * @return mixed
     * @throws \think\Exception
     * @throws \think\db\exception\BindParamException
     * @throws \think\db\exception\DbException
     * @throws \think\exception\PDOException
     */
    public function updatePos($pos, $data, $hierarchy)
    {
        $years = date("Y");
        $update = [];
        if ($pos['state_id'] == 1 || $pos['state_id'] == 0) {//修改cj_pos表：取三方推送的商户名称、商户编号字段修改cj_pos表的merchants_name、customer_no字段（字段不为空的不修改），同时state_id变为2已激活，deal_month为当前日期，act_time为交易时间
            if ($pos['merchants_name'] == "") {
                $update['customer_no'] = $data['merchantid'];
                $update['merchants_name'] = $data['merchant_name'];
            }
            $update['deal_month'] = date("Y-m");
            $pos['act_time'] = $update['act_time'] = time();
            $update['state_id'] = 2;
        }
//        if ($data['fee_type'] != "YM" && $data['fee_type'] != "YN" && $data['card_type'] == 1) {
//            //001、判定费率creditcard_rate字段:不为空时，不修改此字段，往下执行
//            //为空时，计算出费率（手续费/交易金额，限制为0.0053、0.0055、0.0058、0.006），不是这四个值，忽略，是的话添加
//            if (empty($pos['creditcard_rate']) || $pos['creditcard_rate'] == 0.0000) {
//                $rate = $data['service_charge_fee'] / $data['amount'];
//                $rate = sprintf("%.4f", $rate);
//                if ($rate >= 0.0053 && $rate <= 0.006) {
//                    $update['creditcard_rate'] = $rate;
//                }
//            }
//        }
        //002、pos_volume累计交易增加该金额
        $update['pos_volume'] = $pos['pos_volume'] + $data['amount'];
        $update['last_trading_time'] = date('Y-m-d H:i:s');
        $update_pos = Db::name('pos')->where('id', $pos['id'])->update($update);
        $years_month = date('m', strtotime($data['tran_time']));
        $years_month = $this->years_month[$years_month];
        $count = Db::name("pos_years_" . $years)->where(array('pos_sn' => $pos['pos_sn']))->count();
        if ($count == 0) {//如果不存在添加数据
            $sql = "insert  into cj_pos_years_" . $years . "(pos_id,pos_sn,partner_id,affiliation,investment_id,goods_id,receive_type," . $years_month . ",update_time) values('" . $pos['id'] . "','" . $data['pos_sn'] . "'," . $pos['partner_id'] . ",'" . $pos['affiliation'] . "','" . $pos['investment'] . "','" . $pos['goods_id'] . "','" . $pos['receive_type'] . "','" . $data['amount'] . "','" . time() . "')";
            $res = Db::execute($sql);
        } else {
            //增加月交易
            Db::name("pos_years_" . $years)->where(array('pos_sn' => $pos['pos_sn']))->inc($years_month, $data['amount'])->update();
        }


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
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('activation', 1)->Inc('proprietary_activation', 1)->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number', 1)->update();
                    } else {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number', 1)->update();

                    }
                } else {//上级用户
                    if ($pos['state_id'] == 1) {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('activation', 1)->Inc('trading', $data['amount'])->Inc('trading_number', 1)->update();
                    } else {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('trading', $data['amount'])->Inc('trading_number', 1)->update();
                    }
                }
            } else {//月总统计数据不存在
                $update_day['user_level'] = $key + 1;
                $update_day['superior_id'] = $superior_id;
                $update_day['trading_number'] = 1;
                $update_day['partner_id'] = $value;
                if ($pos['state_id'] == 1) {
                    $update_day['activation'] = 1;
                }
                if ($value == $pos['partner_id']) {
                    if ($pos['state_id'] == 1) {
                        $update_day['proprietary_activation'] = 1;
                    }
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
                if ($pos['state_id'] == 1) {
                    $update_month['activation'] = 1;
                }

                if ($value == $pos['partner_id']) {
                    if ($pos['state_id'] == 1) {
                        $update_month['proprietary_activation'] = 1;
                    }
                    $update_month['proprietary_trading'] = $data['amount'];
                    Db::name("agent_mcount")->insert($update_month);
                } else {
                    Db::name("agent_mcount")->insert($update_month);
                }
            }

//            if ($pos['state_id'] == 2 && $pos['investment'] == 1104 && $pos['receive_type'] == 17  && $pos['is_optimal'] == 2) {
//                $days = 150;
//                if ($pos['receive_type'] == 17) {
//                    $days = 180;
//                }
//                if ((time() - $pos['act_time']) / 86400 >= $days) {
//                    Db::name('pos')->where('id', $pos['id'])->update(['is_optimal' => 1]);
//                }
//            }
        }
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
    public function statisticalTrading($pos, $partner, $data, $hierarchy)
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
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('activation', 1)->Inc('proprietary_activation', 1)->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number', 1)->update();
                    } else {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('trading', $data['amount'])->Inc('proprietary_trading', $data['amount'])->Inc('trading_number', 1)->update();
                    }
                } else {//上级用户
                    if ($pos['state_id'] == 1) {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('activation', 1)->Inc('trading', $data['amount'])->Inc('trading_number', 1)->update();
                    } else {
                        Db::name("agent_mcount_" . $month)->where(array('partner_id' => $value, 'date' => date("Ymd")))->Inc('trading', $data['amount'])->Inc('trading_number', 1)->update();
                    }
                }
            } else {//月总统计数据不存在
                $update_day['user_level'] = $key + 1;
                $update_day['superior_id'] = $superior_id;
                $update_day['trading_number'] = 1;
                $update_day['partner_id'] = $value;
                if ($pos['state_id'] == 1) {
                    $update_day['activation'] = 1;
                }
                if ($value == $pos['partner_id']) {
                    if ($pos['state_id'] == 1) {
                        $update_day['proprietary_activation'] = 1;
                    }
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
                if ($pos['state_id'] == 1) {
                    $update_month['activation'] = 1;
                }

                if ($value == $pos['partner_id']) {
                    if ($pos['state_id'] == 1) {
                        $update_month['proprietary_activation'] = 1;
                    }
                    $update_month['proprietary_trading'] = $data['amount'];
                    Db::name("agent_mcount")->insert($update_month);
                } else {
                    Db::name("agent_mcount")->insert($update_month);
                }
            }
        }
    }


    /**
     * 1.0用户激活返现
     * @param $pos
     * @param $partner
     * @param $data
     * @return void
     * @throws \think\Exception
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\PDOException
     * @throws \think\exception\PDOException
     */
    public function actCashOne($pos, $data, $hierarchy)
    {
        $hierarchy = array_reverse($hierarchy);
        $active = [];
        $id = $pos['partner_id'];
        $active_cash = 0;
        if ($pos['state_cash'] == 1 || $pos['state_cash'] == 5) {
            foreach ($hierarchy as $keys => $values) {
                if ($values == 0) {
                    continue;
                }
                //3.根据用户ID查询出用户的流量卡分成金额
                $active = $this->getActivateCashback($values, $pos['goods_id']);//返现数据
                if ($active && $active['act_money'] >= 1) {//如果分润大于1，跳出分润循环
                    $active_cash = $active['act_money'];
                    $id = $values;//将当前用户的id作为此交易的直属。
                    break;
                }
            }

            //2.2查询层级关系
            $filed = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
            $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $id))->field($filed)->find();
            $hierarchy = array_reverse($hierarchy);

            $type_style = 2;//激活操作
            if (!empty($active) && $pos['state_cash'] == 1 && $active['act_money'] >= 1) {
                if ($pos['state_cash'] == 1 && (float)$pos['pos_volume'] >= (float)$active['freeze']) {
                    if (intval((time() - $pos['act_time']) / 86400) <= 30 || $pos['act_time'] == 0) {
                        $this->activate_operation($hierarchy, $id, $pos, $active_cash, $type_style);
                    } else {
                        Db::name('pos')->where(['id' => $pos['id']])->update(['state_cash' => 4]);//标记为未在激活时间内完成激活
                    }
                }
            } elseif ($pos['state_cash'] == 5) {//根据交易类型判断是否走返现逻辑
                if ($data['category'] == 2) {
                    $this->activate_operation($hierarchy, $id, $pos, $active_cash, $type_style);
                }

            }
        }


    }


    /**
     * 1.0用户达标返现
     */
    public function standardCash($pos)
    {
        $standard = $this->getActivateCashback($pos['partner_id'], $pos['goods_id']);//达标数据
        if (!$standard || $standard['standard_cash'] < 1) {
            Db::name('pos')->where(['id' => $pos['id']])->update(['is_standard' => 4, 'update_time' => time()]);//无效
        } else {
            if ($pos['is_standard'] == 0 && (float)$pos['pos_volume'] >= (float)$standard['standard']) {//该台机器尚未达标，本次完成达标操作
                $type = 3;//达标操作
                if (time() - $pos['act_time'] <= $standard['day_numbers'] * 3600 * 24) {
                    $this->act_active($pos['partner_id'], $standard['standard_cash'], $pos, $type);
                } else {
                    Db::name('pos')->where(['id' => $pos['id']])->update(['is_standard' => 3, 'update_time' => time()]);//标记为未在达标时间内完成达标
                }
            }
        }
    }


    /**
     * 2.0用户达标返现
     */
    public function standardCashTwo($pos)
    {
        $standard = $this->getCashback($pos['affiliation'], $pos['goods_id']);//达标数据
        if (!$standard || $standard['standard_cash'] < 1) {
            Db::name('pos')->where(['id' => $pos['id']])->update(['is_standard' => 4, 'update_time' => time()]);//无效
        } else {
            if ($pos['is_standard'] == 0 && (float)$pos['pos_volume'] >= (float)$standard['standard']) {//该台机器尚未达标，本次完成达标操作
                $type = 3;//达标操作
                if (time() - $pos['act_time'] <= $standard['day_numbers'] * 3600 * 24) {
                    $this->act_active($pos['partner_id'], $standard['standard_cash'], $pos, $type);
                } else {
                    Db::name('pos')->where(['id' => $pos['id']])->update(['is_standard' => 3, 'update_time' => time()]);//标记为未在达标时间内完成达标
                }
            }
        }
    }


    /**
     * 3.0用户达标返现(连续6个月，每月大于1万返129)
     */
    public function standardCashThree($pos)
    {
        //pos_volume累计交易小于6万，忽略，如果大于等于6万，往下执行
        if ($pos['is_two_standard'] == 1 && $this->month_numbers(date("Y-m-d H:i:s", $pos['act_time']), date("Y-m-d H:i:s", time())) == 7) {
            if ($pos['pos_volume'] >= 60000) {
                //001、deal_month与当前月份差不等于7，忽略
                //002、deal_month与当前月份差等于7，且is_two_standard为1，往下执行
                $is_standard = 1;
                for ($i = 1; $i <= 6; $i++) {
                    $month = date('Ym', strtotime("-" . $i . "month"));
                    $trading = Db::name('pos_years')->where(['pos_sn' => $pos['pos_sn'], 'month' => $month])->field('trading')->find();
                    if (!$trading || $trading['trading'] < 10000) {
                        $is_standard = 2;
                        Db::name('pos')->where(['id' => $pos['id']])->update(['is_two_standard' => 3, 'update_time' => time()]);
                        break;
                    }
                }
                $month = date('Y_m');
                if ($is_standard == 1) {
                    $cash = Db::name('cashback')->where(['institutions_id' => $pos['affiliation'], 'goods_id' => $pos['goods_id']])->field('two_standard_cash')->find();
                    if ($cash && $cash['two_standard_cash'] != 0) {
                        Db::startTrans();
                        try {
                            //操作用户自己的账单
                            $re['t1'] = Db::name("partner")->where("id", $pos['partner_id'])->Inc('activity_money', $cash['two_standard_cash'])->update();
//                            $re['t2'] = Db::name("adminuser")->where("id", $pos['affiliation'])->Inc('partner_earnings', $cash['two_standard_cash'])->update();
                            $re['t3'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $pos['partner_id'], 'type' => 3, 'price' => $cash['two_standard_cash'], 'add_time' => time(), 'type_partner' => 1, 'pos_sn' => $pos['pos_sn']]);
                            $re['t4'] = Db::name('pos')->where(['id' => $pos['id']])->update(['is_two_standard' => 2]);
                            if (isset($re)) {
                                //任意一个表写入失败都会抛出异常：
                                if (in_array(0, $re)) {
                                    Db::rollback();
                                } else {
                                    // 提交事务
                                    Db::commit();
                                }
                            }
                        } catch (\Exception $e) {
                            // 回滚事务
                            Db::rollback();
                            return false;
                        }
                    }
                }
            } else {
                Db::name('pos')->where(['pos_sn' => $pos['pos_sn']])->update(['is_two_standard' => 3, 'update_time' => time()]);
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
                    if (intval((time() - $pos['act_time']) / 86400) <= 30 || $pos['act_time'] == 0) {
                        $this->act_standard($pos, $active['act_money'], $active['activate_integral'], $active['superior_cashback'], $partner['parent_id'], $active['integral_type']);
                    } else {
                        Db::name('pos')->where(['id' => $pos['id']])->update(['state_cash' => 4]);//标记为未在激活时间内完成激活
                    }
                }
            }
        } elseif ($pos['state_cash'] == 5) {//根据交易类型判断是否走返现逻辑
            $active = $this->getCashback($pos['affiliation'], $pos['goods_id']);//返现数据
            if ($active) {
                if ($data['category'] == 2) {
                    $this->act_standard($pos, $active['act_money'], $active['activate_integral'], $active['superior_cashback'], $partner['parent_id'], $active['integral_type']);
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
//        1、添加或修改cj_merchant_month_flow表：检查原逻辑在哪添加的 注释掉
//    2、查询cj_goods_agency表：取出adminuser_id为SN的affiliation、对应SN的goods_id的数据的bonus_state、reward_state、
//merchants_state、merchants_profit
//      01、取出的merchants_state为2时：商户分润
//        A、修改cj_merchants表：ID为SN的merchants_id数据的personalmoney增加（交易金额amount/10000*merchants_profit值）
//        B、添加cj_financial_2022_08表：price为（交易金额amount/10000*merchants_profit值），type_partner为2，type为1，其他字段为对应值
//      02、取出的reward_state为2、或bonus_state为2时：商户积分
//        A、修改cj_merchants表：对应商户的remaining_integral增加手续费service_charge_fee取整值
//        B、添加cj_integral_water表：type_partner为2、type为1、amount为交易金额amount值、integral为手续费service_charge_fee取整值
//        C、取出的bonus_state为2时：
//          001、查询cj_affiliation_bonus_rules表：取出affiliation为SN的affiliation数据的id、state_id、fenrun_than
//          002、有数据且state_id为1时：修改该ID数据的amount_bonus增加（交易金额amount/10000*fenrun_than值）
        $month = date('Y_m');

        if ($data['card_type'] == 1 && $pos['merchants_id'] != 0) {//SN绑定了商户并且卡类型为贷记卡
            $where['adminuser_id'] = $pos['affiliation'];
            $where['goods_id'] = $pos['goods_id'];
            /**
             *启动事务
             */
            Db::startTrans();
            try {
                $goods_agency = Db::name('goods_agency')->where($where)->field('merchants_state,merchants_profit,bonus_state,reward_state')->find();

                $re['t1'] = Db::name("merchants")->where("id", $pos['merchants_id'])->Inc('total_trading',$data['amount'])->update();
                if ($goods_agency['merchants_state'] == 2){
                    $re['t2'] = Db::name("merchants")->where("id", $pos['merchants_id'])->Inc('personalmoney', $data['amount']/10000*$goods_agency['merchants_profit'])->update();
                    $re['t3'] = Db::name('financial_' . $month)->insert(['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'partner_id' => $pos['partner_id'], 'type' => 1, 'price' => $data['amount']/10000*$goods_agency['merchants_profit'], 'add_time' => time(), 'type_partner' => 2, 'pos_sn' => $pos['pos_sn']]);
                }


                if ($goods_agency['reward_state'] == 2 || $goods_agency['bonus_state'] == 2){

                    $re['t4'] = Db::name("merchants")->where("id", $pos['merchants_id'])->Inc('remaining_integral', $data['service_charge_fee'])->update();
                    $re['t5'] = Db::name("integral_water")->insert(['partner_id' => $pos['merchants_id'], 'type' => 1, 'integral' => intval($data['service_charge_fee']), 'amount' => $data['amount'], 'add_time' => time(), 'type_partner' => 2, 'pos_sn' => $pos['pos_sn']]);
                }

                if ($goods_agency['bonus_state'] == 2){
                    $rules = Db::name('affiliation_bonus_rules')->where('affiliation',$pos['affiliation'])->field('id,state_id,fenrun_than')->find();
                    if ($rules){
                        if ($rules['state_id'] == 1){
                            $re['t6'] = Db::name('affiliation_bonus_rules')->where('id',$rules['id'])->update(['amount_bonus'=>$data['amount']/10000*$rules['fenrun_than']]);
                        }
                    }
                }

                if (isset($re)) {
                    //任意一个表写入失败都会抛出异常：
                    if (in_array(0, $re)) {
                        Db::rollback();
                    } else {
                        // 提交事务
                        Db::commit();
                    }
                }
            } catch (\Exception $e) {
                // 回滚事务
                Db::rollback();
                return false;
            }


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
                $their_earnings = floor($their_earnings * 100) / 100;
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
     * 操作分润逻辑（1.0）
     * @param $pos
     * @param $data
     * @return bool|void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @throws \think\exception\PDOException
     */
    public function operationFenRunOne($pos, $data, $hierarchy, $partner)
    {
        $hierarchy = array_reverse($hierarchy);
        $hierarchy = array_values($hierarchy);
        if ($pos['act_time'] == NULL || $pos['act_time'] == " ") {
            $time_difference = 0;
        } else {
            $time_difference = intval((time() - $pos['act_time']) / 86400);
        }

        //2.查询出所有上级
        $id_fenrun = $pos['partner_id'];
        foreach ($hierarchy as $keys => $values) {
            if ($values == 0) {
                continue;
            }
            //3.根据用户ID查询出用户的分润成本
            $settlement = $this->getSettlementRatio($values, $pos['receive_type']);//分润成本
            if (!$settlement) {
                continue;
            }

            //获取对应交易类型的结算成本
            $settlement_ratio = $this->get_settlement_ratio($values, $settlement, $data, $partner, $pos);

            $their_earnings = $this->get_fenrun($data['card_type'], $data['amount'], $data['service_charge_fee'], $settlement_ratio, $settlement['cap_values'], $data['optimize_card']);

            if ($their_earnings > 0) {//如果分润大于等于0，跳出分润循环
                $id_fenrun = $values;//将当前用户的id作为此交易的直属。
                break;
            } else {
                unset($hierarchy[$keys]);
            }
        }


        $switch = ['switch_fenrun' => 2, 'optimize_share_price' => 0, 'switch_fenrun_type' => $settlement['switch_fenrun_type']];
        if ($time_difference > 30 && $pos['act_time'] > 0) {//查询出用户的分润金额大于0.3
            $switch = ['switch_fenrun' => $settlement['switch_fenrun'], 'optimize_share_price' => $settlement['optimize_share_price'], 'switch_fenrun_type' => $settlement['switch_fenrun_type']];
//            //查看数据是否需要优化
//            $switch = $this->optimizing($id_fenrun,$pos['receive_type']);
        }


        //3.操作用户自己分润的金额
        if (floatval($their_earnings) > 0.01 && floatval($their_earnings) < 100) {
            //根据用户的等级得到层级和层级分润参数
            if ($this->operation_amount($id_fenrun, $their_earnings, $pos, $data, $switch) === false) {
                return false;
            }
        }

        $filed = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
        $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $id_fenrun))->field($filed)->find();
        $hierarchy = array_values($hierarchy);

        if ($hierarchy) {
            foreach ($hierarchy as $key => $value) {
                if ($hierarchy[$key + 1] == 0) {
                    break;
                }
                $superior_earnings = 0;
                $superior_settlement_value = 0;
                //根据上级用户的id查询出上级用户的结算比例和返现数据
                $superior_settlement = $this->getSettlementRatio($value, $pos['receive_type']);//上级用户分润成本
                if (!$superior_settlement) {
                    continue;
                }

                $superior_settlement_value = $this->get_settlement_ratio($value, $superior_settlement, $data, $partner, $pos);
                $superior_cap_values = $superior_settlement['cap_values'];//上级的封顶值

                //直属下级结算比例
                $settlement_instead = $this->getSettlementRatio($hierarchy[$key + 1], $pos['receive_type']);
                if (!$settlement_instead) {
                    continue;
                }
                $instead_settlement_value = $this->get_settlement_ratio($hierarchy[$key + 1], $settlement_instead, $data, $partner, $pos);//直属下级的结算成本
                $lower_cap_values = $settlement_instead['cap_values'];//直属下级的封顶值
                $superior_earnings = $this->get_fenruns($data['card_type'], $data['amount'], $superior_settlement_value, $instead_settlement_value, $superior_cap_values, $lower_cap_values);
                if ($superior_earnings > 0 && $superior_earnings) {
                    if (floatval($superior_earnings) > 0.01 && floatval($superior_earnings) < 100) {
                        //查看数据是否需要优化
                        $switch = ['switch_fenrun' => 2, 'optimize_share_price' => 0, 'switch_fenrun_type' => $superior_settlement['switch_fenrun_type']];
                        if ($time_difference > 30 && $pos['act_time'] > 0) {
                            $switch = ['switch_fenrun' => $superior_settlement['switch_fenrun'], 'optimize_share_price' => $superior_settlement['optimize_share_price'], 'switch_fenrun_type' => $superior_settlement['switch_fenrun_type']];
                        }
                        $this->operation_amount($value, $superior_earnings, $pos, $data, $switch); //操作用户上级金额
                    }
                }

            }
        }
    }


    /**
     * 单笔手续费（1.0）
     * @param $pos
     * @param $data
     * @return bool|void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @throws \think\exception\PDOException
     */
    public function singlePoundage($pos, $hierarchy, $data)
    {
        //   1、通过直属服务商ID查询cj_settlement_cost结算成本表取single单笔分润
        //      01、该服务商无数据或有数据single单笔分润为0时，上级作为直属，找到直属代理商
        //      02、判定是否走分润逻辑：
        //        A、single_poundage单笔手续费小于single单笔分润时，忽略无逻辑
        //        B、single_poundage单笔手续费大于等于single单笔分润时，往下执行
        //    2、单笔分润计算方式：
        //      A、直属代理商分润：分润和实际分润=single单笔分润
        //      B、间接代理商分润：分润和实际分润=上级单笔分润-下级单笔分润，如小于0.01，忽略不添加数据表
        //    3、修改数据表：在循环里重复修改
        //      01、cj_partner表：personalmoney分润账户增加分润金额
        //      02、cj_agent_mcount_202206日统计表：直属代理对应日期的agent_profit字段增加分润金额
        //      03、cj_agent_mcount统计表：直属代理对应月份的agent_profit字段增加分润金额
        //      04、cj_adminuser表：对应机构的partner_earnings服务商累计收益增加分润金额
        //    4、添加数据表：cj_bill_2022_04表，循环重复添加
        //      price、incomes取上边传下的金额，tran_time取交易时间
        $hierarchy = array_reverse($hierarchy);
        $hierarchy = array_values($hierarchy);
        //2.查询出所有上级
        $id_fenrun = $pos['partner_id'];
        $their_earnings = 0;
        foreach ($hierarchy as $keys => $values) {
            if ($values == 0) {
                continue;
            }
            //3.根据用户ID查询出用户的分润成本
            $settlement = $this->getSettlementRatio($values, $pos['receive_type']);//分润成本
            if (!$settlement || $settlement['single'] == 0) {
                continue;
            }
            $their_earnings = $settlement['single'];
            if ($their_earnings > 0) {//如果分润大于等于0，跳出分润循环
                $id_fenrun = $values;//将当前用户的id作为此交易的直属。
                break;
            } else {
                unset($hierarchy[$keys]);
            }
        }
        if ($data['single_poundage'] >= $settlement['single']) {
            //3.操作用户自己分润的金额
            if (floatval($their_earnings) > 0.01 && floatval($their_earnings) < 100) {
                //根据用户的等级得到层级和层级分润参数
                if ($this->operation_single($id_fenrun, $their_earnings, $pos, $data) === false) {
                    return false;
                }
            }

            $filed = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
            $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $id_fenrun))->field($filed)->find();
            $hierarchy = array_values($hierarchy);
            if ($hierarchy) {
                foreach ($hierarchy as $key => $value) {
                    if ($hierarchy[$key + 1] == 0) {
                        break;
                    }
                    $superior_earnings = 0;
                    $superior_settlement_value = 0;
                    //根据上级用户的id查询出上级用户的结算比例和返现数据
                    $superior_settlement = $this->getSettlementRatio($value, $pos['receive_type']);//上级用户分润成本
                    if (!$superior_settlement) {
                        continue;
                    }
                    //直属下级结算比例
                    $settlement_instead = $this->getSettlementRatio($hierarchy[$key + 1], $pos['receive_type']);
                    if (!$settlement_instead) {
                        continue;
                    }
                    $superior_earnings = $superior_settlement['single'] - $settlement_instead['single'];
                    if ($superior_earnings > 0 && $superior_earnings) {
                        if (floatval($superior_earnings) > 0.01 && floatval($superior_earnings) < 100) {
                            $this->operation_single($value, $superior_earnings, $pos, $data); //操作用户上级金额
                        }
                    }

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
// 2、判定last_sim_time：last_sim_time不为空、且与当前时间差小于20天时，结束逻辑，不往下执行
// 3、last_sim_time不为空、且与当前时间差大于60天时：修改cj_agent_mcount表，month为当前月份、partner_id为SN的partner_id数据的traffic_number加1

//        $data = array(
//            "posSn" => "123456",
//            "guaranteeCash" => '48',
//            "actTime" => date("Y-m-d H:i:s", time()),
//            "customerNo" => '100205752',
//            "brandNo" => "8362899668",
//            "brandNoRelation" => "8360822033,8362899668"
//        );

        //1.根据SN和激活时间查询表中是否存在该条数据
        $traffic = Db::name('pos')->where(['pos_sn' => $data['posSn'], 'act_time' => $data['actTime']])->count();

        if ($traffic == 0) {
            $month = date("Y_m", strtotime($data['actTime']));//交易时间
            $this->operating_table($month);

            //根据pos机的SN查询用户的id
            $pos = Db::name("pos")->where(array('pos_sn' => $data['posSn']))->field('id,pos_sn,partner_id,investment,affiliation,receive_type,goods_id,traffic_state_id,last_sim_time')->find();
            // 2、判定last_sim_time：last_sim_time不为空、且与当前时间差小于20天时，结束逻辑，不往下执行
            // 3、last_sim_time不为空、且与当前时间差大于60天时：修改cj_agent_mcount表，month为当前月份、partner_id为SN的partner_id数据的traffic_number加1
            if (!empty($pos['last_sim_time'])) {
                $last_sim_time = strtotime($pos['last_sim_time']);
                $now_time = time();
                $diff_time = $now_time - $last_sim_time;
                if ($diff_time < 86400 * 20) {
                    return true;
                }
                if ($diff_time > 86400 * 60 && $diff_time < 86400 * 36500) {
                    Db::name('agent_mcount')->where(['partner_id' => $pos['partner_id'], 'month' => date('Ym')])->Inc('traffic_number')->update();
                }
            }


            $uniqueness = date("Ymdhis", strtotime($data['tran_time']));
            $unique = substr($uniqueness, -8) . $data['order_id'];


            //如果查询不到该台机器那么直接返回错误
            if (!$pos) {
                return false;
            } else {
                //查询用户角色
                $role = Db::name("partner")->where(array('id' => $pos['partner_id']))->field('role_id')->find();
                $data['goods_id'] = $pos['goods_id'];
                $data['partner_id'] = $pos['partner_id'];
            }

            if ($pos['receive_type'] != 11) {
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
                $apply['rrn'] = $unique;
                Db::name('traffic_withholding_water')->insert($apply);
            }
            Db::name("pos")->where("id", $pos['id'])->update(array('traffic_state_id' => 2, 'is_traffic_deduction' => 3, 'last_sim_time' => date('Y-m-d H:i:s'), 'update_time' => time()));

            if (($role['role_id'] == 5 || $role['role_id'] == 8) && $pos['traffic_state_id'] == 1) {

//                Db::name("pos")->where("pos_sn", $data['posSn'])->update(array('traffic_state_id' => 2, 'update_time' => time()));
//                return true;

                $_active = $this->getCashback($pos['affiliation'], $pos['goods_id']);//返现数据
//                02、无数据、或有数据traffic_cash为0时：忽略
//        03、traffic_cash大于0时：
//           A、修改cj_partner表：直属代理商的actmoney增加traffic_cash值
//           B、修改cj_adminuser表：大于机构的partner_earnings服务商累计收益增加traffic_cash值
//           C、修改cj_pos表：该机具的traffic_state_id变为2已扣费，traffic_deduction_count扣费次数加1
//           D、添加cj_financial_2022_05表：type_partner为1、type为3，其他字段为默认

                if ($_active) {
                    if ($_active['traffic_cash'] > 0) {
                        if ($this->operation_splits($pos['partner_id'], $_active['traffic_cash'], $month, $unique, 1, $pos) === false) {
                            return false;
                        }
                    }
                }
            }
            $id_fenrun = $pos['partner_id'];
            if ($role['role_id'] == 3 || $role['role_id'] == 4) {
                // B、last_sim_time不为空时：查询cj_settlement_cost表，取出对应partner_id、receive_type、数据的sim_optimize
                if (!empty($pos['last_sim_time'])) {
                    $sim_optimize = Db::name("settlement_cost")->where(array('user_id' => $pos['partner_id'], 'receive_type' => $pos['receive_type']))->field('sim_optimize')->find();
                    // a、sim_optimize为0时：走1.0流量卡分润逻辑
                    if ($sim_optimize['sim_optimize'] > 0) {
                        // b1、查询cj_agent_mcount表：month为当前月份、partner_id为SN的partner_id数据的traffic_number
                        // b2、traffic_number能被sim_optimize整除时：无逻辑
                        $traffic_number = Db::name("agent_mcount")->where(array('month' => date('Ym'), 'partner_id' => $pos['partner_id']))->field('traffic_number')->find();
                        if ($traffic_number['traffic_number'] % $sim_optimize['sim_optimize'] == 0) {
                            //添加cj_traffic_optimize_water表，investment、affiliation、partner_id、receive_type、goods_id、last_sim_time，pos_sn，add_time当前时间 为pos表取出的对应字段
                            Db::name("traffic_optimize_water")->insert([
                                'investment' => $pos['investment'],
                                'affiliation' => $pos['affiliation'],
                                'partner_id' => $pos['partner_id'],
                                'receive_type' => $pos['receive_type'],
                                'goods_id' => $pos['goods_id'],
                                'last_sim_time' => $pos['last_sim_time'],
                                'pos_sn' => $pos['pos_sn'],
                                'add_time' => date('Y-m-d H:i:s')
                            ]);
                            return true;
                        }
                    }
                }

                $filed = ['one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty'];
                $hierarchy = [];
                $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $pos['partner_id']))->field($filed)->find();
                $hierarchy = array_reverse($hierarchy);
                $hierarchy = array_values($hierarchy);
                $traffic_cash = 0;
                //2.查询出所有上级
                foreach ($hierarchy as $keys => $values) {
                    if ($values == 0) {
                        continue;
                    }
                    //3.根据用户ID查询出用户的流量卡分成金额
                    $active = $this->getActivateCashback($values, $pos['goods_id']);//返现数据

                    if (!$active) {
                        continue;
                    }

                    if ($pos['traffic_state_id'] == 2){
                        $active['traffic_cash'] = $active['traffic_cash_two'];
                    }
                    if ($active && $active['traffic_cash'] > 0) {//如果分润大于等于0，跳出分润循环
                        $traffic_cash = $active['traffic_cash'];
                        $id_fenrun = $values;//将当前用户的id作为此交易的直属。
                        break;
                    }
                }

                $hierarchy = [];
                $hierarchy = Db::name("partner_hierarchy")->where(array('partner_id' => $id_fenrun))->field($filed)->find();
                $hierarchy = array_values($hierarchy);

                if (floatval($traffic_cash) > 0.01) {

                    //根据用户的等级得到层级和层级分润参数
                    if ($this->operation_split($id_fenrun, $traffic_cash, $month, $unique, 1, $pos) === false) {
                        return false;
                    }
                }
                if ($hierarchy) {
                    foreach ($hierarchy as $key => $value) {
                        if ($hierarchy[$key + 1] == 0) {
                            break;
                        }
                        //根据上级用户的id查询出上级用户的结算比例和返现数据
                        $superior_active = $this->getActivateCashback($value, $pos['goods_id']);//返现成本
                        if (!$superior_active) {
                            continue;
                        }
                        //直属下级结算比例
                        $superior_earnings = 0;
                        $superior_settlement_value = 0;
                        $active_instead = $this->getActivateCashback($hierarchy[$key + 1], $pos['goods_id']);
                        if (!$active_instead) {
                            continue;
                        }
                        if ($pos['traffic_state_id'] == 2){
                            $active_instead['traffic_cash'] = $active_instead['traffic_cash_two'];
                            $superior_active['traffic_cash'] = $superior_active['traffic_cash_two'];
                        }
                        $lower_traffic_cash = $active_instead['traffic_cash'];//直属下级的流量卡分成

                        $superior_traffic_cash = $superior_active['traffic_cash'];//上级的流量卡分成
                        $superior_earnings = $superior_traffic_cash - $lower_traffic_cash;
                        $unique = $unique . $value;
                        if ($superior_earnings > 0.01) {
                            $this->operation_split($value, (float)$superior_earnings, $month, $unique, 1, $pos); //操作用户上级金额
                        }
                    }
                }
            }
        }
    }

    private $code = array(
        "Y01" => ['time' => 15, 'amount' => 36],
        "Y02" => ['time' => 15, 'amount' => 48],
        "Y03" => ['time' => 15, 'amount' => 60],
    );

    /**
     * 云POS申请代扣（单条）
     * @return array|bool|float|int|mixed|\stdClass|string|\think\response\Json|null
     * @throws \think\Exception
     * @throws \think\exception\PDOException
     */
    public function applyWithholdings($data)
    {
        //1.0整合公用字段
        $datas['action'] = "flow_money_apply";
        $datas['sign_type'] = "MD5";
        $datas['flow_time'] = date('Y-m-d H:i:s', strtotime("+" . $this->code[$data['traffic_code']]['time'] . " day"));
        $datas['flow_card_deposit'] = $this->code[$data['traffic_code']]['amount'];
        //根据机构ID查询机构的密钥
        $paids = $this->getpaid_keys($data['affiliation'], 4);
        $datas['mch_no'] = $data['mch_no'];
        //2.1获取变量
        $datas['time_stamp'] = date("YmdHis");
        $datas['masn'] = $data['pos_sn'];
        //2.2请求三方接口
        $result = array();
        $sign_wait = $this->yunSign($datas, $paids['key']);
        $result = $this->apply_withholding_yun($sign_wait);
        //2.3判断三方返回数据是否执行成功
        if ($result['res_code'] != "YQB000000") {
            return false;
        } else {//成功
            $pos = Db::name('withholding_yunpos')->where('pos_id', $data['pos_id'])->count();
            if ($pos) {//存在，修改数据
                $list = Db::name('withholding_yunpos')->where('pos_id', $data['pos_id'])->update(['card_money' => $data['amount'], 'flow_time' => $data['flow_time'], 'update_time' => date("Y-m-d H:i:s")]);
            } else {//不存在，添加数据
                $list = Db::name('withholding_yunpos')->insert(['adminuser_id' => $data['adminuser_id'], 'pos_id' => $data['pos_id'], 'pos_sn' => $data['pos_sn'], 'card_money' => $data['amount'], 'flow_time' => $data['flow_time'], 'add_time' => date("Y-m-d H:i:s")]);
            }
            return true;
        }
    }

    /**
     * 公排奖励（排号领取奖励）
     * @param $affiliation 机构ID
     * @param $cumulative 机构未加当前交易的金额
     * @param $amount 机构当前交易金额
     * @return bool
     */
    public function male_reward($affiliation)
    {
        //1.根据机构ID查询该机构是否开启了公排
        $institutions = $this->getInstitutions($affiliation);
        $cumulative = $institutions['cumulative'];
        $male = $this->getMaleLine($affiliation);
        $count = array();
        if ($male) {
            if ($male['model_id'] == 1) {//开启了公排模式

                //1.1判断是否设定条件
//                if ($male['reward_conditions'] == 1) {//没有条件
                //2.计算出本次交易是否给与排号返现
                //2.1计算未加交易之前的返现排位数
//                    $male_last = $cumulative / $male['cashback_amount'];
                $male_last = Db::name('male_line_water')->where(['affiliation' => $affiliation])->whereIn('state_id', [2, 3])->count();

                //2.2计算加交易之后的返现排位数
                $male_now = $cumulative / $male['cashback_amount'];
                //2.3计算本次交易是否触发排位返现
                $count_male = $male_now - $male_last;
                if ($count_male >= 1) {//当前交易触发了排位返现
                    //改变该机构排位流水（条件：1：当前机构2：排位中3：改变一个并且按照条件的第一条数据）
                    try {
                        $male_water = Db::name('male_line_water')->where(['affiliation' => $affiliation, 'state_id' => 1])->field('id')->order('id asc')->find();
                        //2.4操作记录公排流水
                        $re = Db::name('male_line_water')->where('id', $male_water['id'])->update(array('state_id' => 2, 'receive_time' => time()));
                    } catch (\Exception $e) {
                        return false;
                    }
                }
//                } else {//有条件
//                    //2.查询是否满足条件
//                    //2.1查询到需要返现的商户ID
//                    $male_water = Db::name('male_line_water')->where(['affiliation' => $affiliation, 'state_id' => 1])->field('id,merchants_id,pos_sn')->order('id asc')->find();
//                    //2.2根据商户Id查询近两个月该商户的交易金额
//                    $years = date('Y', time());
//                    $years_last_month = date('Ym', time());
//                    $years_last_month = $this->years_month[$years_last_month];//当月
//                    $years_last_two_month = date('Ym', strtotime("-1 month"));
//                    $years_last_two_month = $this->years_month[$years_last_two_month];//上月
//
//                    //2.3上月该商户累计交易金额
//                    $last_month_amount = Db::name('pos_years_' . $years)->where(['pos_sn' => $male_water['pos_sn']])->find();
//
//                    $conditions_amount = intval($last_month_amount[$years_last_month]) + intval($last_month_amount[$years_last_two_month]);//近两个月的交易金额总和
//                    if (intval($conditions_amount) > 10000) {//符合条件
//                        //3.1计算未加交易之前的返现排位数
//                        $male_last = $cumulative / $male['cashback_amount'];
//                        var_dump(intval($male_last));
//                        //3.2计算加交易之后的返现排位数
//                        $male_now = ($cumulative + $amount) / $male['cashback_amount'];
//                        var_dump(intval($male_now));
//                        //3.3计算本次交易是否触发排位返现
//                        $count_male = intval($male_now) - intval($male_last);
//                        var_dump($count_male);
//                        die;
//                        if ($count_male >= 1) {//当前交易触发了排位返现
//                            //改变该机构排位流水（条件：1：当前机构2：排位中3：改变一个并且按照条件的第一条数据）
//                            $re = Db::name('male_line_water')->where('id', $male_water['id'])->update(array('state_id' => 2, 'receive_time' => time()));
//                        }
//                    } else {//该商户绑定的
//                        $re = Db::name('male_line_water')->where('id', $male_water['id'])->update(array('state_id' => 4, 'receive_time' => time()));
//                    }
//                }
            }
        }
    }

    /**
     *公排模式（取号）
     */
    public function male_line($pos)
    {
        if ($pos['month_number'] == 0 || $pos['total_number'] == 0) {
            return false;
        }
        $pos_sn = $pos['pos_sn'];
        $merchants_id = $pos['merchants_id'];
        $affiliation = $pos['affiliation'];
        //1.根据机构ID查询该机构是否开启了公排
        $male = $this->getMaleLine($pos['affiliation']);
        $count = array();
        $years = date("Y");
        $month = date("m");
        $months = date("Ym");
        $today = date("Ymd");
        if ($male) {
            if ($male['model_id'] != 2) {//开启了公排模式
                //2.根据SN查询该SN的公排次数
                $field = $this->years_month[$month];
                //3.0查询出月交易量
                $count = Db::name('pos_years_' . $years)->where(['pos_sn' => $pos_sn])->field($field)->find();
                //4.0取出来该用户当月总排位数
                $already_count_receive = Db::name('male_line_water')->where(['pos_sn' => $pos_sn, 'month' => $months])->count();
                //5.计算需要给予的号数
                $difference_value = intval($count[$field] / $male['turnover']) - $already_count_receive;
                if ($difference_value < 1) {
                    return true;
                }
                //7.给用户增加排位数量
                //查询出当前机构的最靠前排位号码
                $qualifying = Db::name('male_line_water')->where(['affiliation' => $affiliation])->count();
                $now_qualifying = $qualifying + 1;
//                //7.1操作POS表减掉用户的当日和当月次数减一
//                $re["1"] = Db::name('pos')->where(['pos_sn' => $pos_sn])->Dec('total_number', 1)->update();
//                $re["2"] = Db::name('pos')->where(['pos_sn' => $pos_sn])->Dec('month_number', 1)->update();
                //7.2操作记录公排流水
                $re["3"] = Db::name('male_line_water')->insert(['affiliation' => $affiliation, 'reward_price' => $male['cashback'], 'merchants_id' => $merchants_id, 'pos_sn' => $pos_sn, 'today' => $today, 'month' => $months, 'add_time' => time(), 'sort' => $now_qualifying]);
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


    /**
     * @param $agentId
     * @param $type
     * @return mixed
     * 获取代扣密钥
     */
    public function get_receive_key($agentId, $type)
    {
        $point = Db::name('receive_key')->where(array('adminuser_id' => $agentId, 'platform_id' => $type))->find();
        if ($point) {//
            $result['agent_id'] = $point['agent_id'];
            $result['decryption_key'] = $point['decryption_key'];
            $result['signature_key'] = $point['signature_key'];
        }
        return $result;
    }


}
