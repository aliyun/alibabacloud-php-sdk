<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\attributeList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO;

class data extends Model
{
    /**
     * @var attributeList[]
     */
    public $attributeList;

    /**
     * @var factTableDTO
     */
    public $factTableDTO;

    /**
     * @var string
     */
    public $logicalTableScheduleConfigJson;
    protected $_name = [
        'attributeList' => 'AttributeList',
        'factTableDTO' => 'FactTableDTO',
        'logicalTableScheduleConfigJson' => 'LogicalTableScheduleConfigJson',
    ];

    public function validate()
    {
        if (\is_array($this->attributeList)) {
            Model::validateArray($this->attributeList);
        }
        if (null !== $this->factTableDTO) {
            $this->factTableDTO->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeList) {
            if (\is_array($this->attributeList)) {
                $res['AttributeList'] = [];
                $n1 = 0;
                foreach ($this->attributeList as $item1) {
                    $res['AttributeList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->factTableDTO) {
            $res['FactTableDTO'] = null !== $this->factTableDTO ? $this->factTableDTO->toArray($noStream) : $this->factTableDTO;
        }

        if (null !== $this->logicalTableScheduleConfigJson) {
            $res['LogicalTableScheduleConfigJson'] = $this->logicalTableScheduleConfigJson;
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
        if (isset($map['AttributeList'])) {
            if (!empty($map['AttributeList'])) {
                $model->attributeList = [];
                $n1 = 0;
                foreach ($map['AttributeList'] as $item1) {
                    $model->attributeList[$n1] = attributeList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['FactTableDTO'])) {
            $model->factTableDTO = factTableDTO::fromMap($map['FactTableDTO']);
        }

        if (isset($map['LogicalTableScheduleConfigJson'])) {
            $model->logicalTableScheduleConfigJson = $map['LogicalTableScheduleConfigJson'];
        }

        return $model;
    }
}
