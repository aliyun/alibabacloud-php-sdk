<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models;

use AlibabaCloud\Dara\Model;

class QueryRCSSendRecordsRequest extends Model
{
    /**
     * @var int
     */
    public $bizId;

    /**
     * @var int
     */
    public $currentPage;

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
    public $rcsId;

    /**
     * @var string
     */
    public $readStatus;

    /**
     * @var string
     */
    public $sendStatus;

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
    public $sendType;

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
    public $templateFormat;
    protected $_name = [
        'bizId' => 'BizId',
        'currentPage' => 'CurrentPage',
        'pageSize' => 'PageSize',
        'phoneNumber' => 'PhoneNumber',
        'rcsId' => 'RcsId',
        'readStatus' => 'ReadStatus',
        'sendStatus' => 'SendStatus',
        'sendTimeEnd' => 'SendTimeEnd',
        'sendTimeStart' => 'SendTimeStart',
        'sendType' => 'SendType',
        'signName' => 'SignName',
        'templateCode' => 'TemplateCode',
        'templateFormat' => 'TemplateFormat',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->currentPage) {
            $res['CurrentPage'] = $this->currentPage;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->phoneNumber) {
            $res['PhoneNumber'] = $this->phoneNumber;
        }

        if (null !== $this->rcsId) {
            $res['RcsId'] = $this->rcsId;
        }

        if (null !== $this->readStatus) {
            $res['ReadStatus'] = $this->readStatus;
        }

        if (null !== $this->sendStatus) {
            $res['SendStatus'] = $this->sendStatus;
        }

        if (null !== $this->sendTimeEnd) {
            $res['SendTimeEnd'] = $this->sendTimeEnd;
        }

        if (null !== $this->sendTimeStart) {
            $res['SendTimeStart'] = $this->sendTimeStart;
        }

        if (null !== $this->sendType) {
            $res['SendType'] = $this->sendType;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
        }

        if (null !== $this->templateCode) {
            $res['TemplateCode'] = $this->templateCode;
        }

        if (null !== $this->templateFormat) {
            $res['TemplateFormat'] = $this->templateFormat;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['CurrentPage'])) {
            $model->currentPage = $map['CurrentPage'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PhoneNumber'])) {
            $model->phoneNumber = $map['PhoneNumber'];
        }

        if (isset($map['RcsId'])) {
            $model->rcsId = $map['RcsId'];
        }

        if (isset($map['ReadStatus'])) {
            $model->readStatus = $map['ReadStatus'];
        }

        if (isset($map['SendStatus'])) {
            $model->sendStatus = $map['SendStatus'];
        }

        if (isset($map['SendTimeEnd'])) {
            $model->sendTimeEnd = $map['SendTimeEnd'];
        }

        if (isset($map['SendTimeStart'])) {
            $model->sendTimeStart = $map['SendTimeStart'];
        }

        if (isset($map['SendType'])) {
            $model->sendType = $map['SendType'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        if (isset($map['TemplateCode'])) {
            $model->templateCode = $map['TemplateCode'];
        }

        if (isset($map['TemplateFormat'])) {
            $model->templateFormat = $map['TemplateFormat'];
        }

        return $model;
    }
}
