<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class DescribeSasLeftConditionRequest extends Model
{
    /**
     * @var string
     */
    public $conditionType;

    /**
     * @var string
     */
    public $filterConditions;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $sourceIp;
    protected $_name = [
        'conditionType' => 'ConditionType',
        'filterConditions' => 'FilterConditions',
        'lang' => 'Lang',
        'sourceIp' => 'SourceIp',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conditionType) {
            $res['ConditionType'] = $this->conditionType;
        }

        if (null !== $this->filterConditions) {
            $res['FilterConditions'] = $this->filterConditions;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->sourceIp) {
            $res['SourceIp'] = $this->sourceIp;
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
        if (isset($map['ConditionType'])) {
            $model->conditionType = $map['ConditionType'];
        }

        if (isset($map['FilterConditions'])) {
            $model->filterConditions = $map['FilterConditions'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['SourceIp'])) {
            $model->sourceIp = $map['SourceIp'];
        }

        return $model;
    }
}
