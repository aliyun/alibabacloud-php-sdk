<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models\CreateAttachmentsUploadTaskResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var string
     */
    public $fileId;

    /**
     * @var string[]
     */
    public $formFields;

    /**
     * @var string
     */
    public $uploadUrl;

    /**
     * @var string
     */
    public $workspacePath;
    protected $_name = [
        'expiresAt' => 'expiresAt',
        'fileId' => 'fileId',
        'formFields' => 'formFields',
        'uploadUrl' => 'uploadUrl',
        'workspacePath' => 'workspacePath',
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
            $res['expiresAt'] = $this->expiresAt;
        }

        if (null !== $this->fileId) {
            $res['fileId'] = $this->fileId;
        }

        if (null !== $this->formFields) {
            if (\is_array($this->formFields)) {
                $res['formFields'] = [];
                foreach ($this->formFields as $key1 => $value1) {
                    $res['formFields'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->uploadUrl) {
            $res['uploadUrl'] = $this->uploadUrl;
        }

        if (null !== $this->workspacePath) {
            $res['workspacePath'] = $this->workspacePath;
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
        if (isset($map['expiresAt'])) {
            $model->expiresAt = $map['expiresAt'];
        }

        if (isset($map['fileId'])) {
            $model->fileId = $map['fileId'];
        }

        if (isset($map['formFields'])) {
            if (!empty($map['formFields'])) {
                $model->formFields = [];
                foreach ($map['formFields'] as $key1 => $value1) {
                    $model->formFields[$key1] = $value1;
                }
            }
        }

        if (isset($map['uploadUrl'])) {
            $model->uploadUrl = $map['uploadUrl'];
        }

        if (isset($map['workspacePath'])) {
            $model->workspacePath = $map['workspacePath'];
        }

        return $model;
    }
}
