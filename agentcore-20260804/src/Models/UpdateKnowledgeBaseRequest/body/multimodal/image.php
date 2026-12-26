<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateKnowledgeBaseRequest\body\multimodal;

use AlibabaCloud\Dara\Model;

class image extends Model
{
    /**
     * @var string
     */
    public $chunkStrategy;
    protected $_name = [
        'chunkStrategy' => 'chunkStrategy',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->chunkStrategy) {
            $res['chunkStrategy'] = $this->chunkStrategy;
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
        if (isset($map['chunkStrategy'])) {
            $model->chunkStrategy = $map['chunkStrategy'];
        }

        return $model;
    }
}
