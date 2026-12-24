<?php

namespace app\api\client\controller;

use support\Request;
use support\think\Db;

class UsersController
{
    public function index(Request $request)
    {
        $users = Db::name('users')->select();
        return result(200, '获取用户成功', $users);
    }

    public function add(Request $request)
    {
        Db::name('users')->save(['name' => 'woaiwhr001', 'age' => 35]);
        return result(200, '添加用户成功');
    }
}
