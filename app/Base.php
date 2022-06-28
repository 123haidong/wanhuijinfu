<?php
declare (strict_types = 1);
namespace app;

use think\App;
use think\exception\ValidateException;
use think\Validate;

abstract class Base
{
    private $tmp_key;
    private $tmp_md5;
    protected $arr = array(
        '1' => '一月',
        '01' => '一月',
        '2' => '二月',
        '02' => '二月',
        '3' => '三月',
        '03' => '三月',
        '4' => '四月',
        '04' => '四月',
        '5' => '五月',
        '05' => '五月',
        '6' => '六月',
        '06' => '六月',
        '7' => '七月',
        '07' => '七月',
        '8' => '八月',
        '08' => '八月',
        '9' => '九月',
        '09' => '九月',
        '10' => '十月',
        '11' => '十一月',
        '12' => '十二月',
    );

    protected $arr_month = ['1' => "01", '2' => '02', '3' => '03', '4' => '04', '5' => '05', '6' => '06', '7' => '07', '8' => '08', '9' => '09', '10' => '10', '11' => '11', '12' => '12'];


    /**
     * 根据用户ID获取机构ID
     */
    public function getInstitutionsId($id, $identity = 1)
    {
        $table = $identity == 1 ? "partner" : "merchants";
        $institutions_id = Db::name($table)
            ->where(['id' => $id])
            ->field('affiliation')
            ->find();
        if ($institutions_id['affiliation']) {
            $result = $institutions_id['affiliation'];
        } else {
            $result = 0;
        }
        return $result;
    }

    /**
     * 获取机构旗下代理商ID
     *
     * @param [type] $institutions_id
     * @return void
     */
    public function getPartnerIdsByInstitutions($institutions_id)
    {
        $res = Db::name("partner")
            ->field("id")
            ->where(['affiliation' => $institutions_id])
            ->where(['type' => ['<>', 1]])
            ->where(['type' => ['<>', 2]])
            ->select();
        $ids = [];
        foreach ($res as $item) {
            $ids[] = $item['id'];
        }
        return $ids;

    }

    /**
     * 获取招商中心旗下代理商ID
     *
     * @param [type] $investment_id
     * @return void
     */
    public function getPartnerIdsByInvestment($investment_id)
    {
        $where = ['investment_id' => $investment_id,];
        $res = Db::name("partner")
            ->field("id")
            ->where($where)
            ->where(['type' => ['<>', 1]])
            ->select();

        $ids = [];
        foreach ($res as $item) {
            $ids[] = $item['id'];
        }
        return $ids;
    }

    /**
     * 通过招商中心ID获取所有机构ID
     *
     * @param [type] $investment_id
     * @return array
     */
    public function getInstitutionsIdByInvestment($investment_id)
    {
        $res = Db::name("partner")
            ->field("affiliation as institution_is")
            ->where('investment_id', $investment_id)
            ->group("institution_is")
            ->select();
        $data = [];
        foreach ($res as $item) {
            $data[] = $item['institution_is'];
        }
        return $data;
    }

    /**
     * 添加记录
     * @param $str
     * @param $id
     * @param $val
     * @param $type
     * @param $number
     * @param $name
     * @param $goods_name
     */
    protected function add_distribute_log($str, $id, $val, $type, $number, $name, $goods_name)
    {
        $data["operation"] = $str;
        $data["add_time"] = time();
        $data["partner_id"] = $id;
        $data["arrid"] = $val;
        $data["type"] = $type;
        $data["number"] = $number;
        $data["name"] = $name;
        $data["goods_name"] = $goods_name;
        Db::name("partner_log")->insertGetId($data);
    }


    /**
     * 根据用户ID获取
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
     * 获取指定长度的编号
     * @param $length
     * @return string
     */
    public function randomkeys($length)
    {
        $pattern = '1234567890abcdefghijklmnopqrstuvwxyz 
    ABCDEFGHIJKLOMNOPQRSTUVWXYZ';
        $key = "";
        for ($i = 0; $i < $length; $i++) {
            $key .= $pattern{mt_rand(0, 35)}; //生成php随机数
        }
        return $key;
    }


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

    public function _initialize()
    {
        $this->tmp_key = Db::name("system")->where('id', 1)->field('code')->cache(true)->find();
        $this->tmp_md5 = Db::name("system")->where('id', 2)->field('code')->cache(true)->find();
    }


    protected function get_safety($data)
    {
        $safecode = $this->passport_encrypt($data["type"] . "check" . "_" . $this->tmp_md5['code'] . "_" . date("Y-m-d", time()) . "_" . $data["id"], $this->tmp_key['code']);
        return $safecode;
    }

    protected function array_remove($data, $key)
    {
        if (!array_key_exists($key, $data)) {
            return $data;
        }
        $keys = array_keys($data);
        $index = array_search($key, $keys);
        if ($index !== FALSE) {
            array_splice($data, $index, 1);
        }
        return $data;
    }

    protected function unicode_decode($name)
    {
        $json = '{"str":"' . $name . '"}';
        $arr = json_decode($json, true);
        if (empty($arr)) return '';
        return $arr['str'];
    }

    protected function act($data, $table)
    {
        $path = 'public/uploads/' . $table . '/';
        //$data = $this->array_remove($data,"act");
        foreach ($data as $k => $v) {
            $data[$k] = $this->base64_upload($v, $path);
        }
        return $data;
    }

    protected $return = array("code" => "000001", "message" => "数据连接失败", "data" => array());

    private function object_array($array)
    {
        if (is_object($array)) {
            $array = (array)$array;
        }
        if (is_array($array)) {
            $i = 0;
            if ($i == 0) {
                foreach ($array as $key => $value) {
                    $array[$key] = $this->object_array($value);
                    $i++;
                }
            }
        }
        return $array;
    }

    protected function chkdat($data, $str)
    {
        $return = $this->return;
        $validate = Loader::validate($str);
        $i = 0;
        $chk = true;
        $ary = array();
        foreach ((array)$validate as $key => $value) {
            if ($i == 0)
                $ary = $value;
            $i++;
        }
        if (count($data) > count($ary)) {
            return [
                "code" => "000002",
                "message" => "传递参数不正确"
            ];
        }

        foreach ($data as $k => $v) {
            if (!array_key_exists($k, $ary)) {
                $chk = false;
            }
        }

        if (!$chk) {
            return [
                "code" => "000013",
                "message" => "输入值的key不正确"
            ];
        }
        if (!$this->checkpass($data)) {
            $return["code"] = "000004";
            $return["message"] = "操作密码验证失败";
            return $return;
        }

        $err = $this->validate($data, $str);
        if (true !== $err) {
            return [
                "code" => "000003",
                "message" => $err
            ];
        }

        $data = $this->array_remove($data, "code");
        $user = $this->checkuser($data);

        if (array_key_exists("password", $data) && array_key_exists("telephone", $data)) {
            return [
                "code" => "000000",
                "message" => "数据连接成功",
                "data" => $data
            ];
        }

        if (Session::has('cj_PARTNER') && $user) {
            $datas = Session::get('cj_PARTNER');
            return [
                "code" => "000000",
                "message" => "数据连接成功",
                "data" => array_merge($data, $datas)
            ];
        }

        return [
            "code" => "000001",
            "message" => "重新登录",
            "data" => $data
        ];
    }

    protected function checkdata($str)
    {
        $return = $this->chkdat(input('post.'), $str);
        return $return;
    }


    public function getpaid_key_quick()
    {
        $agentId = Session::get('cj_PARTNER.affiliation');
        $point = Db::name('paids')->where(array('adminuser_id' => $agentId, 'type' => 2))->field('merchants,key')->find();
        if ($point) {//该机构有自己的代付，对接公司自己的代付
            $result['merchants'] = $point['merchants'];
            $result['key'] = $point['key'];
        } else {
            return false;
        }
        return $result;
    }

    /**
     * 扣款操作
     * @param $partner_id 用户ID
     * @param $reduce_personal 操作金额
     * @param $field 操作字段
     * @param $month 月份
     * @return bool
     */
    public function cutting($id, $money, $field, $month, $type, $is_show)
    {
        //根据用户的id查询出所属机构的id
        $institutions_id = $this->getInstitutionsId($id);
        //启动事务
        Db::startTrans();
        try {
            //三个操作 1.更新用户金额，2.插入账单，3.操作机构收益表
            //1.操作用户
            $re['t1'] = Db::name('partner')->where(['id' => $id])->setDec('money', $money);
            if ($money > 0) {
                $re['t2'] = Db::name('partner')->where(['id' => $id])->setDec($field, $money);
            }

            $re['t3'] = Db::name("partner")->where("id", $id)->setDec('accumulated_earnings', $money);

            //2.插入总账单
            $re['t4'] = Db::name('bill')->insert(['partner_id' => $id, 'type' => $type, 'price' => $money, 'add_time' => time()]);
            //
            //2.插入月账单
            $re['t8'] = Db::name('bill_' . $month)->insert(['partner_id' => $id, 'type' => $type, 'price' => $money, 'add_time' => time()]);
            //3.操作机构金额
            if ($field == "actmoney") {
                if ($money > 0) {
                    $re['t6'] = Db::name("adminuser")->where("id", $institutions_id)->setDec('actmoney', $money);
                }
            } else {
                if ($money > 0) {
                    $re['t6'] = Db::name("adminuser")->where("id", $institutions_id)->setDec('fenrun', $money);
                }
            }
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
        }
    }

