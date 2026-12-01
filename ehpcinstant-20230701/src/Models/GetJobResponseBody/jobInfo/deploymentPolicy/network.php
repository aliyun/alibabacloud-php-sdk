<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobResponseBody\jobInfo\deploymentPolicy;

use AlibabaCloud\Dara\Model;

class network extends Model
{
    /**
     * @var bool
     */
    public $enableENIMapping;

    /**
     * @var bool
     */
    public $enableExternalIpAddress;

    /**
     * @var string
     */
    public $vpcConnectionId;

    /**
     * @var string[]
     */
    public $vswitch;
    protected $_name = [
        'enableENIMapping' => 'EnableENIMapping',
        'enableExternalIpAddress' => 'EnableExternalIpAddress',
        'vpcConnectionId' => 'VpcConnectionId',
        'vswitch' => 'Vswitch',
    ];

    public function validate()
    {
        if (\is_array($this->vswitch)) {
            Model::validateArray($this->vswitch);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enableENIMapping) {
            $res['EnableENIMapping'] = $this->enableENIMapping;
        }

        if (null !== $this->enableExternalIpAddress) {
            $res['EnableExternalIpAddress'] = $this->enableExternalIpAddress;
        }

        if (null !== $this->vpcConnectionId) {
            $res['VpcConnectionId'] = $this->vpcConnectionId;
        }

        if (null !== $this->vswitch) {
            if (\is_array($this->vswitch)) {
                $res['Vswitch'] = [];
                $n1 = 0;
                foreach ($this->vswitch as $item1) {
                    $res['Vswitch'][$n1] = $item1;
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
        if (isset($map['EnableENIMapping'])) {
            $model->enableENIMapping = $map['EnableENIMapping'];
        }

        if (isset($map['EnableExternalIpAddress'])) {
            $model->enableExternalIpAddress = $map['EnableExternalIpAddress'];
        }

        if (isset($map['VpcConnectionId'])) {
            $model->vpcConnectionId = $map['VpcConnectionId'];
        }

        if (isset($map['Vswitch'])) {
            if (!empty($map['Vswitch'])) {
                $model->vswitch = [];
                $n1 = 0;
                foreach ($map['Vswitch'] as $item1) {
                    $model->vswitch[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
