<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\InitSasPostPaidAsyncRequest\instances;

class InitSasPostPaidAsyncRequest extends Model
{
    /**
     * @var int
     */
    public $autoBind;

    /**
     * @var int
     */
    public $autoCloseSwitch;

    /**
     * @var instances[]
     */
    public $instances;

    /**
     * @var bool
     */
    public $isTrial;
    protected $_name = [
        'autoBind' => 'AutoBind',
        'autoCloseSwitch' => 'AutoCloseSwitch',
        'instances' => 'Instances',
        'isTrial' => 'IsTrial',
    ];

    public function validate()
    {
        if (\is_array($this->instances)) {
            Model::validateArray($this->instances);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoBind) {
            $res['AutoBind'] = $this->autoBind;
        }

        if (null !== $this->autoCloseSwitch) {
            $res['AutoCloseSwitch'] = $this->autoCloseSwitch;
        }

        if (null !== $this->instances) {
            if (\is_array($this->instances)) {
                $res['Instances'] = [];
                $n1 = 0;
                foreach ($this->instances as $item1) {
                    $res['Instances'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->isTrial) {
            $res['IsTrial'] = $this->isTrial;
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
        if (isset($map['AutoBind'])) {
            $model->autoBind = $map['AutoBind'];
        }

        if (isset($map['AutoCloseSwitch'])) {
            $model->autoCloseSwitch = $map['AutoCloseSwitch'];
        }

        if (isset($map['Instances'])) {
            if (!empty($map['Instances'])) {
                $model->instances = [];
                $n1 = 0;
                foreach ($map['Instances'] as $item1) {
                    $model->instances[$n1] = instances::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['IsTrial'])) {
            $model->isTrial = $map['IsTrial'];
        }

        return $model;
    }
}
