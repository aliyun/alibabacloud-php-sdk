<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models;

use AlibabaCloud\Dara\Model;

class ReportSyntheticFileUploadedResponseBody extends Model
{
    /**
     * @var bool
     */
    public $fileReportResult;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'fileReportResult' => 'FileReportResult',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileReportResult) {
            $res['FileReportResult'] = $this->fileReportResult;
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
        if (isset($map['FileReportResult'])) {
            $model->fileReportResult = $map['FileReportResult'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