    /**
     * 加款操作
     * @param $partner_id 用户ID
     * @param $reduce_personal 操作金额
     * @param $field 操作字段
     * @param $month 月份
     * @return bool
     */
    public function increase($id, $money, $field, $month, $type, $is_show)
    {
        //根据用户的id查询出所属机构的id
        $institutions_id = $this->getInstitutionsId($id);
        $money = intval($money);
        //启动事务
        Db::startTrans();
        try {
            //三个操作 1.更新用户金额，2.插入账单，3.操作机构收益表
            //1.操作用户
            $re['t1'] = Db::name('partner')->where(['id' => $id])->setInc('money', $money);
            if ($money > 0) {
                $re['t2'] = Db::name('partner')->where(['id' => $id])->setInc($field, $money);
            }

            $re['t3'] = Db::name("partner")->where("id", $id)->setInc('accumulated_earnings', $money);

            //2.插入总账单
            $re['t4'] = Db::name('bill')->insert(['partner_id' => $id, 'type' => $type, 'price' => $money, 'add_time' => time()]);
            //2.插入月账单
            $re['t8'] = Db::name('bill_' . $month)->insert(['partner_id' => $id, 'type' => $type, 'price' => $money, 'add_time' => time()]);
            //3.操作机构金额
            if ($field == "actmoney") {
                if ($money > 0) {
                    $re['t6'] = Db::name("adminuser")->where("id", $institutions_id)->setInc('actmoney', $money);
                }
            } else {
                if ($money > 0) {
                    $re['t6'] = Db::name("adminuser")->where("id", $institutions_id)->setInc('fenrun', $money);
                }
            }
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
        }
    }


    protected function checkPermissions($data, $button_id)
    {
        $return["code"] = "000000";
        //机构ID
        $institutions_id = $data['affiliation'];
        //1.查询该按钮是否存在
        $button = Db::name("authority")->where(array('id' => $button_id))->count();
        if ($button > 0) {
            //2.按钮存在，验证当前机构ID是否存在权限
            $button_institutions = Db::name("institutions_button")->where(array('institutions_id' => $institutions_id, 'button_id' => $button_id))->field('state_id')->find();
            if (!$button_institutions || $button_institutions['state_id'] == 0) {
                $return["code"] = "100000";
                $return["message"] = "抱歉,功能开发中~~~";
            }
        }
        return $return;
    }


    protected function rep_blank($str)
    {
        return preg_replace("/(\s|\&nbsp\;|��|\xc2\xa0)/", "", $str);
    }

    protected function add_logs($str, $type = 0)
    {
        $data["operation"] = $str;
        $data["type_id"] = $type;
        $data["add_time"] = time();
        $data["username"] = Session::get('user.truename');
        Db::name("log")->insertGetId($data);
    }

    protected function tojson($data)
    {
        $data = $this->array_remove($data, "data");
        return json($data);
    }

    private function checksafety($data)
    {
        $return = false;
        if (array_key_exists("safetycode", $data)) {
            $safe = $this->passport_decrypt($data['safetycode'], $this->tmp_key["code"]);
            $safeary = explode('_', $safe);
            if ((substr($safeary[0], 0, -5) === Request::instance()->path()) && ($safeary[1] === $this->tmp_md5["code"]) && ($safeary[2] === date("Y-m-d", time()))) {
                $return = true;
            } else {
                $return = false;
            }
        } else {
            $return = true;
        }
        return $return;
    }

    protected function add_log($str, $id)
    {
        $data["operation"] = $str;
        $data["add_time"] = time();
        $data["partner_id"] = $id;
        Db::name("partner_log")->insertGetId($data);
    }

//    protected function add_distribute_log($str, $id, $val, $type, $number, $name)
//    {
//        $data["operation"] = $str;
//        $data["add_time"] = time();
//        $data["partner_id"] = $id;
//        $data["arrid"] = $val;
//        $data["type"] = $type;
//        $data["number"] = $number;
//        $data["name"] = $name;
//        Db::name("partner_log")->insertGetId($data);
//    }


    protected function checkcode($data)
    {
        $return = false;
        if (array_key_exists("code", $data)) {
            session_start();
            if (isset($_SESSION['codes']) && (intval($data["code"]) == intval($_SESSION['codes']))) {
                $_SESSION['codes'] = "";
                $return = true;
            }
        } else {
            $return = true;
        }
        return $return;
    }


    protected function checkpass($data)
    {
        $return = false;
        if (array_key_exists("bankpass", $data)) {
            $user = Db::name("partner")->where('id', $data["id"])->field('bankpass')->find();
            if ($user['bankpass'] == $this->passwordEncrypt($data['bankpass'])) {
                $return = true;
            }
        } else {
            $return = true;
        }
        return $return;
    }

    protected function checkuser($data)
    {
        $user = array();
        if (array_key_exists("id", $data)) {
            $user = Db::name("partner")->where('id', $data["id"])->field('telephone')->find();
        } elseif (array_key_exists("telephone", $data)) {
            $user = Db::name("partner")->where('telephone', $data["telephone"])->field('id')->find();
        }
        return $user;
    }

    /**
     * 根据用户的partner_id 查询出哪家机构
     * @param $pid
     * @return bool|float
     */
    public function getpaid_key()
    {
        $agentId = Session::get('cj_PARTNER.affiliation');
        $point = Db::name('paid')->where(array('adminuser_id' => $agentId, 'platform_id' => 1))->field('merchants,key')->find();
        if ($point) {//该机构有自己的代付，对接公司自己的代付
            $result['merchants'] = $point['merchants'];
            $result['key'] = $point['key'];
        } else {
            return false;
        }
        return $result;
    }


