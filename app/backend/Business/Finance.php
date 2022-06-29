<?php

namespace app\backend\business;
use think\facade\Db;
use app\backend\Model\Finance as FinanceModel;

class Finance
{
    public function getDemoDataByCategoryId($partner, $pos,$data){
        $time_difference = intval((time() - $partner['add_time']) / 86400);
        //根据SN的归属查询合伙人所属机构
        $institutionsId = $this->getInstitutionsId($pos['partner_id']);
        //根据机构ID查询出机构设置的优化金额
        $adminuser = Db::name("adminuser")->where('id', $institutionsId)->field('name,optimize_amount,optimize_card_start_time,optimize_card_end_time')->find();
        //获取一级代理的优化状态
        $admin = $this->get_switch($pos['partner_id']);
        //如果优化得次数大于0、这笔交易是信用卡、交易金额大于等于优化金额、优化数据开启状态,用户的注册时间大于一个月
        $optimizing = 2;
        if (intval($pos['optimize_number']) > 0 && $data['cardType'] == 1 && intval($data['amount']) >= intval($id['optimize_amount']) && intval($admin['switch_card']) == 1 && $time_difference > 30) {
            $data['cardType'] = 0;//信用卡转成借记卡
            $optimizing = 1;
            Db::name('pos')->where(['pos_sn' => $data['termSn']])->setDec('optimize_number', 1);//优化次数减一
            //记录到流水中
            $transaction_type = 1;//普通交易
            if ($data['feeType'] == "YM" || $data['feeType'] == "YN") {//云闪付
                $transaction_type = 2;
            }
            $res = Db::name('optimize')->insert(['partner_id' => $id['partner_id'], 'partner_name' => $partner['name'], 'partner_telephone' => $partnere['telephone'], 'amount' => $data['amount'], 'settlement' => $data['settleAmount'], 'pos_sn' => $data['termSn'], 'add_time' => time(), 'institutions' => $adminuser['name'], 'type' => $transaction_type, 'card_type' => 1, 'affiliation' => $institutionsId, 'optimize_type' => 1, 'trading_month' => date("Ymd", time())]);
        }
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
