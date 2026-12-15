<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\ListAnalyzersResponseBody\analyzers;

use AlibabaCloud\Dara\Model;

class lastAnalyzedResource extends Model
{
    /**
     * @var string
     */
    public $analyzedTime;

    /**
     * @var string
     */
    public $resourceArn;
    protected $_name = [
        'analyzedTime' => 'AnalyzedTime',
        'resourceArn' => 'ResourceArn',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analyzedTime) {
            $res['AnalyzedTime'] = $this->analyzedTime;
        }

        if (null !== $this->resourceArn) {
            $res['ResourceArn'] = $this->resourceArn;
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
        if (isset($map['AnalyzedTime'])) {
            $model->analyzedTime = $map['AnalyzedTime'];
        }

        if (isset($map['ResourceArn'])) {
            $model->resourceArn = $map['ResourceArn'];
        }

        return $model;
    }
}
