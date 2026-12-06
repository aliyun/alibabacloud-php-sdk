<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeUpload extends Model
{
    /**
     * @var string
     */
    public $documentId;

    /**
     * @var int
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
    public $uploadUrl;
    protected $_name = [
        'documentId' => 'DocumentId',
        'expiresAt' => 'ExpiresAt',
        'formFields' => 'FormFields',
        'headers' => 'Headers',
        'method' => 'Method',
        'uploadUrl' => 'UploadUrl',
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
        if (null !== $this->documentId) {
            $res['DocumentId'] = $this->documentId;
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
        if (isset($map['DocumentId'])) {
            $model->documentId = $map['DocumentId'];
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

        if (isset($map['UploadUrl'])) {
            $model->uploadUrl = $map['UploadUrl'];
        }

        return $model;
    }
}
