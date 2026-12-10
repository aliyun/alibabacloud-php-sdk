<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering\items;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning\peering\items\issue\conflicts;

class issue extends Model
{
    /**
     * @var string
     */
    public $action;

    /**
     * @var string
     */
    public $code;

    /**
     * @var conflicts[]
     */
    public $conflicts;

    /**
     * @var string
     */
    public $diagnosticId;

    /**
     * @var string
     */
    public $failedAt;

    /**
     * @var string
     */
    public $item;

    /**
     * @var int
     */
    public $requiredPrefix;
    protected $_name = [
        'action' => 'Action',
        'code' => 'Code',
        'conflicts' => 'Conflicts',
        'diagnosticId' => 'DiagnosticId',
        'failedAt' => 'FailedAt',
        'item' => 'Item',
        'requiredPrefix' => 'RequiredPrefix',
    ];

    public function validate()
    {
        if (\is_array($this->conflicts)) {
            Model::validateArray($this->conflicts);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->action) {
            $res['Action'] = $this->action;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->conflicts) {
            if (\is_array($this->conflicts)) {
                $res['Conflicts'] = [];
                $n1 = 0;
                foreach ($this->conflicts as $item1) {
                    $res['Conflicts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->diagnosticId) {
            $res['DiagnosticId'] = $this->diagnosticId;
        }

        if (null !== $this->failedAt) {
            $res['FailedAt'] = $this->failedAt;
        }

        if (null !== $this->item) {
            $res['Item'] = $this->item;
        }

        if (null !== $this->requiredPrefix) {
            $res['RequiredPrefix'] = $this->requiredPrefix;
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
        if (isset($map['Action'])) {
            $model->action = $map['Action'];
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Conflicts'])) {
            if (!empty($map['Conflicts'])) {
                $model->conflicts = [];
                $n1 = 0;
                foreach ($map['Conflicts'] as $item1) {
                    $model->conflicts[$n1] = conflicts::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DiagnosticId'])) {
            $model->diagnosticId = $map['DiagnosticId'];
        }

        if (isset($map['FailedAt'])) {
            $model->failedAt = $map['FailedAt'];
        }

        if (isset($map['Item'])) {
            $model->item = $map['Item'];
        }

        if (isset($map['RequiredPrefix'])) {
            $model->requiredPrefix = $map['RequiredPrefix'];
        }

        return $model;
    }
}
