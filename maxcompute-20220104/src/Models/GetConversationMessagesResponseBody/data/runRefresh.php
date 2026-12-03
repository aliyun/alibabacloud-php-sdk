<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data;

use AlibabaCloud\Dara\Model;

class runRefresh extends Model
{
    /**
     * @var string[]
     */
    public $refreshedRunIds;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string[]
     */
    public $unconfirmedRunIds;
    protected $_name = [
        'refreshedRunIds' => 'refreshedRunIds',
        'status' => 'status',
        'unconfirmedRunIds' => 'unconfirmedRunIds',
    ];

    public function validate()
    {
        if (\is_array($this->refreshedRunIds)) {
            Model::validateArray($this->refreshedRunIds);
        }
        if (\is_array($this->unconfirmedRunIds)) {
            Model::validateArray($this->unconfirmedRunIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->refreshedRunIds) {
            if (\is_array($this->refreshedRunIds)) {
                $res['refreshedRunIds'] = [];
                $n1 = 0;
                foreach ($this->refreshedRunIds as $item1) {
                    $res['refreshedRunIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->unconfirmedRunIds) {
            if (\is_array($this->unconfirmedRunIds)) {
                $res['unconfirmedRunIds'] = [];
                $n1 = 0;
                foreach ($this->unconfirmedRunIds as $item1) {
                    $res['unconfirmedRunIds'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['refreshedRunIds'])) {
            if (!empty($map['refreshedRunIds'])) {
                $model->refreshedRunIds = [];
                $n1 = 0;
                foreach ($map['refreshedRunIds'] as $item1) {
                    $model->refreshedRunIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['unconfirmedRunIds'])) {
            if (!empty($map['unconfirmedRunIds'])) {
                $model->unconfirmedRunIds = [];
                $n1 = 0;
                foreach ($map['unconfirmedRunIds'] as $item1) {
                    $model->unconfirmedRunIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
