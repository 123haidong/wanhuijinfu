<?php
namespace app\admin\service;

use JPush\Client;

class MsgPush
{
    // appkey
    private $_app_key;
    // master_secret,
    private $_master_secret;
    // $_push_client
    private $_push_client = null;

    // 构造函数--初始化数据
    public function __construct()
    {
        $this->_app_key = config('msgpush.app_key');
        $this->_master_secret = config('msgpush.master_secret');
        $this->_push_client = new Client($this->_app_key, $this->_master_secret);
    }

    // 将json格式转换成数组格式
    function json_array($result)
    {
        $result_json = json_encode($result);
        return json_decode($result_json, true);
    }

    // 获取alias和tags
    public function getDevices($registrationID)
    {
        $result = $this->_push_client->device()->getDevices($registrationID);

        return $result;
    }

    // 添加tags
    public function addTags($registrationID, $tags)
    {
        $result = $this->_push_client->device()->addTags($registrationID, $tags);

        return $result;
    }

    // 移除tags
    public function removeTags($registrationID, $tags)
    {
        $result = $this->_push_client->device()->removeTags($registrationID, $tags);

        return $result;
    }

    // 标签推送
    public function pushTag($tag, $content)
    {
        $tags = implode(",", $tag);

        $result = $this->_push_client->push()
            ->setPlatform(array(
            'ios',
            'android'
        ))
            ->addTag($tags)
            ->iosNotification($content,['sound'=>'default','badge'=>'+1'])
            ->setNotificationAlert($content)
            ->send();

        return $this->json_array($result);
    }



    //添加addAlias
    public function addAlias($registration_id, $alias)
    {
        $result = $this->_push_client->device()->updateAlias($registration_id, $alias);
        return $result;
    }

    // 别名推送
    public function pushAlias($userids, $content)
    {
        $alias = implode(",", $userids);
        $result = $this->_push_client->push()
            ->setPlatform(array(
            'ios',
            'android'
        ))
            ->addAlias($alias)
            ->iosNotification($content,['sound'=>'default','badge'=>'+1'])
            ->setNotificationAlert($content)
            ->send();

        return $this->json_array($result);
    }

    // 向所有设备推送消息（用于开发阶段的测试）
   public function sendNotifyAll($message)
    {
        $message = "测试推送所有设备";
        $result = $this->_push_client->push()
            ->setPlatform('all')
            ->addAllAudience()
            ->iosNotification($message,['sound'=>'default','badge'=>'+1'])
            ->setNotificationAlert($message)
            ->send();
        return $this->json_array($result);
    }


    public function pushSingleMsg($pid, $title, $msg)
    {
        $partners = db('partner')->where('id', $pid)->find();
        if(empty($partners['regid'])){
            return;
        }
        $tag = array(
            $partners['regid']
        );
        $pusresult = $this->pushTag($tag, $msg);
        if($pusresult['http_code'] == 200) {
            $insertData = [
                'partner_id' => $pid,
                'add_time' => time(),
                'type' => '1',
                'title' => $title,
                'notice' => $msg,
                'read_statu' => '0'
            ];
            $insertResult = db('notice')->insert($insertData);
            if ($insertResult) {
                return [
                    'code' => 200,
                    'msg' => '发送推送通知成功！'
                ];
            } else {
                return [
                    'code' => 200,
                    'msg' => '发送推送通知成功,插入数据库失败！'
                ];
            }
        }
        return [
            'code' => 400,
            'msg' => '发送推送通知成失败！'
        ];
    }
}