<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Elasticsearch\V20170613\Models\DescribeInstanceResponseBody\result;

use AlibabaCloud\Dara\Model;

class nodeSpread extends Model
{
    /**
     * @var int
     */
    public $nodeCount;

    /**
     * @var string
     */
    public $role;

    /**
     * @var int
     */
    public $spreadCount;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'nodeCount' => 'nodeCount',
        'role' => 'role',
        'spreadCount' => 'spreadCount',
        'state' => 'state',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->nodeCount) {
            $res['nodeCount'] = $this->nodeCount;
        }

        if (null !== $this->role) {
            $res['role'] = $this->role;
        }

        if (null !== $this->spreadCount) {
            $res['spreadCount'] = $this->spreadCount;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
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
        if (isset($map['nodeCount'])) {
            $model->nodeCount = $map['nodeCount'];
        }

        if (isset($map['role'])) {
            $model->role = $map['role'];
        }

        if (isset($map['spreadCount'])) {
            $model->spreadCount = $map['spreadCount'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        return $model;
    }
}
