<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210\Models;

use AlibabaCloud\Dara\Model;

class QueryPayAsYouGoQuotaRuleRequest extends Model
{
    /**
     * @var string
     */
    public $accSubObjType;

    /**
     * @var string[]
     */
    public $accSubObjValues;

    /**
     * @var string
     */
    public $billTime;
    protected $_name = [
        'accSubObjType' => 'accSubObjType',
        'accSubObjValues' => 'accSubObjValues',
        'billTime' => 'billTime',
    ];

    public function validate()
    {
        if (\is_array($this->accSubObjValues)) {
            Model::validateArray($this->accSubObjValues);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accSubObjType) {
            $res['accSubObjType'] = $this->accSubObjType;
        }

        if (null !== $this->accSubObjValues) {
            if (\is_array($this->accSubObjValues)) {
                $res['accSubObjValues'] = [];
                $n1 = 0;
                foreach ($this->accSubObjValues as $item1) {
                    $res['accSubObjValues'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->billTime) {
            $res['billTime'] = $this->billTime;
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
        if (isset($map['accSubObjType'])) {
            $model->accSubObjType = $map['accSubObjType'];
        }

        if (isset($map['accSubObjValues'])) {
            if (!empty($map['accSubObjValues'])) {
                $model->accSubObjValues = [];
                $n1 = 0;
                foreach ($map['accSubObjValues'] as $item1) {
                    $model->accSubObjValues[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['billTime'])) {
            $model->billTime = $map['billTime'];
        }

        return $model;
    }
}
