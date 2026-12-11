<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupResponseBody\businessScope;

use AlibabaCloud\Dara\Model;

class indirectRelations extends Model
{
    /**
     * @var string[]
     */
    public $attributeNames;

    /**
     * @var string[]
     */
    public $relationPath;

    /**
     * @var string
     */
    public $targetObjectType;

    /**
     * @var string
     */
    public $viaObjectType;
    protected $_name = [
        'attributeNames' => 'attributeNames',
        'relationPath' => 'relationPath',
        'targetObjectType' => 'targetObjectType',
        'viaObjectType' => 'viaObjectType',
    ];

    public function validate()
    {
        if (\is_array($this->attributeNames)) {
            Model::validateArray($this->attributeNames);
        }
        if (\is_array($this->relationPath)) {
            Model::validateArray($this->relationPath);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeNames) {
            if (\is_array($this->attributeNames)) {
                $res['attributeNames'] = [];
                $n1 = 0;
                foreach ($this->attributeNames as $item1) {
                    $res['attributeNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->relationPath) {
            if (\is_array($this->relationPath)) {
                $res['relationPath'] = [];
                $n1 = 0;
                foreach ($this->relationPath as $item1) {
                    $res['relationPath'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetObjectType) {
            $res['targetObjectType'] = $this->targetObjectType;
        }

        if (null !== $this->viaObjectType) {
            $res['viaObjectType'] = $this->viaObjectType;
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
        if (isset($map['attributeNames'])) {
            if (!empty($map['attributeNames'])) {
                $model->attributeNames = [];
                $n1 = 0;
                foreach ($map['attributeNames'] as $item1) {
                    $model->attributeNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['relationPath'])) {
            if (!empty($map['relationPath'])) {
                $model->relationPath = [];
                $n1 = 0;
                foreach ($map['relationPath'] as $item1) {
                    $model->relationPath[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['targetObjectType'])) {
            $model->targetObjectType = $map['targetObjectType'];
        }

        if (isset($map['viaObjectType'])) {
            $model->viaObjectType = $map['viaObjectType'];
        }

        return $model;
    }
}
