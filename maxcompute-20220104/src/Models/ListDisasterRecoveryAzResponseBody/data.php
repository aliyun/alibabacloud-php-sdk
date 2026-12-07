<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListDisasterRecoveryAzResponseBody\data\disasterRecoveriesAvailableZones;

class data extends Model
{
    /**
     * @var disasterRecoveriesAvailableZones[]
     */
    public $disasterRecoveriesAvailableZones;
    protected $_name = [
        'disasterRecoveriesAvailableZones' => 'disasterRecoveriesAvailableZones',
    ];

    public function validate()
    {
        if (\is_array($this->disasterRecoveriesAvailableZones)) {
            Model::validateArray($this->disasterRecoveriesAvailableZones);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->disasterRecoveriesAvailableZones) {
            if (\is_array($this->disasterRecoveriesAvailableZones)) {
                $res['disasterRecoveriesAvailableZones'] = [];
                $n1 = 0;
                foreach ($this->disasterRecoveriesAvailableZones as $item1) {
                    $res['disasterRecoveriesAvailableZones'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['disasterRecoveriesAvailableZones'])) {
            if (!empty($map['disasterRecoveriesAvailableZones'])) {
                $model->disasterRecoveriesAvailableZones = [];
                $n1 = 0;
                foreach ($map['disasterRecoveriesAvailableZones'] as $item1) {
                    $model->disasterRecoveriesAvailableZones[$n1] = disasterRecoveriesAvailableZones::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
