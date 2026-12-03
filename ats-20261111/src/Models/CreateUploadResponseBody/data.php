<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\CreateUploadResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $expectedSha256;

    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var string[]
     */
    public $formFields;

    /**
     * @var string[]
     */
    public $headers;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $purpose;

    /**
     * @var int
     */
    public $requiredSizeBytes;

    /**
     * @var string
     */
    public $uploadId;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'expectedSha256' => 'ExpectedSha256',
        'expiresAt' => 'ExpiresAt',
        'formFields' => 'FormFields',
        'headers' => 'Headers',
        'method' => 'Method',
        'purpose' => 'Purpose',
        'requiredSizeBytes' => 'RequiredSizeBytes',
        'uploadId' => 'UploadId',
        'url' => 'Url',
    ];

    public function validate()
    {
        if (\is_array($this->formFields)) {
            Model::validateArray($this->formFields);
        }
        if (\is_array($this->headers)) {
            Model::validateArray($this->headers);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expectedSha256) {
            $res['ExpectedSha256'] = $this->expectedSha256;
        }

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

        if (null !== $this->headers) {
            if (\is_array($this->headers)) {
                $res['Headers'] = [];
                foreach ($this->headers as $key1 => $value1) {
                    $res['Headers'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->method) {
            $res['Method'] = $this->method;
        }

        if (null !== $this->purpose) {
            $res['Purpose'] = $this->purpose;
        }

        if (null !== $this->requiredSizeBytes) {
            $res['RequiredSizeBytes'] = $this->requiredSizeBytes;
        }

        if (null !== $this->uploadId) {
            $res['UploadId'] = $this->uploadId;
        }

        if (null !== $this->url) {
            $res['Url'] = $this->url;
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
        if (isset($map['ExpectedSha256'])) {
            $model->expectedSha256 = $map['ExpectedSha256'];
        }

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

        if (isset($map['Headers'])) {
            if (!empty($map['Headers'])) {
                $model->headers = [];
                foreach ($map['Headers'] as $key1 => $value1) {
                    $model->headers[$key1] = $value1;
                }
            }
        }

        if (isset($map['Method'])) {
            $model->method = $map['Method'];
        }

        if (isset($map['Purpose'])) {
            $model->purpose = $map['Purpose'];
        }

        if (isset($map['RequiredSizeBytes'])) {
            $model->requiredSizeBytes = $map['RequiredSizeBytes'];
        }

        if (isset($map['UploadId'])) {
            $model->uploadId = $map['UploadId'];
        }

        if (isset($map['Url'])) {
            $model->url = $map['Url'];
        }

        return $model;
    }
}
