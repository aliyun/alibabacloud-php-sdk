<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateUploadRequest\targetRef;

class CreateUploadRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var string
     */
    public $purpose;

    /**
     * @var string
     */
    public $sha256;

    /**
     * @var int
     */
    public $sizeBytes;

    /**
     * @var targetRef
     */
    public $targetRef;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'fileName' => 'FileName',
        'purpose' => 'Purpose',
        'sha256' => 'Sha256',
        'sizeBytes' => 'SizeBytes',
        'targetRef' => 'TargetRef',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (null !== $this->targetRef) {
            $this->targetRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->purpose) {
            $res['Purpose'] = $this->purpose;
        }

        if (null !== $this->sha256) {
            $res['Sha256'] = $this->sha256;
        }

        if (null !== $this->sizeBytes) {
            $res['SizeBytes'] = $this->sizeBytes;
        }

        if (null !== $this->targetRef) {
            $res['TargetRef'] = null !== $this->targetRef ? $this->targetRef->toArray($noStream) : $this->targetRef;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['Purpose'])) {
            $model->purpose = $map['Purpose'];
        }

        if (isset($map['Sha256'])) {
            $model->sha256 = $map['Sha256'];
        }

        if (isset($map['SizeBytes'])) {
            $model->sizeBytes = $map['SizeBytes'];
        }

        if (isset($map['TargetRef'])) {
            $model->targetRef = targetRef::fromMap($map['TargetRef']);
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
