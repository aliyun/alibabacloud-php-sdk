<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetIntegrationPolicyResponseBody\policy\bindResource;

use AlibabaCloud\Dara\Model;

class apiServerAccess extends Model
{
    /**
     * @var string
     */
    public $aclType;

    /**
     * @var bool
     */
    public $controlPlaneAccessible;

    /**
     * @var bool
     */
    public $dataPlaneAccessible;

    /**
     * @var string[]
     */
    public $entries;

    /**
     * @var string
     */
    public $loadBalancerId;
    protected $_name = [
        'aclType' => 'aclType',
        'controlPlaneAccessible' => 'controlPlaneAccessible',
        'dataPlaneAccessible' => 'dataPlaneAccessible',
        'entries' => 'entries',
        'loadBalancerId' => 'loadBalancerId',
    ];

    public function validate()
    {
        if (\is_array($this->entries)) {
            Model::validateArray($this->entries);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aclType) {
            $res['aclType'] = $this->aclType;
        }

        if (null !== $this->controlPlaneAccessible) {
            $res['controlPlaneAccessible'] = $this->controlPlaneAccessible;
        }

        if (null !== $this->dataPlaneAccessible) {
            $res['dataPlaneAccessible'] = $this->dataPlaneAccessible;
        }

        if (null !== $this->entries) {
            if (\is_array($this->entries)) {
                $res['entries'] = [];
                $n1 = 0;
                foreach ($this->entries as $item1) {
                    $res['entries'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->loadBalancerId) {
            $res['loadBalancerId'] = $this->loadBalancerId;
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
        if (isset($map['aclType'])) {
            $model->aclType = $map['aclType'];
        }

        if (isset($map['controlPlaneAccessible'])) {
            $model->controlPlaneAccessible = $map['controlPlaneAccessible'];
        }

        if (isset($map['dataPlaneAccessible'])) {
            $model->dataPlaneAccessible = $map['dataPlaneAccessible'];
        }

        if (isset($map['entries'])) {
            if (!empty($map['entries'])) {
                $model->entries = [];
                $n1 = 0;
                foreach ($map['entries'] as $item1) {
                    $model->entries[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['loadBalancerId'])) {
            $model->loadBalancerId = $map['loadBalancerId'];
        }

        return $model;
    }
}
