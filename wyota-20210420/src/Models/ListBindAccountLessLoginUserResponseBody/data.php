<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models\ListBindAccountLessLoginUserResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Wyota\V20210420\Models\ListBindAccountLessLoginUserResponseBody\data\clients;

class data extends Model
{
    /**
     * @var int
     */
    public $bindCount;

    /**
     * @var clients[]
     */
    public $clients;

    /**
     * @var string
     */
    public $endUserId;

    /**
     * @var bool
     */
    public $isBindDevice;

    /**
     * @var string
     */
    public $userType;
    protected $_name = [
        'bindCount' => 'BindCount',
        'clients' => 'Clients',
        'endUserId' => 'EndUserId',
        'isBindDevice' => 'IsBindDevice',
        'userType' => 'UserType',
    ];

    public function validate()
    {
        if (\is_array($this->clients)) {
            Model::validateArray($this->clients);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bindCount) {
            $res['BindCount'] = $this->bindCount;
        }

        if (null !== $this->clients) {
            if (\is_array($this->clients)) {
                $res['Clients'] = [];
                $n1 = 0;
                foreach ($this->clients as $item1) {
                    $res['Clients'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->endUserId) {
            $res['EndUserId'] = $this->endUserId;
        }

        if (null !== $this->isBindDevice) {
            $res['IsBindDevice'] = $this->isBindDevice;
        }

        if (null !== $this->userType) {
            $res['UserType'] = $this->userType;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['BindCount'])) {
            $model->bindCount = $map['BindCount'];
        }

        if (isset($map['Clients'])) {
            if (!empty($map['Clients'])) {
                $model->clients = [];
                $n1 = 0;
                foreach ($map['Clients'] as $item1) {
                    $model->clients[$n1] = clients::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['EndUserId'])) {
            $model->endUserId = $map['EndUserId'];
        }

        if (isset($map['IsBindDevice'])) {
            $model->isBindDevice = $map['IsBindDevice'];
        }

        if (isset($map['UserType'])) {
            $model->userType = $map['UserType'];
        }

        return $model;
    }
}
