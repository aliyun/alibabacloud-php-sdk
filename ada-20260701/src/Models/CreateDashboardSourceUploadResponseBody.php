<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class CreateDashboardSourceUploadResponseBody extends Model
{
    /**
     * @var int
     */
    public $expiresAt;

    /**
     * @var string[]
     */
    public $formFields;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $uploadId;

    /**
     * @var string
     */
    public $uploadUrl;
    protected $_name = [
        'expiresAt' => 'ExpiresAt',
        'formFields' => 'FormFields',
        'requestId' => 'RequestId',
        'uploadId' => 'UploadId',
        'uploadUrl' => 'UploadUrl',
    ];

    public function validate()
    {
        if (\is_array($this->formFields)) {
            Model::validateArray($this->formFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expiresAt) {
            $res['ExpiresAt'] = $this->expiresAt;
        }

        if (null !== $this->formFields) {
            if (\is_array($this->formFields)) {
                $res['FormFields'] = [];
                foreach ($this->formFields as $key1 => $value1) {
                    $res['FormFields'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->uploadId) {
            $res['UploadId'] = $this->uploadId;
        }

        if (null !== $this->uploadUrl) {
            $res['UploadUrl'] = $this->uploadUrl;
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
        if (isset($map['ExpiresAt'])) {
            $model->expiresAt = $map['ExpiresAt'];
        }

        if (isset($map['FormFields'])) {
            if (!empty($map['FormFields'])) {
                $model->formFields = [];
                foreach ($map['FormFields'] as $key1 => $value1) {
                    $model->formFields[$key1] = $value1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['UploadId'])) {
            $model->uploadId = $map['UploadId'];
        }

        if (isset($map['UploadUrl'])) {
            $model->uploadUrl = $map['UploadUrl'];
        }

        return $model;
    }
}
