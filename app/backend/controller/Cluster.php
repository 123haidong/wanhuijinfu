<?php

namespace app\backend\controller;

use League\Flysystem\Adapter\NullAdapter;
use Monolog\Handler\IFTTTHandler;
use think\facade\Db;
use app\backend\Business\Cluster as ClusterBusiness;
use app\backend\Business\Wx as WxBusiness;
use app\backend\Business\wechatCallbackapi;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Cluster
{
    /**
     * @param $data
     * 计算用户的收益
     */
    public function uploadflashdata($data)
    {
        $business = new ClusterBusiness();
        $pos = [];
        if (\date('m', \strtotime($data['tran_time'])) != \date('m')) {
            return true;
        }
        $pos = $business->getPos($data);
        $data['fee_type'] = $business->getFeeType($data['fee_type']);
        $data['is_vip'] = 1;
        $data['red_price'] = 0;
        $basics = $business->getBasics($pos);
        $hierarchy =$basics['hierarchy'];
        $cost = $basics['cost'];
        $grade = $basics['grade'];
        $rules = $basics['rules'];
        if ($data['card_type'] != 0) {
            $settlement_ratio = $business->get_settlement_ratio($cost, $data);
            //计算各部分分润
            $fenrun = $business->get_fenrun($data, $grade, $settlement_ratio, $pos);
        } else {
            $fenrun['partner_fenrun'] = 0;
            $fenrun['subsidiary_fenrun'] = 0;
            $fenrun['company_fenrun']['trading'] = 0;
            $fenrun['company_fenrun']['single'] = 0;
            $fenrun['company_profit'] = 0;
            $fenrun['integral'] = 0;
            $fenrun['liabilities'] = 0;
        }
        //  2、添加sh_deal_flow交易表：添加1条数据
        $business->addTransaction($pos, $data, $fenrun);
        if ($data['card_type'] != 0) {
            $business->addCompanytotal($data, $fenrun, $pos);
//            $business->addTeamTotal($data, $fenrun, $pos);
            $business->addPosMonth($data, $fenrun, $pos);
            $business->addMerchantsTotal($pos, $data, $hierarchy, $fenrun);
            //操作用户数据
            $business->operatingMerchant($pos, $data,$fenrun);
            $rules_count = Db::connect('顺风车')->table('sh_reward_rules')->where(['company_id' => $pos['company_id']])->count();
            if ($rules_count > 0) {
                Db::connect('顺风车')->table('sh_reward_rules')->where(['company_id' => $pos['company_id']])->Inc('pending_amount', $data['amount'] / 10000 * $rules['profit_than'])->update();
            }
        }
        $business->operatingPartner($pos, $data,$hierarchy);

        if ($pos['user_id'] != 0){
            if ($pos['cashback_state'] == 1){
                $policy = Db::connect('顺风车')->table('sh_pos_policy')->where(['id' => $pos['policy_id']])->field('type,activate_trading,activate_price,activate_integral,activate_team')->find();
//                if ($pos['state_id'] == 2 && intval((time() - strtotime($pos['act_time'])) / 86400) > 30){
//                    Db::connect('顺风车')->table('sh_pos')->where(['id' => $pos['id']])->update(['cashback_state'=>5]);
//                }
                $count =  Db::connect('顺风车')->table('sh_pos')->where(['user_id' => $pos['user_id']])->count();
                $policy['cash_two_state'] = 1;
                if ($count > 1){
                    $policy['activate_price'] = 0;
                    $policy['activate_team'] = 0;
                    $policy['cash_two_state'] = 2;
                }
//                if ($pos['total_volume']+$data['amount'] >= $policy['activate_trading'] && intval((time() - strtotime($pos['act_time'])) / 86400) <= 30){
                    $business->actCashOne($pos, $policy);
//                }
            }

            if ($pos['cashback_state'] == 2 && $data['category'] == 2){
                $policy = Db::connect('顺风车')->table('sh_pos_policy')->where(['id' => $pos['policy_id']])->field('type,activate_trading,activate_price,activate_integral,activate_team')->find();
//                判定出activate_price值：
//             a、查询sh_pos表：统计出user_id为改SN的user_id的数据总数
//             b、总数为1时：activate_price为取出值
//             c、总数大于1时：activate_price为0

                $count =  Db::connect('顺风车')->table('sh_pos')->where(['user_id' => $pos['user_id']])->count();
                $policy['cash_two_state'] = 1;
                if ($count > 1){
                    $policy['activate_price'] = 0;
                    $policy['activate_team'] = 0;
                    $policy['cash_two_state'] = 2;
                }
                $business->actCashOne($pos, $policy);
            }
        }

    //     六、二次返现：cash_two_state为1、且展业吧的traffic_state_id为2时
    // 01、查询sh_pos_policy表：取出对应policy_id数据的act_two_price
    // 02、修改sh_merchants表：ID为对应merchants_id数据的return_cash和total_earnings分别增加act_two_price值
    // 03、添加sh_merchants_water表：merchants_id为对应merchants_id值、account_type为5、type为3、amount为act_two_price值，note为SN达标返现，其他为对应字段值
    // 04、修改sh_merchants_total表：对应merchants_id、month当前月份的数据的rewards_price增加act_two_price值
        if($pos['cash_two_state'] == 1 && $data['traffic_state_id'] == 2 && $pos['user_id'] != 0 && $pos['user_id'] != $pos['merchants_id']){
            $act_two_price = Db::connect('顺风车')->table('sh_pos_policy')->where('id',$pos['policy_id'])->value('act_two_price');
            Db::connect('顺风车')->table('sh_pos')->where('pos_sn',$pos['pos_sn'])->update(['cash_two_state'=>2]);
            Db::connect('顺风车')->table('sh_merchants')->where('id',$pos['merchants_id'])->update([
                'return_cash' => Db::raw('return_cash+'.$act_two_price),
                'total_earnings' => Db::raw('total_earnings+'.$act_two_price)
            ]);
            Db::connect('顺风车')->table('sh_merchants_water')->insert([
                'merchants_id' => $pos['merchants_id'],
                'account_type' =>5,
                'type' => 3,
                'amount'=>$act_two_price,
                'note' =>$pos['pos_sn']."达标返现",
                'month'=>\date('Ym'),
                'company_id' =>$pos['company_id'],
                'add_time'=>\date('Y-m-d H:i:s')
            ]);
            Db::connect('顺风车')->table('sh_merchants_total')->where(['merchants_id'=>$pos['merchants_id']])->where('month',date('Ym'))->Inc('rewards_price',$act_two_price)->update();
        }
        

    }






}
