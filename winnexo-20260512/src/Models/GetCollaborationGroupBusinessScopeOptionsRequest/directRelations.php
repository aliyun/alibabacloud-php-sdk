<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsRequest;

use AlibabaCloud\Dara\Model;

class directRelations extends Model
{
    /**
     * @var string[]
     */
    public $relationPath;

    /**
     * @var string
     */
    public $targetObjectType;
    protected $_name = [
        'relationPath' => 'relationPath',
        'targetObjectType' => 'targetObjectType',
    ];

    public function validate()
    {
        if (\is_array($this->relationPath)) {
            Model::validateArray($this->relationPath);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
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

        return $model;
    }
}
