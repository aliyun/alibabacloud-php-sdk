<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class GetVideoAutoFlipJobRequest extends Model
{
    /**
     * @var string
     */
    public $jobId;

    /**
     * @var string
     */
    public $yikeLang;
    protected $_name = [
        'jobId' => 'JobId',
        'yikeLang' => 'YikeLang',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->yikeLang) {
            $res['YikeLang'] = $this->yikeLang;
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
        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['YikeLang'])) {
            $model->yikeLang = $map['YikeLang'];
        }

        return $model;
    }
}
