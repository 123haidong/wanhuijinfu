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
        if (date('m', strtotime($data['tran_time'])) != date('m')) {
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
                if ($count > 1){
                    $policy['activate_price'] = 0;
                    $policy['activate_team'] = 0;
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
                if ($count > 1){
                    $policy['activate_price'] = 0;
                    $policy['activate_team'] = 0;
                }
                $business->actCashOne($pos, $policy);
            }
        }
    }






}
