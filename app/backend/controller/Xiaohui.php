<?php

namespace app\backend\controller;

use League\Flysystem\Adapter\NullAdapter;
use think\facade\Db;
use app\backend\Business\Xiaohui as XiaohuiBusiness;
use app\backend\Business\Wx as WxBusiness;
use app\backend\Business\wechatCallbackapi;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Xiaohui
{
    /**
     * @param $data
     * 计算用户的收益
     */
    public function uploadflashdata($data)
    {
//        1、转化成系统统一字段：
//      01、交易类别：category
//          a、正常交易：category为1
//          b、服务费代扣交易：category为2
//          c、流量卡代扣交易：category为3
//       02、卡类型：card_type
//          a、贷记卡：card_type为1
//          b、借记卡：card_type为0
//          c、未知：card_type为2
//       03、交易类型：fee_type
//          a、标准：fee_type为1
//          b、双免：fee_type为2
//          c、扫码：fee_type为3
//          d、快捷：fee_type为4
//          e、特惠：fee_type为5
//     2、取数据表字段：
//       01、查询pos表取字段：
//          a、三方推送SN时：以pos_sn为条件查询pos表
//          b、三方不推送SN时：以customer_no商户编号为条件查询pos表
//          c、取出字段：id、company_id、merchants_id、platform_id、pos_sn、state_id、customer_no、merchants_name、traffic_state_id、activity_id、is_activity、activity_pice、completion_reward、act_month、total_volume
//       02、取出结算成本：card_type不为0借记卡时
//          a、查询sh_company_platform表：取出对应company_id、platform_id的数据的settlement_id
//          b、再查询sh_settlement表：取出对应ID的数据的credit_card、sweep、cloud、scan_code、quick
//       03、查询sh_merchants表：card_type不为0借记卡时
//           a、取出对应用户的level、is_vip
//           b、is_vip为2时：查询sh_company_level表取出对应company_id、level_id数据的red_proportion
//        04、计算出红包金额和积分值：card_type不为0借记卡时
//           a、积分值=手续费
//           b、is_vip为1时：红包金额为0
//           c、is_vip为2时：红包金额=（手续费—交易金额X结算成本/100）X 红包比例red_proportion/100，取两位小数，如果金额为整数时减0.12，单位元
//     3、操作数据表：
//       01、判定修改pos表：
//          a、该SN的state_id为1时：修改该SN的state_id为2、act_time为当前时间、act_month为当前月份
//          b、该SN的customer_no为空时：修改该SN的customer_no、merchants_name值
//          c、category为3时：修改该SN的traffic_state_id为2
//          d、费率creditcard_rate为0、card_type为1、fee_type为1时：creditcard_rate改为（手续费除以交易金额的值，保留小数点4位）
//       02、添加sh_deal_flow交易总表：rrn为SN+交易时间
//       03、添加sh_deal_flow_2022_07交易月表：
//             001、is_vip为1时：is_receive为3、red_pice为0、rrn为SN+交易时间
//             002、is_vip为2时：is_receive为1、red_pice为计算出的红包金额、rrn为SN+交易时间
//       04、修改sh_company_total表：对应公司ID、当前月份的trading增加交易金额值、trading_number加1
//       05、修改sh_merchants_total表：对应商户ID、当前月份的trading增加交易金额值、trading_number加1
//       06、修改sh_merchants表：对应商户的total_volume增加交易金额值、integral和total_integral增加积分值
//       07、card_type不为0时：
//          a、修改pos表：该SN的total_volume增加交易金额值
//          b、修改sh_pos_month表：对应SN、当前月份的trading增加交易金额值、trading_number加1


        $business = new XiaohuiBusiness();
        /**
         * 1.0 取数据表字段
         */
        //2.1查询POS表
        $pos = [];
        if (date('m', strtotime($data['tran_time'])) != date('m')) {
            return true;
        }
        $month = date('Y_m', strtotime($data['tran_time']));
//        $business->operating_table($month);

        $pos = Db::connect('xiaohui')->table('sh_pos')->where(array('pos_sn' => $data['pos_sn']))->find();

        if (!$pos) {
            $pos = Db::connect('xiaohui')->table('sh_pos')->where(array('customer_no' => $data['merchantid']))->find();
            if (!$pos) {
                return false;
            } else {
                if (empty($pos['partner_id'])) {
                    return false;
                }
                $data['pos_sn'] = $pos['pos_sn'];
            }
        }

        if ($data['fee_type'] == "B") {
            $data['fee_type'] = 1;
        } elseif ($data['fee_type'] == "YM" || $data['fee_type'] == "YN") {
            $data['fee_type'] = 2;
        } elseif ($data['fee_type'] == "Q") {
            $data['fee_type'] = 3;
        } elseif ($data['fee_type'] == "QK") {
            $data['fee_type'] = 4;
        } elseif ($data['fee_type'] == "T") {
            $data['fee_type'] = 5;
        }
        $data['is_vip'] = 1;
        $data['red_price'] = 0;


        if ($data['card_type'] != 0) {
            $company_platform = Db::connect('xiaohui')->table('sh_company_platform')->where(['company_id' => $pos['company_id'], 'platform_id' => $pos['platform_id']])->field('settlement_id')->find();
            $cost = Db::connect('xiaohui')->table('sh_settlement')->where(['id' => $company_platform['settlement_id']])->field('credit_card,sweep,cloud,scan_code,quick')->find();

            $merchants = Db::connect('xiaohui')->table('sh_merchants')->where(['id' => $pos['merchants_id']])->field('name,level,change,is_vip,integral,expires_time')->find();
            $data['prime_integral'] = $merchants['integral'];
            $settlement_ratio = $this->get_settlement_ratio($cost, $data);
            $data['is_vip'] = $merchants['is_vip'];
            if (date('Ymd', strtotime($merchants['expires_time'])) >= date('Ymd') && $merchants['is_vip'] == 2) {//c、is_vip为2时：红包金额=（手续费—交易金额X结算成本/100）X 红包比例red_proportion/100，取两位小数，如果金额为整数时减0.12，单位元
                $company_level = Db::connect('xiaohui')->table('sh_company_level')->where(['company_id' => $pos['company_id'], 'level_id' => $merchants['level']])->field('red_proportion')->find();
                if (!$company_level) {
                    $company_level['red_proportion'] = 0;
                }
                $data['red_price'] = ($data['service_charge_fee'] - $data['amount'] * $settlement_ratio / 100) * $company_level['red_proportion'] / 100;

                if (!strpos(($data['red_price']), '.') && $data['red_price'] != 0) {
                    $data['red_price'] = $data['red_price'] - 0.12;
                }

                $data['red_price'] = number_format($data['red_price'], 2);
                if ($data['red_price'] < 0) {
                    $data['red_price'] = 0;
                }
            }
//            04、计算出红包金额和积分值：card_type不为0借记卡时
//           a、积分值=手续费
//           b、is_vip为1时：红包金额为0
            $data['integral'] = intval($data['service_charge_fee']);

            if ($this->operation_amount($pos, $data) === false) {
                return false;
            }
        }
        $this->addTransaction($pos, $data);

        $this->recommendedReward($pos, $merchants);


    }

    /**
     * @param $data
     * @param $pos
     * @param $merchants
     * @return void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    static public function recommendedReward($pos, $merchants)
    {

        $basic = self::getBasicData($pos);
        if ($basic['merchants_recommend']) {
            $change = $basic['recommended']['change'];
            $recommended_id = $basic['merchants']['recommended_id'];
//            c、act_reward_state为1时：
//                001、修改sh_merchants_recommend表：对应merchants_id数据的act_reward_state改为2、act_reward改为取出对应值
//                002、修改sh_merchants表：该商户的change值增加act_reward值，取出修改后的值
//                003、添加sh_merchants_water表：account_type为2、type为4、amount为act_reward值、balance为改后值，note为sh_merchants表取出的name激活奖励（例  张三激活奖励
            if ($basic['merchants_recommend']['act_reward_state'] == 1) {
                $update_one['act_reward_state'] = 2;
                $update_one['act_reward'] = $basic['recommend_rule']['act_reward'];
                $inc_value = $basic['recommend_rule']['act_reward'];
                $note = "激活奖励";
                self::updateBasicData($pos, $update_one, $inc_value, $note, $merchants,$recommended_id,$change);
            }
//            d、reward_state_one为1时： 判定
//                d1、total_volume小于trading_one、当前时间与add_time差大于days_one时：修改sh_merchants_recommend表，对应merchants_id数据的reward_state_one改为3


            if ($basic['merchants_recommend']['reward_state_one'] == 1) {
                if ($basic['merchants']['total_volume'] < $basic['recommend_rule']['trading_one'] && (abs(time() - strtotime($basic['merchants']['add_time'])) / (60 * 60 * 24)) > $basic['recommend_rule']['days_one']) {
                    Db::connect('xiaohui')->table("sh_merchants_recommend")->where(['merchants_id' => $pos['merchants_id']])->update(['reward_state_one' => 3]);
                } elseif ($basic['merchants']['total_volume'] >= $basic['recommend_rule']['trading_one'] && (abs(time() - strtotime($basic['merchants']['add_time'])) / (60 * 60 * 24)) <= $basic['recommend_rule']['days_one']) {
//                d2、total_volume大于等于trading_one、当前时间与add_time差小于等于days_one时：
//                     001、修改sh_merchants_recommend表：对应merchants_id数据的reward_state_one改为2、reward_one改为取出对应值
//                     002、修改sh_merchants表：该商户的change值增加reward_one值，取出修改后的值
//                     003、添加sh_merchants_water表：account_type为2、type为4、amount为reward_one值、balance为改后值，note为sh_merchants表取出的name达标奖励（例  张三达标奖励）
                    $update_two['reward_state_one'] = 2;
                    $update_two['reward_one'] = $basic['recommend_rule']['reward_one'];
                    $inc_value = $basic['recommend_rule']['reward_one'];
                    $note = "达标奖励";
                    self::updateBasicData($pos, $update_two, $inc_value, $note, $merchants,$recommended_id,$change);
                }
            }


//            e、reward_state_two为1时： 判定
//                e1、total_volume小于trading_two、当前时间与add_time差大于days_two时：修改sh_merchants_recommend表，对应merchants_id数据的reward_state_two改为3
//                e2、total_volume大于等于trading_two、当前时间与add_time差小于等于days_two时：
//                     001、修改sh_merchants_recommend表：对应merchants_id数据的reward_state_two改为2、reward_two改为取出对应值
//                     002、修改sh_merchants表：该商户的change值增加reward_two值，取出修改后的值
//                     003、添加sh_merchants_water表：account_type为2、type为4、amount为reward_two值、balance为改后值，note为sh_merchants表取出的name达标奖励（例  张三达标奖励）
            if ($basic['merchants_recommend']['reward_state_two'] == 1) {
                if ($basic['merchants']['total_volume'] < $basic['recommend_rule']['trading_two'] && (abs(time() - strtotime($basic['merchants']['add_time'])) / (60 * 60 * 24)) > $basic['recommend_rule']['days_two']) {
                    Db::connect('xiaohui')->table("sh_merchants_recommend")->where(['merchants_id' => $pos['merchants_id']])->update(['reward_state_two' => 3]);
                } elseif ($basic['merchants']['total_volume'] >= $basic['recommend_rule']['trading_two'] && (abs(time() - strtotime($basic['merchants']['add_time'])) / (60 * 60 * 24)) <= $basic['recommend_rule']['days_two']) {
                    $update_three['reward_state_two'] = 2;
                    $update_three['reward_two'] = $basic['recommend_rule']['reward_two'];
                    $inc_value = $basic['recommend_rule']['reward_two'];
                    $note = "达标奖励";
                    self::updateBasicData($pos, $update_three, $inc_value, $note, $merchants,$recommended_id,$change);
                }
            }
        }


    }


    /**
     * @param $pos
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    static private function getBasicData($pos)
    {
        $data = [];
        //        01、查询sh_merchants表：取出id从SN表取出的merchants_id数据的name、recommend_id、total_volume、add_time
        $merchants = Db::connect('xiaohui')->table("sh_merchants")->where(['id' => $pos['merchants_id']])->field('name,change,recommended_id,total_volume,add_time')->find();

//        02、recommend_id不为0时：
//            a、查询sh_recommend_rule表，取出id为1数据的act_reward、days_one、trading_one、reward_one、days_two、trading_two、reward_two
//            b、查询sh_merchants_recommend表：取出对应merchants_id数据的id、merchants_id、recommended_id、act_reward_state、reward_state_one、reward_state_two、reward_two
        if ($merchants['recommended_id'] != 0) {
            $data['recommended'] = Db::connect('xiaohui')->table("sh_merchants")->where(['id' => $merchants['recommended_id']])->field('change')->find();
            $data['recommend_rule'] = Db::connect('xiaohui')->table("sh_recommend_rule")->where(['id' => 1])->field('act_reward,days_one,trading_one,reward_one,days_two,trading_two,reward_two')->find();
            $data['merchants_recommend'] = Db::connect('xiaohui')->table("sh_merchants_recommend")->where(['merchants_id' => $pos['merchants_id']])->field('id,merchants_id,recommended_id,act_reward_state,reward_state_one,reward_state_two,reward_two')->find();
        }
        $data['merchants'] = $merchants;
        return $data;
    }


    /**
     * @param $pos
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    static private function updateBasicData($pos, $update, $inc_value, $note, $merchants,$recommended_id,$change)
    {
//                001、修改sh_merchants_recommend表：对应merchants_id数据的act_reward_state改为2、act_reward改为取出对应值
        Db::connect('xiaohui')->table("sh_merchants_recommend")->where(['merchants_id' => $pos['merchants_id']])->update($update);
//                002、修改sh_merchants表：该商户的change值增加act_reward值，取出修改后的值
        Db::connect('xiaohui')->table("sh_merchants")->where(['id' => $recommended_id])->Inc('change', $inc_value)->update();
//                003、添加sh_merchants_water表：account_type为2、type为4、amount为act_reward值、balance为改后值，note为sh_merchants表取出的name激活奖励（例  张三激活奖励
        Db::connect('xiaohui')->table("sh_merchants_water")->insert(['merchants_id' => $recommended_id, 'add_time' => date('Y-m-d H:i:s'), 'company_id' => $pos['company_id'], 'account_type' => 2, 'type' => 4, 'amount' => $inc_value, 'balance' => $change + $inc_value, 'note' => $merchants['name'] . $note]);
    }


    /**
     * 增加交易数据
     * @param $pos
     * @param $data
     * @return int
     * @throws \think\Exception
     */
    static public function addTransaction($pos, $data)
    {
        $months = date("Y_m", time());
        $month_date = date("Ymd", time());
        $data['rrn'] = $pos['pos_sn'] . strtotime($data['tran_time']);
        //$re['t5'] = Db::connect('xiaohui')->table('sh_deal_flow')->insert(['pos_sn' => $pos['pos_sn'], 'rrn' => $data['rrn'], 'amount' => $data['amount'], 'tran_time' => $data['tran_time'], 'add_time' => date('Y-m-d H:i:s')]);
        //任意一个表写入失败都会抛出异常：
        $is_receive = 1;
        if ($data['red_price'] == 0) {
            $is_receive = 3;
        }
        $res = Db::connect('xiaohui')->table('sh_deal_flow')->insert(['company_id' => $pos['company_id'], 'pos_sn' => $pos['pos_sn'], 'rrn' => $data['rrn'], 'amount' => $data['amount'], 'merchants_id' => $pos['merchants_id'], 'category' => $data['category'], 'card_type' => $data['card_type'], 'fee_type' => $data['fee_type'], 'customer_no' => $data['merchantid'], 'merchant_name' => $data['merchant_name'], 'service_charge_fee' => $data['service_charge_fee'],
            'single_poundage' => 0, 'is_receive' => $is_receive, 'red_price' => $data['red_price'], 'trading_day' => $month_date, 'platform_id' => $pos['platform_id'], 'tran_time' => $data['tran_time'], 'add_time' => date('Y-m-d H:i:s')]);
//        $insert =  ['investment_id' => $pos['investment'], 'affiliation' => $pos['affiliation'], 'amount' => $data['amount'], 'platform' => $pos['receive_type'], 'goods_id' => $pos['goods_id'],'partner_id' => $pos['partner_id'], 'pos_sn' => $pos['pos_sn'], 'category' => $data['category'], 'type' => 1, 'card_type' => $data['card_type'], 'fee_type' => $data['fee_type'],'order_id' => $data['order_id'], 'merchantid' => $data['merchantid'], 'merchant_name' => $data['merchant_name'], 'service_charge_fee' => $data['service_charge_fee'],'sys_resp_code' => $data['sys_resp_code'], 'rrn' => $data['order_id'], 'traceno' => $data['traceno'], 'trading_day' => date("Ymd"), 'tran_time' => $data['tran_time'], 'add_time' => time()];
//        $res = Db::name('deal_flow_' . $month)->insert($insert);
        return $res;
    }

    /**
     * @param $id_fenrun
     * @param $their_earnings
     * @param $pos
     * @param $data
     * @return false|void
     * @throws \think\exception\PDOException
     */
    public function operation_amount($pos, $data)
    {
        $month = date("Ym", time());
        $months = date("Y_m", time());
        $data['rrn'] = $pos['pos_sn'] . strtotime($data['tran_time']);
//        01、判定修改pos表：
//          a、该SN的state_id为1时：修改该SN的state_id为2、act_time为当前时间、act_month为当前月份
//          b、该SN的customer_no为空时：修改该SN的customer_no、merchants_name值
//          c、category为3时：修改该SN的traffic_state_id为2
//          d、费率creditcard_rate为0、card_type为1、fee_type为1时：creditcard_rate改为（手续费除以交易金额的值，保留小数点4位）
//       02、添加sh_deal_flow交易总表：rrn为SN+交易时间
//       03、添加sh_deal_flow_2022_07交易月表：
//             001、is_vip为1时：is_receive为3、red_price为0、rrn为SN+交易时间
//             002、is_vip为2时：is_receive为1、red_price为计算出的红包金额、rrn为SN+交易时间
//       04、修改sh_company_total表：对应公司ID、当前月份的trading增加交易金额值、trading_number加1
//       05、修改sh_merchants_total表：对应商户ID、当前月份的trading增加交易金额值、trading_number加1
//       06、修改sh_merchants表：对应商户的total_volume增加交易金额值、integral和total_integral增加积分值
//       07、card_type不为0时：
//          a、修改pos表：该SN的total_volume增加交易金额值
//          b、修改sh_pos_month表：对应SN、当前月份的trading增加交易金额值、trading_number加1
        //启动事务
        $company_total = Db::connect('xiaohui')->table("sh_company_total")->where(['company_id' => $pos['company_id'], 'month' => $month])->count();
        $merchants_total = Db::connect('xiaohui')->table("sh_merchants_total")->where(['merchants_id' => $pos['merchants_id'], 'month' => $month])->count();
        $pos_month = Db::connect('xiaohui')->table("sh_pos_month")->where(['pos_sn' => $pos['pos_sn'], 'month' => $month])->count();
        Db::startTrans();
        try {
            if ($pos['state_id'] == 1) {
                $re['t1'] = Db::connect('xiaohui')->table("sh_pos")->where(['id' => $pos['id']])->update(['state_id' => 2, 'act_time' => date("Y-m-d H:i:s"), 'act_month' => $month]);
            }

            if (empty($pos['customer_no']) || $pos['customer_no'] == "" || $pos['customer_no'] == " ") {
                $re['t2'] = Db::connect('xiaohui')->table("sh_pos")->where(['id' => $pos['id']])->update(['customer_no' => $data['merchantid'], 'merchants_name' => $data['merchant_name']]);
            }
            if ($data['category'] == 3) {
                $re['t3'] = Db::connect('xiaohui')->table("sh_pos")->where(['id' => $pos['id']])->update(['traffic_state_id' => 2]);
            }

            if ($pos['creditcard_rate'] == 0 && $data['card_type'] == 1 && $data['fee_type'] == 1) {
                $rate = number_format($data['service_charge_fee'] / $data['amount'], 4);
                $re['t4'] = Db::connect('xiaohui')->table("sh_pos")->where(['id' => $pos['id']])->update(['creditcard_rate' => $rate]);
            }
            $activation_number = 0;
            if ($pos['state_id'] == 1) {
                $activation_number = 1;
            }
            $re['t1'] = Db::connect('xiaohui')->table("sh_pos")->where(['id' => $pos['id']])->Inc('total_volume', $data['amount'])->update();
            //最后交易时间改为当前时间
            Db::connect('xiaohui')->table("sh_pos")->where(['id' => $pos['id']])->update(['last_trading_time' => date('Y-m-d H:i:s')]);


            if ($company_total == 0) {
                $re['t5'] = Db::connect('xiaohui')->table("sh_company_total")->insert(['company_id' => $pos['company_id'], 'trading' => $data['amount'], 'trading_number' => 1, 'merchants_number' => 0, 'activation_number' => $activation_number, 'month' => date('Ym')]);
            } else {
                $re['t5'] = Db::connect('xiaohui')->table("sh_company_total")->where(['company_id' => $pos['company_id'], 'month' => date('Ym')])->Inc('trading', $data['amount'])->Inc('trading_number')->update();
            }

            $re['t6'] = Db::connect('xiaohui')->table("sh_merchants")->where(['id' => $pos['merchants_id']])->Inc('total_volume', $data['amount'])->Inc('integral', $data['integral'])->Inc('total_integral', $data['integral'])->update();
            if ($merchants_total == 0) {
                $re['t7'] = Db::connect('xiaohui')->table("sh_merchants_total")->insert(['company_id' => $pos['company_id'], 'merchants_id' => $pos['merchants_id'], 'trading' => $data['amount'], 'trading_number' => 1, 'month' => date('Ym')]);
            } else {
                $re['t7'] = Db::connect('xiaohui')->table("sh_merchants_total")->where(['merchants_id' => $pos['merchants_id'], 'month' => date('Ym')])->Inc('trading', $data['amount'])->Inc('trading_number')->update();
            }
            if ($pos_month == 0) {
                $re['t8'] = Db::connect('xiaohui')->table("sh_pos_month")->insert(['company_id' => $pos['company_id'], 'clerk_id' => $pos['clerk_id'], 'merchants_id' => $pos['merchants_id'], 'platform_id' => $pos['platform_id'], 'trading' => $data['amount'], 'trading_number' => 1, 'pos_sn' => $pos['pos_sn'], 'month' => $month]);
            } else {
                $re['t8'] = Db::connect('xiaohui')->table("sh_pos_month")->where(['pos_sn' => $pos['pos_sn'], 'month' => $month])->Inc('trading', $data['amount'])->Inc('trading_number')->update();
            }
            $re['t9'] = Db::connect('xiaohui')->table("sh_merchants_water")->insert(['merchants_id' => $pos['merchants_id'], 'add_time' => date('Y-m-d H:i:s'), 'company_id' => $pos['company_id'], 'account_type' => 1, 'type' => 4, 'amount' => $data['integral'], 'balance' => $data['prime_integral'] + $data['integral'], 'note' => '交易' . $data['amount'] . '元']);
            if (in_array(0, $re)) {
                Db::rollback();
                return false;
            } else {
                //提交事务
                $this->sendWxMessage($pos['merchants_id'], $data['amount'], date("Y-m-d H:i:s", strtotime($data['tran_time'])), $data['fee_type']);
                Db::commit();
            }
        } catch (\Exception $e) {
            // 回滚事务
            Db::rollback();
            return false;
        }

    }

//
//    /**
//     *  通过openid 获取 UnionID
//     * @return mixed
//     */
//    public function getUnionIDByOpenid()
//    {
//        $business = new WxBusiness();
//        $data = [];
//        $result = $business->getUnionIDByOpenid();
//        return $result;
//    }
    private $tran_type = ['1' => "标准", '2' => "双免", '3' => "扫码", '4' => "快捷", '5' => "特惠"];

    /**
     *  推送消息给用户绑定的额微信
     * @return mixed
     */
    public function sendWxMessage($id, $amount, $tran_time, $type)
    {
        $user = Db::connect('xiaohui')
            ->table("sh_merchants")->alias('m')
            ->join("sh_unionid u", "u.unionid=m.unionid", "left")
            ->where(['m.id' => $id])
            ->field('u.openid')
            ->find();
        if ($user && isset($user['openid']) && !empty($user['openid'])) {
            //根据用户ID查询用户的openid
            $data['openid'] = $user['openid'];
            $data['amount'] = $amount;
            $data['tran_time'] = $tran_time;
            $data['type'] = $this->tran_type[$type];
            $business = new WxBusiness();
            $result = $business->send($data);
            return $result;
        } else {
            return true;
        }

    }


    /**
     *  推送消息给用户绑定的额微信
     * @return mixed
     */
    public function getPublicOpenid()
    {
        $business = new wechatCallbackapi();
        $data = [];
        $result = $business->responseMsg();//获取到的微信公众号的Openid
        //根据公众号openid查询数据表中是否存在UnionId
        $count = Db::connect('xiaohui')->table("sh_unionid")->where(['openid' => $result])->count();
        //1.0存在
        if ($count) {
//            $this->sendWxMessage();
        } else {        //1.1不存在，根据openid查询公众号的UnionId
            $business = new WxBusiness();
            $unionid = $business->getUnionIDByOpenid($result);
            Db::connect('xiaohui')->table("sh_unionid")->insert(['unionid' => $unionid['unionid'], 'openid' => $result, 'add_time' => date('Y-m-d H:i:s')]);
        }
//        return $result;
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


}
