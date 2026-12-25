<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\attributeList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\childDims;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\dimDTO;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDimTableResponseBody\data\parentDim;

class data extends Model
{
    /**
     * @var attributeList[]
     */
    public $attributeList;

    /**
     * @var childDims[]
     */
    public $childDims;

    /**
     * @var dimDTO
     */
    public $dimDTO;

    /**
     * @var string
     */
    public $logicalTableScheduleConfigJson;

    /**
     * @var parentDim
     */
    public $parentDim;
    protected $_name = [
        'attributeList' => 'AttributeList',
        'childDims' => 'ChildDims',
        'dimDTO' => 'DimDTO',
        'logicalTableScheduleConfigJson' => 'LogicalTableScheduleConfigJson',
        'parentDim' => 'ParentDim',
    ];

    public function validate()
    {
        if (\is_array($this->attributeList)) {
            Model::validateArray($this->attributeList);
        }
        if (\is_array($this->childDims)) {
            Model::validateArray($this->childDims);
        }
        if (null !== $this->dimDTO) {
            $this->dimDTO->validate();
        }
        if (null !== $this->parentDim) {
            $this->parentDim->validate();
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

        if (null !== $this->childDims) {
            if (\is_array($this->childDims)) {
                $res['ChildDims'] = [];
                $n1 = 0;
                foreach ($this->childDims as $item1) {
                    $res['ChildDims'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dimDTO) {
            $res['DimDTO'] = null !== $this->dimDTO ? $this->dimDTO->toArray($noStream) : $this->dimDTO;
        }

        if (null !== $this->logicalTableScheduleConfigJson) {
            $res['LogicalTableScheduleConfigJson'] = $this->logicalTableScheduleConfigJson;
        }

        if (null !== $this->parentDim) {
            $res['ParentDim'] = null !== $this->parentDim ? $this->parentDim->toArray($noStream) : $this->parentDim;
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

        if (isset($map['ChildDims'])) {
            if (!empty($map['ChildDims'])) {
                $model->childDims = [];
                $n1 = 0;
                foreach ($map['ChildDims'] as $item1) {
                    $model->childDims[$n1] = childDims::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DimDTO'])) {
            $model->dimDTO = dimDTO::fromMap($map['DimDTO']);
        }

        if (isset($map['LogicalTableScheduleConfigJson'])) {
            $model->logicalTableScheduleConfigJson = $map['LogicalTableScheduleConfigJson'];
        }

        if (isset($map['ParentDim'])) {
            $model->parentDim = parentDim::fromMap($map['ParentDim']);
        }

        return $model;
    }
}
