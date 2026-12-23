<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateManagedAgentResponseBody\data\memory;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateManagedAgentResponseBody\data\memory\scope\mapping;

class scope extends Model
{
    /**
     * @var mapping
     */
    public $mapping;

    /**
     * @var string
     */
    public $mode;
    protected $_name = [
        'mapping' => 'mapping',
        'mode' => 'mode',
    ];

    public function validate()
    {
        if (null !== $this->mapping) {
            $this->mapping->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mapping) {
            $res['mapping'] = null !== $this->mapping ? $this->mapping->toArray($noStream) : $this->mapping;
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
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
        if (isset($map['mapping'])) {
            $model->mapping = mapping::fromMap($map['mapping']);
        }

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        return $model;
    }
}
