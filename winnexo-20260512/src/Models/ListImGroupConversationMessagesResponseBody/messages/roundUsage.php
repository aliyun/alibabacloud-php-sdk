<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListImGroupConversationMessagesResponseBody\messages;

use AlibabaCloud\Dara\Model;

class roundUsage extends Model
{
    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $totalCreditCost;

    /**
     * @var string[]
     */
    public $usedModels;
    protected $_name = [
        'status' => 'status',
        'totalCreditCost' => 'totalCreditCost',
        'usedModels' => 'usedModels',
    ];

    public function validate()
    {
        if (\is_array($this->usedModels)) {
            Model::validateArray($this->usedModels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->totalCreditCost) {
            $res['totalCreditCost'] = $this->totalCreditCost;
        }

        if (null !== $this->usedModels) {
            if (\is_array($this->usedModels)) {
                $res['usedModels'] = [];
                $n1 = 0;
                foreach ($this->usedModels as $item1) {
                    $res['usedModels'][$n1] = $item1;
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
        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['totalCreditCost'])) {
            $model->totalCreditCost = $map['totalCreditCost'];
        }

        if (isset($map['usedModels'])) {
            if (!empty($map['usedModels'])) {
                $model->usedModels = [];
                $n1 = 0;
                foreach ($map['usedModels'] as $item1) {
                    $model->usedModels[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
