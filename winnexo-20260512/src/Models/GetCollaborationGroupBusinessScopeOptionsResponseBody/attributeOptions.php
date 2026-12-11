<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetCollaborationGroupBusinessScopeOptionsResponseBody\attributeOptions\attributes;

class attributeOptions extends Model
{
    /**
     * @var attributes[]
     */
    public $attributes;

    /**
     * @var int
     */
    public $forbiddenCount;

    /**
     * @var string[]
     */
    public $selectedAttributeNames;

    /**
     * @var int
     */
    public $selectedCount;

    /**
     * @var string
     */
    public $targetDisplayName;

    /**
     * @var string
     */
    public $targetKind;

    /**
     * @var string
     */
    public $targetName;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'attributes' => 'attributes',
        'forbiddenCount' => 'forbiddenCount',
        'selectedAttributeNames' => 'selectedAttributeNames',
        'selectedCount' => 'selectedCount',
        'targetDisplayName' => 'targetDisplayName',
        'targetKind' => 'targetKind',
        'targetName' => 'targetName',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->attributes)) {
            Model::validateArray($this->attributes);
        }
        if (\is_array($this->selectedAttributeNames)) {
            Model::validateArray($this->selectedAttributeNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributes) {
            if (\is_array($this->attributes)) {
                $res['attributes'] = [];
                $n1 = 0;
                foreach ($this->attributes as $item1) {
                    $res['attributes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->forbiddenCount) {
            $res['forbiddenCount'] = $this->forbiddenCount;
        }

        if (null !== $this->selectedAttributeNames) {
            if (\is_array($this->selectedAttributeNames)) {
                $res['selectedAttributeNames'] = [];
                $n1 = 0;
                foreach ($this->selectedAttributeNames as $item1) {
                    $res['selectedAttributeNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->selectedCount) {
            $res['selectedCount'] = $this->selectedCount;
        }

        if (null !== $this->targetDisplayName) {
            $res['targetDisplayName'] = $this->targetDisplayName;
        }

        if (null !== $this->targetKind) {
            $res['targetKind'] = $this->targetKind;
        }

        if (null !== $this->targetName) {
            $res['targetName'] = $this->targetName;
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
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
        if (isset($map['attributes'])) {
            if (!empty($map['attributes'])) {
                $model->attributes = [];
                $n1 = 0;
                foreach ($map['attributes'] as $item1) {
                    $model->attributes[$n1] = attributes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['forbiddenCount'])) {
            $model->forbiddenCount = $map['forbiddenCount'];
        }

        if (isset($map['selectedAttributeNames'])) {
            if (!empty($map['selectedAttributeNames'])) {
                $model->selectedAttributeNames = [];
                $n1 = 0;
                foreach ($map['selectedAttributeNames'] as $item1) {
                    $model->selectedAttributeNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['selectedCount'])) {
            $model->selectedCount = $map['selectedCount'];
        }

        if (isset($map['targetDisplayName'])) {
            $model->targetDisplayName = $map['targetDisplayName'];
        }

        if (isset($map['targetKind'])) {
            $model->targetKind = $map['targetKind'];
        }

        if (isset($map['targetName'])) {
            $model->targetName = $map['targetName'];
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
