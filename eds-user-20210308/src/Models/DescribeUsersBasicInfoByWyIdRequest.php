<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class DescribeUsersBasicInfoByWyIdRequest extends Model
{
    /**
     * @var string
     */
    public $businessChannel;

    /**
     * @var string[]
     */
    public $wyIds;
    protected $_name = [
        'businessChannel' => 'BusinessChannel',
        'wyIds' => 'WyIds',
    ];

    public function validate()
    {
        if (\is_array($this->wyIds)) {
            Model::validateArray($this->wyIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessChannel) {
            $res['BusinessChannel'] = $this->businessChannel;
        }

        if (null !== $this->wyIds) {
            if (\is_array($this->wyIds)) {
                $res['WyIds'] = [];
                $n1 = 0;
                foreach ($this->wyIds as $item1) {
                    $res['WyIds'][$n1] = $item1;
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
        if (isset($map['BusinessChannel'])) {
            $model->businessChannel = $map['BusinessChannel'];
        }

        if (isset($map['WyIds'])) {
            if (!empty($map['WyIds'])) {
                $model->wyIds = [];
                $n1 = 0;
                foreach ($map['WyIds'] as $item1) {
                    $model->wyIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
