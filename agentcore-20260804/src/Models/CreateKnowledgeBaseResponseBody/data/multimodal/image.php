<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateKnowledgeBaseResponseBody\data\multimodal;

use AlibabaCloud\Dara\Model;

class image extends Model
{
    /**
     * @var string
     */
    public $chunkStrategy;

    /**
     * @var int
     */
    public $embeddingDimension;

    /**
     * @var string
     */
    public $embeddingModel;
    protected $_name = [
        'chunkStrategy' => 'chunkStrategy',
        'embeddingDimension' => 'embeddingDimension',
        'embeddingModel' => 'embeddingModel',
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

        if (null !== $this->embeddingDimension) {
            $res['embeddingDimension'] = $this->embeddingDimension;
        }

        if (null !== $this->embeddingModel) {
            $res['embeddingModel'] = $this->embeddingModel;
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

        if (isset($map['embeddingDimension'])) {
            $model->embeddingDimension = $map['embeddingDimension'];
        }

        if (isset($map['embeddingModel'])) {
            $model->embeddingModel = $map['embeddingModel'];
        }

        return $model;
    }
}