    /**
     * @param $agentIds
     * @param $type
     * @return array|false
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function getpaid($agentIds, $type)
    {
        $point = Db::name('paid')->where(array('adminuser_id' => $agentIds, 'platform_id' => $type))->field('merchants,key')->find();
        if ($point) {//该机构有自己的代付，对接公司自己的代付
            $result['merchants'] = $point['merchants'];
            $result['key'] = $point['key'];
        } else {
            return false;
        }
        return $result;
    }

    /**
     * 获取处理数据方法
     * @param $data
     * @return string
     */
    protected function nsubpaySign($data)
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
            if ($k == "idcardnumber") unset($data[$k]);
        }
        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . $key . '=' . urlencode($value) . '&';
        }
        $newstr = rtrim($sign_wait, "&");
        return $newstr;
    }

    /**
     * 获取电银签名
     * @param $data
     * @return string
     */
    protected function getElectricSilversign($data)
    {
        $keys = "d6ab2b50daed4633";
        $data_key = md5(strtoupper(md5($keys)) . $data);
        return strtoupper($data_key);
    }


    /**
     * 获取电银签名
     * @param $data
     * @return string
     */
    protected function getNsubpaySign($data)
    {
        $keys = "F502DDEEE0484A6DA5CD6A61AFD4CA4A";
        $data_key = md5(strtoupper(md5($keys)) . $data);
        return strtoupper($data_key);
    }

    /**
     * 获取电银签名
     * @param $data
     * @return string
     */
    protected function getNsubpaySignByKey($data, $key)
    {
        $data_key = md5(strtoupper(md5($key)) . $data);
        return strtoupper($data_key);
    }

    public function getpaid_key_silver()
    {
        $agentId = Session::get('cj_PARTNER.affiliation');
        $point = Db::name('paid')->where(array('adminuser_id' => $agentId, 'platform_id' => 3))->field('merchants,key')->find();
        if ($point) {//该机构有自己的代付，对接公司自己的代付
            $result['merchants'] = $point['merchants'];
            $result['key'] = $point['key'];
        } else {
            return false;
        }
        return $result;
    }

    /**
     * @param $pid
     * @param $money
     * @param $type
     * @param $platform_id
     * @param $affiliation
     * @return bool|float
     */
    public function getpaid_balance($pid, $money, $type, $platform_id, $affiliation)
    {
        $where['adminuser_id'] = $affiliation;
        $where['platform_id'] = $platform_id;
        $where['paid_balance'] = ['>', $money];

        $affiliation_money = db('paid')->where($where)->field('paid_balance')->find();
        $map['affiliation'] = $affiliation;
        $map['state_id'] = 1;
        $map['pay_statu'] = 1;
        $cash_money = db('cash')->where($map)->sum('price');
        if ($affiliation_money['paid_balance'] > $cash_money) {
            return $money;
        } else {
            return false;
        }

    }


    private $private_keys = "MIICdQIBADANBgkqhkiG9w0BAQEFAASCAl8wggJbAgEAAoGBAJvzrW657LXbnZZ1Lwo94EH6+bkAgEQpyWx8HNUtjVxleKIRsicKaypPp9I74DrCNbImLEYLNkgKZTGF0HO6jcO7ZhNu6j59GVXoNbWZuC4FXz+Xb4sm+G3SOXzsnw3iyQVTO8B5gqlYNfp0LpwvOObmfIjU6sJCrSWxY8QwMI0DAgMBAAECgYAjE0dqo/6NWHu1H14ZG5mYvW31Ihu3OP7Im5GQkNI+ecQMD5bWGQ3JUmkYa8ce8BdLnjJO/q6SvWPNI5+ip87CYPH1SMXKUiSLzaCrw4xMySW9PSnudTzJwhrmlmyjYTAg70tHf2YQC4YkNvtkR+PJ2yf6JEKGFVgP5p2KyeKXgQJBANjGryxyu95QC3jIaggcYmGD36sVO/ns8Uyu8PkAHYOscuXRcV0L8LghIzPolcehj9bTbDLjiuNgeuyjNs2YBvMCQQC4K4uIXt0kVDLYzlJfhN1CsV90vQitcKdD8wTO0JRKfMCQ6UDSumU7lq+z4TxTlRYxmZjpgIqH+N0WohmEiwWxAkBEfuMzBD3gjSJS0+DNF0ruzSCLinYdDoVgWZbC1wp8ZK0ZeQh9AhzZ0X6yFDffkGlG1B9IJSXpmr68rwXOCM+JAkBkrKEUxc6bGk/FRluvDWEqIO2uUdtZfBhjQ4ggSdKWOUXGsUsXJn9KKKAZc4lXo0rDiFQXaIXRuE+bHLdYReqxAkAj0Kol0LkJgdl2PoBAeyQHTpt9nxaeNX56W7CN/srBA1O2wr+aoQiJaKsu9I0EeW3zaMJlLi3VyjU4wnF+yAsB";

    /**
     * RSA 私钥解密
     * @param $str
     * @param $pub_key
     * @return false|mixed
     */
    public function encryptedByPrivateKey($data_content, $withBase64 = true)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" . wordwrap($this->private_keys, 64, "\n", true) . "\n-----END RSA PRIVATE KEY-----";
