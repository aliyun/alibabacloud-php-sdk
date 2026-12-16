<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\GenerateAppInstanceShareUrlForPartnerResponseBody;

use AlibabaCloud\Dara\Model;

class module extends Model
{
    /**
     * @var int
     */
    public $expireTime;

    /**
     * @var string
     */
    public $failureReason;

    /**
     * @var int
     */
    public $publishOrderId;

    /**
     * @var string
     */
    public $shareUrl;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $tempShortUrl;
    protected $_name = [
        'expireTime' => 'ExpireTime',
        'failureReason' => 'FailureReason',
        'publishOrderId' => 'PublishOrderId',
        'shareUrl' => 'ShareUrl',
        'status' => 'Status',
        'tempShortUrl' => 'TempShortUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->failureReason) {
            $res['FailureReason'] = $this->failureReason;
        }

        if (null !== $this->publishOrderId) {
            $res['PublishOrderId'] = $this->publishOrderId;
        }

        if (null !== $this->shareUrl) {
            $res['ShareUrl'] = $this->shareUrl;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tempShortUrl) {
            $res['TempShortUrl'] = $this->tempShortUrl;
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
        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['FailureReason'])) {
            $model->failureReason = $map['FailureReason'];
        }

        if (isset($map['PublishOrderId'])) {
            $model->publishOrderId = $map['PublishOrderId'];
        }

        if (isset($map['ShareUrl'])) {
            $model->shareUrl = $map['ShareUrl'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TempShortUrl'])) {
            $model->tempShortUrl = $map['TempShortUrl'];
        }

        return $model;
    }
}
