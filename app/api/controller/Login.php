<?php

namespace app\api\controller;

use think\Db;
use think\Session;
use app\Base;

class Login extends Base
{

    /**
     * @return \think\response\Json
     * 用户登录接口
     */
    public function login()
    {
        $return = $this->checkdata("PartnerLogin");
        if ($return["code"] === "000000") {
            $data = $return["data"];
            $data['password'] = substr(MD5(input('param.password')), 0, -2);
            $where = array("password" => $data['password'], "telephone" => $data['telephone'], 'state_id' => 1);
            //根据用户的电话和密码查询id和邀请码
            $user = Db::name('partner')->where($where)->field('investment_id as investments_id,id,type,affiliation,level,name')->find();
            if ($user) {
                Session::set('cj_PARTNER', $user);
                $return["returndata"]["id"] = $user["id"];
                $return["returndata"]["telephone"] = $data['telephone'];
            } else {
                $return["code"] = "000009";
                $return["message"] = "账号密码不正确";
            }
        }
        header("Access-Control-Allow-Origin: *");
        return $this->tojson($return);
    }

    /**
     * @return \think\response\Json
     * 用户登录接口(测试)
     */
    public function logins()
    {
        $data = input('post.');
        //1.获取参数
        //2.添加进数据表
        $partner = Db::name('partners')->insert(array('telephone' => $data['telephone'], 'password' => $data['password'], 'add_time' => date("Y-m-d H:i:s")));
        if ($partner) {
            $return["code"] = "000000";
            $return["message"] = "数据库链接成功";
        } else {
            $return["code"] = "000009";
            $return["message"] = "数据库链接失败";
        }

        header("Access-Control-Allow-Origin: *");
        return $this->tojson($return);
    }

    /**
     * @return \think\response\Json
     * 用户登录接口
     */
    public function logintest()
    {

        $return = $this->checkdata("PartnerLogin");
        if ($return["code"] === "000000") {
            $data = $return["data"];
            $data['password'] = substr(MD5(input('param.password')), 0, -2);
            $where = array("password" => $data['password'], "telephone" => $data['telephone'], 'state_id' => 1);
            //根据用户的电话和密码查询id和邀请码
            $user = Db::name('partner')->where($where)->field('id,investment_id as investments_id,id,type,affiliation,level,name,role_id')->find();
            if ($user) {
                //1.0获取用户的IP地址
                $iipp = $_SERVER["REMOTE_ADDR"];
                //1.1根据和用户IDIP查询是否存在该IP，如果存在直接通过
                $ip = Db::name('ip')->where(['partner_id' => $user['id']])->field('state_id,ip')->find();
                if (!empty($ip) && ($ip['state_id'] == 2 || $iipp == $ip['ip'])) {
                    $return["returndata"]["is_true"] = 1;
                    $return["returndata"]["id"] = $user["id"];
                    $return["returndata"]["telephone"] = $data['telephone'];
                    $return["returndata"]["column"] = $this->menuLists($user['affiliation'], $user['type'], $user['id'], $user['role_id']);
                    unset($user['role_id']);
                    Session::set('cj_PARTNER', $user);
                } else {//不存在的IP，需要验证码,前端弹窗
                    $return["returndata"]["is_true"] = 2;
                    $return["returndata"]["id"] = $user["id"];
                    $ip = Db::name('ip')->where(['partner_id' => $user['id']])->field('telephone,phone,phone_one')->find();
                    $ips[] = $data['telephone'];
                    if ($ip){
                        $ips[] = $ip['telephone'];
                        $ips[] = $ip['phone'];
                        $ips[] = $ip['phone_one'];
                    }
                    Session::set('cj_PARTNER', $user);

                    $return["returndata"]["telephone"] = $ips;
                }
            } else {
                $return["code"] = "000009";
                $return["message"] = "账号密码不正确";
            }
        }
        header("Access-Control-Allow-Origin: *");
        return $this->tojson($return);
    }

    /**
     * @return \think\response\Json
     *用户通过验证码登录
     */
    public function loginByCode()
    {

//        $return = $this->checkdata("PartnerLoginByCode");
//        if ($return["code"] === "000000") {
        $data = file_get_contents('php://input');
        $data = json_decode($data,true);
            //根据用户的电话和密码查询id和邀请码
        $return["code"] = "000000";
        $return["message"] = "数据链接成功";
            $user = Db::name('partner')->where(['id' => $data['id']])->field('id,telephone,investment_id as investments_id,id,type,affiliation,level,name,role_id')->find();
            if ($user) {
                if ($this->checkcode($data)) {
                    $return["returndata"]["id"] = $user["id"];
                    $return["returndata"]["telephone"] = $user['telephone'];
                    $return["returndata"]["column"] = $this->menuLists($user['affiliation'], $user['type'], $user['id'], $user['role_id']);
                    unset($user['role_id']);
                    Session::set('cj_PARTNER', $user);
                } else {
                    $return["code"] = "000004";
                    $return["message"] = "电话验证码不正确";
                }
//            } else {
//                $return["code"] = "000010";
//                $return["message"] = "用户不存在";
//            }
        }
        header("Access-Control-Allow-Origin: *");
        return $this->tojson($return);
    }


}