//        var_dump($privateKey);
//        die;
//        $data_content = "LUfMmjgR+B7t4TtZrfjqcGkAdAtbQQGaO+IgK2dsJ70nbFQRQWp7F6ChbIwsoz9xx1utKkZ/pxWYnkBAqNKc4tvtgfLqcUU/EyKDdua/M+DDe3rcQQkYY9KMW3Bhzw4+I0HZ1enBonaDHbsT+p6GflIc0QrIzHAIz33Hyx58bvVGViqbz0MCSHITDVJjUEytMSwCbYTrXzst4egObpkGOjxsTeievoRGg9Nl6Cc6gM6lJpgqu/La9q886O+wyZDS/AoKvNoz9uQGZGE8hQOloQV0IGiMUvdQdnQMVanlLuD9feXxGm/rtVA9LUxfqBdpG4vAQcmGsq0rCP5hyfFAWm4aZgZiKzzrH2/hc/wk2w4yLHtUBKV+7/5fOPh72NOb8FvTBEqDJC2S5aTKZ/c6h0hmGOuuTTy9kgpvnxf6MD0iJwoZ2Tz72Fk70opuGszPh4nmcfOteiL5BYjntvi7Tmz1k6XGrfUNIOc9VPJ53Mq2F5KJCfpoAhS4Aes/F96HRq6fzOIig83lnflkbOs1cjzepuUkllPr6JRjpIzVsbGeVGH7RY9tOk6Qs7Ax5iqra/azK0+s3J3LPnxQL9qv3iK4u381GL2sk6oTSuoeOaGOUdMmjPAJ6pl7CTh/miRmQoJiEk+xceCy6eWPxIRwM2+VuVitPRwdAXPH/w0aAulitbkaV+ITnRgABJ21agXIEMJP74//6FdUsx4LJCA6J536vpdjlS8JGYEW9HoIcPFaCyOq1wH9Z0JdcmS1p7EMKLMvzAZJAiTuJSkNaMGjhxtbievZ2zZLIdBCJgH3cwdeucgXA+FRjCUq/xumrtmi03Zxw5ZDys3ztgzoksBWQ6/qc14W+0fw737U2bdCDsfJKF89IWooC2l/ylmw1W4HyVmJIbahHumcAbYBH5RJRlIaZi0ItKHBYY1ZAx9VsqOZbQb2B+1k64VRRfDbmoVvYZKL95ao+9p+CoDszD9bf/RL++SbfGLFsG54P4QbwIOUR1yKDFPEeEhYLF2Hu34CvEveMt7RxY3U7dRBpAZ/GqvX2p06sX7D3KMySoCysAYDOZv1VkzPuSARCgeW5ILTLLUC0ggTZvS9Z5KZgfWq17eGT1CkfHI+ddOeWWGaFdKXZ6GcRHNaOYooiMbjt2B8vodmRe47+1VJiTDXWJEJxBhIrRfRMU0rCIXWsQ6l3D08mSSVEiud2O73u+WyBodE+3nSXW1lbHrFAsjJVCts4fcg6uShfmRiL52nvjp9v+Rzn2ZGtCN/88zeKr0HK6M/1a94xa6ZQLr7UhRu8nGvB71+zxqOuucYdKpBLQ/OnshbJyyGzYiutoe5pP2ywc1+GOvLYQ9FEgCwA5ZLtIDIycyVuc5AyWmPq8DxvJebuJILmgl6TNn+wfzZVUP7zsJ9Y7CtwA5GZ6zVjHADDegJOZr2uc0K4MNgGw+SwWoLHFlGyjHRtvsVvntwnhfJJ0/veultvbluXy4WWpeCKT+EtXU889n8Sg8ExbkxemO7nXBWSD4ahmuz0sxQlpN9eXu3I8SU0euQNggEoswwmtbcBfeO5c5bYGMNyEHjXdLAJyA7KYUn2JuirsCDhV/y0MvHXf9ySwXPhqIu9O3tB+6Fr3FoRE38xbpux0WtLDzEGB31ew+dgjLZbXReKdudPY020EwARD8akGUTrLPHCjkeErG2LQkGrSyLlJpODu74Jc1HdKtl5i+Aj0kDX11aG0spwCn6upIYJkJ338u6Re/PDhMC8Vjc2oE/oM7C1TGC9bgO4s7B1Y7iTvZejIgZV/ssRqY5JjART73xnJUFYkA4pGv/eRABJgN5uCfqiob5qvWKMUuacWrGxxeT+LsnXtOIteMspoW7Yu8T7A8cnyAK07aEGcGbd5Qv4iZ0HnRnRXxiSavNmkIAJks8n2IUWR8L9aHCDtonWhatySIt60S5ZPkBpISoqLYWm4TgSLPMhF7LuvR+PY3l5pc0BsnPGqSuWnaoO+0/b8MZ8shcE2C24c9CSC8LOTosRTMx8IJ3TLWcsKndyg5rTUQIvVDPywpBJLB/HPmLWTytlXMktI50x2WH3rFbtujmQXWSkooyHq2nkmULUqibqYAc4pRYipBeNGIWFCljN6VGNaBj/dQcupd4C2R7u2VHBVtb2lhGSlKXsEN3GEYXIyzV4QhOZgbWZmK5DZIbtfvZHhQfah1azK7QYaep7DQjbuWIvftFbZa/o0uPwMuIBjTf6ztCzMEd64iEqfgmgyuLZyX6bte1ruz4/rdrsZ1icDUXmUAR0We5aGfbdgzUm0Icaq0xb/cAy35YDSMlI7f7rD6C1Njjl1d2JEDpbuAvOTtyQ8jvz9Chn6PKIQlU+eQOksR1pXr6pzzxmGj+iw/8y4eDHa3XAliNaNp6g+VaVfeXz6HFQlCzrll0vF5crbk7LBuJ8oPYhuDfotrS+eFzTRl2Y/FEUU/W1T1mXv7ofdVXomvYQjuwTh913ZjEH4nr78vuJAWBdKIBNCRl6wkjvXSW3JqyI9/eo1EPhRWDaNI+af69g8PVWw1Mm8Hatv750epVYx6n";
//        $privateKey = $this->private_keys;//私钥
        $privateKey = openssl_pkey_get_private($privateKey);
        $decryptData = '';
        $result = '';
        $data_content = base64_decode($data_content, true);
        foreach (str_split($data_content, 128) as $chunk) {
            openssl_private_decrypt($chunk, $decryptData, $privateKey);
            $result .= $decryptData;
        }

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    private $privateKeys = 'MIICdQIBADANBgkqhkiG9w0BAQEFAASCAl8wggJbAgEAAoGBALLxyDr+1dtKPaLW3KLtXO3AnDu42apzdtLqxUhmQNiFOZxeGlXXuOriPbPP+1RHBfxvcx0rUDUdNHVdF3uGXTDZQX2IWTpR7MHInm100Oh98wIYm1VJOGr4wJX5ZAjbq0n+5vpubsY+vNNHv1+e036dOeJEzi2uM403ZbMSEcRzAgMBAAECgYAeRbb4/AmTypB4zt6OlZdGBXKoy9HO+y+b6OmtINdRieBAKs9LvG3lFpcXp1S+YjGKDhSsV5p/EczBGhmR5R44j52886h6OoU0HskifeEJs152gMXLEFya/1QWnf1Ev+ugzuto+CxuHlGHE0T43uFkuATZp4sfXX/03um99FIKmQJBAOrYJX+VmKdNbmwNKMXkFBAw6FM4wrtr6vT3ne0pBWgbUDIH8cs83wq/SQHuvy/Cafqr8qWC9fFX2m+hllzxzA0CQQDDEIDNXdRxEmRVQ90lnn6ppnERvLhTY3RyuyOj3aqM1lxWEU2vvylimCpccTEqgY/PqMwfqChSf2v3S2CFjzJ/AkAPw2ho8vKnMDRcPlnhRpjuKUo+4812ZR0FSmWoWJuLTGIKqavaN4DFKOfOoGbm3sbcU5Ra9bpqc7ouygrcvEI1AkB8uqbBqsfW7X2+j8Bu96Picw1F3Di5CZVCb6tgcrNFjyRH3JSiVkfuRYKAzdg0Z9g/Xp33eB0gc13kKQy1GlWdAkB6Emn94YesoHda26HWbrgBy18KSfcLH57EuXquX/pOma1TXjaXw1E7kkFz1EPde9WzuSWUmGN2AdJT0ruTOb4C';

    /**
     * sha256WithRSA 签名
     * @param $content
     * @param $privateKey
     * @return string
     */
    public function getSignCloud($content)
    {
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($this->privateKeys, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        $key = openssl_get_privatekey($privateKey);
        openssl_sign($content, $signature, $key, "SHA256");
        openssl_free_key($key);
        $sign = base64_encode($signature);
        return $sign;
    }


    /**
     * 判断两日期是不是同一个月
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

    protected function getprofit($profit)
    {
        $profit = floatval($profit);
        if ($profit >= 0 && $profit < 300000) {
            $money = number_format($profit * 0.0005, 2, ".", "");
        } elseif ($profit >= 300000 && $profit < 1500000) {
            $money = number_format($profit * 0.0007, 2, ".", "");
        } elseif ($profit >= 1500000 && $profit < 5000000) {
            $money = number_format($profit * 0.0008, 2, ".", "");
        } elseif ($profit >= 5000000 && $profit < 15000000) {
            $money = number_format($profit * 0.0009, 2, ".", "");
        } elseif ($profit >= 15000000 && $profit < 30000000) {
            $money = number_format($profit * 0.0010, 2, ".", "");
        } elseif ($profit >= 30000000 && $profit < 80000000) {
            $money = number_format($profit * 0.0011, 2, ".", "");
        } elseif ($profit >= 80000000 && $profit < 200000000) {
            $money = number_format($profit * 0.0012, 2, ".", "");
        } elseif ($profit >= 200000000) {
            $money = number_format($profit * 0.0013, 2, ".", "");
        }
        return $money;
    }

    protected function getrank($id)
    {
        $month = date("Y_m", strtotime("-1 month"));
        $profit = Db::name("profit_" . $month)->where('partner_id', $id)->sum("personal_profit");
        $profit = floatval($profit);
        if ($profit >= 0 && $profit < 3000000) {
            $rank = 1;
        } elseif ($profit >= 3000000 && $profit < 8000000) {
            $rank = 2;
        } elseif ($profit >= 8000000 && $profit < 15000000) {
            $rank = 3;
        } elseif ($profit >= 15000000 && $profit < 30000000) {
            $rank = 4;
        } elseif ($profit >= 30000000) {
            $rank = 5;
        }
        return $rank;
    }


    /**获取用户团队月交易量
     * @param: $id 用户id
     * @param: $month 月份
     **/
    protected function team_volume_m($id, $month, $type)
    {
        $where = array();
        if ($type != 1) {
            $str = $this->get_id([$id], 1);//
            $where['partner_id'] = array('in', $str);
            $where['s.state_id'] = ['<>', 2];
        }
        $profit = Db::name('pos')->alias('p')->join('pos_' . $month . ' s', 'p.pos_sn=s.pos_sn', 'LEFT')->where($where)->sum('profit');
        return $profit;
    }

    /**获取用户团队昨日交易量
     * @param: $id 用户id
     * @param: 时间
     **/
    protected function team_volume_d($id, $month, $type)
    {
        $where = array();
        if ($type != 1) {
            $str = $this->get_id([$id], 1);//
            $where['partner_id'] = array('in', $str);
            $where['s.state_id'] = ['<>', 2];
        }
        $profit = Db::name("pos_" . $month)->alias('s')->join('pos p', 's.pos_sn=p.pos_sn', 'LEFT')->where($where)->whereTime("s.add_time", 'yesterday')->sum('profit');
        return $profit;
    }

    /**获取用户团队新增人数
     * @param: $id 用户id
     * @param: 时间
     **/

    protected function team_volume_number($id, $time, $type)
    {
        $where = array();
        $where['state_id'] = 2;
        if ($type != 1) {
            $str = $this->get_id([$id], 1);//
            $where['partner_id'] = array('in', $str);
        }
        if ($time == 1) {//今日新增
            $count = Db::name("pos")->where($where)->whereTime("act_time", 'today')->count();
        } elseif ($time == 2) {//昨日新增
            $count = Db::name("pos")->where($where)->whereTime("act_time", 'yesterday')->count();
        } else {
            $count = Db::name("pos")->where($where)->count();
        }
        return $count;
    }

    /**
     * 编码函数
     *
     * @param string $txt
     * @param string $key
     * @return string
     */
    private function passport_key($txt, $encrypt_key)
    {
        $encrypt_key = md5($encrypt_key);
        $ctr = 0;
        $tmp = '';
        for ($i = 0; $i < strlen($txt); $i++) {
            $ctr = $ctr == strlen($encrypt_key) ? 0 : $ctr;
            $tmp .= $txt[$i] ^ $encrypt_key[$ctr++];
        }
        return $tmp;
    }

    /**
     * 解密函数
     *
     * @param string $txt
     * @param string $key
     * @return string
     */
    private function passport_decrypt($txt, $key)
    {
        $txt = $this->passport_key(base64_decode($txt), $key);
        $tmp = '';
        for ($i = 0; $i < strlen($txt); $i++) {
            $md5 = $txt[$i];
            $tmp .= $txt[++$i] ^ $md5;
        }
        return $tmp;
    }

    /**
     * 加密函数
     *
     * @param string $txt
     * @param string $key
     * @return string
     */
    protected function passport_encrypt($txt, $key)
    {
        srand((double)microtime() * 1000000);
        $encrypt_key = md5(rand(0, 32000));
        $ctr = 0;
        $tmp = '';
        for ($i = 0; $i < strlen($txt); $i++) {
            $ctr = $ctr == strlen($encrypt_key) ? 0 : $ctr;
            $tmp .= $encrypt_key[$ctr] . ($txt[$i] ^ $encrypt_key[$ctr++]);
        }
        return base64_encode($this->passport_key($tmp, $key));
    }

    /**
     * 封装base64位图片上传
     */
    private function base64_upload($base64, $file)
    {
        $base64_image = str_replace(' ', '+', $base64);
        //post的数据里面，加号会被替换为空格，需要重新替换回来，如果不是post的数据，则注释掉这一行
        if (preg_match('/^(data:\s*image\/(\w+);base64,)/', $base64_image, $result)) {
            //匹配成功
            if ($result[2] == 'jpeg') {
                $image_name = uniqid() . '.jpg';
                //纯粹是看jpeg不爽才替换的
            } else {
                $image_name = uniqid() . '.' . $result[2];
            }
            $image_file = $file . $image_name;

            //服务器文件存储路径
            if (file_put_contents($image_file, base64_decode(str_replace($result[1], '', $base64_image)))) {
                return $file . $image_name;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    //计算用户交易信息
    protected function teamProfit($profit, $rank)
    {
        $profit = floatval($profit);

        if ($rank == 1) {
            $money = number_format($profit * 0.0005, 2, ".", "");
        } elseif ($rank == 2) {
            $money = number_format($profit * 0.0007, 2, ".", "");
        } elseif ($rank == 3) {
            $money = number_format($profit * 0.0008, 2, ".", "");
        } elseif ($rank == 4) {
            $money = number_format($profit * 0.0009, 2, ".", "");
        } elseif ($rank == 5) {
            $money = number_format($profit * 0.0010, 2, ".", "");
        } elseif ($rank == 6) {
            $money = number_format($profit * 0.0011, 2, ".", "");
        } elseif ($rank == 7) {
            $money = number_format($profit * 0.0012, 2, ".", "");
        } elseif ($rank == 8) {
            $money = number_format($profit * 0.0013, 2, ".", "");
        }
        return $money;
    }

    //统计月交易数据
    public function month_income($month = "2018-11")
    {
        $time = strtotime($month);
        $time1 = strtotime('+1 month', strtotime($month));
        $month = date('Y_m', $time);
        $users = Db::query("SELECT a.*,b.act ,b.act team_act FROM (SELECT a.id,a.name,a.parent_id,sum(c.profit) as personal,sum(c.profit) as team FROM wk_partner as a LEFT JOIN wk_pos as b on a.id=b.partner_id LEFT JOIN wk_pos_" . $month . " as c on b.pos_sn=c.pos_sn GROUP BY a.id desc) as a left JOIN (SELECT a.id,count(*) as act FROM wk_partner as a LEFT JOIN wk_pos as b on a.id=b.partner_id WHERE b.state_id=2 and act_time>=" . $time . " and act_time<" . $time1 . " GROUP BY b.partner_id) as b on a.id=b.id");

        $ct = count($users);
        for ($i = 0; $i < $ct; $i++) {
            if ($users[$i]['team'] || $users[$i]['team_act']) {
                for ($j = $i; $j < $ct; $j++) {
                    if ($users[$j]['id'] == $users[$i]['parent_id']) {
                        $users[$j]['team'] = $users[$j]['team'] + $users[$i]['team'];
                        $users[$j]['team_act'] = $users[$j]['team_act'] + $users[$i]['team_act'];
                        continue;
                    }
                }
            }
            $profit = $users[$i]['team'];
            if ($profit >= 0 && $profit < 300000) {
                $rank = 1;
            } elseif ($profit >= 300000 && $profit < 1500000) {
                $rank = 2;
            } elseif ($profit >= 1500000 && $profit < 5000000) {
                $rank = 3;
            } elseif ($profit >= 5000000 && $profit < 15000000) {
                $rank = 4;
            } elseif ($profit >= 15000000 && $profit < 30000000) {
                $rank = 5;
            } elseif ($profit >= 30000000 && $profit < 80000000) {
                $rank = 6;
            }
            $users[$i]['rank'] = $rank;
        }

        for ($i = 0; $i < $ct; $i++) {
            $v = $users[$i];
            if ($v['team'] >= 80000000) {
                if ($v['team'] < 200000000) {
                    //计算R7
                    $rank = 5;
                    foreach ($users as $key => $value) {
                        if ($value['parent_id'] == $v['id'] && $value['rank'] >= 5) {
                            $rank = 7;
                            continue;
                        }

                        if ($value['id'] == $v['id']) {
                            continue;
                        }
                    }
                    $users[$i]['rank'] = $rank;
                } elseif ($users[$i]['team'] <= 200000000 && $users[$i]['team'] < 500000000) {
                    $rank = 5;
                    foreach ($users as $key => $value) {
                        if ($value['parent_id'] == $v['id'] && $value['rank'] == 5 && $rank == 5) {
                            $rank = 7;
                        }
                        if ($value['parent_id'] == $v['id'] && $value['rank'] == 6) {
                            $rank = 8;
                            continue;
                        }
                        if ($value['id'] == $v['id']) {
                            continue;
                        }
                    }
                    $users[$i]['rank'] = $rank;
                } else {
                    $rank = 5;
                    foreach ($users as $key => $value) {
                        if ($value['parent_id'] == $v['id'] && $value['rank'] == 5 && $rank == 5) {
                            $rank = 6;
                        }
                        if ($value['parent_id'] == $v['id'] && $value['rank'] == 6 && $rank <= 6) {
                            $rank = 7;
                        }
                        if ($value['parent_id'] == $v['id'] && $value['rank'] == 7) {
                            $rank = 8;
                            continue;
                        }
                        if ($value['id'] == $v['id']) {
                            continue;
                        }
                    }
                    $users[$i]['rank'] = $rank;
                }
            }
        }

        foreach ($users as $key => $value) {
            if (!$value['team']) {
                unset($users[$key]);
            } else {
                $personal = $this->teamProfit($value['personal'], $value['rank']);
                $users[$key]['get_profit'] = $personal;
                $users[$key]['myteam_profit'] = $this->teamProfit($value['team'], $value['rank']);
            }
        }

        $users = array_values($users);
        $user = $users;
        $datas = [];
        foreach ($users as $key => $val) {
            $data = [];
            $teamProfit = $val['myteam_profit'] - $val['get_profit'];
            if ($val['rank'] > 1) {
                foreach ($user as $k => $v) {
                    if ($val['id'] == $v['parent_id']) {
                        $teamProfit = $teamProfit - $v['myteam_profit'];
                    }
                }
            } else {
                $teamProfit = 0;
            }
            $data['partner_id'] = $val['id'];
            $data['personal_profit'] = $val['personal'] ? $val['personal'] : 0;
            $data['allteam_profit'] = $val['team'] ? $val['team'] : 0;
            $data['get_profit'] = $val['get_profit'];
            $data['goods_id'] = 9;
            $data['rank'] = $val['rank'];
            $data['team_act'] = $val['team_act'] ? $val['team_act'] : 0;
            $data['act'] = $val['act'] ? $val['act'] : 0;
            $data['myteam_profit'] = $teamProfit;
            $datas[] = $data;
        }

        return $datas;
    }

    //建表执行统计
    public function table()
    {
        $month = date('Y_m');

        $isTable = Db::query('SHOW TABLES LIKE "wk_pos_' . $month . '"');
        if (!$isTable) {
            $sql = "CREATE TABLE `wk_pos_" . $month . "` (
                    `pos_sn` varchar(50) NOT NULL,
                    `profit` decimal(50,2) NOT NULL DEFAULT '0.00',
                    `id` varchar(20) NOT NULL,
                    `add_time` varchar(20) NOT NULL,
                    `trade_time` varchar(20) NOT NULL,
                    `goods_id` int(20) NOT NULL,
                    PRIMARY KEY (`id`),
                    KEY `id` (`id`) USING BTREE,
                    KEY `goods_id` (`goods_id`) USING BTREE,
                    KEY `pos_sn` (`pos_sn`) USING BTREE
                    ) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
            Db::execute($sql);
            // ********************************
            Db::name("log")->insertGetId(array(
                "operation" => "导入pos机数据:" . $month,
                "type_id" => 1,
                "add_time" => time(),
                "username" => "系统添加"
            ));
        }

        $isTable = Db::query('SHOW TABLES LIKE "wk_profit_' . $month . '"');
        if (!$isTable) {
            $sql = "CREATE TABLE `wk_profit_" . $month . "`  (
				  `id` int(20) NOT NULL AUTO_INCREMENT,
				  `partner_id` int(20) NOT NULL DEFAULT 0,
				  `personal_profit` decimal(30, 2) NULL DEFAULT 0.00,
				  `myteam_profit` decimal(30, 2) NULL DEFAULT 0.00,
				  `allteam_profit` decimal(30, 2) NULL DEFAULT 0.00,
				  `get_profit` decimal(30, 2) NULL DEFAULT 0.00,
				  `goods_id` int(20) NOT NULL,
				  `rank` int(10) NOT NULL DEFAULT 1,
				  `team_act` int(20) NOT NULL DEFAULT 0,
				  `act` int(20) NOT NULL DEFAULT 0,
				  PRIMARY KEY (`id`) USING BTREE,
				  INDEX `id`(`id`) USING BTREE,
				  INDEX `partner_id`(`partner_id`) USING BTREE,
				  INDEX `goods_id`(`goods_id`) USING BTREE
				) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER 
				SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;";
            Db::execute($sql);

            Db::name("log")->insertGetId(['username' => '系统', 'operation' => '计算11月份数据', 'add_time' => time(), 'type_id' => 2]);

            $month = date("Y-m", strtotime("-1 month", time()));
            $user = $this->month_income($month);

            $month = date("Y_m", strtotime("-1 month", time()));
            foreach ($user as $key => $value) {
                $array[$key]['goods_id'] = 9;
                $array[$key]['partner_id'] = $value['partner_id'];
                $array[$key]['personal'] = $value['get_profit'];
                $array[$key]['team'] = $value['myteam_profit'];
                $array[$key]['add_time'] = $month;
                $array[$key]['personal_volume'] = $value['personal_profit'];
                $array[$key]['team_volume'] = $value['allteam_profit'];
            }
            Db::name("income")->insertAll($array);
            Db::name("profit_" . $month)->insertAll($user);
        }
    }

    /**
     * 阶级数组，根据阶级数组获取所有数组内的用户id
     * @param $profit
     * @param int $type
     * @return array|string
     */
    protected function get_id($profit, $type = 0)
    {
        $array = array();
        foreach ($profit as $k => $v) {
            $user = Db::name('partner')->field('id')->where(['parent_id' => $v])->select();
            if ($user) {
                foreach ($user as $key => $value) {
                    $array[] = $value['id'];
                }
            }
        }
        if ($array) {
            $res = $this->get_id($array);
            $array = array_merge($array, $res);
        }
        if ($type == 1) {
            $str = $profit[0];
            foreach ($array as $k => $v) {
                $str = $str . ',' . $v;
            }
            return $str;
        } else {
            return $array;
        }
    }

    /**
     * 取二维数组最大值
     * @param $arr
     * @param $field
     * @return bool|mixed
     */
    public function searchmax($arr, $field) // 最小值 只需要最后一个max函数  替换为 min函数即可
    {
        if (!is_array($arr) || !$field) { //判断是否是数组以及传过来的字段是否是空
            return false;
        }
        $temp = array();
        foreach ($arr as $key => $val) {
            $temp[] = $val[$field]; // 用一个空数组来承接字段
        }
        return @max($temp);  // 用php自带函数 max 来返回该数组的最大值，一维数组可直接用max函数
    }


    /**
     * 取二维数组最大值
     * @param $arr
     * @param $field
     * @return bool|mixed
     */
    public function searchmin($arr, $field) // 最小值 只需要最后一个max函数  替换为 min函数即可
    {
        if (!is_array($arr) || !$field) { //判断是否是数组以及传过来的字段是否是空
            return false;
        }
        $temp = array();
        foreach ($arr as $key => $val) {
            $temp[] = $val[$field]; // 用一个空数组来承接字段
        }
        return @min($temp);  // 用php自带函数 max 来返回该数组的最大值，一维数组可直接用max函数
    }


    /**
     * @param $data 时间
     * @param $status 时间格式 1为格式化时间，2为时间戳，3为格式化月份
     * @return mixed
     */
    protected function month($data, $status = 3)
    {
        if ($status == 1 || $status == 2) {
            $string = "Y-m-d H:i:s";
        } elseif ($status == 3) {
            $string = "Y_m";
        }
        if ($data == 1) {
            // 本月起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m"), 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m"), date("t"), date("Y")));
        }

        if ($data == 2) {
            // 前1个月的起始时间:
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 1, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m"), 0, date("Y")));
        }
        if ($data == 3) {
            //前2个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 2, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 1, 0, date("Y")));
        }
        if ($data == 4) {
            //前3个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 3, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 2, 0, date("Y")));
        }
        if ($data == 5) {
            //前3个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 4, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 3, 0, date("Y")));
        }
        if ($data == 6) {
            //前3个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 5, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 4, 0, date("Y")));
        }

        if ($data == 7) {
            //前3个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 6, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 5, 0, date("Y")));
        }
        if ($data == 8) {
            //前3个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 7, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 6, 0, date("Y")));
        }
        if ($data == 9) {
            //前3个月的起始时间
            $_time['begin_time'] = date("$string", mktime(0, 0, 0, date("m") - 8, 1, date("Y")));
            $_time['end_time'] = date("$string", mktime(23, 59, 59, date("m") - 7, 0, date("Y")));
        }

        if ($status == 2) {
            $_time['begin_time'] = strtotime($_time['begin_time']);
            $_time['end_time'] = strtotime($_time['end_time']);
        } elseif ($status == 3) {
            return $_time['begin_time'];
        }
        return $_time;
    }

    /**
     * @param null $status
     * @return array|bool|string
     */
    protected function day($status = null)
    {
        //今日开始和结束的时间戳
        $data = array();
        if ($status === null) {
            for ($i = 6; $i > 0; $i--) {
                $data[$i]['start'] = mktime(0, 0, 0, date('m'), date('d') - ($i), date('Y'));
                $data[$i]['end'] = mktime(23, 59, 59, date('m'), date('d') - ($i), date('Y'));
                $data[$i]['on_the_day'] = date("Ymd", strtotime("-" . $i . " day"));
                $data[$i]['month'] = date("Y_m", $data[$i]['start']);
            }
        } else {
            $_time = mktime(0, 0, 0, date('m'), date('d') - $status, date('Y'));
            $data = date("m-d", $_time);
        }
        return $data;
    }

    /**
     * @param $array
     * @return mixed
     * 获取折线图值
     */
    public function broken_line($array)
    {
        //1.取出$array中最大值
        $max = $this->searchmax($array, 'total');
        $max = ceil($max / 10000);
        $min = $this->searchmin($array, 'total');
        $min = floor($min / 10000);
        $per_value = $max - $min;
        $per = $per_value / 3;

        $y[]['vertical'] = intval($min);
        $y[]['vertical'] = intval($min + $per * 1);
        $y[]['vertical'] = intval($min + $per * 2);
        $y[]['vertical'] = intval($max);

        foreach ($array as $k => $v) {
            $array[$k]['total'] = sprintf("%.1f", $v['total'] / 10000);
        }
        $result['x_axis'] = $array;
        $result['y_axis'] = $y;
        return $result;
    }

    /**
     * @param $array
     * @return mixed
     * 获取折线图值
     */
    public function broken_line_commercial($array)
    {
        //1.取出$array中最大值
        $max = $this->searchmax($array, 'total');
        $min = $this->searchmin($array, 'total');
        $per_value = $max - $min;
        $per = $per_value / 3;

        $y[]['vertical'] = intval($min);
        $y[]['vertical'] = intval($min + $per * 1);
        $y[]['vertical'] = intval($min + $per * 2);
        $y[]['vertical'] = intval($max);

        $result['x_axis'] = $array;
        $result['y_axis'] = $y;
        return $result;
    }


    /**
     * @param $array
     * @return mixed
     * 获取折线图值
     */
    public function broken_line_day($array)
    {
        //1.取出$array中最大值
        $max = $this->searchmax($array, 'total');
        $min = $this->searchmin($array, 'total');

        $per_value = $max - $min;

        $per = $per_value / 3;

        $y[]['vertical'] = intval($min);
        $y[]['vertical'] = intval($min + $per * 1);
        $y[]['vertical'] = intval($min + $per * 2);
        $y[]['vertical'] = intval($max);
        foreach ($array as $k => $v) {
            $array[$k]['total'] = sprintf("%.1f", $v['total']);
        }
        $result['x_axis'] = $array;
        $result['y_axis'] = $y;
        return $result;
    }

    /**
     * 根据用户ID查询用户的结算成本
     */
    public function getSettlementRatio($id, $receive_type = 1)
    {
        $settlement_ratio = Db::name("settlement_cost")->where(['user_id' => $id, 'receive_type' => $receive_type])->find();

        if (!$settlement_ratio) {
            $settlement_ratio = Db::name("settlement_cost")->where(['user_id' => 0, 'receive_type' => $receive_type])->find();
        }
        return $settlement_ratio;
    }

    public function user($id)
    {
        $ids = array();
        //查询用户等级
        $user = DB::name('partner')->where('id', $id)->field('type,affiliation')->find();
        //如果是机构
        if ($user['type'] == 2) {
            //查询机构下所有的用户
            $ids = DB::name('partner')->where(array('affiliation' => $user['affiliation']))->field('id')->select();
            foreach ($ids as $k => $v) {
                $data['ids'][] = $v['id'];
            }
        } elseif ($user['type'] == 3) {//如果是代理
            //查询代理的所有下级（包括自己）
            $ids = $this->get_id([$id]);
            array_unshift($ids, $id);
            foreach ($ids as $k => $v) {
                $data['ids'][] = $v;
            }
        } else {
            $data['ids'] = $ids;
        }
        $data['type'] = $user['type'];
        $data['affiliation'] = $user['affiliation'];
        return $data;
    }


    public function getUserLevel($user_level)
    {
        switch ($user_level) {
            case 1:
                $field = 'level_one_partnerid';
                break;
            case 2:
                $field = 'level_two_partnerid';
                break;
            case 3:
                $field = 'level_three_partnerid';
                break;
            case 4:
                $field = 'level_four_partnerid';
                break;
            case 5:
                $field = 'level_five_partnerid';
                break;
            case 6:
                $field = 'level_six_partnerid';
                break;
            case 7:
                $field = 'level_seven_partnerid';
                break;
            case 8:
                $field = 'level_eight_partnerid';
                break;
            default:
                $field = 'level_eight_partnerid';
                break;
        }
        return $field;
    }

    /**
     * 根据用户的id查询出所有上级的id
     */
    public function getHierarchy($user_level)
    {
        switch ($user_level) {
            case 1:
                $data['partnerid'] = "level_one_partnerid";
                $data['fenrun'] = "level_one_fenrun";
                break;
            case 2:
                $data['partnerid'] = "level_two_partnerid";
                $data['fenrun'] = "level_two_fenrun";
                break;
            case 3:
                $data['partnerid'] = "level_three_partnerid";
                $data['fenrun'] = "level_three_fenrun";
                break;
            case 4:
                $data['partnerid'] = "level_four_partnerid";
                $data['fenrun'] = "level_four_fenrun";
                break;
            case 5:
                $data['partnerid'] = "level_five_partnerid";
                $data['fenrun'] = "level_five_fenrun";
                break;
            case 6:
                $data['partnerid'] = "level_six_partnerid";
                $data['fenrun'] = "level_six_fenrun";
                break;
            case 7:
                $data['partnerid'] = "level_seven_partnerid";
                $data['fenrun'] = "level_seven_fenrun";
                break;
            case 8:
                $data['partnerid'] = "level_eight_partnerid";
                $data['fenrun'] = "level_eight_fenrun";
                break;
            default:
                $data['partnerid'] = "level_one_partnerid";
                $data['fenrun'] = "level_one_fenrun";
                break;
        }
        return $data;
    }

    /**
     * 处理数据
     */
    public function dispose($data)
    {
        unset($data['affiliation']);
        unset($data['level']);
        unset($data['name']);
        unset($data['parent_id']);
        unset($data['type']);
        return $data;
    }


    /**
     * @return \think\response\Json
     * 菜单列表
     */
    public function menuList($affiliation)
    {
        //1.根据机构ID查寻是否单独设置过菜单
        $count = DB::name('institutions_column')->where(array('institutions_id' => $affiliation))->count();
        $list = array();
        if ($count > 0) {//设置过机构菜单权限
            //根据机构ID获取机构权限
            $list = Db::name('column')->alias('c')->join('institutions_column i', 'c.id=i.menu_id', 'LEFT')->where(array('i.institutions_id' => $affiliation, 'i.state_id' => 1, 'c.type_column' => 1))->field('c.id as column_id,c.column_name,c.url')->select();
            foreach ($list as $key => $value) {
                $list[$key]['lower_column'] = Db::name('column')->alias('c')->join('institutions_column i', 'c.id=i.menu_id', 'LEFT')->where(array('i.institutions_id' => $affiliation, 'i.state_id' => 1, 'c.type_column' => 2, 'c.parent_id' => $value['column_id']))->field('c.id as column_id,c.column_name,c.url')->select();
                foreach ($list[$key]['lower_column'] as $k => $v) {
                    $list[$key]['lower_column'][$k]['lower_column'] = Db::name('column')->alias('c')->join('institutions_column i', 'c.id=i.menu_id', 'LEFT')->where(array('i.institutions_id' => $affiliation, 'i.state_id' => 1, 'c.type_column' => 3, 'c.parent_id' => $v['column_id']))->field('c.id as column_id,c.column_name,c.url')->select();
                }
            }
        } else {//根据用户角色查看用户权限
            //2.根据机构ID获取机构的角色
            $adminuser = $this->getInstitutions($affiliation);
            //角色ID
            $role_id = $adminuser['operation_id'];
            $list = Db::name('column')->alias('c')->join('role_column r', 'c.id=r.menu_id', 'LEFT')->where(array('r.role_id' => $role_id, 'r.state_id' => 1,))->field('c.id as menu_id,c.column_name,c.url')->select();
        }
        return $list;
    }


    /**
     * @return \think\response\Json
     * 菜单列表
     */
    public function menuLists($affiliation, $type, $id, $role_id)
    {
        //1.根据机构ID查寻是否单独设置过菜单
        if ($type == 2) {
            $count = DB::name('institutions_column')->where(array('institutions_id' => $affiliation))->count();
        } else {
            $count = DB::name('institutions_column')->where(array('partner_id' => $id))->count();
        }

        $list = array();
        if ($count > 0) {//设置过机构菜单权限
            //根据机构ID获取机构权限
            $list = Db::name('column')
                ->alias('c')
                ->join('institutions_column i', 'c.id=i.menu_id', 'LEFT')
                ->where(array('i.institutions_id' => $affiliation, 'i.state_id' => 1))
                ->field('c.id as column_id,c.column_name,c.url')->select();
            //    foreach ($list as $key => $value){
            //        $list[$key]['lower_column'] = Db::name('column')->alias('c')->join('institutions_column i','c.id=i.menu_id','LEFT')->where(array('i.institutions_id'=>$affiliation,'i.state_id'=>1,'c.type_column'=>2,'c.parent_id'=>$value['column_id']))->field('c.id as column_id,c.column_name,c.url')->select();
            //        foreach ($list[$key]['lower_column'] as $k => $v){
            //            $list[$key]['lower_column'][$k]['lower_column'] = Db::name('column')->alias('c')->join('institutions_column i','c.id=i.menu_id','LEFT')->where(array('i.institutions_id'=>$affiliation,'i.state_id'=>1,'c.type_column'=>3,'c.parent_id'=>$v['column_id']))->field('c.id as column_id,c.column_name,c.url')->select();
            //        }
            //    }
        } else {//根据用户角色查看用户权限
            //2.根据机构ID获取机构的角色
//            if ($type == 2 || $type == 4 || $type == 1 ){
//                $adminuser = $this->getInstitutions($affiliation);
//                $role_id = $adminuser['operation_id'];
//            }else{
//                $partner = Db::name('partner')->where('id',$id)->field('role_id')->find();
//                $role_id = $partner['role_id'];
//                $list = array('code'=>'000101','message'=>"抱歉，代理商暂不能登录~~~");
//                return $list;
//            }
            $list = Db::name('column')->alias('c')
                ->join('role_column r', 'c.id=r.menu_id', 'LEFT')
                ->where(array('r.role_id' => $role_id, 'r.state_id' => 1,))
                ->field('c.id as menu_id,c.column_name,c.url')->select();
        }
        return $list;
    }

    /**
     * 密码加密
     * @param $password
     * @return bool|string
     */
    public function passwordEncrypt($password)
    {
        return substr(strtolower(md5($password)), 0, 30);
    }

    /**
     * 字符串转换为有星号的字符串
     * @return string
     */
    public function strToHide($str)
    {

        $str_length = strlen($str);
        $sub_number = intval($str_length / 4);
        $result_str = "";
        if ($str_length >= 3) {
            $count = intval($str_length / 4);
            $sub_number = $count < 1 ? 1 : $count;
            $sub_number = $sub_number > 4 ? 4 : $sub_number;

            $result_str = substr_replace($str, "****", $sub_number, "-" . $sub_number);
            // $str .= substr($str,0,4);
            // $str .= "********";
            // $str .= substr($str,$str_length-4, $str_length);
        } else {

        }
        return $result_str;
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
                //$withhold['vipCharge'] = $withhold_cost['vip_charge'];
                $withhold['simCharge'] = 0;
//                $withhold['smsCode'] = $withhold_cost['pos_sms_id'];
                $price = $withhold_cost['pos_service'];
            } else {//sim卡服务费
                $withhold['posCharge'] = 0;
                //$withhold['vipCharge'] = $withhold_cost['vip_charge'];
                $withhold['simCharge'] = $withhold_cost['sim_charge'];
//                $withhold['smsCode'] = $withhold_cost['sim_sms_id'];
                $price = $withhold_cost['sim_charge'];
            }
            //1.3申请POS服务费代扣或者SIM服务费
            $withhold['agentId'] = $agent['merchants'];
            $withhold['token'] = $token_result['data']['token'];
            $uniqueness = date("Ymdhis", time());
            $withhold['traceNo'] = $rrn = substr($uniqueness, -8) . $pos_sn . $type;
            $withhold['merchId'] = $data['merchant_id'];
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
            $withholding['merchantId'] = $data['merchant_id'];
            $withholding['pos_sn'] = $pos_sn;
            $withholding['iccid'] = $traffic_card_id;
            $withholding['add_time'] = time();
            $withholding['rrn'] = $rrn;
            $withholding['type'] = $type;
            $withholding['price'] = $price;
            $withholding['goods_id'] = $goods_id;
            //根据机构ID获取招商中心ID
            $investment = $this->getInstitutions($affiliation);
            $withholding['investment_id'] = $investment['attribution'];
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
            return false;
        }
        return $result;
    }

    /**
     * 递归数据
     * @param array $data
     * @param int $parent_id
     * @param string $str_id
     * @return array
     */
    public function getTree($data, $parent_id = 0, $str_id = "id", $children_key = "children")
    {
        $list = [];
        foreach ($data as $index => $item) {
            if ($item['parent_id'] == $parent_id) {
                $result[$index] = $item;
                $result[$index][$children_key] = self::getTree($data, $item[$str_id], $str_id);
                $list = array_values($result);
            }
        }
        return $list;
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

    public function curl_posts($url, $data = array())
    {

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);

        // POST数据

        curl_setopt($ch, CURLOPT_POST, 1);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/x-www-form-urlencoded',
                'Content-Length: ' . strlen($data))
        );

        // 把post的变量加上

        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $output = curl_exec($ch);

        curl_close($ch);

        return $output;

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
     * 根据产品获取产品规则
     * @param $goods_id
     * @return array|bool|false|null|\PDOStatement|string|\think\Model
     */
    public function get_goods_cash($goods_id)
    {
        $goods_cash = Db::name('goods_cash')
            ->where(array('goods_id' => $goods_id))
            ->field('active_conditions, active_cash, standard_conditions')
            ->find();

        if (!$goods_cash) {
            return false;
        }
        return $goods_cash;
    }

    /**
     * php截取指定两个字符之间字符串，默认字符集为utf-8 Power by 大耳朵图图
     * @param string $begin 开始字符串
     * @param string $end 结束字符串
     * @param string $str 需要截取的字符串
     * @return string
     */
    function cut($begin, $end, $str)
    {
        $b = mb_strpos($str, $begin) + mb_strlen($begin);
        $e = mb_strpos($str, $end) - $b;
        return mb_substr($str, $b, $e);
    }

    /**
     * 判断数组是否为json
     * @param $string
     * @return bool
     */
    public function isJsonString($str)
    {
        try {
            $jObject = json_decode($str);
        } catch (Exception $exc) {
            return FALSE;
        }
        return (is_object($jObject)) ? TRUE : FALSE;
    }

    //生成 sha256WithRSA 签名
    public function getSign($content)
    {
        $privateKey = "MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCv5sCRQfs9w82lD1j7NdJebPjeKQhH1wXrO0YdyVmclin927mE2E/Wa+AvScToUZh8eOXs6mTtjb2xy7MKk0bMxW6zMmXT8qo96h+amlL4oQ+uDxr+8LzDwJ/FbhEWCdb+qfG6L0Yhi1VPJYlufdM/EWfuBMY35fK8cFUOD/GhyLNqCwjXzpmPmto7JV5y2Pr2AsVI+U45xbVQ14sbchC3zDPJThTK7TlDe4NQ/HOLrYvnthn+lwRVNlw55NrGxGaaPPqD5RDhEIKoRNy+KYiqZYMhg2d//IFmuxL0O/H5TFKZ5aJTpoqClsc4pUPBTprWC6cQgYzrtfWeXez8D4StAgMBAAECggEAE6kJ6vJh/3RMHt/JRUKtwaoSYtpZN5Zb7f/RBXFE19Cc3ufZI3T972xdQUvQe1rrXTYyFLnaEAcgpaer2km9xxNmHRdL9FWSG5t4btJC5dEyrHS5wrbrkkGMWgfEVx9AbXRXNUUlZIhrP45lfvkHTGxInnzgHs1PxSoVB55Wlotlm2QdBQNptdmHk1Fabbw5RQGCS24i0ruNBzHWDOOCt/qtd5BkLppGNTCOMcQNBQE8QpOzzHRq/s/8I2FVGMNxadDiq01EjV3DrjHxS8s2LvwqpICYR3qw2FuzEiu8Yy0byOd69K8vfMof2VHcWaNALuwjoTeGtzmASyScFbT6QQKBgQDj8lq7c6z5qWBpxEW5iVkonzSEbYmQwtbJi8XGfYe2kSijFFyctVjIumsM8S0tuXmWDCTWUjFcYh2gzvlishMBT2/yQ5Xm3SMqc/d6iWK9b4ofeN1CQJ8KK4GfbtKaXp9BHu6fIjCV2S3rBTFBdq7FDUV81gSRVae9dVNAuM2mPQKBgQDFjKrw1589gl8EDvkqadftapgtUqqwm6bCkvUi6xkFxHQxrC0Qz4+6ZqXj244H487qBD/JGjvOfXWppqGAL4PIA3W/hCWmaTKch9fVaBk9J/jvHbgd59q1/2hxQQX/iUoGVMqh49WjuKA7UOzWqHDewpOt+Rfyt8YIMCPCGDuvMQKBgGgkc9usr9yoy8nGyGxKGhf7FM1kFjOzMNqIJ2XWOEjq7PwE84MNP3EF6p7RGWkIkkpBZhsdFjw0/4BWz42N+izhFC5FPplpcwWUUf8EAb621Q4n9D6us3q8Ac7LnSC2FmB0N2UxA62Sue3kQ2q7RIH23EZ6qT+VOLvQfKbXR+2pAoGAWdqWsf9RVdfjwePRn2IPLdTrLMpKCxRxMFVJnL1UX1QxCZrn0JqoJD+mOtLVcm9C4RxXqu/8vfpAt46sLLLv/NzeBONlgKCevaXoHRBBUpjI2HIrGacoytlGNyU9RjK68dBFbodD2DkU4IX5g9WPqTLVmy8Onn7KW1USHqmJFDECgYEA3IR8RXUkdjuMFfzDSHRSRcOhRk7kwx2QFhufNyMgnqZK/qrFbh+LpvL+KF1ZLniGwAiicm6LBccACMkH2WUUQGH42Z7Ip5U98m9gWIbT4E83/CDuDvmkhIjrg90F/y6wd/iwj1o1WPZP4v5NYFj00DozPvNE91yf2nxFGmm856E=";
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($privateKey, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";

        $key = openssl_get_privatekey($privateKey);
        openssl_sign($content, $signature, $key, "SHA256");
        openssl_free_key($key);
        $sign = base64_encode($signature);
        return $sign;
    }

    /**
     *
     */
    protected function sign($data)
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
            if ($k !== "flow_time") {
                $data[$k] = urlencode($val);
            }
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
     * 云POS申请代扣
     * @param $data
     * @return array|bool|float|int|mixed|\stdClass|string|null
     */
    public function apply_withholding_yun($data, $key)
    {
        //1.申请代扣
        $sign_wait = $this->sign($data);
        $data['sign'] = strtoupper(md5($sign_wait . "&key=" . $key));
        $url = "http://yunpos.chinaebi.com/dyfplatform/app/payserver/main";
        $data = json_encode($data);
        $result_data = $this->curl_post($url, $data);
        $result_data = json_decode($result_data, true);
        return $result_data;
    }


    /**
     * 云POS获取签名
     * @param $data
     * @param $key
     * @return string
     */
    protected function cloudSign($data, $key)
    {
        //去掉签名
        unset($data['sign']);
        //1.申请代扣
        $sign_wait = $this->sign($data);
        $sign = strtoupper(md5($sign_wait . "&key=" . $key));
        return $sign;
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
     * 根据用户的id查询出所有上级的id
     */
    public function getSuperiorId_special($id, $type)
    {
        global $result;
        if ($type === 1) {
            $result = array();
        }
        $being_id = Db::name("partner")->where(array('id' => $id))->field('parent_id')->find();
        if ($being_id['parent_id']) {
            $result[] = $being_id;
            $this->getSuperiorId_special($being_id['parent_id'], 2);
        }
        return $result;
    }

    /**
     * ��ȡ�û��Ľ������
     */
    public function getSettlementRatios($id, $type_settlement)
    {
        $settlement_ratio = Db::name("settlement_cost")->where(array('user_id' => $id, 'receive_type' => $type_settlement))->find();
        if (!$settlement_ratio) {
            return false;
        }
        return $settlement_ratio;
    }

    /**
     * 根据用户ID获取机构id
     */
    public function getInstitutionsIds($id, $db)
    {
        $institutions_id = $db->name("partner")->where(array('id' => $id))->field('affiliation')->find();
        if ($institutions_id['affiliation']) {
            $result = $institutions_id['affiliation'];
        } else {
            $result = 0;
        }
        return $result;
    }


}
