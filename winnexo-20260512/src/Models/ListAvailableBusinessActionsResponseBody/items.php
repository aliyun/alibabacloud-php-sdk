<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAvailableBusinessActionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListAvailableBusinessActionsResponseBody\items\targetRefs;

class items extends Model
{
    /**
     * @var string
     */
    public $actionId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var bool
     */
    public $matched;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string[]
     */
    public $operationKinds;

    /**
     * @var int
     */
    public $publishedVersion;

    /**
     * @var int
     */
    public $rank;

    /**
     * @var targetRefs[]
     */
    public $targetRefs;
    protected $_name = [
        'actionId' => 'actionId',
        'description' => 'description',
        'matched' => 'matched',
        'name' => 'name',
        'operationKinds' => 'operationKinds',
        'publishedVersion' => 'publishedVersion',
        'rank' => 'rank',
        'targetRefs' => 'targetRefs',
    ];

    public function validate()
    {
        if (\is_array($this->operationKinds)) {
            Model::validateArray($this->operationKinds);
        }
        if (\is_array($this->targetRefs)) {
            Model::validateArray($this->targetRefs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionId) {
            $res['actionId'] = $this->actionId;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->matched) {
            $res['matched'] = $this->matched;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->operationKinds) {
            if (\is_array($this->operationKinds)) {
                $res['operationKinds'] = [];
                $n1 = 0;
                foreach ($this->operationKinds as $item1) {
                    $res['operationKinds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->publishedVersion) {
            $res['publishedVersion'] = $this->publishedVersion;
        }

        if (null !== $this->rank) {
            $res['rank'] = $this->rank;
        }

        if (null !== $this->targetRefs) {
            if (\is_array($this->targetRefs)) {
                $res['targetRefs'] = [];
                $n1 = 0;
                foreach ($this->targetRefs as $item1) {
                    $res['targetRefs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['actionId'])) {
            $model->actionId = $map['actionId'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['matched'])) {
            $model->matched = $map['matched'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['operationKinds'])) {
            if (!empty($map['operationKinds'])) {
                $model->operationKinds = [];
                $n1 = 0;
                foreach ($map['operationKinds'] as $item1) {
                    $model->operationKinds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['publishedVersion'])) {
            $model->publishedVersion = $map['publishedVersion'];
        }

        if (isset($map['rank'])) {
            $model->rank = $map['rank'];
        }

        if (isset($map['targetRefs'])) {
            if (!empty($map['targetRefs'])) {
                $model->targetRefs = [];
                $n1 = 0;
                foreach ($map['targetRefs'] as $item1) {
                    $model->targetRefs[$n1] = targetRefs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
