<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateVideoTaskRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateVideoTaskRequest\input\media;

class input extends Model
{
    /**
     * @var media[]
     */
    public $media;

    /**
     * @var string
     */
    public $prompt;
    protected $_name = [
        'media' => 'media',
        'prompt' => 'prompt',
    ];

    public function validate()
    {
        if (\is_array($this->media)) {
            Model::validateArray($this->media);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->media) {
            if (\is_array($this->media)) {
                $res['media'] = [];
                $n1 = 0;
                foreach ($this->media as $item1) {
                    $res['media'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->prompt) {
            $res['prompt'] = $this->prompt;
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
        if (isset($map['media'])) {
            if (!empty($map['media'])) {
                $model->media = [];
                $n1 = 0;
                foreach ($map['media'] as $item1) {
                    $model->media[$n1] = media::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['prompt'])) {
            $model->prompt = $map['prompt'];
        }

        return $model;
    }
}
