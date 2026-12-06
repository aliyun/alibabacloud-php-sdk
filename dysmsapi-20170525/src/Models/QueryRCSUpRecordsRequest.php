<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models;

use AlibabaCloud\Dara\Model;

class QueryRCSUpRecordsRequest extends Model
{
    /**
     * @var int
     */
    public $currentPage;

    /**
     * @var string
     */
    public $inReplyToRcsId;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $phoneNumber;

    /**
     * @var string
     */
    public $sendTimeEnd;

    /**
     * @var string
     */
    public $sendTimeStart;

    /**
     * @var string
     */
    public $signName;

    /**
     * @var string
     */
    public $templateCode;

    /**
     * @var string
     */
    public $upType;
    protected $_name = [
        'currentPage' => 'CurrentPage',
        'inReplyToRcsId' => 'InReplyToRcsId',
        'pageSize' => 'PageSize',
        'phoneNumber' => 'PhoneNumber',
        'sendTimeEnd' => 'SendTimeEnd',
        'sendTimeStart' => 'SendTimeStart',
        'signName' => 'SignName',
        'templateCode' => 'TemplateCode',
        'upType' => 'UpType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentPage) {
            $res['CurrentPage'] = $this->currentPage;
        }

        if (null !== $this->inReplyToRcsId) {
            $res['InReplyToRcsId'] = $this->inReplyToRcsId;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->phoneNumber) {
            $res['PhoneNumber'] = $this->phoneNumber;
        }

        if (null !== $this->sendTimeEnd) {
            $res['SendTimeEnd'] = $this->sendTimeEnd;
        }

        if (null !== $this->sendTimeStart) {
            $res['SendTimeStart'] = $this->sendTimeStart;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
        }

        if (null !== $this->templateCode) {
            $res['TemplateCode'] = $this->templateCode;
        }

        if (null !== $this->upType) {
            $res['UpType'] = $this->upType;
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
        if (isset($map['CurrentPage'])) {
            $model->currentPage = $map['CurrentPage'];
        }

        if (isset($map['InReplyToRcsId'])) {
            $model->inReplyToRcsId = $map['InReplyToRcsId'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PhoneNumber'])) {
            $model->phoneNumber = $map['PhoneNumber'];
        }

        if (isset($map['SendTimeEnd'])) {
            $model->sendTimeEnd = $map['SendTimeEnd'];
        }

        if (isset($map['SendTimeStart'])) {
            $model->sendTimeStart = $map['SendTimeStart'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        if (isset($map['TemplateCode'])) {
            $model->templateCode = $map['TemplateCode'];
        }

        if (isset($map['UpType'])) {
            $model->upType = $map['UpType'];
        }

        return $model;
    }
}
