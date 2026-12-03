<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\CompleteUploadResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\CompleteUploadResponseBody\data\error;
use AlibabaCloud\SDK\ATS\V20261111\Models\CompleteUploadResponseBody\data\materialRef;

class data extends Model
{
    /**
     * @var int
     */
    public $actualSizeBytes;

    /**
     * @var error
     */
    public $error;

    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var materialRef
     */
    public $materialRef;

    /**
     * @var string
     */
    public $parseStatus;

    /**
     * @var string
     */
    public $purpose;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $uploadId;

    /**
     * @var string
     */
    public $verifiedSha256;
    protected $_name = [
        'actualSizeBytes' => 'ActualSizeBytes',
        'error' => 'Error',
        'expiresAt' => 'ExpiresAt',
        'fileName' => 'FileName',
        'materialRef' => 'MaterialRef',
        'parseStatus' => 'ParseStatus',
        'purpose' => 'Purpose',
        'status' => 'Status',
        'uploadId' => 'UploadId',
        'verifiedSha256' => 'VerifiedSha256',
    ];

    public function validate()
    {
        if (null !== $this->error) {
            $this->error->validate();
        }
        if (null !== $this->materialRef) {
            $this->materialRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actualSizeBytes) {
            $res['ActualSizeBytes'] = $this->actualSizeBytes;
        }

        if (null !== $this->error) {
            $res['Error'] = null !== $this->error ? $this->error->toArray($noStream) : $this->error;
        }

        if (null !== $this->expiresAt) {
            $res['ExpiresAt'] = $this->expiresAt;
        }

        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->materialRef) {
            $res['MaterialRef'] = null !== $this->materialRef ? $this->materialRef->toArray($noStream) : $this->materialRef;
        }

        if (null !== $this->parseStatus) {
            $res['ParseStatus'] = $this->parseStatus;
        }

        if (null !== $this->purpose) {
            $res['Purpose'] = $this->purpose;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->uploadId) {
            $res['UploadId'] = $this->uploadId;
        }

        if (null !== $this->verifiedSha256) {
            $res['VerifiedSha256'] = $this->verifiedSha256;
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
        if (isset($map['ActualSizeBytes'])) {
            $model->actualSizeBytes = $map['ActualSizeBytes'];
        }

        if (isset($map['Error'])) {
            $model->error = error::fromMap($map['Error']);
        }

        if (isset($map['ExpiresAt'])) {
            $model->expiresAt = $map['ExpiresAt'];
        }

        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['MaterialRef'])) {
            $model->materialRef = materialRef::fromMap($map['MaterialRef']);
        }

        if (isset($map['ParseStatus'])) {
            $model->parseStatus = $map['ParseStatus'];
        }

        if (isset($map['Purpose'])) {
            $model->purpose = $map['Purpose'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UploadId'])) {
            $model->uploadId = $map['UploadId'];
        }

        if (isset($map['VerifiedSha256'])) {
            $model->verifiedSha256 = $map['VerifiedSha256'];
        }

        return $model;
    }
}
