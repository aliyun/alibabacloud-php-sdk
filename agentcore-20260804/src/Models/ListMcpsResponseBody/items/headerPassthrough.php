<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\ListMcpsResponseBody\items;

use AlibabaCloud\Dara\Model;

class headerPassthrough extends Model
{
    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string[]
     */
    public $headerNames;
    protected $_name = [
        'enabled' => 'enabled',
        'headerNames' => 'headerNames',
    ];

    public function validate()
    {
        if (\is_array($this->headerNames)) {
            Model::validateArray($this->headerNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->headerNames) {
            if (\is_array($this->headerNames)) {
                $res['headerNames'] = [];
                $n1 = 0;
                foreach ($this->headerNames as $item1) {
                    $res['headerNames'][$n1] = $item1;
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
        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['headerNames'])) {
            if (!empty($map['headerNames'])) {
                $model->headerNames = [];
                $n1 = 0;
                foreach ($map['headerNames'] as $item1) {
                    $model->headerNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
