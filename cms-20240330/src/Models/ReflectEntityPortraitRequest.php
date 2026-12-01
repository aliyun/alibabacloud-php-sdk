<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ReflectEntityPortraitRequest extends Model
{
    /**
     * @var string
     */
    public $dimension;

    /**
     * @var int
     */
    public $maxTokens;

    /**
     * @var string
     */
    public $question;

    /**
     * @var mixed[]
     */
    public $responseSchema;
    protected $_name = [
        'dimension' => 'dimension',
        'maxTokens' => 'maxTokens',
        'question' => 'question',
        'responseSchema' => 'responseSchema',
    ];

    public function validate()
    {
        if (\is_array($this->responseSchema)) {
            Model::validateArray($this->responseSchema);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->maxTokens) {
            $res['maxTokens'] = $this->maxTokens;
        }

        if (null !== $this->question) {
            $res['question'] = $this->question;
        }

        if (null !== $this->responseSchema) {
            if (\is_array($this->responseSchema)) {
                $res['responseSchema'] = [];
                foreach ($this->responseSchema as $key1 => $value1) {
                    $res['responseSchema'][$key1] = $value1;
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
        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['maxTokens'])) {
            $model->maxTokens = $map['maxTokens'];
        }

        if (isset($map['question'])) {
            $model->question = $map['question'];
        }

        if (isset($map['responseSchema'])) {
            if (!empty($map['responseSchema'])) {
                $model->responseSchema = [];
                foreach ($map['responseSchema'] as $key1 => $value1) {
                    $model->responseSchema[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
