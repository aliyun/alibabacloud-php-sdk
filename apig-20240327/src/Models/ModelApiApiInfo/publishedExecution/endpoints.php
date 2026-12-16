<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\ModelApiApiInfo\publishedExecution\endpoints\entries;

class endpoints extends Model
{
    /**
     * @var string
     */
    public $deliveryMode;

    /**
     * @var string
     */
    public $endpoint;

    /**
     * @var entries[]
     */
    public $entries;
    protected $_name = [
        'deliveryMode' => 'deliveryMode',
        'endpoint' => 'endpoint',
        'entries' => 'entries',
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
        if (null !== $this->deliveryMode) {
            $res['deliveryMode'] = $this->deliveryMode;
        }

        if (null !== $this->endpoint) {
            $res['endpoint'] = $this->endpoint;
        }

        if (null !== $this->entries) {
            if (\is_array($this->entries)) {
                $res['entries'] = [];
                $n1 = 0;
                foreach ($this->entries as $item1) {
                    $res['entries'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['deliveryMode'])) {
            $model->deliveryMode = $map['deliveryMode'];
        }

        if (isset($map['endpoint'])) {
            $model->endpoint = $map['endpoint'];
        }

        if (isset($map['entries'])) {
            if (!empty($map['entries'])) {
                $model->entries = [];
                $n1 = 0;
                foreach ($map['entries'] as $item1) {
                    $model->entries[$n1] = entries::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
