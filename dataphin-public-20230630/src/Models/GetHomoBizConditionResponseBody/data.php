<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetHomoBizConditionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetHomoBizConditionResponseBody\data\derivedBizConditionGroups;

class data extends Model
{
    /**
     * @var derivedBizConditionGroups[]
     */
    public $derivedBizConditionGroups;
    protected $_name = [
        'derivedBizConditionGroups' => 'DerivedBizConditionGroups',
    ];

    public function validate()
    {
        if (\is_array($this->derivedBizConditionGroups)) {
            Model::validateArray($this->derivedBizConditionGroups);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->derivedBizConditionGroups) {
            if (\is_array($this->derivedBizConditionGroups)) {
                $res['DerivedBizConditionGroups'] = [];
                $n1 = 0;
                foreach ($this->derivedBizConditionGroups as $item1) {
                    $res['DerivedBizConditionGroups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['DerivedBizConditionGroups'])) {
            if (!empty($map['DerivedBizConditionGroups'])) {
                $model->derivedBizConditionGroups = [];
                $n1 = 0;
                foreach ($map['DerivedBizConditionGroups'] as $item1) {
                    $model->derivedBizConditionGroups[$n1] = derivedBizConditionGroups::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
