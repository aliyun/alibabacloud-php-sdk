<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Yike\V20260707\Models\GetMontageJobResponseBody\montageJob;

class GetMontageJobResponseBody extends Model
{
    /**
     * @var montageJob
     */
    public $montageJob;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'montageJob' => 'MontageJob',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->montageJob) {
            $this->montageJob->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->montageJob) {
            $res['MontageJob'] = null !== $this->montageJob ? $this->montageJob->toArray($noStream) : $this->montageJob;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['MontageJob'])) {
            $model->montageJob = montageJob::fromMap($map['MontageJob']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
