<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet;

use AlibabaCloud\Dara\Model;

class resourceRetentionOptions extends Model
{
    /**
     * @var string
     */
    public $importImageRetentionStrategy;
    protected $_name = [
        'importImageRetentionStrategy' => 'ImportImageRetentionStrategy',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->importImageRetentionStrategy) {
            $res['ImportImageRetentionStrategy'] = $this->importImageRetentionStrategy;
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
        if (isset($map['ImportImageRetentionStrategy'])) {
            $model->importImageRetentionStrategy = $map['ImportImageRetentionStrategy'];
        }

        return $model;
    }
}
